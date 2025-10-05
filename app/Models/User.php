<?php

namespace App\Models;

use App\Models\User\Role;
use App\Models\Market\Order;
use App\Models\Market\Adress;
use App\Models\Ticket\Ticket;
use App\Models\Market\Compare;
use App\Models\Market\Payment;
use App\Models\Market\Product;
use App\Models\User\Permission;
use App\Models\Market\OrderItem;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Ticket\TicketAdmin;
use Laravel\Jetstream\HasProfilePhoto;
use Nagy\LaravelRating\Traits\CanRate;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traites\Permissions\HasPermissionsTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use HasPermissionsTrait;
    use CanRate;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'email',
        'national_code',
        'slug',
        'password',
        'first_name',
        'last_name',
        'mobile',
        'activation',
        'profile_photo_path',
        'status',
        'user_type',
        'email_verified_at',
        'mobile_verified_at',
        
    ];

    

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'profile_photo_path' => 'array',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'profile_photo_url',
    ];

        public function getFullNameAttribute(){
            return "{$this->first_name} {$this->last_name}";
        }

        public function TicketAdmin(){
            return $this->hasOne(TicketAdmin::class);
        }

        public function Tickets(){
            return $this->hasMany(Ticket::class);
        }
        
        public function roles(){
            return $this->belongsToMany(Role::class);
        }

        public function payments(){
            return $this->hasMany(Payment::class);
        }
        public function orders(){
            return $this->hasMany(Order::class);
        }

        public function addresses(){
            return $this->hasMany(Adress::class);
        }
        public function products(){
            return $this->belongsToMany(Product::class);
        }
        public function permissions(){
            return $this->belongsToMany(Permission::class);
        }

        public function orderItems(){
            return $this->hasManyThrough(OrderItem::class , Order::class);
        }

        public function isUserPurchedProduct($product_id){
            $productIds = collect();
                foreach ($this->orderItems()->where('product_id' , $product_id)->get() as $item) {
                    $productIds->push($item->product_id);
                }
            $productIds = $productIds->unique();
            return $productIds;
        }


        public function compare(){
            return $this->hasOne(Compare::class);
        }

        
        
}
