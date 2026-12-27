<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SiteSettingController extends Controller
{
    private const KEYS = ['sambutan', 'visi', 'misi'];

    public function edit(): View
    {
        $settings = SiteSetting::query()
            ->whereIn('key', self::KEYS)
            ->pluck('value', 'key');

        return view('admin.site-settings.edit', [
            'settings' => $settings,
        ]);
    }

    public function update(SiteSettingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        foreach (self::KEYS as $key) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $data[$key]]
            );
        }

        return redirect()
            ->route('admin.site-settings.edit')
            ->with('success', 'Profil kampus berhasil diperbarui.');
    }
}
