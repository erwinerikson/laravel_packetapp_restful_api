<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

class User extends Model implements Authenticatable {

    protected $table = "users";
    protected $primaryKey = "id";
    protected $keyType = "int";
    public $timestamps = true;
    public $incrementing = true;

    protected $fillable = [
        'username',
        'password',
        'name',
        'role'
    ];

    public function getCreatedAtAttribute(mixed $model) {
        return \Carbon\Carbon::parse($model)->format('Y-m-d H:i:s');
    }

    public function getUpdatedAtAttribute(mixed $model) {
        return \Carbon\Carbon::parse($model)->format('Y-m-d H:i:s');
    }

    public function getAuthIdentifierName() {
        return 'username';
    }

    public function getAuthIdentifier() {
        return $this->username;
    }

    public function getAuthPasswordName() {
        return 'password';
    }

    public function getAuthPassword() {
        return $this->password;
    }

    public function getRememberToken() {
        return $this->token;
    }

    public function setRememberToken($value) {
        $this->token = $value;
    }

    public function getRememberTokenName() {
        return 'token';
    }
}
