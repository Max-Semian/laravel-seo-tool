<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Bonus;
use Illuminate\Http\Request;

class AdminBonusController extends Controller
{
    public function moderation()
    {
        $bonuses = Bonus::with(["translation" => fn($q) => $q->where("lang_code", "ru")])
            ->latest()->paginate(20);
        return view("admin.moderation", compact("bonuses"));
    }

    public function approve(Bonus $bonus)
    {
        $bonus->update(["moderation_status" => "approved"]);
        return back()->with("success", "Бонус одобрен!");
    }

    public function reject(Bonus $bonus)
    {
        $bonus->update(["moderation_status" => "rejected"]);
        return back()->with("success", "Бонус отклонён.");
    }

    public function toggleFeatured(Bonus $bonus)
    {
        $bonus->update(["is_featured" => !$bonus->is_featured]);
        return back()->with("success", "Featured обновлён.");
    }

    public function destroy(Bonus $bonus)
    {
        $bonus->translations()->delete();
        $bonus->delete();
        return back()->with("success", "Бонус удалён.");
    }
}
