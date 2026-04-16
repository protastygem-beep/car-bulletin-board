<?php

namespace app\infrastructure\mappers;

use app\domain\entities\Car;
use app\domain\entities\CarOption;

class CarMapper
{
    public static function toEntity(array $row, ?array $optionsRow = null): Car
    {
        $car = new Car(
            $row['title'],
            $row['description'],
            (float)$row['price'],
            $row['contacts'],
            $row['photo_url']
        );
        $car->id = (int)$row['id'];
        $car->createdAt = $row['created_at'];

        if ($optionsRow) {
            $options = new CarOption(
                $optionsRow['brand'],
                $optionsRow['model'],
                (int)$optionsRow['year'],
                $optionsRow['body'],
                (int)$optionsRow['mileage']
            );
            $options->id = (int)$optionsRow['id'];
            $options->carId = (int)$optionsRow['car_id'];
            $car->options = $options;
        }

        return $car;
    }

    public static function toRow(Car $car): array
    {
        return [
            'title' => $car->title,
            'description' => $car->description,
            'price' => $car->price,
            'photo_url' => $car->photoUrl,
            'contacts' => $car->contacts,
        ];
    }

    public static function optionsToRow(CarOption $options, int $carId): array
    {
        return [
            'car_id' => $carId,
            'brand' => $options->brand,
            'model' => $options->model,
            'year' => $options->year,
            'body' => $options->body,
            'mileage' => $options->mileage,
        ];
    }
}
