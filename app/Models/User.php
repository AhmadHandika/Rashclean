<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\PointHistory;
use App\Models\MembershipLevel;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles;
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',        // ← tambahkan ini
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ─── Role Constants ───────────────────────────────────────────
    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_ADMIN       = 'admin';
    const ROLE_CUSTOMER    = 'customer';

    // ─── Helper Methods ───────────────────────────────────────────

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }

    public function hasRole(array|string $roles): bool
    {
        return in_array($this->role, (array) $roles);
    }

    // ── Relasi ──────────────────────────────────────────
    public function membershipLevel()
    {
        return $this->belongsTo(MembershipLevel::class);
    }

    public function pointHistories()
    {
        return $this->hasMany(PointHistory::class);
    }

    // ── Tambah poin otomatis ────────────────────────────
    public function addPoints(int $points, int $transaksiId, string $description): void
    {
        $this->increment('points', $points);
        $this->refresh();

        PointHistory::create([
            'user_id'      => $this->id,
            'transaksi_id' => $transaksiId,
            'points'       => $points,
            'type'         => 'earn',
            'description'  => $description,
        ]);

        $this->updateMembership();
    }

    // ── Redeem poin ─────────────────────────────────────
    public function redeemPoints(int $points, string $description): bool
    {
        if ($this->points < $points) return false;

        $this->decrement('points', $points);

        PointHistory::create([
            'user_id'     => $this->id,
            'points'      => -$points,
            'type'        => 'redeem',
            'description' => $description,
        ]);

        return true;
    }

    // ── Update level otomatis ───────────────────────────
    public function updateMembership(): void
    {
        $level = MembershipLevel::where('min_points', '<=', $this->points)
            ->where(function ($q) {
                $q->where('max_points', '>=', $this->points)
                ->orWhereNull('max_points');
            })
            ->orderByDesc('min_points')
            ->first();

        $this->membership_level_id = $level?->id;
        $this->save();
    }

    

}
