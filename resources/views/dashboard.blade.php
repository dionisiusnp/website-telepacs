@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">TelePACS /</span> Dashboard Overview</h4>

    {{-- ===== Statistik Utama ===== --}}
    <div class="card mb-4">
        <div class="card-widget-separator-wrapper">
            <div class="card-body card-widget-separator">
                <div class="row gy-4 gy-sm-1">

                    {{-- Patients --}}
                    <div class="col-sm-6 col-lg-3">
                        <div
                            class="d-flex justify-content-between align-items-start border-end pb-3 pb-sm-0 card-widget-1">
                            <div>
                                <p class="mb-2">Patients Data</p>
                                <h4 class="mb-0">{{ $patients ?? 0 }}</h4>
                            </div>
                            <div class="avatar me-sm-4">
                                <span class="avatar-initial rounded bg-label-info">
                                    <i class="mdi mdi-account-heart mdi-24px"></i>
                                </span>
                            </div>
                        </div>
                        <hr class="d-none d-sm-block d-lg-none me-4" />
                    </div>

                    {{-- Studies --}}
                    <div class="col-sm-6 col-lg-3">
                        <div
                            class="d-flex justify-content-between align-items-start border-end pb-3 pb-sm-0 card-widget-2">
                            <div>
                                <p class="mb-2">Studies Data</p>
                                <h4 class="mb-0">{{ $studies ?? 0 }}</h4>
                            </div>
                            <div class="avatar me-sm-4">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="mdi mdi-file-document-outline mdi-24px"></i>
                                </span>
                            </div>
                        </div>
                        <hr class="d-none d-sm-block d-lg-none" />
                    </div>

                    {{-- Series --}}
                    <div class="col-sm-6 col-lg-3">
                        <div
                            class="d-flex justify-content-between align-items-start border-end pb-3 pb-sm-0 card-widget-3">
                            <div>
                                <p class="mb-2">Series Data</p>
                                <h4 class="mb-0">{{ $series ?? 0 }}</h4>
                            </div>
                            <div class="avatar me-sm-4">
                                <span class="avatar-initial rounded bg-label-warning">
                                    <i class="mdi mdi-layers-outline mdi-24px"></i>
                                </span>
                            </div>
                        </div>
                        <hr class="d-none d-sm-block d-lg-none" />
                    </div>

                    {{-- Instances --}}
                    <div class="col-sm-6 col-lg-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="mb-2">Instances Data</p>
                                <h4 class="mb-0">{{ $instances ?? 0 }}</h4>
                            </div>
                            <div class="avatar me-sm-4">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="mdi mdi-image-outline mdi-24px"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

   {{-- ===== Filter dan Log Table ===== --}}
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <input type="date" id="start_date" class="form-control w-auto" placeholder="Start Date">
            <input type="date" id="end_date" class="form-control w-auto" placeholder="End Date">
            <button id="filterBtn" class="btn btn-primary">Filter</button>
            <button id="resetBtn" class="btn btn-secondary">Reset</button>
        </div>
    </div>

    <div class="card-datatable table-responsive">
        <table class="table table-striped mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>User</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($activities as $activity)
                    <tr>
                        <td>{{ $activity->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $activity->user->name ?? '-' }}</td>
                        <td>{{ $activity->description }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">No activity found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($activities, 'links'))
        <div class="card-footer text-end">
            {{ $activities->links() }}
        </div>
    @endif
</div>

@endsection

@push('scripts')
    <script>
        // Example filter handler (you can connect with AJAX later)
        document.getElementById('filterBtn').addEventListener('click', function() {
            alert('Filter applied (you can later make this dynamic)');
        });

        document.getElementById('resetBtn').addEventListener('click', function() {
            document.getElementById('start_date').value = '';
            document.getElementById('end_date').value = '';
        });
    </script>
@endpush
