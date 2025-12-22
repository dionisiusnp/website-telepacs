@extends('layouts.app')

@section('title', 'Studies Management')

@section('content')
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">TelePACS /</span> Studies List</h4>

    <!-- Tabel Studies -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Filter</h5>
            <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                <div class="col-md-4">
                    <input type="text" id="searchStudy" class="form-control" placeholder="Search Study Description...">
                </div>
            </div>
        </div>

        <div class="card-datatable table-responsive">
            <table class="table table-striped datatables-studies">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Patient ID</th>
                        <th>Study UID</th>
                        <th>Study Description</th>
                        <th>Modality</th>
                        <th>Study Date</th>
                        <th>Source</th>
                        <th>Uploaded By</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($studies as $study)
                        <tr>
                            <td>{{ $study->id }}</td>
                            <td>{{ $study->patient_id }}</td>
                            <td>{{ $study->study_instance_uid }}</td>
                            <td>{{ $study->study_description ?? '-' }}</td>
                            <td>{{ $study->modality ?? '-' }}</td>
                            <td>{{ $study->study_date ? \Carbon\Carbon::parse($study->study_date)->format('d M Y') : '-' }}</td>
                            <td>
                                <span class="badge bg-label-info">{{ ucfirst($study->source) }}</span>
                            </td>
                            <td>{{ optional($study->uploadedBy)->name ?? 'System' }}</td>
                            <td>
                                <span class="badge 
                                    {{ $study->retention_status === 'active' ? 'bg-label-success' : 
                                       ($study->retention_status === 'archived' ? 'bg-label-info' : 'bg-label-secondary') }}">
                                    {{ ucfirst($study->retention_status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('studies.show', $study->id) }}" class="btn btn-sm btn-primary">
                                    <i class="mdi mdi-eye-outline"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">No studies found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer text-end">
            {{ $studies->links() }}
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Optional: live search
        document.getElementById('searchStudy').addEventListener('keyup', function() {
            let keyword = this.value.toLowerCase();
            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    </script>
@endpush
