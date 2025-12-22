@extends('layouts.app')

@section('title', 'Study Detail')

@section('content')
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">TelePACS /</span> Study Detail</h4>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Study Information</h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <strong>ID:</strong> {{ $study->id }}
                </div>
                <div class="col-md-4">
                    <strong>Patient ID:</strong> {{ $study->patient_id }}
                </div>
                <div class="col-md-4">
                    <strong>Patient Name:</strong> {{ optional($study->patient->user)->name ?? '-' }}
                </div>
                <div class="col-md-4">
                    <strong>Study UID:</strong> {{ $study->study_instance_uid }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <strong>Description:</strong> {{ $study->study_description ?? '-' }}
                </div>
                <div class="col-md-4">
                    <strong>Modality:</strong> {{ $study->modality ?? '-' }}
                </div>
                <div class="col-md-4">
                    <strong>Date:</strong> {{ $study->study_date ?? '-' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <strong>Source:</strong>
                    <span class="badge bg-label-info">{{ ucfirst($study->source) }}</span>
                </div>
                <div class="col-md-4">
                    <strong>Uploaded By:</strong> {{ optional($study->uploadedBy)->name ?? 'System' }}
                </div>
                <div class="col-md-4">
                    <strong>Status:</strong>
                    <span
                        class="badge {{ $study->retention_status == 'active' ? 'bg-label-success' : 'bg-label-secondary' }}">
                        {{ ucfirst($study->retention_status) }}
                    </span>
                </div>
            </div>

            <hr>
            <h6>Additional Information</h6>
            <p><strong>Accession Number:</strong> {{ $study->accession_number ?? '-' }}</p>
            <p><strong>Institution:</strong> {{ $study->institution_name ?? '-' }}</p>
            <p><strong>Referring Physician:</strong> {{ $study->referring_physician_name ?? '-' }}</p>
            <p><strong>Performing Physician:</strong> {{ $study->performing_physician_name ?? '-' }}</p>
            <p><strong>Retention Until:</strong> {{ $study->retention_until ?? '-' }}</p>

            <div class="mt-4">
                <a href="{{ route('studies.index') }}" class="btn btn-secondary">
                    <i class="mdi mdi-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>
@endsection
