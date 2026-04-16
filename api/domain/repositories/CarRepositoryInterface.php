<?php

namespace app\domain\repositories;

use app\domain\entities\Car;

interface CarRepositoryInterface
{
    public function save(Car $car): int;
    public function findById(int $id): ?Car;
    public function findAll(int $offset, int $limit): array;
}
