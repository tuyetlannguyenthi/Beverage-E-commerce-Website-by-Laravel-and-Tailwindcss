<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Phân bổ:
     *   Coca-Cola Official (brand_id=1): sản phẩm 1-5
     *   Red Bull Vietnam   (brand_id=2): sản phẩm 6-10
     *   Vfresh Store       (brand_id=3): sản phẩm 11-15
     */
    public function run(): void
    {
        $products = [
            // ───────────────────────────────────────────────────────────
            // COCA-COLA (brand_id = 1, category_id = 1 - Nước có ga)
            // ───────────────────────────────────────────────────────────
            [
                'name'        => 'Coca-Cola Classic',
                'brand_id'    => 1,
                'category_id' => 1,
                'description' => 'Nước ngọt có ga hương Cola truyền thống, vị ngọt sảng khoái đặc trưng của Coca-Cola đã có mặt hơn 135 năm. Thức uống giải khát phổ biến nhất thế giới, phù hợp cho mọi dịp.',
                'content'     => "🟥 COCA-COLA CLASSIC – VỊ COLA KINH ĐIỂN KHÔNG ĐỔI\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nCoca-Cola Classic là thức uống có ga mang tính biểu tượng toàn cầu, ra đời từ năm 1886 và vẫn giữ nguyên công thức huyền thoại. Hương vị ngọt ngào, sảng khoái, đậm nét cola với bọt ga tự nhiên làm thỏa mãn cơn khát mọi lúc mọi nơi.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước ngọt có ga hương Cola\n• Dung tích: 330ml (lon) / 500ml (chai PET) / 1.5L (chai lớn)\n• Bao bì: Lon nhôm / Chai PET / Chai thủy tinh\n• Thương hiệu: Coca-Cola\n• Xuất xứ: Sản xuất tại Việt Nam theo giấy phép The Coca-Cola Company\n\n"
                    . "🧪 THÀNH PHẦN\nNước, đường, CO₂, caramel (E150d), axit phosphoric (E338), hương liệu tự nhiên, caffeine.\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 42 kcal\n• Carbohydrate: 10.6g\n• Đường: 10.6g\n• Natri: 6mg\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• Công thức bí truyền không thay đổi hơn 135 năm\n• Hương Cola đậm đà, gas mạnh, vị ngọt cân bằng\n• Bảo quản lạnh cho vị ngon nhất\n• Chai/lon thiết kế biểu tượng, dễ nhận biết\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Giải khát tức thì trong ngày hè nóng bức\n• Thức uống lý tưởng kết hợp với bữa ăn nhanh\n• Tăng cảm giác sảng khoái, vui vẻ\n• Phù hợp cho các dịp tụ tập, tiệc tùng\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nUống trực tiếp từ lon/chai. Ngon nhất khi dùng lạnh 4-8°C, có thể thêm đá viên hoặc chanh tươi. Lắc nhẹ trước khi mở nắp chai.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nBảo quản nơi khô ráo, thoáng mát, tránh ánh nắng trực tiếp. Sau khi mở nắp: uống ngay hoặc đậy kín, bảo quản lạnh và dùng trong 24 giờ.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Người lớn và trẻ em trên 10 tuổi\n⚠️ Hạn chế: Người tiểu đường, cao huyết áp, phụ nữ mang thai, người nhạy cảm với caffeine\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nCông ty TNHH Nước giải khát Coca-Cola Việt Nam\nĐịa chỉ: Đường số 7, KCN Biên Hòa 2, Đồng Nai, Việt Nam\nHotline: 1800 599 959\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\ncoca cola, nước ngọt có ga, cola, nước giải khát, giải khát nhanh, thức uống tiệc tùng, lon nước ngọt, coca cola classic",
            ],
            [
                'name'        => 'Coca-Cola Diet',
                'brand_id'    => 1,
                'category_id' => 1,
                'description' => 'Coca-Cola Diet – hương Cola quen thuộc, không đường, không calo. Lựa chọn lý tưởng cho người ăn kiêng, tiểu đường hoặc muốn kiểm soát lượng đường nạp vào cơ thể.',
                'content'     => "🟥 COCA-COLA DIET – KHÔNG ĐƯỜNG, GIỮ NGUYÊN VỊ COLA\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nCoca-Cola Diet mang đến trải nghiệm vị Cola đặc trưng quen thuộc nhưng không chứa đường và cực kỳ ít calo. Được tạo ra để đáp ứng nhu cầu của những người yêu thích Coca-Cola nhưng muốn duy trì chế độ ăn uống lành mạnh.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước ngọt có ga không đường hương Cola\n• Dung tích: 330ml (lon) / 500ml (chai PET)\n• Bao bì: Lon nhôm bạc đặc trưng / Chai PET\n• Thương hiệu: Coca-Cola\n• Xuất xứ: Sản xuất tại Việt Nam\n\n"
                    . "🧪 THÀNH PHẦN\nNước, CO₂, caramel (E150d), axit phosphoric (E338), aspartame (E951), acesulfame K (E950), hương liệu tự nhiên, caffeine, axit citric.\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 0-1 kcal\n• Carbohydrate: 0g\n• Đường: 0g\n• Natri: 9mg\n• Chất tạo ngọt: Aspartame, Acesulfame K\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• 0 calo, 0 đường – lý tưởng cho người ăn kiêng\n• Hương Cola quen thuộc không thay đổi\n• Gas mạnh, giải khát tốt\n• Thiết kế lon bạc sang trọng, dễ phân biệt\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Giải khát không lo tăng cân\n• Thay thế hoàn hảo cho Coca-Cola thông thường\n• Hỗ trợ kiểm soát lượng đường trong ngày\n• Phù hợp cho chế độ ăn low-carb, keto\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nUống trực tiếp, ngon nhất khi lạnh. Không cần thêm đường. Có thể kết hợp với chanh hoặc bạc hà để tăng hương vị.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nBảo quản ở nhiệt độ phòng, tránh nắng. Sau khi mở: đậy nắp và bảo quản lạnh, dùng trong 24 giờ.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Người ăn kiêng, người tiểu đường type 2 (hỏi ý kiến bác sĩ), người kiểm soát cân nặng\n⚠️ Hạn chế: Người phenylketonuria (PKU) vì chứa aspartame; phụ nữ mang thai nên hỏi bác sĩ\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nCông ty TNHH Nước giải khát Coca-Cola Việt Nam\nĐịa chỉ: Đường số 7, KCN Biên Hòa 2, Đồng Nai, Việt Nam\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\ncoca cola diet, nước ngọt không đường, cola 0 calo, diet cola, thức uống ăn kiêng, nước có ga không đường, giải khát không đường",
            ],
            [
                'name'        => 'Coca-Cola Zero Sugar',
                'brand_id'    => 1,
                'category_id' => 1,
                'description' => 'Coca-Cola Zero Sugar – vị Cola thật nhất, 0 đường, 0 calo. Trải nghiệm đỉnh cao của nước ngọt có ga không đường với hương vị gần giống Coca-Cola Classic nhất.',
                'content'     => "🟥 COCA-COLA ZERO SUGAR – VỊ COLA THẬT, KHÔNG ĐỂ LẠI VẾT\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nCoca-Cola Zero Sugar là phiên bản cải tiến vượt trội so với Diet Cola, được nghiên cứu để mang lại hương vị gần với Coca-Cola Classic nhất có thể mà không chứa một gram đường nào. Bọt ga phong phú, màu đỏ đặc trưng, hương Cola sâu và đậm.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước ngọt có ga không đường hương Cola\n• Dung tích: 330ml (lon đỏ đen) / 500ml (chai PET)\n• Bao bì: Lon nhôm thiết kế đỏ đen đặc trưng\n• Thương hiệu: Coca-Cola\n• Xuất xứ: Việt Nam\n\n"
                    . "🧪 THÀNH PHẦN\nNước, CO₂, caramel (E150d), axit phosphoric (E338), aspartame (E951), acesulfame K (E950), natri benzoate (E211), hương liệu tự nhiên, caffeine.\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: <1 kcal\n• Carbohydrate: <0.5g\n• Đường: 0g\n• Natri: 11mg\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• Công thức mới – vị Cola sát với Classic nhất\n• Bọt ga dày và phong phú hơn Diet\n• Thiết kế lon hiện đại đỏ đen bắt mắt\n• Được ưa chuộng nhất trong dòng Cola 0 đường\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Giải khát hoàn hảo không lo calo\n• Duy trì vóc dáng khi thưởng thức Cola\n• Thay thế nước ngọt thông thường trong bữa ăn\n• Phù hợp cho phong cách sống năng động\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nLắc nhẹ trước khi mở. Uống lạnh 4-8°C, thêm đá cho vị ngon nhất. Kết hợp tuyệt vời với burger, pizza và các món ăn nhanh.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nBảo quản ở nơi mát, tránh ánh sáng. Sau khi mở lon/chai: bảo quản lạnh và dùng trong 24 giờ.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Người muốn giảm đường, người ăn kiêng, người tiểu đường (hỏi bác sĩ), thanh thiếu niên và người lớn\n⚠️ Hạn chế: Người phenylketonuria; trẻ em dưới 10 tuổi nên hạn chế\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nCông ty TNHH Nước giải khát Coca-Cola Việt Nam, Đồng Nai\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\ncoca cola zero, nước ngọt 0 đường, zero sugar cola, thức uống keto, cola không calo, giải khát ăn kiêng",
            ],
            [
                'name'        => 'Sprite Lemonade',
                'brand_id'    => 1,
                'category_id' => 1,
                'description' => 'Sprite Lemonade – nước ngọt có ga hương chanh sảng khoái, vị chua nhẹ tự nhiên kết hợp ngọt ngào dịu nhẹ. Thức uống mùa hè hoàn hảo, refreshing và trong lành.',
                'content'     => "🟩 SPRITE LEMONADE – CHANH SÁO SẢNG KHOÁI TỐT NHẤT\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nSprite Lemonade là phiên bản đặc biệt của dòng Sprite nổi tiếng, được bổ sung thêm hương chanh tự nhiên đặc trưng. Vị chua nhẹ, ngọt dịu và gas mạnh tạo nên cảm giác sảng khoái, tươi mát tức thì. Màu sắc trong suốt, không chất tạo màu nhân tạo.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước ngọt có ga hương chanh\n• Dung tích: 330ml (lon xanh) / 500ml (chai PET xanh trong)\n• Bao bì: Lon nhôm / Chai PET thiết kế Sprite xanh lá\n• Thương hiệu: Sprite (thuộc The Coca-Cola Company)\n• Xuất xứ: Việt Nam\n\n"
                    . "🧪 THÀNH PHẦN\nNước, đường, CO₂, axit citric (E330), natri citrate (E331), hương chanh tự nhiên, chất bảo quản natri benzoate (E211).\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 40 kcal\n• Carbohydrate: 10.1g\n• Đường: 10g\n• Natri: 15mg\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• Không chứa caffeine – phù hợp uống buổi tối\n• Màu sắc trong suốt, không phẩm màu\n• Hương chanh tự nhiên, không hóa chất\n• Gas mạnh, bọt nhiều và lâu\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Giải nhiệt nhanh ngày hè\n• Thức uống mix cocktail tuyệt vời (Sprite Mojito)\n• Không caffeine – phù hợp mọi giờ\n• Kết hợp tốt với cả đồ ăn ngọt và mặn\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nUống lạnh trực tiếp hoặc pha với 50ml nước cốt chanh tươi và vài lá bạc hà để có Sprite Mojito tại nhà. Cũng có thể dùng làm nước sốt ướp thịt.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nBảo quản nhiệt độ phòng hoặc tủ lạnh. Tránh đông đá vì chai PET có thể nứt. Sau khi mở: uống trong ngày.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Mọi lứa tuổi, đặc biệt trẻ em và người không muốn uống caffeine\n⚠️ Hạn chế: Người có vấn đề về dạ dày nhạy cảm với acid\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nCông ty TNHH Nước giải khát Coca-Cola Việt Nam, Đồng Nai\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\nsprite, nước chanh có ga, lemon soda, sprite chanh, nước ngọt hương chanh, giải khát mùa hè, soda không caffeine",
            ],
            [
                'name'        => 'Fanta Orange',
                'brand_id'    => 1,
                'category_id' => 2,
                'description' => 'Fanta Orange – nước ngọt có ga hương cam vui tươi, màu cam rực rỡ, vị ngọt trái cây quyến rũ. Thức uống trẻ trung, sôi động được giới trẻ yêu thích.',
                'content'     => "🟠 FANTA ORANGE – VUI TƯƠI, SÔI ĐỘNG NHƯ CAM TƯƠI\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nFanta Orange nổi tiếng với màu cam rực rỡ, hương cam trái cây đặc trưng và vị ngọt dịu nhẹ dễ chịu. Ra đời từ thập niên 1940, Fanta đã trở thành biểu tượng của sự vui vẻ và sôi động, được yêu thích tại hơn 180 quốc gia.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước ngọt có ga hương cam\n• Dung tích: 330ml (lon) / 500ml (chai PET)\n• Bao bì: Lon/Chai màu cam nổi bật\n• Thương hiệu: Fanta (thuộc The Coca-Cola Company)\n• Xuất xứ: Việt Nam\n\n"
                    . "🧪 THÀNH PHẦN\nNước, đường, CO₂, axit citric (E330), natri citrate (E331), hương cam tự nhiên và tổng hợp, màu vàng mặt trời (E110), chất bảo quản (E211).\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 43 kcal\n• Carbohydrate: 10.8g\n• Đường: 10.6g\n• Natri: 8mg\n• Vitamin C: 6mg\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• Hương cam trái cây tươi tự nhiên\n• Màu sắc tươi sáng thu hút, bắt mắt\n• Không caffeine – uống mọi lúc\n• Vị ngọt trái cây cân bằng, không gắt\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Giải khát ngon miệng, vui vẻ\n• Bổ sung vitamin C tự nhiên từ cam\n• Thức uống party, dã ngoại lý tưởng\n• Mix được với nhiều loại cocktail trái cây\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nUống lạnh trực tiếp. Kết hợp tuyệt với đá bào và chanh. Tạo Fanta Float bằng cách thêm 1 muỗng kem vani.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nNơi khô mát, tránh ánh nắng. Sau khi mở: bảo quản lạnh, dùng trong 1 ngày.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Trẻ em từ 6 tuổi, thanh thiếu niên, người yêu thích vị trái cây\n⚠️ Hạn chế: Người dị ứng với phẩm màu E110; người tiểu đường\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nCông ty TNHH Nước giải khát Coca-Cola Việt Nam, Đồng Nai\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\nfanta, nước cam có ga, orange soda, fanta cam, nước ngọt hương cam, thức uống trái cây, soda cam, giải khát trẻ em",
            ],

            // ───────────────────────────────────────────────────────────
            // RED BULL (brand_id = 2, category_id = 1 - Nước tăng lực)
            // ───────────────────────────────────────────────────────────
            [
                'name'        => 'Red Bull Energy',
                'brand_id'    => 2,
                'category_id' => 1,
                'description' => 'Red Bull Energy Drink – nước tăng lực số 1 thế giới với công thức taurine + caffeine + B-vitamins. Giúp tăng năng lượng, tập trung và sức bền hiệu quả.',
                'content'     => "🐂 RED BULL ENERGY DRINK – WINGS TO YOUR IDEAS\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nRed Bull là thương hiệu nước tăng lực số 1 thế giới, bán hơn 12 tỷ lon mỗi năm tại 175 quốc gia. Được ra đời từ Thái Lan năm 1987, Red Bull nổi tiếng với công thức đặc biệt kết hợp taurine, caffeine, B-vitamins và sucrose mang đến năng lượng vượt trội.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước tăng lực có ga\n• Dung tích: 250ml (lon) / 355ml (lon lớn)\n• Bao bì: Lon nhôm đặc trưng xanh bạc\n• Thương hiệu: Red Bull GmbH\n• Xuất xứ: Nhập khẩu từ Áo (Austria)\n\n"
                    . "🧪 THÀNH PHẦN\nNước, sucrose, glucose, natri bicarbonate (E500), magiê carbonate (E504), axit citric (E330), taurine (0.4%), glucuronolactone, caffeine (0.03%), hương liệu, màu caramel (E150c), niacinamide (B3), pantothenic acid (B5), B6, B12.\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 45 kcal\n• Carbohydrate: 11g\n• Đường: 11g\n• Natri: 100mg\n• Caffeine: 30mg\n• Taurine: 400mg\n• Vitamin B3 (Niacin): 100% DRI\n• Vitamin B5, B6, B12: 100% DRI\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• Công thức nước tăng lực được nghiên cứu lâm sàng\n• 3 cơ chế tăng năng lượng: caffeine + taurine + B-vitamins\n• Lon nhỏ gọn 250ml, tiện mang theo\n• Vị đặc trưng không thể nhầm lẫn\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Tăng năng lượng và sự tỉnh táo\n• Cải thiện hiệu suất tập trung\n• Tăng sức bền thể chất khi tập luyện\n• Giảm mệt mỏi, buồn ngủ hiệu quả\n• Hỗ trợ phản ứng thần kinh nhanh hơn\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nUống lạnh 1 lon (250ml)/lần. Không dùng quá 2 lon/ngày. Phù hợp uống trước khi tập thể thao 30 phút hoặc khi cần tập trung làm việc/học tập.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nBảo quản lạnh hoặc nhiệt độ phòng. Tránh đông đá. Sau khi mở: uống ngay.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Người trưởng thành từ 18 tuổi cần tăng năng lượng, vận động viên, dân văn phòng\n⚠️ Hạn chế: Trẻ em dưới 18, phụ nữ mang thai/cho con bú, người tim mạch, cao huyết áp, nhạy cảm caffeine\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nRed Bull GmbH, Fuschl am See, Áo\nNhà phân phối tại VN: Công ty CP Thương mại Dịch vụ Thể thao Red Bull Việt Nam\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\nred bull, nước tăng lực, energy drink, taurine, caffeine, tăng năng lượng, tập gym, làm việc đêm, nước tăng lực nhập khẩu",
            ],
            [
                'name'        => 'Red Bull Tropical Edition',
                'brand_id'    => 2,
                'category_id' => 2,
                'description' => 'Red Bull Tropical Edition – năng lượng đỉnh của Red Bull hòa quyện cùng hương nhiệt đới mát lạnh của dưa hấu, xoài và dứa. Phiên bản giới hạn đặc biệt.',
                'content'     => "🐂🌴 RED BULL TROPICAL EDITION – NĂNG LƯỢNG NHIỆT ĐỚI\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nRed Bull Tropical Edition kết hợp tất cả những gì tốt nhất của Red Bull Original với hương vị nhiệt đới tươi mát đặc trưng: xoài chín, dứa ngọt và dưa hấu mát lạnh. Lon màu xanh nhiệt đới nổi bật, mang lại cảm giác nghỉ hè ngay khi cầm trên tay.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước tăng lực có ga hương nhiệt đới\n• Dung tích: 250ml (lon)\n• Bao bì: Lon nhôm màu xanh nhiệt đới\n• Thương hiệu: Red Bull GmbH (Editions Series)\n• Xuất xứ: Áo (nhập khẩu)\n\n"
                    . "🧪 THÀNH PHẦN\nNước, sucrose, glucose, axit citric (E330), taurine (0.4%), caffeine (0.03%), glucuronolactone, hương nhiệt đới tự nhiên (xoài, dứa, dưa hấu), màu tự nhiên, Vitamin B3, B5, B6, B12.\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 46 kcal\n• Đường: 11g\n• Caffeine: 30mg\n• Taurine: 400mg\n• Nhóm Vitamin B: 100% DRI\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• Hương vị nhiệt đới độc đáo không đâu có\n• Giữ nguyên công thức tăng lực của Red Bull\n• Phiên bản giới hạn – màu sắc độc đáo\n• Kết hợp được với cocktail nhiệt đới\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Tăng năng lượng với hương vị độc đáo\n• Uống trước khi tập thể thao\n• Base cocktail cho Tropical Vodka Bull\n• Thức uống hè tươi mát, khác biệt\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nUống lạnh trực tiếp hoặc pha 50ml vodka + Red Bull Tropical + đá để có cocktail mùa hè.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nBảo quản lạnh hoặc nhiệt độ phòng. Không đông đá.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Người trưởng thành từ 18 tuổi\n⚠️ Hạn chế: Trẻ em, phụ nữ mang thai, người bệnh tim, cao huyết áp\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nRed Bull GmbH, Fuschl am See, Áo\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\nred bull tropical, nước tăng lực nhiệt đới, energy drink xoài, red bull edition, hương vị nhiệt đới, nước tăng lực đặc biệt",
            ],
            [
                'name'        => 'Red Bull Sugar Free',
                'brand_id'    => 2,
                'category_id' => 1,
                'description' => 'Red Bull Sugar Free – tất cả năng lượng của Red Bull Original, hoàn toàn không đường và gần 0 calo. Dành cho người tập luyện và kiểm soát cân nặng.',
                'content'     => "🐂 RED BULL SUGAR FREE – NĂNG LƯỢNG KHÔNG ĐƯỜNG\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nRed Bull Sugar Free mang đến toàn bộ công thức tăng lực đã được chứng minh của Red Bull Original nhưng không có đường. Vẫn giữ nguyên 80mg caffeine và 1000mg taurine trong 250ml, nhưng chỉ với 8 calo.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước tăng lực không đường\n• Dung tích: 250ml\n• Bao bì: Lon nhôm xanh bạc (sugar free)\n• Thương hiệu: Red Bull GmbH\n• Xuất xứ: Áo (nhập khẩu)\n\n"
                    . "🧪 THÀNH PHẦN\nNước, erythritol, natri bicarbonate, magiê carbonate, axit citric, taurine (0.4%), caffeine (0.03%), glucuronolactone, aspartame, acesulfame K, hương liệu tự nhiên, màu caramel, nhóm Vitamin B.\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 3 kcal (chỉ 8 kcal/lon)\n• Carbohydrate: 0.3g\n• Đường: 0g\n• Caffeine: 30mg\n• Taurine: 400mg\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• 0 gram đường, chỉ 8 calo/lon\n• Caffeine và taurine đầy đủ như bản gốc\n• Vị nhẹ hơn, sạch hơn Red Bull Original\n• Thiết kế lon bạc đơn giản, tinh tế\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Tăng năng lượng mà không thêm calories\n• Hỗ trợ giảm cân và kiểm soát cân nặng\n• Tối ưu cho tập gym buổi sáng\n• Phù hợp chế độ keto/low-carb\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nUống 1 lon trước khi tập 30-45 phút. Không dùng quá 2 lon/ngày.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nBảo quản lạnh. Sau khi mở: uống ngay.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Người tập thể thao, người giảm cân, người tiểu đường type 2 (hỏi bác sĩ)\n⚠️ Hạn chế: Trẻ em, phụ nữ mang thai, người phenylketonuria (chứa aspartame)\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nRed Bull GmbH, Áo\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\nred bull sugar free, nước tăng lực không đường, energy drink 0 calo, tăng lực keto, nước tăng lực ăn kiêng, caffeine không đường",
            ],
            [
                'name'        => 'Red Bull Pear Edition',
                'brand_id'    => 2,
                'category_id' => 2,
                'description' => 'Red Bull Pear Edition – hương lê trắng thanh mát, tinh tế kết hợp công thức tăng lực đã được chứng minh. Phiên bản giới hạn sang trọng dành cho người sành điệu.',
                'content'     => "🐂🍐 RED BULL PEAR EDITION – TINH TẾ NHƯ LÊ TRẮNG\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nRed Bull Pear Edition là phiên bản giới hạn từ dòng Red Bull Summer Edition, mang hương lê trắng tinh tế, thanh mát độc đáo. Không quá ngọt, không quá chua – hương vị lê tươi hoàn hảo hòa quyện cùng công thức tăng lực Red Bull.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước tăng lực có ga hương lê trắng\n• Dung tích: 250ml\n• Bao bì: Lon nhôm màu vàng nhạt đặc trưng\n• Thương hiệu: Red Bull GmbH (Summer Editions)\n• Xuất xứ: Áo (nhập khẩu chính hãng)\n\n"
                    . "🧪 THÀNH PHẦN\nNước, sucrose, glucose, axit citric (E330), taurine (0.4%), caffeine (0.03%), hương lê tự nhiên, màu thực phẩm vàng, Vitamin B3, B5, B6, B12.\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 45 kcal\n• Đường: 11g\n• Caffeine: 30mg\n• Taurine: 400mg\n• Nhóm Vitamin B: 100% DRI\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• Hương lê trắng tinh tế, khác biệt\n• Phiên bản giới hạn – sưu tầm\n• Màu lon vàng nhạt sang trọng\n• Phù hợp tặng quà, làm cocktail\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Tăng năng lượng với hương vị tinh tế\n• Cocktail Red Bull Pear Vodka tuyệt vời\n• Uống thay cà phê buổi chiều\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nUống lạnh. Pha cocktail: 250ml Red Bull Pear + 50ml Gin + đá + lát lê tươi.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nBảo quản lạnh, tránh ánh nắng. Dùng ngay sau khi mở.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Người trưởng thành từ 18 tuổi, người yêu thích hương vị tinh tế\n⚠️ Hạn chế: Trẻ em, phụ nữ mang thai, tim mạch\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nRed Bull GmbH, Fuschl am See, Áo\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\nred bull pear, nước tăng lực hương lê, energy drink lê trắng, red bull summer edition, nước tăng lực đặc biệt, lê trắng",
            ],
            [
                'name'        => 'Red Bull Blueberry Edition',
                'brand_id'    => 2,
                'category_id' => 2,
                'description' => 'Red Bull Blueberry Edition – vị việt quất tươi ngọt đan xen với công thức tăng lực đẳng cấp. Màu tím đặc trưng, hương thơm tự nhiên, giàu antioxidants.',
                'content'     => "🐂💜 RED BULL BLUEBERRY EDITION – VIỆT QUẤT NĂNG LƯỢNG\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nRed Bull Blueberry Edition kết hợp hương vị việt quất ngọt ngào, đậm đà với công thức tăng lực mạnh mẽ của Red Bull. Màu tím đặc trưng nổi bật, mùi thơm tự nhiên hấp dẫn – một trong những phiên bản được yêu thích nhất của dòng Red Bull Editions.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước tăng lực có ga hương việt quất\n• Dung tích: 250ml\n• Bao bì: Lon nhôm màu tím đậm đặc trưng\n• Thương hiệu: Red Bull GmbH (Editions)\n• Xuất xứ: Áo (nhập khẩu)\n\n"
                    . "🧪 THÀNH PHẦN\nNước, sucrose, glucose, axit citric, taurine (0.4%), caffeine (0.03%), hương việt quất tự nhiên, màu tím tự nhiên (anthocyanin), Vitamin B3, B5, B6, B12.\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 46 kcal\n• Đường: 11.5g\n• Caffeine: 30mg\n• Taurine: 400mg\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• Hương việt quất tự nhiên, phong phú\n• Màu tím từ anthocyanin tự nhiên\n• Kết hợp antioxidant từ việt quất\n• Thiết kế lon tím độc đáo, sang trọng\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Tăng năng lượng + hưởng antioxidant từ việt quất\n• Uống sau tập gym để phục hồi\n• Cocktail Blueberry Bull Fizz\n• Thức uống sáng tạo, khác biệt\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nUống lạnh trực tiếp. Pha Blueberry Bull: 250ml Red Bull Blueberry + 50ml vodka + vài quả việt quất tươi + đá.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nBảo quản lạnh. Dùng ngay sau khi mở.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Người trưởng thành từ 18 tuổi, người yêu thích việt quất\n⚠️ Hạn chế: Trẻ em, phụ nữ mang thai, người tim mạch\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nRed Bull GmbH, Áo\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\nred bull blueberry, nước tăng lực việt quất, energy drink màu tím, blueberry energy, nước tăng lực nhập khẩu, việt quất",
            ],

            // ───────────────────────────────────────────────────────────
            // VFRESH (brand_id = 3, category_id = 2 - Nước trái cây)
            // ───────────────────────────────────────────────────────────
            [
                'name'        => 'Vfresh Orange Juice',
                'brand_id'    => 3,
                'category_id' => 2,
                'description' => 'Nước cam ép Vfresh – 100% từ cam tươi không pha thêm nước, không chất bảo quản. Giàu vitamin C tự nhiên, vị ngọt thanh mát, màu cam tươi tắn.',
                'content'     => "🍊 VFRESH ORANGE JUICE – CAM TƯƠI NGUYÊN CHẤT\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nVfresh Orange Juice được ép 100% từ cam tươi cao sản, thu hoạch ở độ chín tối ưu. Không thêm nước, không chất bảo quản nhân tạo, không phẩm màu – chỉ có hương cam thuần khiết, giàu vitamin C tự nhiên trong mỗi hộp.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước cam ép tươi\n• Dung tích: 1L (hộp giấy) / 200ml (hộp giấy nhỏ)\n• Bao bì: Hộp giấy Tetra Pak kín khí vô trùng\n• Thương hiệu: Vfresh (thuộc Vinamilk)\n• Xuất xứ: Sản xuất tại Việt Nam\n\n"
                    . "🧪 THÀNH PHẦN\n100% nước cam ép tươi. Không thêm đường, không bảo quản, không phẩm màu, không hương liệu nhân tạo.\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 44 kcal\n• Carbohydrate: 10g\n• Đường: 8g (đường tự nhiên từ cam)\n• Vitamin C: 50mg (83% DRI)\n• Folate: 30mcg\n• Kali: 200mg\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• 100% cam tươi, không pha loãng\n• Giàu vitamin C tự nhiên – miễn dịch tốt hơn\n• Không chất bảo quản, không đường thêm\n• Hộp Tetra Pak bảo vệ dinh dưỡng tối ưu\n• Hàm lượng folate và kali cao\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Bổ sung Vitamin C miễn dịch hàng ngày\n• Hỗ trợ tiêu hóa và hấp thu sắt\n• Làm đẹp da, chống oxy hóa\n• Tốt cho tim mạch nhờ kali\n• Phù hợp bữa sáng, sau tập thể thao\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nLắc đều trước khi uống. Uống trực tiếp hoặc pha thêm đá. Tốt nhất uống vào buổi sáng trước bữa ăn 30 phút. Không dùng trong khi uống thuốc không tương thích.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nBảo quản ở nhiệt độ phòng trước khi mở. Sau khi mở: bảo quản lạnh 2-8°C và dùng trong 3 ngày. Không đông đá.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Mọi lứa tuổi, trẻ em từ 1 tuổi, người cần bổ sung vitamin C\n⚠️ Hạn chế: Người trào ngược dạ dày, người đang dùng thuốc Warfarin hoặc Statin (nước bưởi)\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nCông ty Cổ phần Sữa Việt Nam (Vinamilk)\nĐịa chỉ: 10 Tân Trào, Tân Phú, Quận 7, TP. HCM\nHotline: 1800 1266\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\nnước cam vfresh, cam ép nguyên chất, 100% orange juice, nước trái cây vitamin C, cam không đường, nước cam hộp giấy, vinamilk",
            ],
            [
                'name'        => 'Vfresh Apple Juice',
                'brand_id'    => 3,
                'category_id' => 2,
                'description' => 'Nước táo Vfresh – vị táo xanh ngọt mát, thanh nhẹ từ táo tươi chọn lọc. Giàu vitamin và khoáng chất tự nhiên, không phẩm màu, tốt cho sức khỏe cả gia đình.',
                'content'     => "🍏 VFRESH APPLE JUICE – VỊ TÁO XANH THANH MÁT\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nVfresh Apple Juice được chế biến từ táo tươi nguyên liệu chất lượng cao, mang vị ngọt thanh, mát lạnh tự nhiên đặc trưng của táo xanh. Quy trình ép lạnh bảo vệ tối đa dinh dưỡng và hương vị tươi ngon.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước táo ép từ táo tươi\n• Dung tích: 1L (hộp giấy Tetra Pak) / 200ml (hộp nhỏ)\n• Bao bì: Hộp giấy Tetra Pak vô trùng\n• Thương hiệu: Vfresh (Vinamilk)\n• Xuất xứ: Việt Nam\n\n"
                    . "🧪 THÀNH PHẦN\nNước táo ép cô đặc hoàn nguyên, axit citric (E330). Không phẩm màu, không hương liệu nhân tạo.\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 46 kcal\n• Carbohydrate: 11.5g\n• Đường: 10g (tự nhiên từ táo)\n• Vitamin C: 18mg\n• Kali: 101mg\n• Chất xơ hòa tan: 0.2g\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• Vị táo thanh nhẹ, không gắt\n• Không chứa chất bảo quản nhân tạo\n• Phù hợp cho cả trẻ em và người già\n• Hộp nhỏ 200ml tiện lợi cho trẻ đi học\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Bổ sung năng lượng và vitamin tự nhiên\n• Hỗ trợ tiêu hóa với chất xơ pectin\n• Tốt cho tim mạch với quercetin từ táo\n• Dưỡng da, chống lão hóa\n• Phù hợp cho trẻ thay thế nước ngọt có ga\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nLắc đều trước khi dùng. Uống lạnh ngon hơn. Tốt nhất dùng vào buổi sáng hoặc trước bữa ăn. Phụ huynh có thể pha thêm nước để giảm ngọt cho trẻ nhỏ.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nNhiệt độ phòng trước khi mở. Sau khi mở: bảo quản lạnh, dùng trong 3-5 ngày.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Mọi lứa tuổi, từ trẻ em 6 tháng (pha loãng), người lớn tuổi, phụ nữ mang thai\n⚠️ Hạn chế: Người tiểu đường cần kiểm soát lượng uống\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nCông ty Cổ phần Sữa Việt Nam (Vinamilk), TP. HCM\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\nnước táo vfresh, apple juice, nước táo hộp giấy, táo xanh ép tươi, nước trái cây trẻ em, vinamilk nước táo, thức uống lành mạnh",
            ],
            [
                'name'        => 'Vfresh Mango Juice',
                'brand_id'    => 3,
                'category_id' => 2,
                'description' => 'Nước xoài Vfresh – 100% xoài chín nhiệt đới Việt Nam, vị ngọt đậm đà, thơm phức đặc trưng. Nguồn beta-carotene và vitamin A dồi dào cho sức khỏe và làn da.',
                'content'     => "🥭 VFRESH MANGO JUICE – XOÀI VIỆT NAM THƠM NGON\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nVfresh Mango Juice được chế biến từ xoài chín vàng ươm đặc trưng của miền Nam Việt Nam – xoài cát Hòa Lộc, xoài Cần Thơ. Màu vàng óng, vị ngọt sâu, thơm phức không nhân tạo – mỗi hộp là cả trái xoài nhiệt đới.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước xoài ép nhiệt đới\n• Dung tích: 1L (hộp Tetra Pak) / 200ml (hộp nhỏ)\n• Bao bì: Hộp giấy Tetra Pak\n• Thương hiệu: Vfresh (Vinamilk)\n• Xuất xứ: Việt Nam (xoài nguyên liệu từ ĐBSCL)\n\n"
                    . "🧪 THÀNH PHẦN\nNước xoài ép cô đặc hoàn nguyên, nước, axit citric (E330), vitamin C (axit ascorbic E300). Không thêm đường tinh luyện.\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 60 kcal\n• Carbohydrate: 14g\n• Đường: 12g (tự nhiên)\n• Vitamin A (Beta-carotene): 35% DRI\n• Vitamin C: 25mg\n• Kali: 110mg\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• Hương xoài tự nhiên thuần khiết, đậm đà\n• Giàu beta-carotene – tốt cho mắt và da\n• Không màu nhân tạo – màu vàng tự nhiên từ xoài\n• Vị ngọt tự nhiên, không cần thêm đường\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Bổ sung Vitamin A bảo vệ thị lực\n• Làm đẹp da với beta-carotene\n• Tăng cường miễn dịch\n• Hỗ trợ tiêu hóa\n• Món smoothie xoài tuyệt vời\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nLắc đều, uống lạnh. Tạo smoothie: xay với sữa chua, chuối và đá bào. Hoặc pha cocktail Mango Mojito với nước cốt chanh và bạc hà.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nNhiệt độ phòng (chưa mở). Sau khi mở: đậy nắp, bảo quản lạnh, dùng trong 3 ngày.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Mọi lứa tuổi, đặc biệt trẻ em (vitamin A cho mắt), phụ nữ (da đẹp)\n⚠️ Hạn chế: Người dị ứng với xoài; người tiểu đường kiểm soát lượng uống\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nVinamilk, TP. HCM – nguyên liệu xoài từ Đồng bằng Sông Cửu Long\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\nnước xoài vfresh, mango juice, xoài cát hòa lộc, nước trái cây nhiệt đới, vitamin A từ xoài, nước xoài hộp giấy, vinamilk xoài",
            ],
            [
                'name'        => 'Vfresh Mixed Fruit',
                'brand_id'    => 3,
                'category_id' => 2,
                'description' => 'Vfresh Mixed Fruit – hỗn hợp 5 loại trái cây tươi: cam, táo, nho, dứa, xoài. Vị hài hòa đa chiều, giàu vitamin và khoáng chất. Thức uống đa dạng dinh dưỡng trong 1 hộp.',
                'content'     => "🍹 VFRESH MIXED FRUIT – 5 LOẠI TRÁI CÂY TRONG 1 HỘP\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nVfresh Mixed Fruit là sự kết hợp độc đáo của 5 loại nước ép trái cây tươi: cam, táo, nho đỏ, dứa và xoài. Mỗi ngụm mang đến hương vị đa chiều – vừa chua nhẹ, vừa ngọt thơm, vừa thanh mát – tổng hợp dinh dưỡng từ nhiều loại trái cây trong 1 hộp tiện lợi.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước hỗn hợp trái cây ép\n• Dung tích: 1L (hộp Tetra Pak) / 200ml\n• Bao bì: Hộp giấy Tetra Pak\n• Thương hiệu: Vfresh (Vinamilk)\n• Xuất xứ: Việt Nam\n\n"
                    . "🧪 THÀNH PHẦN\nNước ép cô đặc (cam 20%, táo 20%, nho 15%, dứa 15%, xoài 10%), nước, axit citric, vitamin C. Không đường thêm, không bảo quản, không phẩm màu.\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 52 kcal\n• Carbohydrate: 13g\n• Đường: 11g (tự nhiên)\n• Vitamin C: 35mg (58% DRI)\n• Vitamin A: 15% DRI\n• Kali: 180mg\n• Sắt: 0.4mg\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• 5 loại trái cây = 5 nhóm dinh dưỡng khác nhau\n• Hương vị phong phú, không nhàm chán\n• Bổ sung vitamin C, A, kali trong một hộp\n• Phù hợp cả trẻ em và người lớn\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Tăng cường miễn dịch toàn diện\n• Bổ sung năng lượng và khoáng chất\n• Hỗ trợ tiêu hóa và hệ vi sinh đường ruột\n• Tốt cho da và tóc\n• Thay thế nước ngọt có ga cho trẻ\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nLắc đều, uống lạnh ngon nhất. Tốt nhất uống vào buổi sáng. Có thể pha với soda để làm Fruit Soda tại nhà.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nNhiệt độ phòng (chưa mở). Sau khi mở: đậy kín, bảo quản lạnh, dùng trong 3-5 ngày.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Mọi lứa tuổi, từ trẻ 6 tháng (pha loãng), cả nhà đều dùng được\n⚠️ Hạn chế: Người dị ứng với bất kỳ loại trái cây nào trong hỗn hợp\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nVinamilk, TP. HCM\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\nvfresh mixed fruit, nước trái cây hỗn hợp, 5 loại trái cây, mixed fruit juice, nước hoa quả dinh dưỡng, vinamilk trái cây, thức uống gia đình",
            ],
            [
                'name'        => 'Vfresh Lemon Mint',
                'brand_id'    => 3,
                'category_id' => 2,
                'description' => 'Vfresh Lemon Mint – nước chanh bạc hà tươi mát đặc biệt, kết hợp vị chua chanh tự nhiên và mùi bạc hà dịu nhẹ. Thức uống giải nhiệt cực đỉnh mùa hè.',
                'content'     => "🍋🌿 VFRESH LEMON MINT – CHANH BẠC HÀ GIẢI NHIỆT\n\n"
                    . "📌 GIỚI THIỆU SẢN PHẨM\nVfresh Lemon Mint là sản phẩm kết hợp đặc biệt giữa nước cốt chanh tươi nguyên chất và tinh dầu bạc hà tự nhiên. Vị chua thanh, mùi bạc hà mát lạnh tạo cảm giác sảng khoái tức thì, không cần thêm bất kỳ phụ gia nhân tạo nào.\n\n"
                    . "📋 THÔNG TIN CHI TIẾT\n• Loại nước: Nước chanh bạc hà tự nhiên\n• Dung tích: 300ml (chai PET) / 1L (hộp Tetra Pak)\n• Bao bì: Chai PET xanh trong / Hộp giấy\n• Thương hiệu: Vfresh (Vinamilk)\n• Xuất xứ: Việt Nam\n\n"
                    . "🧪 THÀNH PHẦN\nNước, nước cốt chanh tươi (15%), đường mía tự nhiên, tinh dầu bạc hà tự nhiên, vitamin C (E300). Không màu nhân tạo, không bảo quản tổng hợp.\n\n"
                    . "📊 GIÁ TRỊ DINH DƯỠNG (100ml)\n• Năng lượng: 32 kcal\n• Carbohydrate: 8g\n• Đường: 7g\n• Vitamin C: 20mg (33% DRI)\n• Natri: 5mg\n\n"
                    . "⭐ ĐẶC ĐIỂM NỔI BẬT\n• Vị chanh tươi thật sự từ chanh tươi\n• Tinh dầu bạc hà tự nhiên, làm mát họng\n• Ít calo hơn các loại nước ngọt thông thường\n• Không màu nhân tạo – trong suốt tự nhiên\n\n"
                    . "💡 CÔNG DỤNG / LỢI ÍCH\n• Giải nhiệt cực nhanh ngày hè\n• Tốt cho tiêu hóa với chanh và bạc hà\n• Làm tươi miệng, hơi thở thơm mát\n• Bổ sung vitamin C hàng ngày\n• Thức uống detox nhẹ nhàng\n\n"
                    . "📖 HƯỚNG DẪN SỬ DỤNG\nUống trực tiếp lạnh. Tốt nhất khi có đá viên và lát chanh tươi. Tạo Lemon Mint Mojito: thêm vài lá bạc hà tươi, đường cát và soda.\n\n"
                    . "🌡️ HƯỚNG DẪN BẢO QUẢN\nBảo quản lạnh (chai PET). Sau khi mở: đậy nắp, dùng trong 24 giờ. Với hộp Tetra Pak: nhiệt độ phòng trước mở, lạnh sau mở, dùng trong 3 ngày.\n\n"
                    . "👥 ĐỐI TƯỢNG SỬ DỤNG\n✅ Phù hợp: Người trưởng thành, phụ nữ, người thích detox nhẹ\n⚠️ Hạn chế: Người trào ngược dạ dày, người bị loét dạ dày (axit chanh); trẻ em dưới 6 tuổi dùng ít\n\n"
                    . "🏭 THÔNG TIN NHÀ SẢN XUẤT\nVinamilk, TP. HCM\nHotline: 1800 1266\n\n"
                    . "🔍 TỪ KHÓA LIÊN QUAN\nvfresh lemon mint, chanh bạc hà, nước chanh tươi, lemon mint drink, nước giải khát mùa hè, detox chanh, thức uống bạc hà, vinamilk chanh",
            ],
        ];

        // Giá mẫu cho từng sản phẩm (theo thứ tự products array)
        $prices = [
            // Coca-Cola
            ['price_buy' => 12000, 'price_sale' => null],  // 1 Classic
            ['price_buy' => 13000, 'price_sale' => null],  // 2 Diet
            ['price_buy' => 13000, 'price_sale' => null],  // 3 Zero
            ['price_buy' => 12000, 'price_sale' => null],  // 4 Sprite
            ['price_buy' => 12000, 'price_sale' => null],  // 5 Fanta
            // Red Bull
            ['price_buy' => 35000, 'price_sale' => 32000], // 6 Original
            ['price_buy' => 40000, 'price_sale' => 37000], // 7 Tropical
            ['price_buy' => 38000, 'price_sale' => 35000], // 8 Sugar Free
            ['price_buy' => 42000, 'price_sale' => 39000], // 9 Pear
            ['price_buy' => 42000, 'price_sale' => 39000], // 10 Blueberry
            // Vfresh
            ['price_buy' => 28000, 'price_sale' => 25000], // 11 Orange
            ['price_buy' => 28000, 'price_sale' => 25000], // 12 Apple
            ['price_buy' => 30000, 'price_sale' => 27000], // 13 Mango
            ['price_buy' => 32000, 'price_sale' => null],  // 14 Mixed
            ['price_buy' => 25000, 'price_sale' => 22000], // 15 Lemon Mint
        ];

        foreach ($products as $i => $data) {
            DB::table('products')->insert([
                'category_id' => $data['category_id'],
                'brand_id'    => $data['brand_id'],
                'name'        => $data['name'],
                'slug'        => Str::slug($data['name']),
                'description' => $data['description'],
                'content'     => $data['content'],
                'price_buy'   => $prices[$i]['price_buy'],
                'price_sale'  => $prices[$i]['price_sale'],
                'qty'         => rand(50, 500),
                'thumbnail'   => 'product-' . ($i + 1) . '.jpg',
                'status'      => 1,
                'created_at'  => date('Y-m-d H:i:s'),
                'created_by'  => 1,
                'deleted_at'  => null,
            ]);
        }
    }
}
