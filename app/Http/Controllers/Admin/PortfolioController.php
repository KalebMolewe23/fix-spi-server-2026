<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use App\Models\PortfolioImage;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::latest()->get();
        return view('admin.portfolio', compact('portfolios'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'category' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('portfolio', 'public');
        }

        Portfolio::create($data);

        return back();
    }

    public function destroy(Portfolio $portfolio)
    {
        $portfolio->delete();
        return back();
    }

    public function show($slug)
    {
        $portfolio = Portfolio::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('pages.portfolio-detail', compact('portfolio'));
    }

    public function uploadImages(Request $request, Portfolio $portfolio)
    {
        // CEK APAKAH ADA FILE
        if (!$request->hasFile('images')) {
            return back()->with('error', 'Pilih minimal satu gambar.');
        }

        $request->validate([
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        foreach ($request->file('images') as $image) {
            $path = $image->store('portfolio/gallery', 'public');

            PortfolioImage::create([
                'portfolio_id' => $portfolio->id,
                'image' => $path,
            ]);
        }

        return back()->with('success', 'Gallery berhasil diupload.');
    }

}
