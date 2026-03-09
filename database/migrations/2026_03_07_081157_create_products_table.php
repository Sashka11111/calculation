<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Назва продукції (наприклад "Стіл")
            $table->decimal('raw_materials', 10, 2)->default(0);       // Сировина та основні матеріали
            $table->decimal('auxiliary_materials', 10, 2)->default(0); // Допоміжні матеріали
            $table->decimal('returnable_waste', 10, 2)->default(0);    // Зворотні відходи (-)
            $table->decimal('basic_salary', 10, 2)->default(0);        // Основна з/п
            $table->decimal('additional_salary', 10, 2)->default(0);   // Додаткова з/п
            $table->decimal('general_production_costs', 10, 2)->default(0); // Загальновиробничі витрати
            $table->integer('quantity')->default(1);                   // Кількість продукції (шт)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
