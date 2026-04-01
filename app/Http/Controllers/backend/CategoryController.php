<?php

namespace App\Http\Controllers\backend;

use App\Models\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::select('id', 'name', 'image', 'slug', 'status', 'parent_id', 'sort_order')
            ->withCount('products')
            ->orderBy('created_at', 'DESC')
            ->paginate(5);

        return view('backend.category.index', compact('categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('created_at', 'DESC')
            ->select('id', 'name', 'sort_order')
            ->get();

        return view('backend.category.create', compact('categories'));
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = new Category();

        // Upload hình nếu có, nếu không có dùng hình mặc định
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->extension();
            $filename = date('YmdHis') . "." . $extension;
            $file->move(public_path('images/category'), $filename);
            $category->image = $filename;
        } else {
            $category->image = 'default.png'; // hình mặc định
        }

        $category->name = $request->name;
        $category->description = $request->description ?? ''; // default empty string
        $category->parent_id = $request->parent_id ?? 0;
        $category->slug = $request->slug ?: str($request->name)->slug();
        $category->sort_order = $request->sort_order ?? 0; // default 0 nếu null
        $category->created_by = Auth::id() ?? 1;
        $category->created_at = now();
        $category->status = $request->status ?? 1;

        $category->save();

        return redirect()->route('admin.category.index')->with('success', 'Thêm thành công');
    }

    public function show(string $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return redirect()->back()->with('error', 'Không tồn tại mẫu tin');
        }
        return view('backend.category.show', compact('category'));
    }

    public function edit(string $id)
    {
        $category = Category::find($id);
        if (request()->ajax()) {
            return response()->json($category);
        }

        $categories = Category::orderBy('sort_order', 'ASC')
            ->select('id', 'name', 'sort_order', 'status')
            ->get();

        return view('backend.category.edit', compact('category', 'categories'));
    }

    public function update(UpdateCategoryRequest $request, string $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return redirect()->route('admin.category.index')->with('error', 'Mẫu tin không tồn tại');
        }

        $category->name = $request->name;
        $category->description = $request->description ?? $category->description ?? ''; // giữ cũ hoặc empty
        $category->slug = $request->slug ?: str($request->name)->slug();

        // Upload hình
        if ($request->hasFile('image')) {
            if ($category->image && File::exists(public_path("images/category/" . $category->image))) {
                File::delete(public_path("images/category/" . $category->image));
            }
            $file = $request->file('image');
            $extension = $file->extension();
            $filename = date('YmdHis') . "." . $extension;
            $file->move(public_path('images/category'), $filename);
            $category->image = $filename;
        } elseif (!$category->image) {
            $category->image = 'default.png';
        }

        $category->parent_id = $request->parent_id ?? 0;
        $category->sort_order = $request->sort_order ?? 0;
        $category->updated_by = Auth::id() ?? 1;
        $category->updated_at = now();
        $category->status = $request->status ?? 1;

        $category->save();

        return redirect()->route('admin.category.index')->with('success', 'Cập nhật thành công');
    }

    public function destroy(string $id)
    {
        $category = Category::withTrashed()->find($id);
        if ($category) {
            if ($category->image && File::exists(public_path("images/category/" . $category->image))) {
                File::delete(public_path("images/category/" . $category->image));
            }
            $category->forceDelete();
            return redirect()->route('admin.category.trash')->with('success', 'Xóa thành công');
        }
        return redirect()->route('admin.category.trash')->with('error', 'Mẫu tin không tồn tại');
    }

    public function trash()
    {
        $categories = Category::onlyTrashed()->orderBy('created_at', 'DESC')->paginate(8);
        return view('backend.category.trash', compact('categories'));
    }

    public function status(string $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return redirect()->route('admin.category.index')->with('error', 'Mẫu tin không tồn tại!');
        }

        $category->status = ($category->status == 1) ? 2 : 1;
        $category->updated_by = Auth::id() ?? 1;
        $category->updated_at = now();
        $category->save();

        return redirect()->route('admin.category.index')->with('success', 'Thay đổi trạng thái thành công!');
    }

    public function delete(string $id)
    {
        $category = Category::find($id);
        if (!$category) {
            return redirect()->route('admin.category.index')->with('error', 'Mẫu tin không tồn tại!');
        }

        $category->delete();
        return redirect()->route('admin.category.index')->with('success', 'Xóa vào thùng rác thành công!');
    }

    public function restore(string $id)
    {
        $category = Category::withTrashed()->find($id);
        if ($category) {
            $category->restore();
            return redirect()->route('admin.category.trash')->with('success', 'Khôi phục thành công');
        }
        return redirect()->route('admin.category.trash')->with('error', 'Mẫu tin không tồn tại');
    }
}
