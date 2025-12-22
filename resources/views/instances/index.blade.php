@extends('layouts.app')

@section('title', 'Instances Management')

@section('content')
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">TelePACS /</span> Instances List</h4>

    <!-- Instances List Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Instances</h5>
        </div>

        <div class="card-datatable table-responsive">
            <table class="datatables-instances table">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>SOP Instance UID</th>
                        <th>Instance Number</th>
                        <th>Series Number</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        var dataUrl = "{{ $dataUrl }}";
    </script>
@endpush


