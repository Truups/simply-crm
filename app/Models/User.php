<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\Role;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;
    protected $table = 'users';
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role'
    ];  

    protected function casts(): array{
        return[
            'password' => 'hashed',
            'role' => Role::class
        ];
    }

    public function leads(): HasMany{
        return $this->hasMany(Leads::class, 'assigned_to');
    }
}
