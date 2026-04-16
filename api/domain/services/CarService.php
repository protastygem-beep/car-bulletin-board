<?php

namespace app\domain\services;

use app\domain\entities\Car;
use app\domain\entities\CarOption;
use app\domain\repositories\CarRepositoryInterface;

class CarService
{
    private CarRepositoryInterface $repository;

    public function __construct(CarRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function createCar(array $data): Car
    {
        $car = new Car(
            $data['title'],
            $data['description'],
            (float)$data['price'],
            $data['contacts'],
            $data['photo_url'] ?? null
        );

        if (!empty($data['options'])) {
            $opt = $data['options'];
            $car->options = new CarOption(
                $opt['brand'],
                $opt['model'],
                (int)$opt['year'],
                $opt['body'],
                (int)$opt['mileage']
            );
        }

        $id = $this->repository->save($car);
        return $this->repository->findById($id);
    }

    public function getCar(int $id): ?Car
    {
        return $this->repository->findById($id);
    }

    public function listCars(int $page = 1, int $pageSize = 20): array
    {
        $offset = ($page - 1) * $pageSize;
        return $this->repository->findAll($offset, $pageSize);
    }
}
