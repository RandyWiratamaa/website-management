<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
  protected  $fillable = ['name', 'alamat', 'telp', 'images'];

  // public function user()
  // {
  //     return $this->belongsTo(User::class);
  // }
}
