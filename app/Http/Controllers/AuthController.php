<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // แสดงหน้า Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // ประมวลผล Login
    public function login(Request $request)
{

    $credentials = $request->validate([
        'username' => 'required', 
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials, false)) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }

    return back()->withErrors([
        'username' => 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง',
    ])->onlyInput('username');
}

    // แสดงหน้า Register
    public function showRegister()
    {
        return view('auth.register');
    }

    // ประมวลผล Register
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:username',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'username.required' => 'กรุณากรอกชื่อผู้ใช้',
            'username.unique' => 'ชื่อผู้ใช้นี้ถูกใช้งานแล้ว',
            'password.required' => 'กรุณากรอกรหัสผ่าน',
            'password.min' => 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร',
            'password.confirmed' => 'รหัสผ่านไม่ตรงกัน',
        ]);

        $user = User::create([
            'username' => $request->username,
          
            'password' => Hash::make($request->password),
        ]);

        // ไม่ login อัตโนมัติ ให้กลับไปหน้า login
        return redirect()->route('login')->with('success', '✓ ลงทะเบียนสำเร็จ! กรุณาเข้าสู่ระบบด้วยบัญชีของคุณ');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'ออกจากระบบสำเร็จ');
    }
}