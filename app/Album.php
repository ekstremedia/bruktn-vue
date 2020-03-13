<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    //
    public function barcode() {
        return $this->belongsToMany('App\Barcode');
    }
    public function track() {
        return $this->belongsToMany('App\Track');
    }
}
