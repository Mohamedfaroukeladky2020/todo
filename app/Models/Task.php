<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'completed'];


    public function user()
    {
        return $this->belongsto(User::class);
    }
}