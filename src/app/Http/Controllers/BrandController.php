<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Bonus;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::withCount(['bonuses' => fn($q) => $q->approved()])
            ->having('bonuses_count', '>', 0)
            ->orderBy('bonuses_count', 'desc')
            ->get();

        return view('bonus-parser.brands', compact('brands'));
    }

    public function show(Brand $brand)
    {
        $bonuses = Bonus::approved()
            ->where('brand_name', $brand->name)
            ->with(['translation' => fn($q) => $q->where('lang_code', 'ru')])
            ->orderBy('main_category')
            ->latest()
            ->get();

        $grouped = $bonuses->groupBy('main_category');

        return view('bonus-parser.brand-show', compact('brand', 'bonuses', 'grouped'));
    }
}