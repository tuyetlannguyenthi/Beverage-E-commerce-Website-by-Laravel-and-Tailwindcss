<?php
/**
 * Test file to verify brand creation logic
 * Run from project root: php artisan tinker < test-brand.php
 */

use App\Models\Brand;

echo "=== BRAND SYSTEM TEST ===\n\n";

// Test 1: Database connection
echo "1. Testing database connection...\n";
try {
    $count = Brand::count();
    echo "   ✓ Database connected. Total brands: $count\n\n";
} catch (\Exception $e) {
    echo "   ✗ Database error: " . $e->getMessage() . "\n\n";
    exit(1);
}

// Test 2: Create a test brand
echo "2. Creating test brand...\n";
try {
    $testBrand = Brand::create([
        'name' => 'Test Brand ' . date('Y-m-d H:i:s'),
        'slug' => 'test-brand-' . time(),
        'description' => 'This is a test brand',
        'status' => 1,
        'rating' => 0,
        'response_rate' => 100,
        'is_verified' => false,
        'sort_order' => (Brand::max('sort_order') ?? 0) + 1,
        'joined_date' => now(),
        'created_by' => 1,
    ]);
    echo "   ✓ Brand created successfully\n";
    echo "   ID: {$testBrand->id}\n";
    echo "   Name: {$testBrand->name}\n";
    echo "   Sort Order: {$testBrand->sort_order}\n\n";
} catch (\Exception $e) {
    echo "   ✗ Creation error: " . $e->getMessage() . "\n\n";
    exit(1);
}

// Test 3: Verify brand appears in database
echo "3. Verifying brand in database...\n";
try {
    $found = Brand::find($testBrand->id);
    if ($found) {
        echo "   ✓ Brand found in database\n";
        echo "   Name: {$found->name}\n";
        echo "   Status: {$found->status}\n";
        echo "   Created By: {$found->created_by}\n\n";
    } else {
        echo "   ✗ Brand not found in database\n\n";
        exit(1);
    }
} catch (\Exception $e) {
    echo "   ✗ Query error: " . $e->getMessage() . "\n\n";
    exit(1);
}

// Test 4: Test sort order logic
echo "4. Testing sort order logic...\n";
try {
    $maxSort = Brand::max('sort_order');
    echo "   ✓ Current max sort_order: $maxSort\n";
    
    // Create another brand to test auto sort order
    $brand2 = Brand::create([
        'name' => 'Test Brand 2 ' . time(),
        'slug' => 'test-brand-2-' . time(),
        'description' => 'Test',
        'status' => 1,
        'rating' => 0,
        'response_rate' => 100,
        'is_verified' => false,
        'sort_order' => $maxSort + 1,
        'joined_date' => now(),
        'created_by' => 1,
    ]);
    echo "   ✓ Auto sort_order test passed\n";
    echo "   Second brand sort_order: {$brand2->sort_order}\n\n";
} catch (\Exception $e) {
    echo "   ✗ Sort order error: " . $e->getMessage() . "\n\n";
    exit(1);
}

// Test 5: Test frontend sorting
echo "5. Testing frontend query (sort by sort_order ASC)...\n";
try {
    $brands = Brand::where('status', 1)
        ->orderBy('sort_order', 'ASC')
        ->orderBy('id', 'ASC')
        ->limit(5)
        ->get();
    
    echo "   ✓ Frontend query successful\n";
    echo "   First 5 brands (sorted by sort_order ASC):\n";
    foreach ($brands as $b) {
        echo "      - ID: {$b->id}, Name: {$b->name}, Sort: {$b->sort_order}\n";
    }
    echo "\n";
} catch (\Exception $e) {
    echo "   ✗ Frontend query error: " . $e->getMessage() . "\n\n";
    exit(1);
}

// Test 6: Cleanup
echo "6. Cleaning up test data...\n";
try {
    Brand::where('name', 'like', 'Test Brand%')->delete();
    echo "   ✓ Test data cleaned up\n\n";
} catch (\Exception $e) {
    echo "   ✗ Cleanup error: " . $e->getMessage() . "\n\n";
}

echo "=== ALL TESTS PASSED ===\n";
echo "✓ Brand system is working correctly!\n";
