<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;

class PortfolioController extends Controller
{
    // LIST PORTFOLIO
    public function index()
    {
        $portfolios = Portfolio::with('images')
            ->where('is_published', true)
            ->latest()
            ->get();

        return view('pages.portfolio', compact('portfolios'));
    }

    // DETAIL PORTFOLIO
    public function show($slug)
    {
        $portfolio = Portfolio::with('images')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('pages.portfolio-detail', compact('portfolio'));
    }

}
