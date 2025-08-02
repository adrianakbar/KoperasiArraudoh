<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'cooperation_id',
        'name',
        'code',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi: Kategori ini milik satu Koperasi (Cooperation).
     */
    public function cooperation(): BelongsTo
    {
        return $this->belongsTo(Cooperation::class);
    }

    /**
     * Relasi: Kategori ini memiliki banyak Pengeluaran (Expense).
     */
    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }
}
