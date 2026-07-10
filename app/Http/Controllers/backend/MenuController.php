<?php

namespace App\Http\Controllers\backend;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Topic;
use App\Models\Post;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('created_at', 'DESC')
            ->select("id", "name","link", "status","type","position")
            ->paginate(5);
    
        return view('backend.menu.index', compact('menus'));
        
     
    }


    public function create()
    {
        $categories = Category::where('status', '!=', 0)->orderBy('created_at', 'DESC')->get();
        $brands = Brand::where('status', '!=', 0)->orderBy('created_at', 'DESC')->get();
        $topics = Topic::where('status', '!=', 0)->orderBy('created_at', 'DESC')->get();
        $pages = Post::where([['status', '!=', 0], ['type', '=', 'page']])->orderBy('created_at', 'DESC')->get();
        $menus = Menu::where('status', '!=', 0)->get();

        return view('backend.menu.create', compact('categories', 'brands', 'topics', 'pages', 'menus'));
    }

    public function store(Request $request)
    {
        if (isset($request->createCategory)) {
            $listid = $request->category_id;
            if ($listid) {
                foreach ($listid as $id) {
                    $category = Category::find($id);
                    $menu = new Menu();
                    $menu->name = $category->name;
                    $menu->link = 'danh-muc/' . $category->slug;
                    $menu->type = 'category';
                    $menu->table_id = $category->id;
                    $menu->sort_order = 1;
                    $menu->position = $request->position;
                    $menu->parent_id = 0;
                    $menu->status = 2; // Default to hidden/draft
                    $menu->created_at = now();
                    $menu->created_by = Auth::id() ?? 1;
                    $menu->save();
                }
                return redirect()->route('admin.menu.index')->with('success', 'Thêm menu từ danh mục thành công');
            }
        }

        if (isset($request->createBrand)) {
            $listid = $request->brand_id;
            if ($listid) {
                foreach ($listid as $id) {
                    $brand = Brand::find($id);
                    $menu = new Menu();
                    $menu->name = $brand->name;
                    $menu->link = 'thuong-hieu/' . $brand->slug;
                    $menu->type = 'brand';
                    $menu->table_id = $brand->id;
                    $menu->sort_order = 1;
                    $menu->position = $request->position;
                    $menu->parent_id = 0;
                    $menu->status = 2;
                    $menu->created_at = now();
                    $menu->created_by = Auth::id() ?? 1;
                    $menu->save();
                }
                return redirect()->route('admin.menu.index')->with('success', 'Thêm menu từ thương hiệu thành công');
            }
        }

        if (isset($request->createTopic)) {
            $listid = $request->topic_id;
            if ($listid) {
                foreach ($listid as $id) {
                    $topic = Topic::find($id);
                    $menu = new Menu();
                    $menu->name = $topic->name;
                    $menu->link = 'chu-de/' . $topic->slug;
                    $menu->type = 'topic';
                    $menu->table_id = $topic->id;
                    $menu->sort_order = 1;
                    $menu->position = $request->position;
                    $menu->parent_id = 0;
                    $menu->status = 2;
                    $menu->created_at = now();
                    $menu->created_by = Auth::id() ?? 1;
                    $menu->save();
                }
                return redirect()->route('admin.menu.index')->with('success', 'Thêm menu từ chủ đề thành công');
            }
        }

        if (isset($request->createPage)) {
            $listid = $request->page_id;
            if ($listid) {
                foreach ($listid as $id) {
                    $page = Post::find($id);
                    $menu = new Menu();
                    $menu->name = $page->title;
                    $menu->link = 'trang-don/' . $page->slug;
                    $menu->type = 'page';
                    $menu->table_id = $page->id;
                    $menu->sort_order = 1;
                    $menu->position = $request->position;
                    $menu->parent_id = 0;
                    $menu->status = 2;
                    $menu->created_at = now();
                    $menu->created_by = Auth::id() ?? 1;
                    $menu->save();
                }
                return redirect()->route('admin.menu.index')->with('success', 'Thêm menu từ trang đơn thành công');
            }
        }

        if (isset($request->createCustom)) {
            $request->validate([
                'name' => 'required',
                'link' => 'required',
            ]);
            $menu = new Menu();
            $menu->name = $request->name;
            $menu->link = $request->link;
            $menu->type = 'custom';
            $menu->sort_order = 1;
            $menu->position = $request->position;
            $menu->parent_id = 0;
            $menu->status = 2;
            $menu->created_at = now();
            $menu->created_by = Auth::id() ?? 1;
            $menu->save();
            return redirect()->route('admin.menu.index')->with('success', 'Thêm menu tùy chỉnh thành công');
        }

        return redirect()->back()->with('error', 'Vui lòng chọn dữ liệu để thêm menu');
    }

    public function show(string $id)
    {
        $menu = Menu::where('id', $id)->first();
        if ($menu == null) {
            return redirect()->back()->with('error', 'Không tồn tại mẫu tin');
        }
        return view('backend.menu.show', compact('menu'));
    }

    public function edit(string $id)
    {
        $menu = Menu::where('id', $id)->first();
        $menus = Menu::orderBy('sort_order', 'ASC')
            ->select("id", "name", "sort_order", "status")
            ->get();
        
        return view('backend.menu.edit', compact('menu', 'menus'));
    }

    public function update(Request $request, string $id)
    {
        $menu = Menu::where('id', $id)->first();
        $menu->name = $request->name;
        $menu->link = $request->link;
        $menu->type = $request->type;
        $menu->table_id = $request->table_id;
        $menu->position = $request->position;
        $menu->parent_id = $request->parent_id ?? 0;
        $menu->sort_order = $request->sort_order;
        $menu->updated_by = Auth::id() ?? 1;
        $menu->updated_at = date('Y-m-d H:i:s');
        $menu->status = $request->status;
        if ($menu->save()) {
            return redirect()->route('admin.menu.index')->with('success', 'Menu update successfully');
        }
        return redirect()->back()->with('error', 'Failed to update menu');
    }

    public function destroy(string $id)
    {
        $menu = Menu::withTrashed()->where('id', $id)->first();
        if ($menu != null) {
            $menu->forceDelete();
            return redirect()->route('admin.menu.trash')->with('success', 'Xóa vĩnh viễn thành công');
        }
        return redirect()->route('admin.menu.trash')->with('error', 'Mẫu tin không tồn tại');
    }

    public function trash() {
        $menus = Menu::onlyTrashed()
            ->orderBy('created_at', 'DESC')
            ->paginate(8);
        return view('backend.menu.trash', compact('menus'));
    }

    public function status(string $id)
    {
        $menu = Menu::find($id);
        if($menu == null) {
            return redirect()->route('admin.menu.index')
                ->with('message', ['type' => 'danger', 'msg' => 'Mẫu tin không tồn tại!']);
        }

        // Chuyển đổi trạng thái
        $menu->status = ($menu->status == 1) ? 2 : 1;
        $menu->updated_by = Auth::id() ?? 1;
        $menu->updated_at = date('Y-m-d H:i:s');
        $menu->save();

        return redirect()->route('admin.menu.index')
            ->with('message', ['type' => 'success', 'msg' => 'Thay đổi trạng thái thành công!']);
    }

    public function delete(string $id) {
        $menus = Menu::find($id);
        if($menus == null) {
            return redirect()->route('admin.menu.index')->with('message', ['type' => 'danger', 'msg' => 'Mẫu tin không tồn tại!']);
        }
        $menus->delete();
        return redirect()->route('admin.menu.index')->with('message', ['type' => 'success', 'msg' => 'Xóa vào thùng rác thành công!']);
    }

    public function restore(string $id)
    {
        $menus = Menu::withTrashed()->where('id', $id);
        if ($menus->first() != null) {
            $menus->restore();
            return redirect()->route('admin.menu.trash')->with('success', 'Khôi phục thành công');
        }
        return redirect()->route('admin.menu.trash')->with('error', 'Mẫu tin không tồn tại');
    }
}
