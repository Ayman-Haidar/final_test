<?php

namespace App\Models;

use Google\Rpc\Context\AttributeContext\Auth;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'phone', 'password', 'fcm_token'])]
#[Hidden(['password'])]
class customers extends Authenticatable implements OAuthenticatable
{
    use HasApiTokens,HasRoles,Notifiable;

    protected $guard_name = 'customer';

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function orders()
    {
        return $this->hasMany(orders::class);
    }

    public function routeNotificationForFcm($notification)
    {
        return $this->fcm_token;
    }
}
