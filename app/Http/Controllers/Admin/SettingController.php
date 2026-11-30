<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Site;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $fields = collect(config('site_settings.fields'))
            ->map(fn ($f, $key) => $f + ['key' => $key, 'value' => Site::get($key)])
            ->groupBy('group');

        return view('admin.settings.index', [
            'groups' => config('site_settings.groups'),
            'fields' => $fields,
        ]);
    }

    public function update(Request $request)
    {
        $rules = collect(config('site_settings.fields'))->map(fn ($f) => $f['rules'])->all();

        Site::save($request->validate($rules));

        return back()->with('status', 'Mipangilio imehifadhiwa.');
    }

    public function reset()
    {
        Site::reset();

        return back()->with('status', 'Mipangilio imerudishwa kuwa ya awali.');
    }
}