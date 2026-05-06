<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
 
class Link extends Model
{
    protected $fillable = [
        'user_id', 'original_url', 'short_code',
        'title', 'expires_at', 'is_active',
    ];
 
    protected $casts = [
        'expires_at' => 'datetime',
        'is_active'  => 'boolean',
    ];
 
    // ── Relationships ──────────────────────────────────────────
 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
 
    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class);
    }
 
    // ── Accessors & Helpers ───────────────────────────────────
 
    public function getShortUrlAttribute(): string
    {
        return url('/' . $this->short_code);
    }
 
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }
 
    public function clicksToday(): int
    {
        return $this->clicks()->whereDate('created_at', today())->count();
    }
 
    public function clicksThisWeek(): int
    {
        return $this->clicks()->whereBetween('created_at', [
            now()->startOfWeek(), now()->endOfWeek()
        ])->count();
    }
 
    // ── Boot: auto-generate short code ────────────────────────
 
    protected static function boot()
    {
        parent::boot();
 
        static::creating(function ($link) {
            if (empty($link->short_code)) {
                do {
                    $code = Str::random(6);
                } while (static::where('short_code', $code)->exists());
                $link->short_code = $code;
            }
        });
    }
 
    // ── Scopes ────────────────────────────────────────────────
 
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where(function ($q) {
                         $q->whereNull('expires_at')
                           ->orWhere('expires_at', '>', now());
                     });
    }
}
 