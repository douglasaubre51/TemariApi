<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Ramsey\Uuid\Uuid;

use App\Models\NormalUser;


class UserController extends Controller
{
    public function login(Request $req)
    {
        try{
            error_log('hello there');
            $data = $req->all();
            $email = $data['email'];
            $password = $data['password'];

            error_log($email .' '. $password);

            $db_user = NormalUser::where('email', $email)->first();
            if($db_user == null){
                return response()->json([
                    'message' => 'user doesnt exist'
                ], 400);
            }

            $result = Hash::check($password, $db_user->password);
            if(!$result){
                return response()->json([
                    'message' => 'user logged in'
                ], 401);
            }

            return response()->json([
                'message' => 'user logged in',
                'userId' => $db_user['id'],
                'username' => $db_user['username']
            ], 200);
        }catch(Exception $err){
            error_log('login error: '.$err);
            return response()->json([
                'message' => 'user log in failed. something went wrong'
            ], 500);
        }
    }

    public function signup(Request $req)
    {
        try{
            $data = $req->all();
            $username = $data['username'];
            $email = $data['email'];
            $password = $data['password'];

            $existing_user = NormalUser::where('email', $email)->first();
            if($existing_user != null){
                return response()->json([
                    'message'=> 'user with same email already exists.'
                ], 401);
            }

            $hashed_password = Hash::make($password);
            $nId = Uuid::uuid4();

            $new_user = new NormalUser;
            $new_user->username = $username;
            $new_user->email = $email;
            $new_user->password = $hashed_password;
            $new_user->is_admin = false;
            $new_user->nId = $nId;
            $new_user->save();

            return response()->json([
                'message' => 'new user created'
            ], 200);
        }catch(Exception $err){
            error_log('signup failed: '.$err);

            return response()->json([
                'message' => 'user was not created.'
            ], 500);
        }
    }
}
