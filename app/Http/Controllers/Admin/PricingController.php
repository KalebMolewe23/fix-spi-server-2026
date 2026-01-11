<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pricing;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $pricings = Pricing::all();
        return view('admin.pricing', compact('pricings'));
    }

    public function store(Request $request)
    {
        Pricing::create($request->all());
        return back();
    }

    public function update(Request $request, Pricing $pricing)
    {
        $pricing->update($request->all());
        return back();
    }

    public function destroy(Pricing $pricing)
    {
        $pricing->delete();
        return back();
    }
}
