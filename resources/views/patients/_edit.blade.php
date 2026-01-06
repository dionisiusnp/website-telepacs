@extends('layouts.app')

@section('title', 'Edit Patient')

@section('content')
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Telepacs /</span> Edit Patient</h4>
    <div id="patient-edit-form">
        <!-- Edit Form -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
            <div class="d-flex flex-column justify-content-center">
                <h4 class="mb-1 mt-3">Assign Patient to User</h4>
                <p>Assign this patient record to a user account.</p>
            </div>
            <div class="d-flex align-content-center flex-wrap gap-3">
                <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">Back</a>
                <button type="button" id="btn-save" class="btn btn-primary">Save</button>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-lg-12">
                <div class="card mb-4">
                    <div class="card-body">
                        <form id="edit-form" action="{{ route('patients.update', $patient) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="user_id" class="form-label">Assign to User</label>
                                <select class="form-select" id="user_id" name="user_id" required>
                                    <option value="">Select a user...</option>
                                    @foreach(\App\Models\User::where('id', '!=', 1)->get() as $user)
                                        <option value="{{ $user->id }}" {{ $patient->user_id == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text">Select a user to assign this patient record to.</div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <h6>Patient Information (Read-only)</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-2">
                                                <strong>Patient ID:</strong> {{ $patient->patient_id }}
                                            </div>
                                            <div class="mb-2">
                                                <strong>Name:</strong> {{ $patient->name_dicom }}
                                            </div>
                                            <div class="mb-2">
                                                <strong>Gender:</strong> {{ $patient->gender }}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-2">
                                                <strong>FHIR ID:</strong> {{ $patient->fhir_patient_id ?: 'N/A' }}
                                            </div>
                                            <div class="mb-2">
                                                <strong>Created:</strong> {{ \Carbon\Carbon::parse($patient->created_at)->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const dataUrl = "{{ route('patients.index') }}", updateUrl = "{{ url('patients') }}", patientId = "{{ $patient->id }}";
    </script>
@endpush