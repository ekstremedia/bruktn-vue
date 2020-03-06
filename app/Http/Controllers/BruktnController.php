<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\User;

class BruktnController extends Controller
{
    public function makeAdmin() {
        $developer = new User();
        $developer->name = 'Terje Nesthus';
        $developer->email = 'terjen@gmail.com';
        $developer->password = bcrypt('third128');
        $developer->role = 3;
        $developer->save();
        echo "Created user:";
        var_dump($developer);
    }
}
