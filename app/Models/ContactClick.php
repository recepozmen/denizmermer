<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactClick extends Model
{
    protected $fillable = ['type', 'page', 'ip', 'user_agent'];
}
