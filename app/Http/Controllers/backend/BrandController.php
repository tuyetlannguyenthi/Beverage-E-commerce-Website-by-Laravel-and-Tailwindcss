<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Hiển thị danh sách thương hiệu
     */
    public function index(Request $request)
    {
        $query = Brand::query();

        // Tìm kiếm theo tên
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Lọc theo trạng thái
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $brands = $query->withCount('products')
                        ->orderBy('created_at', 'desc')
                        ->paginate(9);

        return view('backend.brand.index', compact('brands'));
    }

    /**
     * Lưu thương hiệu mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'slug'  => 'nullable|string|max:255|unique:brands,slug',
            'logo'  => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'status'=> 'required|in:0,1',
        ]);

        $brand = new Brand();
        $brand->name = $request->name;
        $brand->slug = $request->slug ?: Str::slug($request->name);
        $brand->description = $request->description;
        $brand->status = $request->status;

        // Upload logo
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/brands'), $filename);
            $brand->logo = $filename;
        }

        $brand->save();

        return redirect()->route('admin.brand.index')->with('success', 'Thêm thương hiệu thành công');
    }

    /**
     * Hiển thị chi tiết thương hiệu
     */
    public function show(Brand $brand)
    {
        return view('backend.brand.show', compact('brand'));
    }

    /**
     * Hiển thị form chỉnh sửa
     */
    public function edit(Brand $brand)
    {
        return response()->json($brand);
    }

    /**
     * Cập nhật thương hiệu
     */
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'slug'  => 'nullable|string|max:255|unique:brands,slug,' . $brand->id,
            'logo'  => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'status'=> 'required|in:0,1',
        ]);

        $brand->name = $request->name;
        $brand->slug = $request->slug ?: Str::slug($request->name);
        $brand->description = $request->description;
        $brand->status = $request->status;

        // Upload logo mới
        if ($request->hasFile('logo')) {
            // Xóa logo cũ
            if ($brand->logo && File::exists(public_path('images/brands/' . $brand->logo))) {
                File::delete(public_path('images/brands/' . $brand->logo));
            }

            $file = $request->file('logo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/brands'), $filename);
            $brand->logo = $filename;
        }

        $brand->save();

        return redirect()->route('admin.brand.index')->with('success', 'Cập nhật thương hiệu thành công');
    }

    /**
     * Chuyển thương hiệu sang trạng thái "ẩn/hiện"
     */
    public function status(Brand $brand)
    {
        $brand->status = $brand->status == 1 ? 0 : 1;
        $brand->save();

        return redirect()->route('admin.brand.index')->with('success', 'Cập nhật trạng thái thành công');
    }

    /**
     * Đưa thương hiệu vào thùng rác (soft delete)
     */
    public function delete(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('admin.brand.index')->with('success', 'Đã đưa vào thùng rác');
    }

    /**
     * Hiển thị danh sách trong thùng rác
     */
    public function trash()
    {
        $brands = Brand::onlyTrashed()->paginate(10);
        return view('backend.brand.trash', compact('brands'));
    }

    /**
     * Khôi phục thương hiệu từ thùng rác
     */
    public function restore($id)
    {
        $brand = Brand::onlyTrashed()->findOrFail($id);
        $brand->restore();

        return redirect()->route('admin.brand.trash')->with('success', 'Khôi phục thành công');
    }

    /**
     * Xóa vĩnh viễn thương hiệu
     */
    public function destroy($id)
    {
        $brand = Brand::onlyTrashed()->findOrFail($id);

        // Xóa logo nếu có
        if ($brand->logo && File::exists(public_path('images/brands/' . $brand->logo))) {
            File::delete(public_path('images/brands/' . $brand->logo));
        }

        $brand->forceDelete();

        return redirect()->route('admin.brand.trash')->with('success', 'Đã xóa vĩnh viễn');
    }
}
