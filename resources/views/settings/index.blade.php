@extends('layouts.app')

@section('title', __('Settings'))

@section('content')
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Settings /</span> Management</h4>

<div class="row">
  <div class="col-md-12">
    @php
        $requestedGroup = request()->get('group', 'general');
    @endphp
    
    @if($requestedGroup === 'general')
        @include('settings.general._general', ['settings' => $settingsByGroup['general']])
    @elseif($requestedGroup === 'pacs_config')
        @if(View::exists('settings.connection._connection'))
            @include('settings.connection._connection', ['settings' => $settingsByGroup['pacs_config']])
        @else
            <div class="card mb-4">
                <div class="card-body text-center p-4">
                    <h5>PACS Configuration</h5>
                    <p>Configuration for PACS connection will be implemented here.</p>
                </div>
            </div>
        @endif
    @else
        <div class="card mb-4">
            <div class="card-body text-center p-4">
                <h5>{{ $settingsByGroup[$requestedGroup]->first()?->group ?? 'Settings' }}</h5>
                <p>Settings configuration will be implemented here.</p>
            </div>
        </div>
    @endif
  </div>
</div>
@endsection
