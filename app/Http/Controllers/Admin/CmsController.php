<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CmsController extends Controller
{
    public function index()
    {
        return view('admin.cms');
    }

    public function save(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            Content::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return back()->with('success', 'Konten berhasil disimpan');
    }
}
