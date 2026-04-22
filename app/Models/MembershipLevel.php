<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipLevel extends Model {
    protected $fillable = ['name','min_transactions','max_transactions','discount_percent','badge_color'];
}
