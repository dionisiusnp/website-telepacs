@extends('layouts.app')

@section('title', 'Instances Management')

@section('content')
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">TelePACS /</span> Instances List</h4>

    <!-- Instances List Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Filter</h5>
            <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                <div class="col-md-4">
                    <input type="text" id="searchInstance" class="form-control" placeholder="Search Instance UID...">
                </div>
            </div>
        </div>

        <div class="card-datatable table-responsive">
            <table class="table table-striped datatables-instances">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Series ID</th>
                        <th>Instance UID</th>
                        <th>Instance No</th>
                        <th>Converted</th>
                        <th>Compression Ratio</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($instances as $instance)
                        <tr>
                            <td>{{ $instance->id }}</td>
                            <td>{{ $instance->series_id }}</td>
                            <td>{{ $instance->sop_instance_uid }}</td>
                            <td>{{ $instance->instance_number ?? '-' }}</td>
                            <td>
                                @if ($instance->converted)
                                    <span class="badge bg-label-success">Yes</span>
                                @else
                                    <span class="badge bg-label-secondary">No</span>
                                @endif
                            </td>
                            <td>{{ $instance->compression_ratio ?? '-' }}</td>
                            <td>{{ $instance->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <a href="{{ route('instances.show', $instance->id) }}" class="btn btn-sm btn-primary">
                                    <i class="mdi mdi-eye-outline"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No instances found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer text-end">
            {{ $instances->links() }}
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Simple search filter
        document.getElementById('searchInstance').addEventListener('keyup', function() {
            let keyword = this.value.toLowerCase();
            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(keyword) ? '' : 'none';
            });
        });
    </script>
@endpush
