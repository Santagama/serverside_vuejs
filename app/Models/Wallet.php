<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Wallet extends Model
{
    use SoftDeletes;

    protected $table = 'money_lover_wallets';

    protected $fillable = [
        'user_id',
        'currency_id',
        'name',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function calculateBalance(): int
    {
        $income = (int) $this->transactions()
            ->whereHas('category', fn ($query) => $query->where('type', Category::TYPE_INCOME))
            ->sum('amount');

        $expense = (int) $this->transactions()
            ->whereHas('category', fn ($query) => $query->where('type', Category::TYPE_EXPENSE))
            ->sum('amount');

        return $income - $expense;
    }
}
