<?php

namespace App\Traits;

use App\Models\Audit;

trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function ($model) {

            Audit::create([
                'user_id' => auth()->id(),
                'action' => 'created',
                'model_type' => get_class($model),
                'model_id' => $model->id,
                'new_values' => $model->toArray(),
                'ip_address' => request()->ip(),
            ]);

        });

        static::updated(function ($model) {

            Audit::create([
                'user_id' => auth()->id(),
                'action' => 'updated',
                'model_type' => get_class($model),
                'model_id' => $model->id,
                'old_values' => $model->getOriginal(),
                'new_values' => $model->getChanges(),
                'ip_address' => request()->ip(),
            ]);

        });

        static::deleted(function ($model) {

            Audit::create([
                'user_id' => auth()->id(),
                'action' => 'deleted',
                'model_type' => get_class($model),
                'model_id' => $model->id,
                'old_values' => $model->toArray(),
                'ip_address' => request()->ip(),
            ]);

        });
    }
}