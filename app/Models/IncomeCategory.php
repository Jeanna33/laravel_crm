<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomeCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name','user_id'];

    protected $table = 'income_categories'; // явное указание таблицы

    public function incomes()
    {
        return $this->hasMany(Income::class);
    }
}
