<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
       
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function login_check(Request $request)
    {
        if($request->ajax()){
            $email=$request->email;
            $password=$request->password;
            $credentials = [
                'email' => $email,
                'password' => $password,
             ];
             if(Auth::attempt($credentials)){
             $request->session()->regenerate();
             return response()->json(['success'=>'Successfully']);
             }else{
                return response()->json(['success'=>'failure']);
             }
        }

    }
    public function store(Request $request)
    {
        
        //
        if($request->ajax()){
           $password=$request->password;
           $fullname =$request->fullname;
           $email=$request->emailaddress;
           $phone_number=$request->phonenumber;
          
           User::create([
            'name' => $fullname,
            'email' => $email,
            'password' =>Hash::make($password),
            'phone_number' => $phone_number,
           ]);
           $credentials = [
            'email' => $email,
            'password' => $password,
         ];
         if(Auth::attempt($credentials)){
         $request->session()->regenerate();
         return response()->json(['success'=>'Successfully']);
         }else{
            return response()->json(['success'=>'failure']);
         }
         
          
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\users  $users
     * @return \Illuminate\Http\Response
     */
    public function show(users $users)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\users  $users
     * @return \Illuminate\Http\Response
     */
    public function edit(users $users)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\users  $users
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, users $users)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\users  $users
     * @return \Illuminate\Http\Response
     */
    public function destroy(users $users)
    {
        //
    }

    public function dashboard()
    {
        if(Auth::check())
        {
           
            return view('pages/dashboard');
        }
        
       
    } 
    public function login(){
        
        return view('pages/login');
    }
    public function signup(){
        $userdata=array();
        $userdata['userid']=(isset(Auth::user()->id)?(Auth::user()->id):0);
        return view('pages/signup', $userdata);
    }
    public function logout(){
        Auth::logout();
        return redirect('/');

    }
}
