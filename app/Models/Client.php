<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToUser;

class Client extends Model
{
    use HasFactory;
    use BelongsToUser;

    protected $fillable = [
        'name',
        'user_id',
        'email',
        'notes',
        'phone'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'client_id');
    }

}
