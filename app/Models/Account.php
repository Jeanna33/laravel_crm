<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToUser;

class Account extends Model
{
    use BelongsToUser;

    protected $fillable = [
        'name',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function incomes()
    {
        return $this->hasMany(Income::class);
    }
    public function getBalanceAttribute()
    {
        $income = $this->incomes()->sum('amount');
        $expense = $this->expenses()->sum('amount');

        return $income - $expense;
    }
}
