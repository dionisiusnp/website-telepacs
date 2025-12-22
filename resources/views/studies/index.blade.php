@extends('layouts.app')

@section('title', 'Studies')

@section('content')
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">TelePACS /</span> Studies List</h4>

    <!-- Tabel Studies -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Filter</h5>
            <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                <div class="col-md-4 studies_status"></div>
                {{-- <div class="col-md-4 user_category"></div>
                <div class="col-md-4 user_stock"></div> --}}
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-studies table">
                <thead class="table-light">
                    <tr>
                        <th></th>
                        <th></th>
                        <th>Patient Name</th>
                        <th>study instance uid</th>
                        <th>study description</th>
                        <th>modality</th>
                        <th>study date</th>
                        <th>source</th>
                        <th>uploaded by</th>
                        <th>retention status</th>
                        <th>created at</th>
                        <th>actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        var dataUrl = "{{ route('studies.index') }}";
    </script>
@endpush
