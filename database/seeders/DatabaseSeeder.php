<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'vinhbach@local.com'],
            [
                'name' => 'Admin VinhBach',
                'password' => bcrypt('1234qwer'),
            ]
        );

        $categories = collect([
            ['name' => 'Rau củ quả', 'slug' => 'rau-cu-qua', 'description' => 'Tươi ngon mỗi ngày', 'image' => '/images/cat-vegetables.jpg', 'product_count' => 45],
            ['name' => 'Trái cây', 'slug' => 'trai-cay', 'description' => 'Nhập khẩu & nội địa', 'image' => '/images/cat-fruits.jpg', 'product_count' => 38],
            ['name' => 'Thịt tươi', 'slug' => 'thit-tuoi', 'description' => 'An toàn, sạch', 'image' => '/images/cat-meat.jpg', 'product_count' => 24],
            ['name' => 'Hải sản', 'slug' => 'hai-san', 'description' => 'Đánh bắt tự nhiên', 'image' => '/images/cat-seafood.jpg', 'product_count' => 32],
            ['name' => 'Trứng & Sữa', 'slug' => 'trung-sua', 'description' => 'Nguồn gốc rõ ràng', 'image' => '/images/cat-dairy.jpg', 'product_count' => 18],
            ['name' => 'Gia vị', 'slug' => 'gia-vi', 'description' => 'Hữu cơ tự nhiên', 'image' => '/images/cat-spices.jpg', 'product_count' => 56],
        ])->mapWithKeys(function (array $category): array {
            $created = Category::query()->updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );

            return [$category['slug'] => $created];
        });

        $products = [
            ['name' => 'Rau cải xanh hữu cơ', 'slug' => 'rau-cai-xanh-huu-co', 'category_slug' => 'rau-cu-qua', 'price' => 35000, 'original_price' => 45000, 'image' => '/images/product-1.jpg', 'rating' => 5, 'reviews' => 128, 'is_hot' => true, 'is_new' => false, 'discount' => 22],
            ['name' => 'Cà chua cherry organic', 'slug' => 'ca-chua-cherry-organic', 'category_slug' => 'rau-cu-qua', 'price' => 55000, 'original_price' => null, 'image' => '/images/product-2.jpg', 'rating' => 4, 'reviews' => 89, 'is_hot' => false, 'is_new' => true, 'discount' => null],
            ['name' => 'Bí đỏ hữu cơ', 'slug' => 'bi-do-huu-co', 'category_slug' => 'rau-cu-qua', 'price' => 42000, 'original_price' => 50000, 'image' => '/images/product-3.jpg', 'rating' => 5, 'reviews' => 156, 'is_hot' => true, 'is_new' => false, 'discount' => 16],
            ['name' => 'Trứng gà ta thả vườn', 'slug' => 'trung-ga-ta-tha-vuon', 'category_slug' => 'trung-sua', 'price' => 65000, 'original_price' => null, 'image' => '/images/product-4.jpg', 'rating' => 5, 'reviews' => 245, 'is_hot' => true, 'is_new' => false, 'discount' => null],
            ['name' => 'Nấm đông cô tươi', 'slug' => 'nam-dong-co-tuoi', 'category_slug' => 'gia-vi', 'price' => 85000, 'original_price' => 95000, 'image' => '/images/product-5.jpg', 'rating' => 4, 'reviews' => 67, 'is_hot' => false, 'is_new' => false, 'discount' => 10],
            ['name' => 'Táo xanh Mỹ', 'slug' => 'tao-xanh-my', 'category_slug' => 'trai-cay', 'price' => 120000, 'original_price' => null, 'image' => '/images/product-6.jpg', 'rating' => 5, 'reviews' => 98, 'is_hot' => false, 'is_new' => true, 'discount' => null],
            ['name' => 'Thịt heo sạch', 'slug' => 'thit-heo-sach', 'category_slug' => 'thit-tuoi', 'price' => 180000, 'original_price' => 200000, 'image' => '/images/product-7.jpg', 'rating' => 5, 'reviews' => 312, 'is_hot' => true, 'is_new' => false, 'discount' => 10],
            ['name' => 'Cá hồi Na Uy', 'slug' => 'ca-hoi-na-uy', 'category_slug' => 'hai-san', 'price' => 350000, 'original_price' => null, 'image' => '/images/product-8.jpg', 'rating' => 5, 'reviews' => 187, 'is_hot' => false, 'is_new' => true, 'discount' => null],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                [
                    'category_id' => $categories[$product['category_slug']]->id,
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'original_price' => $product['original_price'],
                    'image' => $product['image'],
                    'rating' => $product['rating'],
                    'reviews' => $product['reviews'],
                    'is_hot' => $product['is_hot'],
                    'is_new' => $product['is_new'],
                    'discount' => $product['discount'],
                    'is_featured' => true,
                ]
            );
        }
    }
}
