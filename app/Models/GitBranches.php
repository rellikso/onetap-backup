<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class GitBranches extends Model
{
    use HasFactory;
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $exists = self::where('tariff_id', $model->tariff_id)
                ->where('industry_id', $model->industry_id);

            if ($model->exists) {
                $exists->where('id', '!=', $model->id);
            }

            if ($exists->exists()) {
                throw ValidationException::withMessages([
                    'tariff_id' => __('validation.fields_combination_exists', ['attributes' => 'tariff_id and industry_id']),
                ]);
            }
        });
    }
}
