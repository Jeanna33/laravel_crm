<?php
namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToUser
{
    protected static function bootBelongsToUser()
    {
        static::creating(function ($model) {
            if (!$model->user_id) {
                $model->user_id = auth()->id();
            }
        });

        static::addGlobalScope('user', function ($query) {
            $query->where(
                $query->getModel()->getTable() . '.user_id',
                auth()->id()
            );
        });
    }
}
