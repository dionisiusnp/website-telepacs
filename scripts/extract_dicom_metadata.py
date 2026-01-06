import sys, os, json
import pydicom

dicom_path = sys.argv[1]

try:
    ds = pydicom.dcmread(dicom_path)

    # Extract standard DICOM metadata
    metadata = {
        'PatientID': str(getattr(ds, 'PatientID', '')),
        'PatientName': str(getattr(ds, 'PatientName', '')),
        'PatientBirthDate': str(getattr(ds, 'PatientBirthDate', '')),
        'PatientSex': str(getattr(ds, 'PatientSex', '')),
        'StudyInstanceUID': str(getattr(ds, 'StudyInstanceUID', '')),
        'StudyDescription': str(getattr(ds, 'StudyDescription', '')),
        'StudyDate': str(getattr(ds, 'StudyDate', '')),
        'StudyTime': str(getattr(ds, 'StudyTime', '')),
        'AccessionNumber': str(getattr(ds, 'AccessionNumber', '')),
        'Modality': str(getattr(ds, 'Modality', '')),
        'SeriesInstanceUID': str(getattr(ds, 'SeriesInstanceUID', '')),
        'SeriesNumber': str(getattr(ds, 'SeriesNumber', '')),
        'SeriesDescription': str(getattr(ds, 'SeriesDescription', '')),
        'BodyPartExamined': str(getattr(ds, 'BodyPartExamined', '')),
        'SOPInstanceUID': str(getattr(ds, 'SOPInstanceUID', '')),
        'InstanceNumber': str(getattr(ds, 'InstanceNumber', '')),
    }

    print(json.dumps(metadata))

except Exception as e:
    print(json.dumps({'error': str(e)}))
    sys.exit(1)