<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class UploadController extends Controller
{
    /**
     * Handle CKEditor 4 image uploads
     */
    public function ckeditorUpload(Request $request)
    {
        // CKEditor gửi file với field name = 'upload'
        if (!$request->hasFile('upload')) {
            return response('No file uploaded', 400);
        }

        $file = $request->file('upload');

        if (!$file->isValid()) {
            return response('Invalid upload', 422);
        }

        // Chỉ cho phép các định dạng ảnh
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file->getMimeType(), $allowed, true)) {
            return response('Unsupported file type', 415);
        }

        // Đảm bảo thư mục tồn tại
        $uploadPath = public_path('images/ckeditor');
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        // Tạo tên file duy nhất
        $extension = $file->getClientOriginalExtension();
        $filename = date('YmdHis') . '_' . uniqid() . '.' . $extension;

        // Lưu file vào public/images/ckeditor
        $file->move($uploadPath, $filename);

        // URL public để trình duyệt load ảnh
        $url = asset('images/ckeditor/' . $filename);

        // CKEditor yêu cầu trả về JS callback
        $funcNum = $request->input('CKEditorFuncNum');
        $message = ''; // có thể thêm thông báo lỗi/nội dung ở đây

        $response = "<script>window.parent.CKEDITOR.tools.callFunction($funcNum, '$url', '$message');</script>";

        return response($response)->header('Content-Type', 'text/html; charset=utf-8');
    }
}
