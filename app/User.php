<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */

    protected $guarded = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function subscriptionPlanInfo()
    {
        return $this->belongsTo('App\Models\SubscriptionPlan', 'current_subscription_plan_id', 'id');
    }

    public function lastSubscriptionPlanInfo()
    {
        return $this->belongsTo('App\Models\UserSubscriptions', 'current_user_subscription_id', 'id');
    }
}
