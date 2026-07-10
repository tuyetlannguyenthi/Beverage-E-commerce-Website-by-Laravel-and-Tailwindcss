<?php

namespace App\Http\Controllers\backend;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('fullname', 'LIKE', "%$search%")
                  ->orWhere('username', 'LIKE', "%$search%")
                  ->orWhere('email', 'LIKE', "%$search%")
                  ->orWhere('phone', 'LIKE', "%$search%");
            });
        }

        // Role filter
        if ($request->filled('role')) {
            $query->where('roles', $request->role);
        }

        $users = $query->orderBy('created_at', 'DESC')
            ->select("id", "fullname", "thumbnail", "roles", "username", "email", "phone", "address", "status")
            ->paginate(10);
            
        return view('backend.user.index', compact('users'));
    }

    public function create()
    {
        return view('backend.user.create');
    }

    public function store(StoreUserRequest $request)
    {
        $user = new User();
        
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $filename = date('YmdHis') . "." . $extension;
            $file->move(public_path('images/user'), $filename);
            $user->thumbnail = $filename;
        } else {
            $user->thumbnail = 'default-user.png';
        }
        
        $user->fullname = $request->fullname;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->username = $request->username;
        $user->password = Hash::make($request->password);
        $user->roles = $request->roles;
        $user->address = $request->address ?? '';
        $user->gender = $request->gender ?? 'Other';
        $user->membership_level = $request->membership_level ?? 'bronze';
        $user->created_by = Auth::id() ?? 1;
        $user->status = $request->status;
        
        if ($user->save()) {
            return redirect()->route('admin.user.index')->with('success', 'Thêm người dùng thành công');
        }
        return back()->with('error', 'Thêm thất bại')->withInput();
    }

    public function show(string $id)
    {
        $user = User::with([
            'orders' => function ($q) {
                $q->with('details')->latest()->take(20);
            }
        ])->find($id);
        if (!$user) {
            return redirect()->route('admin.user.index')->with('error', 'Không tồn tại mẫu tin');
        }
        return view('backend.user.show', compact('user'));
    }

    public function toggleStatus(string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Người dùng không tồn tại'], 404);
        }
        $user->status = ($user->status == 1) ? 2 : 1;
        $user->updated_by = Auth::id() ?? 1;
        $user->save();
        return response()->json([
            'success' => true,
            'status' => $user->status,
            'message' => $user->status == 1 ? 'Đã mở khóa tài khoản thành công' : 'Đã khóa tài khoản thành công',
        ]);
    }

    public function changePassword(Request $request, string $id)
    {
        $request->validate([
            'new_password' => 'required|min:6|confirmed',
        ], [
            'new_password.required' => 'Vui lòng nhập mật khẩu mới',
            'new_password.min' => 'Mật khẩu phải ít nhất 6 ký tự',
            'new_password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ]);
        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Người dùng không tồn tại'], 404);
        }
        $user->password = Hash::make($request->new_password);
        $user->updated_by = Auth::id() ?? 1;
        $user->save();
        return response()->json(['success' => true, 'message' => 'Đổi mật khẩu thành công']);
    }

    public function edit(string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return redirect()->route('admin.user.index')->with('error', 'Không tồn tại mẫu tin');
        }
        return view('backend.user.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return redirect()->route('admin.user.index')->with('error', 'Mẫu tin không tồn tại');
        }

        $user->fullname = $request->fullname;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->gender = $request->gender;
        $user->roles = $request->roles;
        $user->membership_level = $request->membership_level;
        $user->status = $request->status;
        $user->updated_by = Auth::id() ?? 1;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        if ($request->hasFile('thumbnail')) {
            if ($user->thumbnail && $user->thumbnail != 'default-user.png' && File::exists(public_path("images/user/" . $user->thumbnail))) {
                File::delete(public_path("images/user/" . $user->thumbnail));
            }
            $file = $request->file('thumbnail');
            $extension = $file->getClientOriginalExtension();
            $filename = date('YmdHis') . "." . $extension;
            $file->move(public_path('images/user'), $filename);
            $user->thumbnail = $filename;
        }

        if ($user->save()) {
            return redirect()->route('admin.user.index')->with('success', 'Cập nhật người dùng thành công');
        }
        return back()->with('error', 'Cập nhật thất bại');
    }

    public function status($id)
    {
        $user = User::find($id);
        if (!$user) {
            return redirect()->route('admin.user.index')->with('error', 'Mẫu tin không tồn tại');
        }

        $user->status = ($user->status == 1) ? 2 : 1;
        $user->updated_by = Auth::id() ?? 1;
        $user->save();

        return back()->with('success', 'Đã thay đổi trạng thái cho ' . $user->fullname . ' thành công');
    }

    public function delete(string $id)
    {
        $user = User::find($id);
        if (!$user) {
            return redirect()->route('admin.user.index')->with('error', 'Mẫu tin không tồn tại');
        }
        $user->delete();
        return redirect()->route('admin.user.index')->with('success', 'Xóa vào thùng rác thành công');
    }

    public function trash()
    {
        $users = User::onlyTrashed()->orderBy('deleted_at', 'DESC')->paginate(10);
        return view('backend.user.trash', compact('users'));
    }

    public function restore(string $id)
    {
        $user = User::onlyTrashed()->find($id);
        if ($user) {
            $user->restore();
            return redirect()->route('admin.user.trash')->with('success', 'Khôi phục thành công');
        }
        return redirect()->route('admin.user.trash')->with('error', 'Mẫu tin không tồn tại');
    }

    public function destroy(string $id)
    {
        $user = User::withTrashed()->find($id);
        if ($user) {
            if ($user->thumbnail && $user->thumbnail != 'default-user.png' && File::exists(public_path("images/user/" . $user->thumbnail))) {
                File::delete(public_path("images/user/" . $user->thumbnail));
            }
            $user->forceDelete();
            return redirect()->route('admin.user.trash')->with('success', 'Xóa vĩnh viễn thành công');
        }
        return redirect()->route('admin.user.trash')->with('error', 'Mẫu tin không tồn tại');
    }
}