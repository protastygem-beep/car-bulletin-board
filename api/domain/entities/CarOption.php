<?php

namespace app\domain\entities;

class CarOption
{
    public ?int $id = null;
    public ?int $carId = null;
    public string $brand;
    public string $model;
    public int $year;
    public string $body;
    public int $mileage;

    public function __construct(string $brand, string $model, int $year, string $body, int $mileage)
    {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
        $this->body = $body;
        $this->mileage = $mileage;
    }
}
