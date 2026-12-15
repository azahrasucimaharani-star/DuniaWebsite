<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSiteSettingRequest;
use App\Http\Requests\Admin\UpdateSiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $this->authorize('viewAny', SiteSetting::class);

        return view('admin.settings.index', ['settingGroups' => SiteSetting::orderBy('sort_order')->orderBy('label')->get()->groupBy('group')]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $this->authorize('create', SiteSetting::class);

        return view('admin.settings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSiteSettingRequest $request): RedirectResponse
    {
        SiteSetting::create($request->validated());

        return redirect()->route('admin.settings.index')->with('status', 'Komponen statis berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SiteSetting $setting): View
    {
        $this->authorize('update', $setting);

        return view('admin.settings.edit', ['setting' => $setting]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSiteSettingRequest $request, SiteSetting $setting): RedirectResponse
    {
        $setting->update($request->validated());

        return redirect()->route('admin.settings.index')->with('status', 'Komponen statis berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SiteSetting $setting): RedirectResponse
    {
        $this->authorize('delete', $setting);
        $setting->delete();

        return redirect()->route('admin.settings.index')->with('status', 'Komponen statis berhasil dihapus.');
    }
}
