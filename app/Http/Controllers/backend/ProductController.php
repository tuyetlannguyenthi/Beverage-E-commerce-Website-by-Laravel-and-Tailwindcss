<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $query = Product::orderBy('products.created_at', 'DESC')
            ->select(
                'products.id', 'products.name', 'products.category_id', 'products.brand_id',
                'products.slug', 'products.thumbnail', 'products.status',
                'products.price_buy', 'products.price_sale', 'products.qty', 'products.qty_defective'
            )
            ->with(['category', 'brand']);

        // Filters from request
        $search     = request('search');
        $categoryId = request('category');
        $brandId    = request('brand');
        $status     = request('status');

        if (!empty($categoryId)) {
            $query->where('products.category_id', $categoryId);
        }

        if (!empty($brandId)) {
            $query->where('products.brand_id', $brandId);
        }

        if (!empty($status) && in_array((int)$status, [1, 2], true)) {
            $query->where('products.status', (int)$status);
        }

        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('products.name', 'LIKE', "%{$search}%")
                  ->orWhere('products.slug', 'LIKE', "%{$search}%")
                  ->orWhere('products.content', 'LIKE', "%{$search}%");
            });
        }

        $products = $query->paginate(10);

        // Preload voucher counts per category for products on current page
        $categoryIds = $products->pluck('category_id')->filter()->unique()->values()->toArray();
        $voucherCountByCategory = [];
        if (!empty($categoryIds)) {
            $rows = \App\Models\Voucher::where('status', 'active')
                ->where(function($q) use ($categoryIds) {
                    $q->whereIn('target_category_id', $categoryIds)
                      ->orWhereNull('target_category_id');
                })
                ->where(function($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->where('remaining_quantity', '>', 0)
                ->get(['target_category_id']);

            // Count global (null category) vouchers
            $globalCount = $rows->whereNull('target_category_id')->count();
            foreach ($categoryIds as $cid) {
                $voucherCountByCategory[$cid] = $rows->where('target_category_id', $cid)->count() + $globalCount;
            }
        }

        // Dropdown data
        $categories = Category::orderBy('name', 'ASC')->select('id','name')->get();
        $brands     = Brand::orderBy('name', 'ASC')->select('id','name')->get();

        return view('backend.product.index', compact('products','categories','brands','voucherCountByCategory'));
    }

    public function create()
    {
        $categories = Category::orderBy('created_at', 'DESC')
            ->select('id', 'name')
            ->get();
        
        $brands = Brand::orderBy('created_at', 'DESC')
            ->select('id', 'name')
            ->get();
        
        return view('backend.product.create', compact('categories', 'brands'));
    }
    //Chi tiết sản phẩm
    public function store(StoreProductRequest $request)
    {
        $products= new Product();
        
        // Xử lý upload hình ảnh
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $extension = $file->extension();
            $filename = date('YmdHis') . "." . $extension;
            $file->move(public_path('images/product'), $filename);
            $products->thumbnail = $filename;
        }
        
        // Gán các giá trị từ request
        $products->name = $request->name;
        $products->slug = $request->slug ?: str($request->name)->slug();
        $products->description = $request->description;
        $products->content = $request->content;

        // Parse price values to remove formatting
        $priceBuyRaw = $request->price_buy ? preg_replace('/[^\d]/', '', $request->price_buy) : 0;
        $priceSaleRaw = $request->price_sale ? preg_replace('/[^\d]/', '', $request->price_sale) : null;
        
        $variantsData = [];
        $hasVariants = false;
        if ($request->filled('variants_json')) {
            $variantsData = json_decode($request->variants_json, true);
            if (is_array($variantsData) && count($variantsData) > 0) {
                $hasVariants = true;
            }
        }

        if ($hasVariants) {
            $qtys = array_column($variantsData, 'qty');
            $products->qty = array_sum($qtys);

            $priceBuys = array_filter(array_column($variantsData, 'price_buy'), function($val) { return $val !== null; });
            $products->price_buy = !empty($priceBuys) ? min($priceBuys) : 0;

            $priceSales = array_filter(array_column($variantsData, 'price_sale'), function($val) { return $val !== null && $val > 0; });
            $products->price_sale = !empty($priceSales) ? min($priceSales) : null;
        } else {
            $products->price_buy = (float) $priceBuyRaw;
            if ($request->filled('has_sale_price') && $request->has_sale_price && $priceSaleRaw !== null) {
                $products->price_sale = (float) $priceSaleRaw;
            } else {
                $products->price_sale = null;
            }
            $products->qty = $request->qty;
        }

        $products->category_id = $request->category_id;
        $products->brand_id = $request->brand_id;
        $products->created_by = Auth::id() ?? 1;
        $products->status = $request->status;

        // Lưu vào database
        if ($products->save()) {
            // Handle variants if provided
            if ($hasVariants) {
                foreach ($variantsData as $vData) {
                    ProductVariant::create([
                        'product_id' => $products->id,
                        'name' => trim(($vData['type'] ?? '') . ' ' . ($vData['volume'] ?? '')),
                        'type' => $vData['type'],
                        'volume' => $vData['volume'],
                        'price_buy' => $vData['price_buy'],
                        'price_sale' => $vData['price_sale'],
                        'qty' => $vData['qty'] ?? 0,
                        'status' => 1,
                        'thumbnail' => $vData['thumbnail'] ?? null,
                    ]);
                }
            }

            // Lưu ảnh bổ sung vào bảng product_images
            if ($request->hasFile('additional_images')) {
                foreach ($request->file('additional_images') as $index => $imageFile) {
                    if (!$imageFile->isValid()) continue;
                    $extension = $imageFile->extension();
                    $filename = date('YmdHis') . '_' . $index . "." . $extension;
                    $imageFile->move(public_path('images/product'), $filename);
                    ProductImage::create([
                        'product_id' => $products->id,
                        'image' => $filename,
                        'sort_order' => $index,
                        'status' => 1,
                    ]);
                }
            }
            return redirect()->route('admin.product.index')->with('message', ['type' => 'success', 'msg' => 'Thêm sản phẩm thành công!']);
        }
        return redirect()->back()->with('message', ['type' => 'danger', 'msg' => 'Thêm sản phẩm thất bại!']);
    }

    /**
     * Clean text for CSV export (remove HTML tags and normalize encoding)
     */
    private function cleanTextForCsv($text): string
    {
        if (empty($text)) return '';
        
        // Remove HTML tags
        $text = strip_tags($text);
        
        // Normalize line breaks
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        
        // Remove multiple spaces
        $text = preg_replace('/\s+/', ' ', $text);
        
        return trim($text);
    }

    /**
     * Export sample CSV template
     */
    public function exportSampleCsv(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="product_template_'.date('Ymd_His').'.csv"',
        ];

        $callback = function() {
            $out = fopen('php://output', 'w');
            
            // Add BOM for UTF-8 support in Excel
            fwrite($out, "\xEF\xBB\xBF");
            
            // Header row with Vietnamese labels
            fputcsv($out, [
                'Tên sản phẩm',
                'Slug', 
                'Danh mục',
                'Thương hiệu',
                'Giá bán',
                'Giá sale',
                'Số lượng',
                'Trạng thái',
                'Mô tả ngắn',
                'Nội dung',
                'Hình ảnh'
            ]);

            // Sample data rows
            $sampleData = [
                ['Nước hoa Jomalone', 'nuoc-hoa-jomalone', 'Nước hoa', 'JomaLone', '350000', '270000', '55', 'Hoạt động', 'Nước hoa cao cấp', 'Mô tả chi tiết sản phẩm', 'https://example.com/image1.jpg'],
                ['Nước hoa Polo Ralph', 'nuoc-hoa-polo-ralph', 'Nước hoa', 'Polo Ralph', '280000', '200000', '38', '1', 'Nước hoa nam', 'Mô tả chi tiết sản phẩm', ''],
                ['Nước hoa Juliette', 'nuoc-hoa-juliette', 'Nước hoa', 'Juliette', '450000', '400000', '25', 'Hoạt động', 'Nước hoa nữ', 'Mô tả chi tiết sản phẩm', 'https://example.com/image3.jpg'],
            ];

            foreach ($sampleData as $row) {
                fputcsv($out, $row);
            }
            
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export products to CSV (Excel compatible)
     */
    public function exportCsv(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="products_export_'.date('Ymd_His').'.csv"',
        ];

        $callback = function() {
            $out = fopen('php://output', 'w');
            
            // Add BOM for UTF-8 support in Excel
            fwrite($out, "\xEF\xBB\xBF");
            
            // Header row with Vietnamese labels
            fputcsv($out, [
                'Tên sản phẩm',
                'Slug', 
                'Danh mục',
                'Thương hiệu',
                'Giá bán',
                'Giá sale',
                'Số lượng',
                'Trạng thái',
                'Mô tả ngắn',
                'Nội dung',
                'Hình ảnh'
            ]);

            $rows = Product::with(['category:id,name','brand:id,name'])
                ->orderBy('id','asc')
                ->get();
                
            foreach ($rows as $p) {
                fputcsv($out, [
                    $this->cleanTextForCsv($p->name),
                    $this->cleanTextForCsv($p->slug),
                    $this->cleanTextForCsv(optional($p->category)->name),
                    $this->cleanTextForCsv(optional($p->brand)->name),
                    $p->price_buy ?? 0,
                    $p->price_sale ?? 0,
                    $p->qty ?? 0,
                    $p->status == 1 ? 'Hoạt động' : 'Ẩn',
                    $this->cleanTextForCsv($p->description),
                    $this->cleanTextForCsv($p->content),
                    $p->thumbnail ? asset('images/product/'.$p->thumbnail) : ''
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show import CSV form
     */
    public function importForm()
    {
        return view('backend.product.import');
    }

    /**
     * Handle importing products from CSV
     */
    public function importCsv(Request $request)
    {
        // Increase limits for large imports
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300); // 5 minutes
        
        // Start transaction for better performance
        \DB::beginTransaction();
        
        try {
            $request->validate([
            'file' => ['required','file','mimes:csv,txt','max:10240'], // 10MB max
        ], [
            'file.required' => 'Vui lòng chọn file CSV để import.',
            'file.file' => 'File không hợp lệ.',
            'file.mimes' => 'Chỉ hỗ trợ file CSV.',
            'file.max' => 'File quá lớn. Kích thước tối đa: 10MB.',
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();
        
        // Ensure images directory exists
        $imagesDir = public_path('images/product');
        if (!is_dir($imagesDir)) {
            mkdir($imagesDir, 0755, true);
        }
        
        // Detect file encoding and convert to UTF-8 if needed
        $content = file_get_contents($path);
        $encoding = mb_detect_encoding($content, ['UTF-8', 'ISO-8859-1', 'Windows-1252'], true);
        
        if ($encoding && $encoding !== 'UTF-8') {
            $content = mb_convert_encoding($content, 'UTF-8', $encoding);
            file_put_contents($path, $content);
        }
        
        $handle = fopen($path, 'r');
        if ($handle === false) {
            return redirect()->back()->with('message', ['type' => 'danger', 'msg' => 'Không thể đọc tệp tải lên']);
        }

        // Read header and handle both English and Vietnamese column names
        $header = fgetcsv($handle);
        $headerMap = [
            'name' => 'name',
            'Tên sản phẩm' => 'name',
            'slug' => 'slug',
            'Slug' => 'slug',
            'category' => 'category',
            'Danh mục' => 'category',
            'brand' => 'brand',
            'Thương hiệu' => 'brand',
            'price_buy' => 'price_buy',
            'Giá bán' => 'price_buy',
            'price_sale' => 'price_sale',
            'Giá sale' => 'price_sale',
            'qty' => 'qty',
            'Số lượng' => 'qty',
            'status' => 'status',
            'Trạng thái' => 'status',
            'description' => 'description',
            'Mô tả ngắn' => 'description',
            'content' => 'content',
            'Nội dung' => 'content',
            'thumbnail' => 'thumbnail',
            'Hình ảnh' => 'thumbnail'
        ];
        
        // Map header to standard field names
        $mappedHeader = [];
        foreach ($header as $col) {
            $mappedHeader[] = $headerMap[$col] ?? $col;
        }
        
        // Validate required fields
        $requiredFields = ['name'];
        $missingFields = [];
        foreach ($requiredFields as $field) {
            if (!in_array($field, $mappedHeader)) {
                $missingFields[] = $field;
            }
        }
        
        if (!empty($missingFields)) {
            return redirect()->back()->with('message', [
                'type' => 'danger', 
                'msg' => 'File CSV thiếu các cột bắt buộc: ' . implode(', ', $missingFields)
            ]);
        }
        
        $total = 0; $created = 0; $skipped = 0; $errors = [];
        $batchSize = 100; // Process in batches for better performance
        $batch = [];

        while (($row = fgetcsv($handle)) !== false) {
            $total++;
            
            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }
            
            // Ensure row has same number of columns as header
            if (count($row) !== count($mappedHeader)) {
                $skipped++;
                $errors[] = "Dòng $total: Số cột không khớp với header";
                continue;
            }
            
            $data = array_combine($mappedHeader, $row);
            if (!$data) { 
                $skipped++; 
                $errors[] = "Dòng $total: Không thể map dữ liệu";
                continue; 
            }

            $name = trim($data['name'] ?? '');
            if ($name === '') { 
                $skipped++; 
                $errors[] = "Dòng $total: Thiếu tên sản phẩm";
                continue; 
            }

            try {
                // Resolve category by name
                $categoryName = trim($data['category'] ?? '');
                $categoryId = null;
                if ($categoryName !== '') {
                    $cat = Category::firstOrCreate(
                        ['name' => $categoryName], 
                        ['status' => 1, 'created_by' => Auth::id() ?? 1]
                    );
                    $categoryId = $cat->id;
                }

                // Resolve brand by name
                $brandName = trim($data['brand'] ?? '');
                $brandId = null;
                if ($brandName !== '') {
                    $brand = Brand::firstOrCreate(
                        ['name' => $brandName], 
                        ['status' => 1, 'created_by' => Auth::id() ?? 1]
                    );
                    $brandId = $brand->id;
                }

                // Check if product already exists
                $existingProduct = Product::where('name', $name)->first();
                if ($existingProduct) {
                    $skipped++;
                    $errors[] = "Dòng $total: Sản phẩm '$name' đã tồn tại";
                    continue;
                }

                $product = new Product();
                $product->name = $name;
                $product->slug = trim($data['slug'] ?? '') ?: str($name)->slug();
                $product->description = $data['description'] ?? null;
                $product->content = $data['content'] ?? null;
                $product->price_buy = (float)($data['price_buy'] ?? 0);
                $product->price_sale = (float)($data['price_sale'] ?? 0);
                $product->qty = (int)($data['qty'] ?? 0);
                
                // Handle status field (support both numeric and Vietnamese text)
                $statusValue = $data['status'] ?? 1;
                if (is_numeric($statusValue)) {
                    $product->status = in_array((int)$statusValue, [1,2]) ? (int)$statusValue : 1;
                } else {
                    // Handle Vietnamese text status
                    $statusText = strtolower(trim($statusValue));
                    if (in_array($statusText, ['hoạt động', 'active', '1'])) {
                        $product->status = 1;
                    } elseif (in_array($statusText, ['ẩn', 'inactive', '2'])) {
                        $product->status = 2;
                    } else {
                        $product->status = 1; // Default to active
                    }
                }
                $product->category_id = $categoryId;
                $product->brand_id = $brandId;
                $product->created_by = Auth::id() ?? 1;

                // Download thumbnail if provided (URL)
                $thumbUrl = trim($data['thumbnail'] ?? '');
                if ($thumbUrl !== '' && filter_var($thumbUrl, FILTER_VALIDATE_URL)) {
                    try {
                        $imgData = @file_get_contents($thumbUrl);
                        if ($imgData !== false) {
                            $ext = pathinfo(parse_url($thumbUrl, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
                            $filename = date('YmdHis').'_'.uniqid().'.'.$ext;
                            $savePath = public_path('images/product/'.$filename);
                            
                            // Ensure directory exists
                            if (!is_dir(dirname($savePath))) {
                                mkdir(dirname($savePath), 0755, true);
                            }
                            
                            file_put_contents($savePath, $imgData);
                            $product->thumbnail = $filename;
                        }
                    } catch (\Throwable $e) {
                        // ignore download failures
                    }
                }

                // Add to batch instead of saving immediately
                $batch[] = $product;
                $created++;
                
                // Commit batch when it reaches the size limit
                if (count($batch) >= $batchSize) {
                    try {
                        foreach ($batch as $product) {
                            $product->save();
                        }
                        $batch = []; // Reset batch
                    } catch (\Exception $e) {
                        $errors[] = "Lỗi batch save: " . $e->getMessage();
                        $created -= count($batch);
                        $skipped += count($batch);
                        $batch = [];
                    }
                }
                
            } catch (\Exception $e) {
                $skipped++;
                $errors[] = "Dòng $total: Lỗi - " . $e->getMessage();
            }
        }

        // Save remaining batch
        if (!empty($batch)) {
            try {
                foreach ($batch as $product) {
                    $product->save();
                }
            } catch (\Exception $e) {
                $errors[] = "Lỗi batch save cuối: " . $e->getMessage();
                $created -= count($batch);
                $skipped += count($batch);
            }
        }

        fclose($handle);

        // Prepare detailed message
        $message = "Import hoàn tất! ";
        if ($created > 0) {
            $message .= "✅ $created sản phẩm được thêm thành công. ";
        }
        if ($skipped > 0) {
            $message .= "⚠️ $skipped sản phẩm bị bỏ qua. ";
        }
        if ($total == 0) {
            $message = "❌ Không có dữ liệu nào được xử lý. Vui lòng kiểm tra file CSV.";
        }

        // Add error details if any
        if (!empty($errors)) {
            $errorDetails = implode("\n", array_slice($errors, 0, 10)); // Show first 10 errors
            if (count($errors) > 10) {
                $errorDetails .= "\n... và " . (count($errors) - 10) . " lỗi khác";
            }
            $message .= "\n\nChi tiết lỗi:\n" . $errorDetails;
        }

        // Commit transaction
        \DB::commit();
        
        return redirect()->route('admin.product.index')
            ->with('message', ['type' => $created > 0 ? 'success' : 'warning', 'msg' => $message]);
            
    } catch (\Exception $e) {
        // Rollback transaction on error
        \DB::rollback();
        
        return redirect()->back()->with('message', [
            'type' => 'danger', 
            'msg' => 'Lỗi import: ' . $e->getMessage()
        ]);
    }
    }
    public function show(string $id)
    {
        $product = Product::with(['category', 'brand', 'images', 'variants'])
            ->findOrFail($id);

        return view('backend.product.show', compact('product'));
    }

    public function edit(string $id)
    {
        $product = Product::where('id', $id)->first();
        $categories = Category::orderBy('name', 'ASC')
            ->select("id", "name")
            ->get();
        $brands = Brand::orderBy('name', 'ASC')
            ->select("id", "name")
            ->get();
        $images = \App\Models\ProductImage::where('product_id', $id)->orderBy('sort_order')->get();
        $variants = \App\Models\ProductVariant::where('product_id', $id)->orderBy('price_sale')->orderBy('price_buy')->get();

        return view('backend.product.edit', compact('product', 'categories', 'brands', 'images', 'variants'));
    }
    //Xử lý cập nhật sản phâm

    public function update(UpdateProductRequest $request, string $id)
    {
        $product = Product::where('id', $id)->first();
        $product->name = $request->name;
        $product->slug = $request->slug ?: str($request->name)->slug();
        $product->content = $request->content;
        //upload file
        if ($request->hasFile('thumbnail')) {
            //Xóa hình
            if ($product->thumbnail && File::exists(public_path("images/product/" . $product->thumbnail))) {
                File::delete(public_path("images/product/" . $product->thumbnail));
            }
            $file = $request->file('thumbnail');
            $extension = $file->extension();
            $filename = date('YmdHis') . "." . $extension;
            $file->move(public_path('images/product'), $filename);
            $product->thumbnail = $filename;
        }
        //end upload file
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        
        // Parse price values to remove formatting
        $priceBuyRaw = $request->price_buy ? preg_replace('/[^\d]/', '', $request->price_buy) : 0;
        $priceSaleRaw = $request->price_sale ? preg_replace('/[^\d]/', '', $request->price_sale) : null;

        $variantsData = [];
        $hasVariants = false;
        if ($request->filled('variants_json')) {
            $variantsData = json_decode($request->variants_json, true);
            if (is_array($variantsData) && count($variantsData) > 0) {
                $hasVariants = true;
            }
        }

        if ($hasVariants) {
            $qtys = array_column($variantsData, 'qty');
            $product->qty = array_sum($qtys);

            $priceBuys = array_filter(array_column($variantsData, 'price_buy'), function($val) { return $val !== null; });
            $product->price_buy = !empty($priceBuys) ? min($priceBuys) : 0;

            $priceSales = array_filter(array_column($variantsData, 'price_sale'), function($val) { return $val !== null && $val > 0; });
            $product->price_sale = !empty($priceSales) ? min($priceSales) : null;
        } else {
            $product->price_buy = (float) $priceBuyRaw;
            if ($request->filled('has_sale_price') && $request->has_sale_price && $priceSaleRaw !== null) {
                $product->price_sale = (float) $priceSaleRaw;
            } else {
                $product->price_sale = null;
            }
            $product->qty = $request->qty;
        }
        
        $product->updated_by = Auth::id() ?? 1;
        $product->updated_at = date('Y-m-d H:i:s');
        $product->status = $request->status;
        if ($product->save()) {
            // Sync variants
            if ($request->has('variants_json')) {
                $variantsData = json_decode($request->variants_json, true);
                if (is_array($variantsData)) {
                    $existingVariantIds = [];
                    foreach ($variantsData as $vData) {
                        $variantFields = [
                            'name' => trim(($vData['type'] ?? '') . ' ' . ($vData['volume'] ?? '')),
                            'type' => $vData['type'],
                            'volume' => $vData['volume'],
                            'price_buy' => $vData['price_buy'],
                            'price_sale' => $vData['price_sale'],
                            'qty' => $vData['qty'] ?? 0,
                            'status' => 1,
                            'thumbnail' => $vData['thumbnail'] ?? null,
                        ];

                        if (isset($vData['id'])) {
                            $variant = ProductVariant::find($vData['id']);
                            if ($variant) {
                                $variant->update($variantFields);
                                $existingVariantIds[] = $variant->id;
                            }
                        } else {
                            $variantFields['product_id'] = $product->id;
                            $newVariant = ProductVariant::create($variantFields);
                            $existingVariantIds[] = $newVariant->id;
                        }
                    }
                    // Delete variants that were removed from the UI
                    ProductVariant::where('product_id', $product->id)
                        ->whereNotIn('id', $existingVariantIds)
                        ->delete();
                }
            }

            // Sync from DB variants to double-check
            $product->syncFromVariants();

            // Thêm ảnh bổ sung nếu có
            if ($request->hasFile('additional_images')) {
                foreach ($request->file('additional_images') as $index => $imageFile) {
                    if (!$imageFile->isValid()) continue;
                    $extension = $imageFile->extension();
                    $filename = date('YmdHis') . '_' . $index . "." . $extension;
                    $imageFile->move(public_path('images/product'), $filename);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $filename,
                        'sort_order' => $index,
                        'status' => 1,
                    ]);
                }
            }

            return redirect()->route('admin.product.index')->with('message', ['type' => 'success', 'msg' => 'Cập nhật sản phẩm thành công!']);
        }
        return redirect()->back()->with('message', ['type' => 'danger', 'msg' => 'Cập nhật sản phẩm thất bại!']);
    }

    //xử lý cập nhật

    //Xóa sản phẩm khỏi CSDL

    public function destroy(string $id)
    {
        $product = Product::withTrashed()->find($id);
        if (!$product) {
            return redirect()->back()->with('message', ['type' => 'danger', 'msg' => 'Mẫu tin không tồn tại!']);
        }
        
        // Delete main image
        if ($product->thumbnail && File::exists(public_path("images/product/" . $product->thumbnail))) {
            File::delete(public_path("images/product/" . $product->thumbnail));
        }
        
        // Delete additional images
        $images = ProductImage::where('product_id', $product->id)->get();
        foreach ($images as $img) {
            if (File::exists(public_path("images/product/" . $img->image))) {
                File::delete(public_path("images/product/" . $img->image));
            }
            $img->delete();
        }
        
        // Delete variants
        ProductVariant::where('product_id', $product->id)->delete();
        
        $product->forceDelete();
        return redirect()->route('admin.product.trash')->with('message', ['type' => 'success', 'msg' => 'Xóa vĩnh viễn thành công']);
    }

    //Danh sách sản phẩm rác

    public function trash()
    {
        $products = Product::onlyTrashed()
            ->orderBy('created_at', 'DESC')
            ->paginate(8);
        return view('backend.product.trash', compact('products'));
    }
    public function status(string $id)
    {
        $product = Product::find($id);
        if($product == null) {
            return redirect()->route('admin.product.index')
                ->with('message', ['type' => 'danger', 'msg' => 'Mẫu tin không tồn tại!']);
        }

        // Chuyển đổi trạng thái
        $product->status = ($product->status == 1) ? 2 : 1;
        $product->updated_by = Auth::id() ?? 1;
        $product->updated_at = date('Y-m-d H:i:s');
        $product->save();

        return redirect()->route('admin.product.index')
            ->with('message', ['type' => 'success', 'msg' => 'Thay đổi trạng thái thành công!']);
    }

    public function delete(string $id) {
        $products = Product::find($id);
        if($products == null) {
            return redirect()->route('admin.product.index')->with('message', ['type' => 'danger', 'msg' => 'Mẫu tin không tồn tại!']);
        }
        $products->delete();
        return redirect()->route('admin.product.index')->with('message', ['type' => 'success', 'msg' => 'Xóa vào thùng rác thành công!']);
    }

    public function deleteImage(string $imageId)
    {
        $image = ProductImage::find($imageId);
        if (!$image) {
            return redirect()->back()->with('error', 'Hình ảnh không tồn tại');
        }
        // Xóa file vật lý nếu có
        if ($image->image && File::exists(public_path('images/product/' . $image->image))) {
            File::delete(public_path('images/product/' . $image->image));
        }
        $image->delete();
        return redirect()->back()->with('success', 'Đã xóa hình ảnh');
    }

    public function restore(string $id)
    {
        $product = Product::onlyTrashed()->find($id);
        if (!$product) {
            return redirect()->back()->with('message', ['type' => 'danger', 'msg' => 'Mẫu tin không tồn tại!']);
        }
        $product->restore();
        return redirect()->route('admin.product.trash')->with('message', ['type' => 'success', 'msg' => 'Khôi phục thành công']);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
   

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
   

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
   
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    
    // Variant management methods
    public function addVariant(Request $request, $productId)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'volume' => 'required|string|max:255',
            'price_buy' => 'required|numeric|min:1000',
            'price_sale' => 'nullable|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'thumbnail' => 'nullable|string|max:1000',
        ]);

        $variant = new \App\Models\ProductVariant();
        $variant->product_id = $productId;
        $variant->type = $request->type;
        $variant->volume = $request->volume;
        $variant->name = $request->type . ' ' . $request->volume; // Display name
        $variant->price_buy = $request->price_buy;
        $variant->price_sale = $request->price_sale;
        $variant->qty = $request->qty;
        $variant->status = $request->status ?? 1;
        $variant->thumbnail = $request->thumbnail;
        $variant->save();

        $product = Product::find($productId);
        if ($product) {
            $product->syncFromVariants();
        }

        return response()->json(['success' => true, 'message' => 'Thêm variant thành công', 'variant' => $variant]);
    }

    public function updateVariant(Request $request, $variantId)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'volume' => 'required|string|max:255',
            'price_buy' => 'required|numeric|min:1000',
            'price_sale' => 'nullable|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'thumbnail' => 'nullable|string|max:1000',
        ]);

        $variant = \App\Models\ProductVariant::findOrFail($variantId);
        $variant->type = $request->type;
        $variant->volume = $request->volume;
        $variant->name = $request->type . ' ' . $request->volume; // Display name
        $variant->price_buy = $request->price_buy;
        $variant->price_sale = $request->price_sale;
        $variant->qty = $request->qty;
        $variant->status = $request->status ?? 1;
        $variant->thumbnail = $request->thumbnail;
        $variant->save();

        $product = Product::find($variant->product_id);
        if ($product) {
            $product->syncFromVariants();
        }

        return response()->json(['success' => true, 'message' => 'Cập nhật variant thành công', 'variant' => $variant]);
    }

    public function deleteVariant($variantId)
    {
        $variant = \App\Models\ProductVariant::findOrFail($variantId);
        $productId = $variant->product_id;
        $variant->delete();

        $product = Product::find($productId);
        if ($product) {
            $product->syncFromVariants();
        }

        return response()->json(['success' => true, 'message' => 'Xóa variant thành công']);
    }

    public function toggleVariantStatus($variantId)
    {
        $variant = \App\Models\ProductVariant::findOrFail($variantId);
        $variant->status = $variant->status == 1 ? 0 : 1;
        $variant->save();

        $product = Product::find($variant->product_id);
        if ($product) {
            $product->syncFromVariants();
        }

        return response()->json(['success' => true, 'message' => 'Cập nhật trạng thái thành công']);
    }

    public function uploadVariantThumbnail(Request $request)
    {
        $request->validate([
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $extension = $file->extension();
            $filename = 'variant_' . date('YmdHis') . '_' . uniqid() . '.' . $extension;
            $file->move(public_path('images/product'), $filename);
            return response()->json([
                'success' => true,
                'filename' => $filename,
                'url' => asset('images/product/' . $filename)
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Không tìm thấy file hình ảnh'], 400);
    }
}
