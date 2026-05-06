<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str; // ← Add this line
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class LinkController extends Controller
{
  
    // ── Show homepage form ────────────────────────────────────
    public function index(): View
    {
        return view('home');
    }
        // ── Create a new short link ───────────────────────────────
        public function store(Request $request)
        {
           $data = $request->validate([
            'url'        => 'required|url|max:2048',
            'alias'      => 'nullable|alpha_dash|min:3|max:10|unique:links,short_code',
            'title'      => 'nullable|string|max:100',
            'expires_at' => 'nullable|date|after:now',
        ]);
        $link = Link::create([
            'user_id'      => auth()->id(),
            'original_url' => $data['url'],
            'short_code'   => $data['alias'] ?? Str::random(6),
            'title'        => $data['title'] ?? null,
            'expires_at'   => $data['expires_at'] ?? null,
        ]);
        
        return back()->with([
            'success'   => true,
            'short_url' => $link->short_url,
            'code'      => $link->short_code,
        ]);
        }

        // ── Redirect to original URL ──────────────────────────────
 
    public function redirect(string $code): RedirectResponse
    {
        $link = Link::where('short_code', $code)->firstOrFail();
 
        // Check if link is deactivated
        if (! $link->is_active) {
            abort(404, 'This link has been deactivated.');
        }
 
        // Check expiry
        if ($link->isExpired()) {
            abort(410, 'This link has expired.');
        }
 
        // Log the click
        $link->clicks()->create([
            'ip_address' => $this->anonymizeIp(request()->ip()),
            'user_agent' => request()->userAgent(),
            'referer'    => request()->header('referer'),
        ]);
 
        return redirect()->away($link->original_url);
    }
 // ── Show analytics for a single link ─────────────────────
 
    public function stats(Link $link): View
    {
        // Authorize: only owner or guest links can be viewed
        if ($link->user_id && $link->user_id !== auth()->id()) {
            abort(403);
        }
 
        // Clicks grouped by day (last 30 days)
        $dailyClicks = $link->clicks()
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
 
        // Top referers
        $referers = $link->clicks()
            ->selectRaw('referer, COUNT(*) as count')
            ->whereNotNull('referer')
            ->groupBy('referer')
            ->orderByDesc('count')
            ->limit(10)
            ->get();
 
        return view('stats', compact('link', 'dailyClicks', 'referers'));
    }
 
    // ── Generate QR code for a link ───────────────────────────
 
    public function qr(Link $link)
    {
        $svg = QrCode::format('svg')
                     ->size(200)
                     ->generate($link->short_url);
 
        return response($svg)->header('Content-Type', 'image/svg+xml');
    }
 
    // ── Delete a link ─────────────────────────────────────────
 
    public function destroy(Link $link): RedirectResponse
    {
        abort_unless(auth()->check() && auth()->id() === $link->user_id, 403);
        $link->delete();
        return back()->with('deleted', 'Link deleted successfully.');
    }
 
    // ── Helpers ───────────────────────────────────────────────
 
    private function anonymizeIp(?string $ip): ?string
    {
        if (! $ip) return null;
        // GDPR: zero last octet for IPv4
        return preg_replace('/\d+$/', '0', $ip);
    }
}