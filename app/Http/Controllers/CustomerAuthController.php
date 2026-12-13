<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    public function loginForm() {
        $announcement=DB::table('site_settings')->where('setting_key','announcement')->value('setting_value');
        return view('auth.login',compact('announcement'));
    }
    public function login(Request $request) {
        $data=$request->validate(['email'=>'required|email','password'=>'required|string']);
        $user=DB::table('users')->where('email',$data['email'])->first();
        if(!$user || !Hash::check($data['password'],$user->password)) return back()->withInput($request->only('email'))->with('error','Invalid email or password.');
        $request->session()->regenerate();
        $request->session()->put(['user_id'=>$user->id,'user_name'=>$user->name]);
        return redirect()->intended(route('account'));
    }
    public function registerForm() {
        $announcement=DB::table('site_settings')->where('setting_key','announcement')->value('setting_value');
        return view('auth.register',compact('announcement'));
    }
    public function register(Request $request) {
        $data=$request->validate(['name'=>'required|string|max:100','email'=>'required|email|max:150|unique:users,email','phone'=>'nullable|string|max:30','password'=>'required|string|min:8|confirmed']);
        $id=DB::table('users')->insertGetId(['name'=>$data['name'],'email'=>$data['email'],'phone'=>$data['phone']??null,'password'=>Hash::make($data['password']),'created_at'=>now()]);
        $request->session()->regenerate();
        $request->session()->put(['user_id'=>$id,'user_name'=>$data['name']]);
        return redirect()->route('account');
    }
    public function logout(Request $request) {
        $request->session()->forget(['user_id','user_name']);
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
    public function account(Request $request) {
        abort_unless($request->session()->has('user_id'), 401);
        $orders=DB::table('orders')->where('user_id',$request->session()->get('user_id'))->orderByDesc('id')->get();
        $announcement=DB::table('site_settings')->where('setting_key','announcement')->value('setting_value');
        return view('auth.account',compact('orders','announcement'));
    }
}
