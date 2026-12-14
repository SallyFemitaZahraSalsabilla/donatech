<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    /**
     * Pilihan warna label kategori. Kelas Tailwind ditulis lengkap
     * agar tidak terhapus saat proses build CSS.
     */
    public const COLORS = [
        'emerald' => ['label' => 'Hijau', 'class' => 'bg-emerald-100 text-emerald-700', 'hex' => '#10b981'],
        'sky' => ['label' => 'Biru', 'class' => 'bg-sky-100 text-sky-700', 'hex' => '#0ea5e9'],
        'amber' => ['label' => 'Kuning', 'class' => 'bg-amber-100 text-amber-700', 'hex' => '#f59e0b'],
        'rose' => ['label' => 'Merah', 'class' => 'bg-rose-100 text-rose-700', 'hex' => '#f43f5e'],
        'violet' => ['label' => 'Ungu', 'class' => 'bg-violet-100 text-violet-700', 'hex' => '#8b5cf6'],
        'slate' => ['label' => 'Abu-abu', 'class' => 'bg-slate-200 text-slate-700', 'hex' => '#64748b'],
    ];

    protected $fillable = [
        'name',
        'slug',
        'color',
        'description',
    ];

    protected static function booted(): void
    {
        // Slug dibuat otomatis dari nama kategori.
        static::saving(function (Category $category) {
            $category->slug = Str::slug($category->name);
        });
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class);
    }

    public function badgeClass(): string
    {
        return self::COLORS[$this->color]['class'] ?? self::COLORS['slate']['class'];
    }

    public function hex(): string
    {
        return self::COLORS[$this->color]['hex'] ?? self::COLORS['slate']['hex'];
    }
}
