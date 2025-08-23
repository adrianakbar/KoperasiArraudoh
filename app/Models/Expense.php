<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'cooperation_id',
        'expense_category_id',
        'expense_number',
        'description',
        'amount',
        'expense_date',
        'receipt_number',
        'recipient',
        'processed_by',
        'approved_by',
        'status',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];

    /**
     * Relasi: Pengeluaran ini milik satu Koperasi (Cooperation).
     */
    public function cooperation(): BelongsTo
    {
        return $this->belongsTo(Cooperation::class);
    }

    /**
     * Relasi: Pengeluaran ini termasuk dalam satu Kategori (ExpenseCategory).
     * Disarankan menggunakan nama 'category' agar lebih singkat.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    /**
     * Relasi: Pengeluaran ini diproses oleh satu User.
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Relasi: Pengeluaran ini disetujui oleh satu User.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
