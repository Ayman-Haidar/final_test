<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password'])]
class admins extends Authenticatable
{
    use HasApiTokens,HasRoles,Notifiable;

    protected $guard_name = 'admin';

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }
}
