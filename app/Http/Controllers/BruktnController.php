<?php

namespace App\Http\Controllers;
use Auth;
use Illuminate\Http\Request;
use JWTAuth;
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
    }
    public function me() {
        // $token = auth()->tokenById(1);
        // $user = auth()->user();
        // $token = JWTAuth::getToken();

        // $user = JWTAuth::toUser(JWTAuth::getToken());
        // $user = JWTAuth::toUser("eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOlwvXC9sb2NhbGhvc3RcL2JydWt0blwvcHVibGljXC9hcGlcL2F1dGhcL3NpZ25pbiIsImlhdCI6MTU4MzA4ODAwMCwiZXhwIjoyMTgzMDg3OTQwLCJuYmYiOjE1ODMwODgwMDAsImp0aSI6ImdhMjZSYWhKUXRUcldCTzIiLCJzdWIiOjEsInBydiI6Ijg3ZTBhZjFlZjlmZDE1ODEyZmRlYzk3MTUzYTE0ZTBiMDQ3NTQ2YWEifQ.JuYTZSjTNA4_NfR7y9WgKm4RWqbP9XySHuYbj3lphLY");
        // return "sfdgfds";
        // return $token;

        // $credentials = ['email' =>'terjen@gmail.com', 'password' => 'password'];
        // if (auth()->validate($credentials)) {
            // $user = auth()->user();
            // return $user;
        // }
        // $token = JWTAuth::attempt([
        //     'email'   =>'terjen@gmail.com',
        //     'password'=> 'password'
        // ]);
        // return $this->user = JWTAuth::parseToken($token)->authenticate();
        // $currentUser = Auth::user();

        // return $currentUser;
    //     if (! $user = JWTAuth::parseToken()->authenticate()) {
    //         return response()->json(['user_not_found'], 404);
    // }


    $user = JWTAuth::parseToken()->authenticate();
    $userId = $user->id;
    return $userId;
    }

    public function getUsers() {
        return User::all();
    }
      

}