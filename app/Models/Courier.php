<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Courier extends Authenticatable {

    protected $primaryKey = "initial";
    protected $keyType = "string";
    protected $table = "couriers";
    public $incrementing = false;
    public $timestamps = true;

    protected $fillable = [
        'username',
        'password',
        'name',
        'address',
        'phone',
        'courier_area_code',
        'is_active'
    ];

    protected static function booted() {
        
        static::creating(function ($model) {
            if (empty($model->initial)) {
                $model->initial = Str::upper(Str::random(3));
            }
        });
    }

    public function getCreatedAtAttribute(mixed $model) {
        return \Carbon\Carbon::parse($model)->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute(mixed $model) {
        return \Carbon\Carbon::parse($model)->format('Y-m-d H:i:s');
    }
    
    public function area(): BelongsTo {
        return $this->belongsTo(Area::class);
    }
}
