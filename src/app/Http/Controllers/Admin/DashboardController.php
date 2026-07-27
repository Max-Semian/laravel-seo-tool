<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Bonus;

class DashboardController extends Controller
{
    public function index()
    {
        $pending = Bonus::where("moderation_status", "pending")->count();
        $approved = Bonus::where("moderation_status", "approved")->count();
        $totalClicks = Bonus::sum("clicks_count") ?? 0;
        $recent = Bonus::with(["translation" => fn($q) => $q->where("lang_code", "ru")])
            ->latest()->limit(5)->get();

        return view("admin.dashboard", compact("pending", "approved", "totalClicks", "recent"));
    }
}
