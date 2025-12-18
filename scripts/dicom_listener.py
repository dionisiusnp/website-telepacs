#!/usr/bin/env python3
"""
DICOM Listener & Control API for Laravel TelePACS
-------------------------------------------------
Fungsi:
- Menjalankan DICOM listener (C-STORE SCP)
- Menyediakan REST API untuk trigger retrieve (C-MOVE)
- Mengirim notifikasi ke Laravel API setelah file diterima
"""

from flask import Flask, request, jsonify
from threading import Thread
from pynetdicom import AE, evt, AllStoragePresentationContexts
import os, subprocess, requests, time

# ---------------------------
# KONFIGURASI DASAR
# ---------------------------
LARAVEL_BASE_URL = "http://127.0.0.1:8001"
LARAVEL_SETTINGS_API = f"{LARAVEL_BASE_URL}/api/dicom/settings"
LARAVEL_IMPORT_API = f"{LARAVEL_BASE_URL}/api/dicom/import"
STORAGE_PATH = "/var/www/html/storage/app/dicom"

# Nilai default (akan dioverride dari Laravel API)
AE_TITLE = "TELEPACS_AE"
LISTEN_PORT = 11112
PACS_AE = "PACS_AE"
PACS_IP = "192.168.1.10"
PACS_PORT = 104

app = Flask(__name__)

# Pastikan direktori penyimpanan tersedia
os.makedirs(STORAGE_PATH, exist_ok=True)


# ---------------------------
# FUNGSI PENGAMBIL KONFIGURASI DARI LARAVEL
# ---------------------------
def load_settings_from_laravel():
    global AE_TITLE, LISTEN_PORT, PACS_AE, PACS_IP, PACS_PORT
    try:
        res = requests.get(LARAVEL_SETTINGS_API, timeout=5)
        if res.status_code == 200:
            data = res.json()
            AE_TITLE = data.get("laravel_ae_title", AE_TITLE)
            LISTEN_PORT = int(data.get("laravel_port", LISTEN_PORT))
            PACS_AE = data.get("pacs_ae_title", PACS_AE)
            PACS_IP = data.get("pacs_ip", PACS_IP)
            PACS_PORT = int(data.get("pacs_port", PACS_PORT))
            print(f"⚙️ Loaded config from Laravel: AE={AE_TITLE}, Port={LISTEN_PORT}, PACS={PACS_IP}:{PACS_PORT}")
        else:
            print(f"[!] Laravel settings API error ({res.status_code}): {res.text}")
    except Exception as e:
        print(f"[!] Failed to load settings from Laravel: {e}")


# ---------------------------
# HANDLER UNTUK FILE DICOM MASUK (C-STORE)
# ---------------------------
def handle_store(event):
    ds = event.dataset
    sop_uid = ds.SOPInstanceUID
    temp_dir = os.path.join(STORAGE_PATH, "tmp")
    os.makedirs(temp_dir, exist_ok=True)
    file_path = os.path.join(temp_dir, f"{sop_uid}.dcm")
    ds.save_as(file_path)
    print(f"[+] DICOM received: {file_path}")

    # Kirim notifikasi ke Laravel
    try:
        res = requests.post(LARAVEL_IMPORT_API, json={"path": file_path}, timeout=5)
        if res.status_code == 200:
            print(f"✅ Laravel notified for {sop_uid}")
        else:
            print(f"[!] Laravel responded {res.status_code}: {res.text}")
    except Exception as e:
        print(f"[!] Failed to notify Laravel: {e}")

    return 0x0000  # Success status


# ---------------------------
# MEMULAI LISTENER DICOM
# ---------------------------
def start_dicom_listener():
    load_settings_from_laravel()
    ae = AE(ae_title=AE_TITLE)
    for context in AllStoragePresentationContexts:
        ae.add_supported_context(context)
    handlers = [(evt.EVT_C_STORE, handle_store)]
    print(f"📡 Starting DICOM listener on port {LISTEN_PORT} (AE={AE_TITLE})")
    ae.start_server(("0.0.0.0", LISTEN_PORT), block=True, evt_handlers=handlers)


# Jalankan listener di thread terpisah agar Flask tetap hidup
thread = Thread(target=start_dicom_listener, daemon=True)
thread.start()


# ---------------------------
# FLASK ENDPOINTS
# ---------------------------

@app.route("/status", methods=["GET"])
def status():
    """Cek apakah listener aktif"""
    return jsonify({
        "status": "ok",
        "listener": True,
        "port": LISTEN_PORT,
        "ae_title": AE_TITLE,
        "pacs": f"{PACS_AE}@{PACS_IP}:{PACS_PORT}"
    })


@app.route("/retrieve", methods=["POST"])
def retrieve():
    """Trigger retrieve DICOM dari PACS (C-MOVE)"""
    data = request.json or {}
    patient_id = data.get("patient_id")

    if not patient_id:
        return jsonify({"success": False, "message": "Missing patient_id"}), 400

    print(f"🚀 Starting retrieve for PatientID={patient_id}")

    cmd = [
        "movescu",
        "-aet", AE_TITLE,
        "-aec", PACS_AE,
        "-aem", AE_TITLE,
        PACS_IP, str(PACS_PORT),
        "-k", f"PatientID={patient_id}"
    ]

    subprocess.Popen(cmd)
    return jsonify({"success": True, "message": f"Retrieve started for {patient_id}"})


# ---------------------------
# MAIN ENTRY
# ---------------------------
if __name__ == "__main__":
    print("🔥 Flask DICOM listener service starting...")
    time.sleep(2)
    app.run(host="0.0.0.0", port=5001)
