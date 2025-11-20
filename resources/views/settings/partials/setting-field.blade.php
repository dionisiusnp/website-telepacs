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
                placeholder="{{ $setting->placeholder ?? $setting->name }}"
                @if($setting->key === 'compression_ratio') min="0" @endif />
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