<?php

namespace App\Http\Controllers;

use App\Models\Bonus;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Bonus::approved()->count(),
            'toxic' => Bonus::approved()->where('ai_status', 'toxic')->count(),
            'fair' => Bonus::approved()->where('ai_status', 'fair')->count(),
        ];
        $payoutRate = $stats['total'] > 0 ? round(($stats['fair'] / $stats['total']) * 100) : 50;

        $featured = Bonus::approved()->featured()
            ->with(['translation' => fn($q) => $q->where('lang_code', 'ru')])
            ->latest()->limit(3)->get();

        $latestBonuses = Bonus::approved()
            ->with(['translation' => fn($q) => $q->where('lang_code', 'ru')])
            ->latest()->limit(12)->get();

        return view('bonus-parser.home', compact('stats', 'payoutRate', 'featured', 'latestBonuses'));
    }
}