<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShopAccount extends Model
{
    protected $table = 'shop_accounts';

    protected $fillable = ['shop', 'owner', 'usual_order', 'last_on'];

    protected $casts = ['last_on' => 'date'];
}
