<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'raw_materials',
        'auxiliary_materials',
        'returnable_waste',
        'basic_salary',
        'additional_salary',
        'general_production_costs',
        'quantity',
    ];

    // ЄСВ = 22% від (основна + додаткова з/п)
    public function getEsvAttribute(): float
    {
        return ($this->basic_salary + $this->additional_salary) * 0.22;
    }

    // Витрати на підготовку = 200% від основної з/п
    public function getPreparationCostsAttribute(): float
    {
        return $this->basic_salary * 2.0;
    }

    // Адміністративні витрати = 120% від основної з/п
    public function getAdminCostsAttribute(): float
    {
        return $this->basic_salary * 1.2;
    }

    // Виробнича собівартість на одиницю
    public function getUnitCostAttribute(): float
    {
        return $this->raw_materials
            + $this->auxiliary_materials
            - $this->returnable_waste
            + $this->basic_salary
            + $this->additional_salary
            + $this->esv
            + $this->preparation_costs
            + $this->general_production_costs
            + $this->admin_costs;
    }

    // Виробнича собівартість на випуск
    public function getTotalCostAttribute(): float
    {
        return $this->unit_cost * $this->quantity;
    }
}
