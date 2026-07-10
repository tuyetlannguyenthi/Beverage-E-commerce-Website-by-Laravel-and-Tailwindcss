<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth; // Đảm bảo bạn đã import Auth
use Illuminate\Support\Facades\Hash; 

class UserController extends Controller
{
    function login()
    {
        // Nếu đã đăng nhập rồi thì không cho vào trang login nữa
        if (Auth::check()) {
            return redirect()->route('site.home');
        }
        return view('frontend.login');
    }

    function doLogin(Request $request)
    {
        $username = $request->username;
        $password = $request->password;
        $args = [
            ['status', '=', 1],
        ];

        if (filter_var($username, FILTER_VALIDATE_EMAIL)) {
            $args[] = ['email', '=', $username];
        } else {
            $args[] = ['username', '=', $username];
        }

        $user = User::where($args)->first();
        if ($user != null) {
            if (Hash::check($password, $user->password)) {
                Auth::login($user);
                session()->put('user_site', $user->fresh());
                session()->put('username', $user->username);
                session()->put('user_id', $user->id);
                session()->regenerate();
                return redirect()->route('site.home')->with('success', 'Đăng nhập thành công');
            } else {
                return redirect()->route('site.login')->with('error', 'Mật khẩu không đúng');
            }
        } else {
            return redirect()->route('site.login')->with('error', 'Tên đăng nhập hoặc email không tồn tại');
        }
    }

    function logout()
    {
        // Xóa thông tin người dùng khỏi session
        session()->forget('user_site');
        session()->forget('username');
        session()->forget('user_id');
        
        // Đăng xuất người dùng (Auth guard)
        Auth::logout();
        
        // Invalidate session để bảo mật
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        
        // Chuyển hướng về trang đăng nhập
        return redirect()->route('site.login')->with('success', 'Đăng xuất thành công');
    }

    function register()
    {
        // Nếu đã đăng nhập rồi thì không cho vào trang đăng ký
        if (Auth::check()) {
            return redirect()->route('site.home');
        }
        return view('frontend.register');
    }

    function doRegister(Request $request)
    {
        // Validate the request
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email' => ['required', 'string', 'max:255', new \App\Rules\ValidEmail(true)],
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Create a new user
        $user = new User();
        $user->username = $request->username;
        $user->email = $request->email;
        $user->password = Hash::make($request->password); // Hash the password
        $user->status = 1;
        $user->save();

        return redirect()->route('site.login')->with('success', 'Đăng ký thành công, vui lòng đăng nhập');
    }

    // Hồ sơ cá nhân
    public function profile()
    {
        $sessionUser = session('user_site');
        $userId = $sessionUser->id ?? session('user_id') ?? Auth::id();
        if (!$userId) {
            return redirect()->route('site.login')->with('error', 'Bạn cần đăng nhập để xem hồ sơ.');
        }
        $user = User::find($userId);
        if (!$user) {
            return redirect()->route('site.home')->with('error', 'Không tìm thấy người dùng.');
        }
        return view('frontend.profile', compact('user'));
    }

    // Cập nhật hồ sơ
    public function updateProfile(Request $request)
    {
        $sessionUser = session('user_site');
        $userId = $sessionUser->id ?? session('user_id') ?? Auth::id();
        if (!$userId) {
            return redirect()->route('site.login')->with('error', 'Bạn cần đăng nhập để cập nhật hồ sơ.');
        }
        $user = User::findOrFail($userId);

        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email'    => ['required', new \App\Rules\ValidEmail(true, $user->id)],
            'phone'    => ['nullable', new \App\Rules\ValidPhone(true, $user->id)],
            'address'  => 'nullable|string|max:255',
            'fullname' => 'nullable|string|max:255',
        ]);

        $user->username = $request->username;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        if ($request->filled('fullname')) {
            $user->fullname = $request->fullname;
        }
        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // Cập nhật lại session hiển thị ở header
        session()->put('user_site', $user->fresh());
        session()->put('user_id', $user->id);

        return back()->with('success', 'Cập nhật hồ sơ thành công');
    }
}



