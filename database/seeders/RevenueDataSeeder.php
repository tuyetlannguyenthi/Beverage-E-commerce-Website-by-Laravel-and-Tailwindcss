<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * RevenueDataSeeder – Bổ sung đơn hàng mẫu phong phú cho báo cáo doanh thu.
 * Tạo dữ liệu 6 tháng gần nhất với các trạng thái khác nhau.
 * CHỈ INSERT nếu chưa đủ dữ liệu (đảm bảo không duplicate quá nhiều).
 */
class RevenueDataSeeder extends Seeder
{
    public function run(): void
    {
        // Lấy users và products hiện có
        $userIds    = DB::table('users')->whereNull('deleted_at')->pluck('id')->toArray();
        $products   = DB::table('products')->whereNull('deleted_at')->where('status', 1)->get()->toArray();

        if (empty($userIds) || empty($products)) {
            $this->command->warn('⚠ Không có users hoặc products. Bỏ qua RevenueDataSeeder.');
            return;
        }

        // Chỉ tạo thêm nếu tổng đơn hàng < 80
        $currentOrderCount = DB::table('order')->whereNull('deleted_at')->count();
        if ($currentOrderCount >= 80) {
            $this->command->info("✅ Đã có {$currentOrderCount} đơn hàng. Bỏ qua.");
            return;
        }

        $needed = 80 - $currentOrderCount;
        $this->command->info("📦 Tạo thêm {$needed} đơn hàng mẫu cho báo cáo doanh thu...");

        // Dữ liệu khách hàng mẫu (phone/email hợp lệ VN)
        $customerData = [
            ['name' => 'Nguyễn Văn An',    'email' => 'nguyen.van.an@gmail.com',    'phone' => '0901111201'],
            ['name' => 'Trần Thị Bích',    'email' => 'tran.thi.bich@yahoo.com',    'phone' => '0912222302'],
            ['name' => 'Lê Hoàng Cường',   'email' => 'le.hoang.cuong@hotmail.com', 'phone' => '0387333403'],
            ['name' => 'Phạm Thị Dung',    'email' => 'pham.thi.dung@gmail.com',    'phone' => '0398444504'],
            ['name' => 'Hoàng Văn Em',     'email' => 'hoang.van.em@outlook.com',   'phone' => '0765555605'],
            ['name' => 'Vũ Thị Fương',     'email' => 'vu.thi.fuong@gmail.com',     'phone' => '0856666706'],
            ['name' => 'Đặng Văn Giang',   'email' => 'dang.van.giang@gmail.com',   'phone' => '0706777807'],
            ['name' => 'Bùi Thị Hoa',      'email' => 'bui.thi.hoa@yahoo.com',      'phone' => '0506888908'],
            ['name' => 'Đỗ Văn Inh',       'email' => 'do.van.inh@gmail.com',       'phone' => '0346999009'],
            ['name' => 'Ngô Thị Khánh',    'email' => 'ngo.thi.khanh@gmail.com',    'phone' => '0356000110'],
            ['name' => 'Lý Văn Long',      'email' => 'ly.van.long@outlook.com',    'phone' => '0901234567'],
            ['name' => 'Mai Thị Mỹ',       'email' => 'mai.thi.my@gmail.com',       'phone' => '0912345678'],
            ['name' => 'Hà Văn Nam',       'email' => 'ha.van.nam@gmail.com',       'phone' => '0387654321'],
            ['name' => 'Cao Thị Oanh',     'email' => 'cao.thi.oanh@hotmail.com',   'phone' => '0398765432'],
            ['name' => 'Đinh Văn Phong',   'email' => 'dinh.van.phong@gmail.com',   'phone' => '0765432198'],
        ];

        $addresses = [
            '12 Lý Thường Kiệt, Q.Hoàn Kiếm, Hà Nội',
            '56 Nguyễn Trãi, Q.1, TP.HCM',
            '78 Trần Phú, Q.Hải Châu, Đà Nẵng',
            '34 Lê Lợi, TP.Huế',
            '90 Võ Văn Tần, Q.3, TP.HCM',
            '23 Bạch Đằng, Q.Hải Châu, Đà Nẵng',
            '5 Hoàng Diệu, Q.Phú Nhuận, TP.HCM',
            '18 Trần Hưng Đạo, Q.Hoàn Kiếm, Hà Nội',
            '67 Đinh Tiên Hoàng, Q.1, TP.HCM',
            '45 Ngô Quyền, TP.Hải Phòng',
        ];

        // Phương thức thanh toán
        $paymentMethods = ['cod', 'vnpay', 'bank_transfer', 'cod', 'cod', 'vnpay'];

        // Trạng thái đơn hàng: 3=hoàn thành (đã giao), 1=đã xác nhận, 2=đang giao, 4=đã hủy
        $statuses = [3, 3, 3, 3, 1, 2, 3, 3, 4, 3];

        $today = Carbon::now();
        $insertedOrders = 0;

        for ($i = 0; $i < $needed; $i++) {
            $customer = $customerData[$i % count($customerData)];
            $address  = $addresses[$i % count($addresses)];
            $userId   = $userIds[array_rand($userIds)];
            $status   = $statuses[$i % count($statuses)];

            // Rải đơn hàng ngẫu nhiên trong 6 tháng gần nhất
            $daysAgo = rand(0, 180);
            $hoursAgo = rand(0, 23);
            $orderDate = $today->copy()->subDays($daysAgo)->subHours($hoursAgo);

            // Shipping fee ngẫu nhiên
            $shippingFee = [0, 15000, 25000, 30000][rand(0, 3)];

            $paymentMethod = $paymentMethods[array_rand($paymentMethods)];

            $orderId = DB::table('order')->insertGetId([
                'user_id'        => $userId,
                'name'           => $customer['name'],
                'email'          => $customer['email'],
                'phone'          => $customer['phone'],
                'address'        => $address,
                'status'         => $status,
                'shipping_fee'   => $shippingFee,
                'payment'        => $paymentMethod,
                'note'           => ($i % 5 === 0) ? 'Giao hàng giờ hành chính' : null,
                'created_at'     => $orderDate->toDateTimeString(),
                'updated_at'     => $orderDate->toDateTimeString(),
                'created_by'     => $userId,
                'deleted_at'     => null,
            ]);

            // Tạo orderdetail cho đơn hàng này
            $numItems = rand(1, 4);

            for ($j = 0; $j < $numItems; $j++) {
                $product  = $products[array_rand($products)];
                $qty      = rand(1, 5);
                $price    = (float)($product->price_sale > 0 ? $product->price_sale : $product->price_buy);
                if ($price <= 0) $price = rand(20000, 150000);
                $costPrice = (float)($product->price_cost ?? round($price * 0.6));

                $lineTotal = $price * $qty;

                DB::table('orderdetail')->insert([
                    'order_id'               => $orderId,
                    'product_id'             => $product->id,
                    'qty'                    => $qty,
                    'price'                  => $price,
                    'discount'               => 0,
                    'amount'                 => $lineTotal,
                    'cost_at_purchase'       => $costPrice,
                    'price_at_purchase'      => (float)$product->price_buy,
                    'sale_price_at_purchase' => ($product->price_sale > 0) ? (float)$product->price_sale : null,
                    'final_price'            => $price,
                ]);
            }

            $insertedOrders++;
        }

        $this->command->info("✅ Đã tạo {$insertedOrders} đơn hàng mẫu thành công.");
    }
}
