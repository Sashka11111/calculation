<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::truncate(); // очищає таблицю перед заповненням

        $products = [
            [
                'name'                      => 'Стіл обідній',
                'raw_materials'             => 1200.00,
                'auxiliary_materials'       => 95.00,
                'returnable_waste'          => 30.00,
                'basic_salary'              => 1800.00,
                'additional_salary'         => 360.00,
                'general_production_costs'  => 280.00,
                'quantity'                  => 15,
            ],
            [
                'name'                      => 'Стілець дерев\'яний',
                'raw_materials'             => 480.00,
                'auxiliary_materials'       => 45.00,
                'returnable_waste'          => 15.00,
                'basic_salary'              => 900.00,
                'additional_salary'         => 180.00,
                'general_production_costs'  => 140.00,
                'quantity'                  => 40,
            ],
            [
                'name'                      => 'Шафа-купе 2-дверна',
                'raw_materials'             => 3200.00,
                'auxiliary_materials'       => 210.00,
                'returnable_waste'          => 60.00,
                'basic_salary'              => 2800.00,
                'additional_salary'         => 560.00,
                'general_production_costs'  => 420.00,
                'quantity'                  => 8,
            ],
            [
                'name'                      => 'Ліжко двоспальне',
                'raw_materials'             => 2800.00,
                'auxiliary_materials'       => 185.00,
                'returnable_waste'          => 50.00,
                'basic_salary'              => 2400.00,
                'additional_salary'         => 480.00,
                'general_production_costs'  => 360.00,
                'quantity'                  => 10,
            ],
            [
                'name'                      => 'Тумба прикроватна',
                'raw_materials'             => 620.00,
                'auxiliary_materials'       => 55.00,
                'returnable_waste'          => 18.00,
                'basic_salary'              => 750.00,
                'additional_salary'         => 150.00,
                'general_production_costs'  => 120.00,
                'quantity'                  => 25,
            ],
            [
                'name'                      => 'Комод 5-ящиковий',
                'raw_materials'             => 1450.00,
                'auxiliary_materials'       => 110.00,
                'returnable_waste'          => 35.00,
                'basic_salary'              => 1500.00,
                'additional_salary'         => 300.00,
                'general_production_costs'  => 230.00,
                'quantity'                  => 12,
            ],
            [
                'name'                      => 'Письмовий стіл',
                'raw_materials'             => 1100.00,
                'auxiliary_materials'       => 88.00,
                'returnable_waste'          => 25.00,
                'basic_salary'              => 1350.00,
                'additional_salary'         => 270.00,
                'general_production_costs'  => 200.00,
                'quantity'                  => 18,
            ],
            [
                'name'                      => 'Книжкова полиця',
                'raw_materials'             => 750.00,
                'auxiliary_materials'       => 60.00,
                'returnable_waste'          => 20.00,
                'basic_salary'              => 950.00,
                'additional_salary'         => 190.00,
                'general_production_costs'  => 150.00,
                'quantity'                  => 20,
            ],
            [
                'name'                      => 'Диван тримісний',
                'raw_materials'             => 4500.00,
                'auxiliary_materials'       => 320.00,
                'returnable_waste'          => 80.00,
                'basic_salary'              => 3200.00,
                'additional_salary'         => 640.00,
                'general_production_costs'  => 500.00,
                'quantity'                  => 6,
            ],
            [
                'name'                      => 'Журнальний столик',
                'raw_materials'             => 580.00,
                'auxiliary_materials'       => 48.00,
                'returnable_waste'          => 12.00,
                'basic_salary'              => 700.00,
                'additional_salary'         => 140.00,
                'general_production_costs'  => 110.00,
                'quantity'                  => 22,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

    }
}
