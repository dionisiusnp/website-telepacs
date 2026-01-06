@extends('layouts.app')

@section('title', 'Upload Patient DICOM Files')

@section('content')
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Telepacs /</span> Upload Patient DICOM Files</h4>
    <div id="patient-upload-form">
        <!-- Upload Form -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
            <div class="d-flex flex-column justify-content-center">
                <h4 class="mb-1 mt-3">Upload DICOM Files</h4>
                <p>Upload a ZIP file containing individual DICOM files. Each valid DICOM file will create a separate patient record.</p>
            </div>
            <div class="d-flex align-content-center flex-wrap gap-3">
                <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">Back</a>
                <button type="submit" form="upload-form" class="btn btn-primary">Upload & Process</button>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-lg-12">
                <div class="card mb-4">
                    <div class="card-body">
                        <form id="upload-form" action="{{ route('patients.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="zip_file" class="form-label">ZIP File</label>
                                <input type="file" class="form-control" id="zip_file" name="zip_file" accept=".zip" required>
                                <div class="form-text">Only ZIP files containing DICOM files are accepted.</div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection