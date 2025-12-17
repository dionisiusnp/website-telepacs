@extends('layouts.app')

@section('title', 'Patients')

@section('content')
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Telepacs /</span> Patients List</h4>
    

    <!-- Product List Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Filter</h5>
            <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                <div class="col-md-4 patients_status"></div>
                {{-- <div class="col-md-4 user_category"></div>
                <div class="col-md-4 user_stock"></div> --}}
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-patien table">
                <thead class="table-light">
                    <tr>
                        <th></th>
                        <th></th>
                        <th>Patient ID</th>
                        <th>Patient Name</th>
                        <th>Gender</th>
                        <th>Date of Birth / Age</th>
                        <th>FHIR Patient ID</th>
                        <th>Created Date</th>
                        <th>actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        var dataUrl = "{{ route('patients.index') }}";
        var formAdd = "{{ route('patients.create') }}";
    </script>
@endpush