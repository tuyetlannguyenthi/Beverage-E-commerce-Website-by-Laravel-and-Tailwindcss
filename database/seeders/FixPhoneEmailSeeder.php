<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * FixPhoneEmailSeeder – CẬP NHẬT (không xóa) dữ liệu phone/email không hợp lệ
 * trong bảng users, order, contact.
 * Đảm bảo:
 *  - Phone VN: 10 chữ số, bắt đầu 0[35789]xxxxxxxx
 *  - Email: đúng định dạng nghiệp vụ [account]@[domain].[tld]
 *  - Không trùng lặp trong cùng bảng
 */
class FixPhoneEmailSeeder extends Seeder
{
    // Pool số điện thoại hợp lệ Việt Nam (các đầu số chuẩn)
    private array $validPhones = [
        '0901234501', '0901234502', '0901234503', '0901234504', '0901234505',
        '0912345601', '0912345602', '0912345603', '0912345604', '0912345605',
        '0387654301', '0387654302', '0387654303', '0387654304', '0387654305',
        '0398765401', '0398765402', '0398765403', '0398765404', '0398765405',
        '0765432101', '0765432102', '0765432103', '0765432104', '0765432105',
        '0856789001', '0856789002', '0856789003', '0856789004', '0856789005',
        '0706543201', '0706543202', '0706543203', '0706543204', '0706543205',
        '0506789101', '0506789102', '0506789103', '0506789104', '0506789105',
        '0346789201', '0346789202', '0346789203', '0346789204', '0346789205',
        '0356789301', '0356789302', '0356789303', '0356789304', '0356789305',
    ];

    private int $phoneIdx = 0;

    public function run(): void
    {
        // Thu thập phone đã dùng để tránh trùng
        $usedPhones = [];

        // ─── Fix bảng users ───────────────────────────────────────────────
        $users = DB::table('users')->whereNull('deleted_at')->get();
        foreach ($users as $u) {
            $needUpdate = [];

            // Fix phone
            if (!$this->isValidVietnamesePhone($u->phone)) {
                $newPhone = $this->getNextUniquePhone($usedPhones);
                $usedPhones[] = $newPhone;
                $needUpdate['phone'] = $newPhone;
            } else {
                $usedPhones[] = $u->phone;
            }

            // Fix email
            if (!$this->isValidEmail($u->email)) {
                $needUpdate['email'] = 'user_' . $u->id . '@beverage.com.vn';
            }

            if (!empty($needUpdate)) {
                DB::table('users')->where('id', $u->id)->update($needUpdate);
            }
        }

        // ─── Fix bảng order ───────────────────────────────────────────────
        $orders = DB::table('order')->whereNull('deleted_at')->get();
        foreach ($orders as $o) {
            $needUpdate = [];

            // Fix phone
            if (!$this->isValidVietnamesePhone($o->phone)) {
                $newPhone = $this->getNextUniquePhone($usedPhones);
                $usedPhones[] = $newPhone;
                $needUpdate['phone'] = $newPhone;
            }

            // Fix email
            if (!$this->isValidEmail($o->email)) {
                $needUpdate['email'] = 'order_' . $o->id . '@beverage.com.vn';
            }

            if (!empty($needUpdate)) {
                DB::table('order')->where('id', $o->id)->update($needUpdate);
            }
        }

        // ─── Fix bảng contact ─────────────────────────────────────────────
        if (\Illuminate\Support\Facades\Schema::hasTable('contact')) {
            $contacts = DB::table('contact')->get();
            foreach ($contacts as $c) {
                $needUpdate = [];

                if (!empty($c->phone) && !$this->isValidVietnamesePhone($c->phone)) {
                    $newPhone = $this->getNextUniquePhone($usedPhones);
                    $usedPhones[] = $newPhone;
                    $needUpdate['phone'] = $newPhone;
                }

                if (!empty($c->email) && !$this->isValidEmail($c->email)) {
                    $needUpdate['email'] = 'contact_' . $c->id . '@beverage.com.vn';
                }

                if (!empty($needUpdate)) {
                    DB::table('contact')->where('id', $c->id)->update($needUpdate);
                }
            }
        }

        $this->command->info('✅ Fix phone/email hoàn thành.');
    }

    /** Kiểm tra SĐT hợp lệ Việt Nam: 10 chữ số, đầu số 0[35789] */
    private function isValidVietnamesePhone(?string $phone): bool
    {
        if (empty($phone)) return false;
        return (bool) preg_match('/^0[35789]\d{8}$/', $phone);
    }

    /** Kiểm tra email hợp lệ cơ bản */
    private function isValidEmail(?string $email): bool
    {
        if (empty($email)) return false;
        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL)
            && strpos($email, ' ') === false
            && substr_count($email, '@') === 1;
    }

    /** Lấy phone tiếp theo từ pool, tránh trùng */
    private function getNextUniquePhone(array &$used): string
    {
        $pool = $this->validPhones;
        $tried = 0;
        do {
            $phone = $pool[$this->phoneIdx % count($pool)];
            $this->phoneIdx++;
            $tried++;
            if ($tried > count($pool) * 2) {
                // Tạo số ngẫu nhiên nếu hết pool
                $prefixes = ['035', '036', '037', '038', '039', '070', '079', '077', '076', '078',
                             '056', '058', '089', '090', '093', '085', '084', '083', '082', '081'];
                $prefix = $prefixes[array_rand($prefixes)];
                $phone = $prefix . str_pad(rand(1000000, 9999999), 7, '0', STR_PAD_LEFT);
                if (!in_array($phone, $used)) break;
            }
        } while (in_array($phone, $used));
        return $phone;
    }
}
