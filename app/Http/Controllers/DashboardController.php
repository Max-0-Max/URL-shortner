<?php 

namespace  App\Http\Controllers;

use App\Models\Link;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
 
    public function index(): View
    {
        $links = auth()->user()
            ->links()
            ->withCount('clicks')
            ->latest()
            ->paginate(15);
 
        $totalClicks  = auth()->user()->links()->withCount('clicks')
                              ->get()->sum('clicks_count');
        $totalLinks   = auth()->user()->links()->count();
        $activeLinks  = auth()->user()->links()->active()->count();
 
        return view('dashboard', compact(
            'links', 'totalClicks', 'totalLinks', 'activeLinks'
        ));
    }
}
 