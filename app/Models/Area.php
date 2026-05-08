<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model {
    
    protected $primaryKey = "area_code";
    protected $keyType = "string";
    protected $table = "areas";
    public $incrementing = false;
    public $timestamps = true;

    protected $fillable = [
        'area_code',
        'region'
    ];

    protected static function booted() {

        static::creating(function ($model) {
            if (empty($model->area_code)) {
                $model->area_code = Str::upper(Str::random(3));
            }
        });
    }

    public function getCreatedAtAttribute(mixed $model) {
        return \Carbon\Carbon::parse($model)->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute(mixed $model) {
        return \Carbon\Carbon::parse($model)->format('Y-m-d H:i:s');
    }
}
