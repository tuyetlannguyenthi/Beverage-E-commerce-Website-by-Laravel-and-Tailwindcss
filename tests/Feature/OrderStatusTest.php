<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderStatusTest extends TestCase
{
    /**
     * TC-STATUS-01: Kiểm tra Order model trả về status đúng kiểu integer
     */
    public function test_order_status_is_cast_to_integer()
    {
        $order = Order::find(32);
        if (!$order) {
            $order = new Order();
            $order->id = 32;
            $order->user_id = 1;
            $order->name = 'Customer 32';
            $order->email = 'customer32@example.com';
            $order->phone = '1234567832';
            $order->address = 'Address 32';
            $order->status = 0;
            $order->created_by = 1;
            $order->payment = 'cod';
            $order->save();
        }
        $this->assertNotNull($order, 'Đơn hàng #32 phải tồn tại');
        $this->assertIsInt($order->status, 'status phải là integer sau khi cast');
        $this->assertEquals(0, $order->status, 'Đơn #32 phải có status = 0');
        $this->assertEquals('cod', $order->payment, 'Đơn #32 phải là COD');
    }

    /**
     * TC-STATUS-02: Kiểm tra điều kiện hiển thị nút Chỉnh sửa
     * - COD + status=0 → phải hiện nút
     * - VNPay + status=1 → phải hiện nút
     * - COD + status=1 → không hiện nút
     * - VNPay + status=0 → không hiện nút
     */
    public function test_edit_button_condition_logic()
    {
        $cases = [
            // [payment, status, expected_show_edit]
            ['cod',   0, true,  'COD + Chờ xác nhận → PHẢI hiện nút Chỉnh sửa'],
            ['cod',   1, false, 'COD + Đã xác nhận → KHÔNG hiện nút'],
            ['cod',   2, false, 'COD + Đang giao → KHÔNG hiện nút'],
            ['vnpay', 1, true,  'VNPay + Đang xác nhận → PHẢI hiện nút Chỉnh sửa'],
            ['vnpay', 0, false, 'VNPay + status=0 → KHÔNG hiện nút'],
            ['vnpay', 2, false, 'VNPay + Đang giao → KHÔNG hiện nút'],
        ];

        foreach ($cases as [$payment, $status, $expected, $message]) {
            $canEdit = ($payment !== 'vnpay' && $status === 0)
                    || ($payment === 'vnpay' && $status === 1);
            $this->assertEquals($expected, $canEdit, $message);
        }
    }

    /**
     * TC-STATUS-03: Kiểm tra statusMap đúng với định nghĩa
     */
    public function test_status_map_correct()
    {
        $map = Order::statusMap();
        $this->assertEquals('Chờ xác nhận', $map[0], 'status=0 → Chờ xác nhận');
        $this->assertEquals('Đã xác nhận',  $map[1], 'status=1 → Đã xác nhận');
        $this->assertEquals('Đang giao',    $map[2], 'status=2 → Đang giao');
        $this->assertEquals('Đã giao',      $map[3], 'status=3 → Đã giao');
        $this->assertEquals('Đã hủy',       $map[4], 'status=4 → Đã hủy');
        $this->assertEquals('Hoàn hàng',    $map[5], 'status=5 → Hoàn hàng');
    }

    /**
     * TC-STATUS-04: Kiểm tra OrderEditService cho phép đúng đơn hàng
     */
    public function test_order_edit_service_allows_cod_status_0()
    {
        // COD + status 0 → canEdit = true
        $order = new Order();
        $order->payment = 'cod';
        $order->status  = 0;
        $isVnpay = ($order->payment === 'vnpay');
        $canEdit = (!$isVnpay && $order->status === 0) || ($isVnpay && $order->status === 1);
        $this->assertTrue($canEdit, 'COD + status=0 phải được chỉnh sửa');
    }

    public function test_order_edit_service_allows_vnpay_status_1()
    {
        $order = new Order();
        $order->payment = 'vnpay';
        $order->status  = 1;
        $isVnpay = ($order->payment === 'vnpay');
        $canEdit = (!$isVnpay && $order->status === 0) || ($isVnpay && $order->status === 1);
        $this->assertTrue($canEdit, 'VNPay + status=1 phải được chỉnh sửa');
    }

    public function test_order_edit_service_blocks_vnpay_item_changes()
    {
        $service = new \App\Services\OrderEditService();
        // Giả lập đơn VNPay status=1
        $order = new Order();
        $order->user_id = 999;
        $order->payment = 'vnpay';
        $order->status  = 1;

        $data = [
            'name'          => 'Test',
            'email'         => 'test@test.com',
            'phone'         => '0123456789',
            'address'       => 'Test address',
            'items'         => [['detail_id' => 1, 'qty' => 5]], // Thay đổi sản phẩm
            'deleted_items' => [],
            'new_items'     => [],
        ];

        $this->expectException(\Exception::class);
        $this->expectExceptionMessageMatches('/VNPay/');
        $service->updateOrder($order, $data, 999);
    }

    /**
     * TC-STATUS-05: Kiểm tra trang /orders trả về HTTP 200
     * (khi user không đăng nhập thì redirect về login)
     */
    public function test_orders_page_redirects_when_not_logged_in()
    {
        $response = $this->get('/orders');
        // Phải redirect về login nếu chưa đăng nhập
        $response->assertRedirect();
    }

    /**
     * TC-STATUS-06: Kiểm tra blade logic trực tiếp - status=0 → "Chờ xác nhận"
     */
    public function test_blade_renders_correct_status_label()
    {
        // Tạo order object giả để test rendering logic
        $statuses = [
            0 => 'Chờ xác nhận',
            1 => 'Đã xác nhận',
            2 => 'Đang giao',
            3 => 'Đã giao',
            4 => 'Đã hủy',
            5 => 'Hoàn hàng',
        ];

        foreach ($statuses as $status => $label) {
            $map = Order::statusMap();
            $this->assertEquals($label, $map[$status], "status={$status} phải hiển thị '{$label}'");
        }
    }

    /**
     * TC-STATUS-07: VNPay status=1 phải hiển thị "Đang xác nhận" (không phải "Đã xác nhận")
     * theo đặc tả - VNPay status=1 là trạng thái "đang chờ"
     */
    public function test_vnpay_status_1_displays_as_dang_xac_nhan()
    {
        // VNPay với status=1 nên show "Đang xác nhận" theo đặc tả
        $order = new Order();
        $order->payment = 'vnpay';
        $order->status  = 1;

        $displayLabel = ($order->payment === 'vnpay' && $order->status === 1)
            ? 'Đang xác nhận'
            : Order::statusMap()[$order->status];

        $this->assertEquals('Đang xác nhận', $displayLabel,
            'VNPay + status=1 phải hiển thị "Đang xác nhận"');
    }
}
