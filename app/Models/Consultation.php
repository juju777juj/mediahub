<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $connection ='mongodb';
    protected $fillable = ['contenu_id','user_id','date'];
}
