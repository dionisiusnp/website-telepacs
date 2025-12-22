@extends('layouts.app')

@section('title', 'Series')

@section('content')
    <h4 class="py-3 mb-4"><span class="text-muted fw-light">Telepacs /</span> Series List</h4>
    

    <!-- Product List Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Filter</h5>
            <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                <div class="col-md-4 series_status"></div>
                {{-- <div class="col-md-4 user_category"></div>
                <div class="col-md-4 user_stock"></div> --}}
            </div>
        </div>
        <div class="card-datatable table-responsive">
            <table class="datatables-series table">
                <thead class="table-light">
                    <tr>
                        <th></th>
                        <th></th>
                        <th>series number</th>
                        <th>modality</th>
                        <th>series description</th>
                        <th>body part examined</th>
                        <th>instance count</th>
                        <th>multiframe</th>
                        <th>series date</th>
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
        var dataUrl = "{{ route('series.index') }}";
    </script>
@endpush