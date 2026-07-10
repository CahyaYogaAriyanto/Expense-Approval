<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['name'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    // Role name constants
    const STAFF    = 'Staff';
    const SPV      = 'SPV';
    const MANAGER  = 'Manager';
    const DIRECTOR = 'Director';
    const FINANCE  = 'Finance';
}
