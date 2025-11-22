<?php

namespace App\Http\Controllers;

use App\Enum\GroupSettingEnum;
use App\Models\Settings;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(
        protected SettingService $settingService
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $groups = GroupSettingEnum::cases();
        $settingsByGroup = [];

        foreach ($groups as $group) {
            $settingsByGroup[$group->value] = $this->settingService->getByGroup($group);
        }

        return view('settings.index', [
            'groups' => $groups,
            'settingsByGroup' => $settingsByGroup,
        ]);
    }

    /**
     * Display general settings.
     */
    public function indexGeneral(): View
    {
        $generalSettings = $this->settingService->getByGroup(GroupSettingEnum::general);

        return view('settings.index', [
            'settings' => $generalSettings,
            'viewType' => 'general',
        ]);
    }

    /**
     * Display PACS configuration settings.
     */
    public function indexPacs(): View
    {
        $pacsConnectionSettings = $this->settingService->getByGroup(GroupSettingEnum::pacs_connection);
        $cloudConnectionSettings = $this->settingService->getByGroup(GroupSettingEnum::cloud_connection);

        $allPacsSettings = $pacsConnectionSettings->merge($cloudConnectionSettings);

        return view('settings.index', [
            'settings' => $allPacsSettings,
            'viewType' => 'pacs',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('settings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'group' => ['required', 'string'],
            'sequence' => ['required', 'integer'],
            'key' => ['required', 'string', 'unique:settings,key'],
            'name' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'column_type' => ['required', 'string'],
            'select_endpoint' => ['nullable', 'string'],
            'select_label' => ['nullable', 'string'],
            'select_type' => ['nullable', 'string'],
            'placeholder' => ['nullable', 'string'],
            'current_value' => ['nullable'],
        ]);

        $this->settingService->store($data);

        return redirect()->route('settings.index')
            ->with('success', 'Setting created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Settings $settings)
    {
        return response()->json($settings);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Settings $settings)
    {
        return view('settings.edit', compact('settings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Settings $settings)
    {
        $data = $request->validate([
            'current_value' => ['nullable'],
            'name' => ['sometimes', 'string'],
            'description' => ['nullable', 'string'],
            'sequence' => ['sometimes', 'integer'],
            'group' => ['sometimes', 'string'],
            'key' => ['sometimes', 'string', 'unique:settings,key,' . $settings->id],
        ]);

        $this->settingService->update($data, $settings);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Setting updated successfully.']);
        }

        return redirect()->back()->with('success', 'Setting updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Settings $settings): RedirectResponse
    {
        $this->settingService->destroy($settings);

        return redirect()->route('settings.index')
            ->with('success', 'Setting deleted successfully.');
    }

    public function bulkUpdate(Request $request)
    {
        $data = $request->validate([
            'settings' => ['required', 'array'],
            'settings.*' => ['nullable'],
            'settings.compression_ratio' => ['nullable', 'numeric', 'min:0'],
        ]);

        $this->settingService->updateBatch($data['settings']);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Settings updated successfully.',
                'settings' => $data['settings']
            ]);
        }

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
