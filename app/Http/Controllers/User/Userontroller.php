<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserVerify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Userontroller extends Controller
{
    //
     //
    function login(){
        return view('user.login');
    }

    function dologin(Request $request){
        $data = [
            'email' => $request ->input('email'),
            'password' => $request ->input('password')
        ];

        if (Auth::attempt($data)) {
            # code...
            return redirect()->route('todo');
        } else {
            return redirect()->route('login')->withErrors('Username atau password tidak sesuai')->withInput();
        }
       
    }

    function register(){
        return view('user.register');
    }

    function doregister(Request $request){
            $request -> validate([
            'email'=> 'required|string|email:rfc,dns|max:100|unique:users,email',
            'name'=>'required|min:5|max:25',
            'password'=>'required|string|min:5',
            'password_confirmation' => 'required_with:password|same:password'
        ],[
            'email.required' => 'email harus diisi',
            'email.string' => 'email harus diisi dalam string',
            'email.email' => 'harus format email',
            'email.max' => 'panjang email maksimal 100',
            'email.unique' => 'email sudah ada',
            'name.required' => 'nama wajib diisi',
            'name.min'=> 'minimal nama karakter 5',
            'max'=> 'maximal nama karakter 25',
            'password.string'=> 'hanya boleh string',
            'password.min'=> 'minimal password 5 karakter ',
            'password_confirmation.required_with'=> 'password confirm harus disi',
            'password_confirmation.same'=> 'pasword konfirmasi tidak sama'
        ]);

        $data = [
            'email' => $request ->input('email'),
            'name' => $request -> input('name'),
            'password' => bcrypt($request ->input('password')) 
        ];

        User::create($data);
        $cektoken = UserVerify::where('email',$request->input('email'))->first();
    
        if ($cektoken) {
            # code...
            UserVerify::where('email',$request->input('email'))->delete();
        }
        $token=Str::uuid();
        $data=[
            'email'=>$request->input('email'),
            'token'=>$token
        ];
        UserVerify::create($data);
        return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login');
    }

    function updatedata(){
        return view('user.update-data');
    }

    function doupdatedata(Request $request){
        $request -> validate([
            'name'=>'required|min:5|max:25',
            'password'=>'nullable|string|min:5',
            'password-confirmation'=>'required_with:password|same:password'
        ],[
            'name.required' => 'nama wajib diisi',
            'name.min'=> 'minimal nama karakter 5',
            'max'=> 'maximal nama karakter 25',
            'password.string'=> 'hanya boleh string',
            'password.min'=> 'minimal password karakter 5',
            'password-confirmation.required_with'=> 'password confirm harus disi',
            'password-confirmation.same'=> 'pasword konfirmasi tidak sama'
        ]);

        $data = [
            'name'=>$request->input('name'),
            'password'=>$request->input('password')?bcrypt($request->input('password')):Auth::user()->password
        ];

        User::where('id',Auth::user()->id)->update($data);
        return redirect()->route('user.updatedata')->with('success','berhasil update data');
    }

    function logout(){
        Auth::logout();
        return redirect()->route('login');
    }
    
}
