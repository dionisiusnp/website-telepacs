@extends('layouts.app')

@section('title', __('Settings'))

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Settings /</span> @if($viewType === 'general') General @else PACS Configuration @endif</h4>

<div class="row">
  <div class="col-md-12">
    @if($viewType === 'general')
        @include('settings.general._general', ['settings' => $settings])
    @elseif($viewType === 'pacs')
        @if(View::exists('settings.connection._connection'))
            @include('settings.connection._connection', ['settings' => $settings])
        @else
            <div class="card mb-4">
                <div class="card-body text-center p-4">
                    <h5>PACS Configuration</h5>
                    <p>Configuration for PACS connection will be implemented here.</p>
                </div>
            </div>
        @endif
    @endif
  </div>
</div>
@endsection
