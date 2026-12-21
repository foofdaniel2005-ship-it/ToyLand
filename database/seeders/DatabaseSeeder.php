<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    private const CATALOG = [
        ['Конструктор «Замок рыцаря», 520 деталей', 'Конструкторы', 2490],
        ['Конструктор «Пожарная станция», 310 деталей', 'Конструкторы', 1790],
        ['Кукла «Алиса» с набором одежды', 'Куклы', 1350],
        ['Плюшевый медведь, 40 см', 'Мягкие игрушки', 990],
        ['Плюшевый заяц, 25 см', 'Мягкие игрушки', 650],
        ['Настольная игра «Весёлая ферма»', 'Настольные игры', 1120],
        ['Гоночная машинка на радиоуправлении', 'Машинки', 2150],
        ['Набор машинок «Спецтехника», 6 шт.', 'Машинки', 780],
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        foreach (Status::TITLES as $title) {
            Status::firstOrCreate(['title' => $title]);
        }

        foreach (self::CATALOG as [$title, $category, $price]) {
            Product::updateOrCreate(['title' => $title], ['category' => $category, 'price' => $price]);
        }

        $admin = User::firstOrNew(['login' => 'administrator']);
        $admin->forceFill([
            'lastname' => 'Менеджер',
            'firstname' => 'магазина',
            'middlename' => null,
            'tel' => '+7 900 000-00-00',
            'email' => 'admin@toyland.local',
            'password' => 'administrator',
            'role' => 'admin',
        ])->save();
    }
}
