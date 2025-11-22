@php
    use App\Enum\GroupSettingEnum;

    // Filter settings for PACS Connection
    $pacsConnectionSettings = $settings->filter(fn($s) => $s->group->value === GroupSettingEnum::pacs_connection->value);

    // Filter settings for Cloud Connection
    $cloudConnectionSettings = $settings->filter(fn($s) => $s->group->value === GroupSettingEnum::cloud_connection->value);

    // Helper to get description value safely
    $getDescValue = fn($key) => $settings->firstWhere('key', $key)?->current_value;
@endphp

<section>
    <header class="mb-4">
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('PACS Configuration') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __('Configure connection details for PACS Server and TelePACS App.') }}
        </p>
    </header>

    <div class="row">
        {{-- LEFT COLUMN: PACS Connection --}}
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-server-outline me-2"></i>
                        PACS Connection
                    </h5>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('settings.bulk-update') }}" class="setting-form">
                        @csrf
                        <div class="row">
                            @foreach($pacsConnectionSettings as $setting)
                                @php
                                    // Force load from database, bypass old() function
                                    $value = $setting->current_value;
                                    // Debug untuk tracking data loading
                                    if($setting->key === 'telepacs_host') {
                                        logger('TelePACS Host from DB: ' . $setting->current_value);
                                        logger('TelePACS Host final value: ' . $value);
                                    }
                                    if($setting->key === 'telepacs_port') {
                                        logger('TelePACS Port from DB: ' . $setting->current_value);
                                        logger('TelePACS Port final value: ' . $value);
                                    }
                                    if($setting->key === 'telepacs_description') {
                                        logger('TelePACS Description from DB: ' . $setting->current_value);
                                        logger('TelePACS Description final value: ' . $value);
                                    }
                                @endphp
                                
                                <div class="mb-3 col-12">
                                    @if($setting->description)
                                        <label class="form-label">{{ $setting->name }}</label>
                                        <small class="text-muted d-block mb-2">{{ $setting->description }}</small>
                                    @else
                                        <label class="form-label">{{ $setting->name }}</label>
                                    @endif

                                    @switch($setting->column_type)
                                        @case(\App\Enum\FieldTypeEnum::text)
                                            <div class="form-floating form-floating-outline">
                                                <input type="text" class="form-control" id="setting_{{ $setting->id }}" 
                                                    name="settings[{{ $setting->key }}]" value="{{ $value }}" 
                                                    placeholder="{{ $setting->placeholder ?? $setting->name }}" />
                                                <label for="setting_{{ $setting->id }}">{{ $setting->placeholder ?? $setting->name }}</label>
                                            </div>
                                            @break

                                        @case(\App\Enum\FieldTypeEnum::number)
                                            <div class="form-floating form-floating-outline">
                                                <input type="number" class="form-control" id="setting_{{ $setting->id }}" 
                                                    name="settings[{{ $setting->key }}]" value="{{ $value }}" 
                                                    placeholder="{{ $setting->placeholder ?? $setting->name }}" />
                                                <label for="setting_{{ $setting->id }}">{{ $setting->placeholder ?? $setting->name }}</label>
                                            </div>
                                            @break

                                        @case(\App\Enum\FieldTypeEnum::date)
                                            <div class="form-floating form-floating-outline">
                                                <input type="date" class="form-control" id="setting_{{ $setting->id }}" 
                                                    name="settings[{{ $setting->key }}]" value="{{ $value }}" 
                                                    placeholder="{{ $setting->placeholder ?? $setting->name }}" />
                                                <label for="setting_{{ $setting->id }}">{{ $setting->placeholder ?? $setting->name }}</label>
                                            </div>
                                            @break

                                        @case(\App\Enum\FieldTypeEnum::file)
                                            @if($setting->current_value)
                                                <div class="mb-2">
                                                    <a href="{{ Storage::url($setting->current_value) }}" target="_blank" class="text-sm text-primary">
                                                        <i class="mdi mdi-file-download-outline me-1"></i>
                                                        {{ __('View current file') }}
                                                    </a>
                                                </div>
                                            @endif
                                            <input type="file" id="setting_{{ $setting->id }}" 
                                                name="settings[{{ $setting->key }}]" 
                                                class="form-control" />
                                            @break

                                        @case(\App\Enum\FieldTypeEnum::select)
                                            <select id="setting_{{ $setting->id }}" 
                                                name="settings[{{ $setting->key }}]" 
                                                class="form-select">
                                                <option value="">{{ __('Select') }}</option>
                                                @if($setting->select_endpoint && class_exists($setting->select_endpoint) && method_exists($setting->select_endpoint, 'cases'))
                                                    @foreach($setting->select_endpoint::cases() as $case)
                                                        <option value="{{ $case->value }}" {{ $value == $case->value ? 'selected' : '' }}>
                                                            {{ method_exists($case, 'label') ? $case->label() : $case->value }}
                                                        </option>
                                                    @endforeach
                                                @else
                                                    <option value="{{ $value }}" selected>{{ $value }}</option>
                                                @endif
                                            </select>
                                            @break
                                            
                                        @case(\App\Enum\FieldTypeEnum::radio)
                                            <div class="d-flex gap-4 mt-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" 
                                                        name="settings[{{ $setting->key }}]" 
                                                        id="setting_{{ $setting->id }}_yes" 
                                                        value="1" {{ $value == '1' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="setting_{{ $setting->id }}_yes">
                                                        {{ __('Yes') }}
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" 
                                                        name="settings[{{ $setting->key }}]" 
                                                        id="setting_{{ $setting->id }}_no" 
                                                        value="0" {{ $value == '0' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="setting_{{ $setting->id }}_no">
                                                        {{ __('No') }}
                                                    </label>
                                                </div>
                                            </div>
                                            @break

                                        @default
                                            <div class="form-floating form-floating-outline">
                                                <input type="text" class="form-control" id="setting_{{ $setting->id }}" 
                                                    name="settings[{{ $setting->key }}]" value="{{ $value }}" 
                                                    placeholder="{{ $setting->placeholder ?? $setting->name }}" />
                                                <label for="setting_{{ $setting->id }}">{{ $setting->placeholder ?? $setting->name }}</label>
                                            </div>
                                    @endswitch

                                    @if($errors->has('settings.' . $setting->key))
                                        <div class="invalid-feedback d-block">
                                            {{ $errors->first('settings.' . $setting->key) }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach


                        </div>
                        
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN: Cloud Connection --}}
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="mdi mdi-cloud-outline me-2"></i>
                        Cloud Connection
                    </h5>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('settings.bulk-update') }}" class="setting-form">
                        @csrf
                        <div class="row">
                            @foreach($cloudConnectionSettings as $setting)
                                @php
                                    // Force load from database, bypass old() function
                                    $value = $setting->current_value;
                                    // Debug untuk tracking data loading
                                    if($setting->key === 'pacs_host') {
                                        logger('PACS Host from DB: ' . $setting->current_value);
                                        logger('PACS Host final value: ' . $value);
                                    }
                                @endphp
                                
                                <div class="mb-3 col-12">
                                    @if($setting->description)
                                        <label class="form-label">{{ $setting->name }}</label>
                                        <small class="text-muted d-block mb-2">{{ $setting->description }}</small>
                                    @else
                                        <label class="form-label">{{ $setting->name }}</label>
                                    @endif

                                    @switch($setting->column_type)
                                        @case(\App\Enum\FieldTypeEnum::text)
                                            <div class="form-floating form-floating-outline">
                                                <input type="text" class="form-control" id="setting_{{ $setting->id }}" 
                                                    name="settings[{{ $setting->key }}]" value="{{ $value }}" 
                                                    placeholder="{{ $setting->placeholder ?? $setting->name }}" />
                                                <label for="setting_{{ $setting->id }}">{{ $setting->placeholder ?? $setting->name }}</label>
                                            </div>
                                            @break

                                        @case(\App\Enum\FieldTypeEnum::number)
                                            <div class="form-floating form-floating-outline">
                                                <input type="number" class="form-control" id="setting_{{ $setting->id }}" 
                                                    name="settings[{{ $setting->key }}]" value="{{ $value }}" 
                                                    placeholder="{{ $setting->placeholder ?? $setting->name }}" />
                                                <label for="setting_{{ $setting->id }}">{{ $setting->placeholder ?? $setting->name }}</label>
                                            </div>
                                            @break

                                        @case(\App\Enum\FieldTypeEnum::date)
                                            <div class="form-floating form-floating-outline">
                                                <input type="date" class="form-control" id="setting_{{ $setting->id }}" 
                                                    name="settings[{{ $setting->key }}]" value="{{ $value }}" 
                                                    placeholder="{{ $setting->placeholder ?? $setting->name }}" />
                                                <label for="setting_{{ $setting->id }}">{{ $setting->placeholder ?? $setting->name }}</label>
                                            </div>
                                            @break

                                        @case(\App\Enum\FieldTypeEnum::file)
                                            @if($setting->current_value)
                                                <div class="mb-2">
                                                    <a href="{{ Storage::url($setting->current_value) }}" target="_blank" class="text-sm text-primary">
                                                        <i class="mdi mdi-file-download-outline me-1"></i>
                                                        {{ __('View current file') }}
                                                    </a>
                                                </div>
                                            @endif
                                            <input type="file" id="setting_{{ $setting->id }}" 
                                                name="settings[{{ $setting->key }}]" 
                                                class="form-control" />
                                            @break

                                        @case(\App\Enum\FieldTypeEnum::select)
                                            <select id="setting_{{ $setting->id }}" 
                                                name="settings[{{ $setting->key }}]" 
                                                class="form-select">
                                                <option value="">{{ __('Select') }}</option>
                                                @if($setting->select_endpoint && class_exists($setting->select_endpoint) && method_exists($setting->select_endpoint, 'cases'))
                                                    @foreach($setting->select_endpoint::cases() as $case)
                                                        <option value="{{ $case->value }}" {{ $value == $case->value ? 'selected' : '' }}>
                                                            {{ method_exists($case, 'label') ? $case->label() : $case->value }}
                                                        </option>
                                                    @endforeach
                                                @else
                                                    <option value="{{ $value }}" selected>{{ $value }}</option>
                                                @endif
                                            </select>
                                            @break
                                            
                                        @case(\App\Enum\FieldTypeEnum::radio)
                                            <div class="d-flex gap-4 mt-2">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" 
                                                        name="settings[{{ $setting->key }}]" 
                                                        id="setting_{{ $setting->id }}_yes" 
                                                        value="1" {{ $value == '1' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="setting_{{ $setting->id }}_yes">
                                                        {{ __('Yes') }}
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" 
                                                        name="settings[{{ $setting->key }}]" 
                                                        id="setting_{{ $setting->id }}_no" 
                                                        value="0" {{ $value == '0' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="setting_{{ $setting->id }}_no">
                                                        {{ __('No') }}
                                                    </label>
                                                </div>
                                            </div>
                                            @break

                                        @default
                                            <div class="form-floating form-floating-outline">
                                                <input type="text" class="form-control" id="setting_{{ $setting->id }}" 
                                                    name="settings[{{ $setting->key }}]" value="{{ $value }}" 
                                                    placeholder="{{ $setting->placeholder ?? $setting->name }}" />
                                                <label for="setting_{{ $setting->id }}">{{ $setting->placeholder ?? $setting->name }}</label>
                                            </div>
                                    @endswitch

                                    @if($errors->has('settings.' . $setting->key))
                                        <div class="invalid-feedback d-block">
                                            {{ $errors->first('settings.' . $setting->key) }}
                                        </div>
                                    @endif
                                </div>
                            @endforeach


                        </div>
                        
                        <div class="d-flex justify-content-end mt-4">
                            <button type="submit" class="btn btn-primary">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
    @vite(['resources/js/settings/connection.js'])
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        });
    </script>
@endpush
