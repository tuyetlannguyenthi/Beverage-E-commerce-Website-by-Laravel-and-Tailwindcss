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
        if (!$request->hasFile('upload')) {
            return response()->json(['uploaded' => 0, 'error' => ['message' => 'No file uploaded']], 400);
        }

        $file = $request->file('upload');

        if (!$file->isValid()) {
            return response()->json(['uploaded' => 0, 'error' => ['message' => 'Invalid upload']], 422);
        }

        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file->getMimeType(), $allowed, true)) {
            return response()->json(['uploaded' => 0, 'error' => ['message' => 'Unsupported file type']], 415);
        }

        $uploadPath = public_path('images/ckeditor');
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $extension = $file->getClientOriginalExtension();
        $filename = date('YmdHis') . '_' . uniqid() . '.' . $extension;
        $file->move($uploadPath, $filename);

        $url = asset('images/ckeditor/' . $filename);

        // Check if request is from CKEditor dialog (uses CKEditorFuncNum) or Direct Paste (expects JSON)
        if ($request->has('CKEditorFuncNum')) {
            $funcNum = $request->input('CKEditorFuncNum');
            $message = 'Tải ảnh lên thành công!';
            $response = "<script>window.parent.CKEDITOR.tools.callFunction($funcNum, '$url', '$message');</script>";
            return response($response)->header('Content-Type', 'text/html; charset=utf-8');
        }

        // Return JSON for CKEditor 4 uploadimage plugin or CKEditor 5
        return response()->json([
            'uploaded' => 1,
            'fileName' => $filename,
            'url' => $url
        ]);
    }
}
