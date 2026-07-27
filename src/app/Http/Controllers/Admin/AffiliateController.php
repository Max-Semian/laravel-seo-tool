<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateStat;
use Illuminate\Http\Request;

class AffiliateController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', 'All');
        $affiliateId = $request->input('affiliate_id', '');

        $query = AffiliateStat::query();

        if ($month) {
            $query->where('month', $month);
        }
        if ($affiliateId) {
            $query->where('affiliate_id', $affiliateId);
        }

        $stats = $query->orderBy('deposit_sum', 'desc')->paginate(50)->withQueryString();

        $months = AffiliateStat::distinct('month')->pluck('month');
        $affiliates = AffiliateStat::distinct('affiliate_id')->pluck('affiliate_id');

        $totals = (clone $query)->selectRaw('SUM(deposit_sum) as total_deposit, SUM(bet_sum) as total_bet, COUNT(*) as total_players')->first();

        return view('admin.affiliate', compact('stats', 'months', 'affiliates', 'month', 'affiliateId', 'totals'));
    }

    public function fetch()
    {
        $exitCode = \Illuminate\Support\Facades\Artisan::call('affiliate:fetch');
        $output = \Illuminate\Support\Facades\Artisan::output();

        return back()->with('success', 'Данные обновлены: ' . trim($output));
    }
}