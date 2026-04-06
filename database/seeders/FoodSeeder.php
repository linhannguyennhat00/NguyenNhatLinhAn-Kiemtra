<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Food;

class FoodSeeder extends Seeder
{
    public function run()
    {
        $foods = [
            [
                'name' => 'NHO XANH',
                'category' => 'Hoa quả',
                'price' => 120000,
                'old_price' => 150000,
                'sodium' => '10mg',
                'fiber' => '2g',
                'vitamin_c' => '17mg',
                'description' => 'Nho xanh hữu cơ (Vitis vinifera) là loại trái cây tuyệt vời phù hợp cho mọi lứa tuổi. Chứa nhiều chất chống oxy hóa giúp ngăn ngừa các bệnh về tim mạch và lão hóa da. Quả nho mọng nước, vị ngọt thanh, vỏ mỏng.',
                'image' => 'https://at10.mediawz.com/wp-content/uploads/2019/06/17_f6c9824688c548a0a2a1c953912bb97a_large-260x260.jpg'
            ],
            [
                'name' => 'MÙNG TƠI',
                'category' => 'Rau hữu cơ',
                'price' => 12000,
                'old_price' => 15000,
                'sodium' => '10mg',
                'fiber' => '3g',
                'vitamin_c' => '25mg',
                'description' => 'Rau mồng tơi hữu cơ (Basella alba) là loại rau chù lực trong họ mồng tơi, có xuất xứ từ vùng nhiệt đới châu Á. Nó là cây thân thảo, sống hàng năm, chứa nhiều vitamin A, C và sắt, rất tốt cho tiêu hóa.',
                'image' => 'https://at10.mediawz.com/wp-content/uploads/2019/06/mungtoi_large-260x260.jpg'
            ],
            [
                'name' => 'DỨA',
                'category' => 'Hoa quả',
                'price' => 25000,
                'old_price' => 30000,
                'sodium' => '5mg',
                'fiber' => '4g',
                'vitamin_c' => '48mg',
                'description' => 'Dứa mật hữu cơ chín vàng, mùi thơm đặc trưng, vị ngọt đậm đà. Dứa chứa enzyme bromelain giúp hỗ trợ tiêu hóa và giảm viêm nhiễm hiệu quả trong cơ thể.',
                'image' => 'https://at10.mediawz.com/wp-content/uploads/2019/06/pineapple-fruit-image_large-260x260.jpg'
            ],
            [
                'name' => 'CỦ DỀN',
                'category' => 'Rau hữu cơ',
                'price' => 18000,
                'old_price' => 22000,
                'sodium' => '78mg',
                'fiber' => '2.8g',
                'vitamin_c' => '4.9mg',
                'description' => 'Củ dền đỏ hữu cơ giàu chất sắt và nitrate, giúp cải thiện lưu thông máu và tăng cường sức bền khi vận động. Màu đỏ tự nhiên của củ dền từ betalain có khả năng chống oxy hóa cực mạnh.',
                'image' => 'https://at10.mediawz.com/wp-content/uploads/2019/06/hat_giong_cu_den_large-260x260.jpg'
            ],
            [
                'name' => 'CAM CAO PHONG',
                'category' => 'Hoa quả',
                'price' => 35000,
                'old_price' => 45000,
                'sodium' => '0mg',
                'fiber' => '2.4g',
                'vitamin_c' => '53mg',
                'description' => 'Cam Cao Phong nổi tiếng với vỏ mỏng, tép vàng, mọng nước và ngọt thanh. Là nguồn cung cấp Vitamin C dồi dào giúp tăng cường hệ miễn dịch và làm đẹp da từ bên trong.',
                'image' => 'https://at10.mediawz.com/wp-content/uploads/2019/06/10_large-260x260.jpg'
            ],
            [
                'name' => 'CÀ CHUA',
                'category' => 'Rau hữu cơ',
                'price' => 15000,
                'old_price' => 20000,
                'sodium' => '5mg',
                'fiber' => '1.2g',
                'vitamin_c' => '14mg',
                'description' => 'Cà chua hữu cơ Đà Lạt chín cây, chứa nhiều lycopene giúp bảo vệ tim mạch và ngăn ngừa ung thư. Phù hợp cho các món salad tươi ngon hoặc nấu chín để giải phóng nhiều dưỡng chất hơn.',
                'image' => 'https://at10.mediawz.com/wp-content/uploads/2019/06/cachua_large-260x260.jpg'
            ],
            [
                'name' => 'BƠ XANH',
                'category' => 'Hoa quả',
                'price' => 45000,
                'old_price' => 60000,
                'sodium' => '7mg',
                'fiber' => '6.7g',
                'vitamin_c' => '10mg',
                'description' => 'Bơ sáp 034 hữu cơ có độ dẻo cao, vị béo ngậy tự nhiên. Chứa nhiều chất béo chưa bão hòa đơn tốt cho tim mạch và là nguồn cung cấp Kali tuyệt vời cho cơ thể.',
                'image' => 'https://at10.mediawz.com/wp-content/uploads/2019/06/13_large-260x260.jpg'
            ],
            [
                'name' => 'BÍ NGÔ',
                'category' => 'Rau hữu cơ',
                'price' => 12000,
                'old_price' => 18000,
                'sodium' => '1mg',
                'fiber' => '0.5g',
                'vitamin_c' => '9mg',
                'description' => 'Bí ngô (bí đỏ) hữu cơ có ruột vàng ươm, vị bùi ngọt. Giàu Vitamin A phục hồi thị lực và Beta-carotene bảo vệ tế bào cơ thể khỏi các gốc tự do gây hại.',
                'image' => 'https://at10.mediawz.com/wp-content/uploads/2019/06/bidodai_large-260x260.jpg'
            ]
        ];

        foreach ($foods as $food) {
            Food::create($food);
        }
        
    }
}