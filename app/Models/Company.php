<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
    ];

    // company users
    public function users() {
        return $this->hasMany(User::class);
    }

    // subscripiton plan
    public function subsription() {
        return $this->hasOne(Subscription::class);
    }

    
}
