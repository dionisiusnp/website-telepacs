<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ __('General Settings') }}</h5>
                <p class="text-muted mb-0">{{ __('Update your general application settings.') }}</p>
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('settings.bulk-update') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        {{-- Kolom Kiri: Settings Vertikal --}}
                        <div class="col-md-6">
                            @php
                                $settingsArray = $settings->all();
                                $specificSettings = collect($settingsArray)->filter(fn($s) => in_array($s->key, ['hospital_name', 'compression_ratio', 'delete_schedule']));
                                $specificSettings = $specificSettings->sortBy('sequence');
                            @endphp
                            
                            @foreach($specificSettings as $setting)
                                @php
                                    // Force load from database, bypass old() function
                                    $value = $setting->current_value;
                                    // Debug untuk tracking data loading
                                    if($setting->key === 'hospital_name') {
                                        // Log untuk debugging (bisa dihapus setelah fix)
                                        \Log::info('Hospital Name from DB: ' . $setting->current_value);
                                        \Log::info('Hospital Name final value: ' . $value);
                                    }
                                @endphp
                                
                                <div class="mb-3">
                                    @include('settings.partials.setting-field', ['setting' => $setting, 'value' => $value])
                                </div>
                            @endforeach
                            
                            {{-- Tombol Save --}}
                            <div class="d-flex justify-content-end mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="mdi mdi-content-save-outline me-1"></i>
                                    {{ __('Save Settings') }}
                                </button>
                            </div>
                        </div>
                        
                        {{-- Kolom Kanan: Kosong --}}
                        <div class="col-md-6">
                            <!-- Kosong -->
                        </div>
                    </div>


                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    @vite(['resources/js/settings/general.js'])
@endpush
