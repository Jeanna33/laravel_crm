<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\BelongsToUser;

class Task extends Model
{
    use BelongsToUser;

    public const STATUSES = [
        'pending' => 'Ожидает',
        'in_progress' => 'В работе',
        'done' => 'Завершено',
    ];

    protected $fillable = [
        'user_id',
        'client_id',
        'title',
        'description',
        'status',
        'due_date',
        'price',
        'payment_status',
    ];

    protected $casts = [
        'due_date' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function getClientNameAttribute()
    {
        return $this->client?->name ?? '-';
    }
}
