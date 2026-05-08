<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Seller extends Authenticatable {
    
    protected $table = "sellers";
    protected $primaryKey = "id";
    protected $keyType = "int";
    public $timestamps = true;
    public $incrementing = true;

    protected $fillable = [
        'init_courier',
        'username',
        'password',
        'name',
        'address',
        'phone',
        'bank_name',
        'bank_account',
        'account_holder_name',
        'seller_area_code',
        'is_active'
    ];

    public function getCreatedAtAttribute(mixed $model) {
        return \Carbon\Carbon::parse($model)->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute(mixed $model) {
        return \Carbon\Carbon::parse($model)->format('Y-m-d H:i:s');
    }
}
