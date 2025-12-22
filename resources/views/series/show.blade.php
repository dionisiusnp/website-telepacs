@extends('layouts.app')

@section('title', 'Series Detail')

@section('content')
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">TelePACS /</span> Series Detail</h4>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Series Information</h5>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <strong>ID:</strong> {{ $series->id }}
                </div>
                <div class="col-md-4">
                    <strong>Series Number:</strong> {{ $series->series_number ?? '-' }}
                </div>
                <div class="col-md-4">
                    <strong>Study UID:</strong> {{ $series->study->study_instance_uid ?? '-' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <strong>Description:</strong> {{ $series->series_description ?? '-' }}
                </div>
                <div class="col-md-4">
                    <strong>Modality:</strong> {{ $series->modality ?? '-' }}
                </div>
                <div class="col-md-4">
                    <strong>Body Part Examined:</strong> {{ $series->body_part_examined ?? '-' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <strong>Instance Count:</strong> {{ $series->instance_count ?? '-' }}
                </div>
                <div class="col-md-4">
                    <strong>Is Multiframe:</strong>
                    <span class="badge {{ $series->is_multiframe ? 'bg-label-success' : 'bg-label-secondary' }}">
                        {{ $series->is_multiframe ? 'Yes' : 'No' }}
                    </span>
                </div>
                <div class="col-md-4">
                    <strong>Series Date:</strong> {{ $series->series_date ?? '-' }}
                </div>
            </div>

            <hr>
            <h6>Study Context</h6>
            <div class="row mb-3">
                <div class="col-md-4">
                    <strong>Patient Name:</strong> {{ optional($series->study->patient->user)->name ?? '-' }}
                </div>
                <div class="col-md-4">
                    <strong>Study Description:</strong> {{ $series->study->study_description ?? '-' }}
                </div>
                <div class="col-md-4">
                    <strong>Study Date:</strong> {{ $series->study->study_date ?? '-' }}
                </div>
            </div>

            <hr>
            <h6>Related Instances</h6>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>SOP Instance UID</th>
                            <th>Instance Number</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($series->instances as $instance)
                            <tr>
                                <td>{{ $instance->id }}</td>
                                <td>{{ $instance->sop_instance_uid }}</td>
                                <td>{{ $instance->instance_number ?? '-' }}</td>
                                <td>{{ $instance->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No instances found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <a href="{{ route('series.index') }}" class="btn btn-secondary">
                    <i class="mdi mdi-arrow-left"></i> Back to List
                </a>
                <a href="{{ route('studies.show', $series->study) }}" class="btn btn-primary ms-2">
                    <i class="mdi mdi-eye"></i> View Study
                </a>
            </div>
        </div>
    </div>
@endsection