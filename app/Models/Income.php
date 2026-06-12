<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToUser;

class Income extends Model
{
    use HasFactory;
    use BelongsToUser;

    protected $fillable = [
        'task_id',
        'user_id',
        'category_id',
        'amount',
        'date',
        'description',
        'account_id'
    ];
    protected $casts = [
        'date' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(\App\Models\IncomeCategory::class, 'category_id');
    }
    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
