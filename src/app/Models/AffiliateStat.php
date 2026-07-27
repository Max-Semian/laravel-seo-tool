<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AffiliateStat extends Model
{
    protected $fillable = ['affiliate_id', 'player_id', 'country', 'month', 'deposit_sum', 'bet_sum', 'fetched_at'];
}