<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    function login()
    {
        // Nếu đã đăng nhập rồi (từ frontend hoặc admin) và là admin → vào dashboard
        if (Auth::check()) {
            $user = Auth::user();
            if (strtolower((string) ($user->roles ?? '')) === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            // Đã đăng nhập nhưng không phải admin → hiện thông báo
            return redirect()->route('site.home')->with('error', 'Bạn không có quyền truy cập trang quản trị!');
        }
        return view("backend.user.login");
    }

    function doLogin(Request $request)
    {
        $username = $request->username;
        $password = $request->password;
        $data_login = [
            'username' => $username,
            'password' => $password,
        ];
        
        if (Auth::attempt($data_login)) {
            $user = Auth::user();
            
            // Kiểm tra quyền admin
            if (strtolower((string) ($user->roles ?? '')) !== 'admin') {
                Auth::logout();
                return redirect()->route('admin.login')->with('error', 'Bạn không có quyền truy cập trang quản trị!');
            }
            
            // Đồng bộ session cho cả frontend và admin
            $request->session()->put('username', $username);
            $request->session()->put('user_site', $user);
            $request->session()->put('user_id', $user->id);
            $request->session()->regenerate();
            
            return redirect()->route('admin.dashboard');
        }
        
        return redirect()->route('admin.login')->with('error', 'Tên đăng nhập hoặc mật khẩu không chính xác');
    }

    function register()
    {
        // Nếu đã đăng nhập rồi → chuyển hướng
        if (Auth::check()) {
            $user = Auth::user();
            if (strtolower((string) ($user->roles ?? '')) === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('site.home');
        }
        return view("backend.user.register");
    }

    function doRegister(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email' => ['required', 'string', 'max:255', new \App\Rules\ValidEmail(true)],
            'password' => 'required|string|min:8|confirmed',
        ], [
            'username.required' => 'Vui lòng nhập tên đăng nhập',
            'username.unique' => 'Tên đăng nhập đã tồn tại',
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Email không hợp lệ',
            'email.unique' => 'Email đã được sử dụng',
            'password.required' => 'Vui lòng nhập mật khẩu',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ]);

        $user = new User();
        $user->username = $request->username;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->roles = 'customer'; // Mặc định là customer, admin sẽ cấp quyền sau
        $user->status = 1;
        $user->created_by = 0;
        $user->save();

        return redirect()->route('admin.login')->with('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
    }

    function logout()
    {
        Auth::logout();
        session()->forget('username');
        session()->forget('user_site');
        session()->forget('user_id');
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect()->route('admin.login');
    }
}