<?php

namespace App\Http\Controllers;

use App\Models\Bonus;
use Illuminate\Http\Request;

class BonusController extends Controller
{
    public function index(Request $request)
    {
        $query = Bonus::approved()->with(['translation' => fn($q) => $q->where('lang_code', 'ru')]);

        // Filters
        if ($type = $request->input('type')) {
            $dbType = match ($type) {
                'welcome' => 'welcome',
                'no-deposit' => 'no_deposit',
                'free-spins' => 'free_spins',
                'cashback' => 'cashback',
                'reload' => 'reload',
                default => null,
            };
            if ($dbType) $query->where('bonus_type', $dbType);
        }
        if ($status = $request->input('status')) {
            $query->where('ai_status', $status);
        }
        if ($brand = $request->input('brand')) {
            $query->where('brand_name', $brand);
        }

        // Sort
        $sort = $request->input('sort', 'newest');
        match ($sort) {
            'wager_asc' => $query->orderBy('wager_value', 'asc'),
            'wager_desc' => $query->orderBy('wager_value', 'desc'),
            default => $query->latest(),
        };

        // AJAX infinite scroll
        if ($request->ajax()) {
            $limit = 12;
            $offset = (int) $request->input('offset', 0);
            $bonuses = $query->skip($offset)->take($limit)->get();
            $html = view('bonus-parser.partials.bonus-cards', compact('bonuses'))->render();
            return response()->json(['html' => $html, 'count' => $bonuses->count()]);
        }

        $bonuses = $query->paginate(12)->withQueryString();
        $brands = Bonus::approved()->distinct('brand_name')->pluck('brand_name');

        return view('bonus-parser.index', compact('bonuses', 'brands'));
    }

    public function show(Bonus $bonus)
    {
        if ($bonus->moderation_status !== 'approved') {
            abort(404);
        }
        $bonus->load(['translation' => fn($q) => $q->where('lang_code', 'ru')]);

        $sameBrand = Bonus::approved()
            ->where('brand_name', $bonus->brand_name)
            ->where('id', '!=', $bonus->id)
            ->with(['translation' => fn($q) => $q->where('lang_code', 'ru')])
            ->limit(6)->get();

        return view('bonus-parser.show', compact('bonus', 'sameBrand'));
    }
}