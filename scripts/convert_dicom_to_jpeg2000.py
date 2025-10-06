import sys, os, json
import pydicom
from PIL import Image
import numpy as np

dicom_path = sys.argv[1]
output_dir = sys.argv[2]
compression = int(sys.argv[3])  # 0-100

ds = pydicom.dcmread(dicom_path)
pixel_array = ds.pixel_array

os.makedirs(output_dir, exist_ok=True)

frames = []
rows, cols = pixel_array.shape[-2], pixel_array.shape[-1]

# Deteksi multi-frame
if pixel_array.ndim == 3:
    for i, frame in enumerate(pixel_array):
        img = Image.fromarray(frame)
        filename = f"frame_{i+1:04d}.jp2"
        out_path = os.path.join(output_dir, filename)
        img.save(out_path, format="JPEG2000", quality_mode="rates", quality_layers=[compression])
        frames.append(filename)
else:
    img = Image.fromarray(pixel_array)
    filename = "frame_0001.jp2"
    out_path = os.path.join(output_dir, filename)
    img.save(out_path, format="JPEG2000", quality_mode="rates", quality_layers=[compression])
    frames.append(filename)

metadata = {
    "frame_count": len(frames),
    "rows": int(rows),
    "columns": int(cols),
    "files": frames,
    "compression": compression,
}

print(json.dumps(metadata))