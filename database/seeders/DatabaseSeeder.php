<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Категории
        $categories = [
            ['name' => 'Рассыпчатый чай', 'slug' => 'rassypchatoy', 'description' => 'Классический рассыпной чай'],
            ['name' => 'Чай в шайбах', 'slug' => 'v-shaybah', 'description' => 'Прессованный чай'],
            ['name' => 'В сахарной коробке', 'slug' => 'v-saharnoy-korobke', 'description' => 'Чай в сахарной упаковке'],
            ['name' => 'Наборы чая', 'slug' => 'nabory', 'description' => 'Подарочные наборы'],
            ['name' => 'Чайные сервисы', 'slug' => 'servisy', 'description' => 'Посуда для чая'],
            ['name' => 'Зеленый чай', 'slug' => 'zeleniy', 'description' => 'Свежий зеленый чай'],
            ['name' => 'Черный чай', 'slug' => 'cherniy', 'description' => 'Насыщенный черный чай'],
            ['name' => 'Травяной чай', 'slug' => 'travyanoy', 'description' => 'Травяные сборы'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Товары
        $products = [
            'name' => 'Ассам классический',
            'slug' => 'assam',
            'description' => 'Насыщенный черный чай с медовыми нотками. Индийский чай Ассам обладает ярким, терпким вкусом с медовыми нотками. Идеален для утреннего чаепития.',
            'price' => 450,
            'quantity' => 50,
            'weight' => '100г',
            'category_id' => 5
        ];

        foreach ($products as $prod) {
            Product::create($prod);
        }
    }
}
