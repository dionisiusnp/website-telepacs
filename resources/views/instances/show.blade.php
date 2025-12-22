@extends('layouts.app')

@section('title', 'Instance Detail')

@section('content')
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">TelePACS /</span> Instance Detail</h4>

    <div class="card">
        <div class="card-body text-center">
            <h5 class="mb-3">SOP Instance UID: {{ $instance->sop_instance_uid }}</h5>

            @if ($instance->converted_path)
                <img src="{{ asset('storage/' . $instance->converted_path) }}"
                    alt="Converted DICOM Image" class="img-fluid rounded border shadow mb-4" style="max-height:500px;">
            @else
                <p class="text-muted">Image not yet converted.</p>
            @endif

            <div class="text-start">
                <hr>
                <p><strong>Series ID:</strong> {{ $instance->series_id }}</p>
                <p><strong>Instance Number:</strong> {{ $instance->instance_number ?? '-' }}</p>
                <p><strong>Frame Count:</strong> {{ $instance->number_of_frames ?? 1 }}</p>
                <p><strong>Slice Location:</strong> {{ $instance->slice_location ?? '-' }}</p>
                <p><strong>Converted:</strong>
                    <span class="badge {{ $instance->converted ? 'bg-label-success' : 'bg-label-secondary' }}">
                        {{ $instance->converted ? 'Yes' : 'No' }}
                    </span>
                </p>
                <p><strong>Compression Ratio:</strong> {{ $instance->compression_ratio ?? '-' }}</p>
                <p><strong>Created At:</strong> {{ $instance->created_at->format('d M Y H:i') }}</p>
            </div>
        </div>
    </div>
@endsection
