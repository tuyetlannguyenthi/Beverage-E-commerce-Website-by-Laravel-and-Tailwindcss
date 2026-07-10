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
                        ->orderBy('sort_order', 'asc')
                        ->orderBy('id', 'asc')
                        ->paginate(9);

        return view('backend.brand.index', compact('brands'));
    }

    /**
     * Lưu thương hiệu mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'slug'  => 'nullable|string|max:255|unique:brands,slug',
            'logo'  => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'image'  => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1',
        ]);

        try {
            $brand = new Brand();
            $brand->name = $validated['name'];
            $brand->slug = $validated['slug'] ?? Str::slug($validated['name']);
            $brand->description = $validated['description'] ?? '';
            $brand->status = (int) $validated['status'];
            $brand->rating = 0;
            $brand->response_rate = 100;
            $brand->is_verified = false;

            // Calculate sort_order
            $requestedSortOrder = $validated['sort_order'] ?? null;
            if (empty($requestedSortOrder)) {
                $maxOrder = (int) Brand::max('sort_order');
                $brand->sort_order = $maxOrder + 1;
            } else {
                // If sort order is specified, increment existing brands with same or higher sort_order
                Brand::where('sort_order', '>=', $requestedSortOrder)->increment('sort_order');
                $brand->sort_order = (int) $requestedSortOrder;
            }

            $brand->joined_date = now();
            $brand->created_by = auth()->id() ?: 1;

            // Handle file upload
            $uploadFile = $request->file('logo') ?: $request->file('image');
            if ($uploadFile && $uploadFile->isValid()) {
                // Ensure directory exists
                if (!File::isDirectory(public_path('images/brand'))) {
                    File::makeDirectory(public_path('images/brand'), 0755, true);
                }

                $filename = time() . '_' . uniqid() . '.' . $uploadFile->getClientOriginalExtension();
                $uploadFile->move(public_path('images/brand'), $filename);
                $brand->image = $filename;
            }

            $brand->save();

            return redirect()->route('admin.brand.index')->with('success', 'Thêm thương hiệu thành công');
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi khi thêm thương hiệu: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Hiển thị chi tiết thương hiệu
     */
    public function show(Brand $brand)
    {
        return view('backend.brand.show', compact('brand'));
    }

    /**
     * Hiển thị form thêm mới
     */
    public function create()
    {
        return view('backend.brand.create');
    }

    /**
     * Hiển thị form chỉnh sửa
     */
    public function edit(Brand $brand)
    {
        return view('backend.brand.edit', compact('brand'));
    }

    /**
     * Cập nhật thương hiệu
     */
    public function update(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'slug'  => 'nullable|string|max:255|unique:brands,slug,' . $brand->id,
            'logo'  => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'image'  => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:0,1',
        ]);

        try {
            $brand->name = $validated['name'];
            $brand->slug = $validated['slug'] ?? Str::slug($validated['name']);
            $brand->description = $validated['description'] ?? $brand->description;
            $brand->status = (int) $validated['status'];
            $brand->rating = $validated['rating'] ?? $brand->rating ?? 0;
            $brand->response_rate = $validated['response_rate'] ?? $brand->response_rate ?? 100;

            // Handle sort_order changes
            $requestedSortOrder = $validated['sort_order'] ?? $brand->sort_order;
            if ((int) $requestedSortOrder !== (int) $brand->sort_order) {
                if ($requestedSortOrder > $brand->sort_order) {
                    Brand::where('id', '!=', $brand->id)
                        ->whereBetween('sort_order', [$brand->sort_order + 1, $requestedSortOrder])
                        ->decrement('sort_order');
                } else {
                    Brand::where('id', '!=', $brand->id)
                        ->whereBetween('sort_order', [$requestedSortOrder, $brand->sort_order - 1])
                        ->increment('sort_order');
                }
            }
            $brand->sort_order = (int) $requestedSortOrder;
            $brand->is_verified = $request->has('is_verified') ? $request->boolean('is_verified') : $brand->is_verified;
            $brand->updated_by = auth()->id() ?: 1;

            // Handle file upload
            $uploadFile = $request->file('logo') ?: $request->file('image');
            if ($uploadFile && $uploadFile->isValid()) {
                // Delete old image
                if ($brand->image && File::exists(public_path('images/brand/' . $brand->image))) {
                    File::delete(public_path('images/brand/' . $brand->image));
                }

                // Ensure directory exists
                if (!File::isDirectory(public_path('images/brand'))) {
                    File::makeDirectory(public_path('images/brand'), 0755, true);
                }

                $filename = time() . '_' . uniqid() . '.' . $uploadFile->getClientOriginalExtension();
                $uploadFile->move(public_path('images/brand'), $filename);
                $brand->image = $filename;
            }

            $brand->save();

            return redirect()->route('admin.brand.index')->with('success', 'Cập nhật thương hiệu thành công');
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi khi cập nhật thương hiệu: ' . $e->getMessage())->withInput();
        }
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
        if ($brand->image && File::exists(public_path('images/brand/' . $brand->image))) {
            File::delete(public_path('images/brand/' . $brand->image));
        }

        $brand->forceDelete();

        return redirect()->route('admin.brand.trash')->with('success', 'Đã xóa vĩnh viễn');
    }
}
