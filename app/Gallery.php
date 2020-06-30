<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected  $fillable = ['user_id', 'image_url', 'as_covered'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
