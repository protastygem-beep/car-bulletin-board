<?php

namespace app\infrastructure\repositories;

use Yii;
use app\domain\entities\Car;
use app\domain\repositories\CarRepositoryInterface;
use app\infrastructure\mappers\CarMapper;

class PgCarRepository implements CarRepositoryInterface
{
    private string $table = '{{%car}}';
    private string $optionsTable = '{{%car_option}}';

    public function save(Car $car): int
    {
        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            $db->createCommand()
                ->insert($this->table, CarMapper::toRow($car))
                ->execute();
            
            $carId = (int)$db->getLastInsertID();

            if ($car->options) {
                $db->createCommand()
                    ->insert($this->optionsTable, CarMapper::optionsToRow($car->options, $carId))
                    ->execute();
            }

            $transaction->commit();
            return $carId;
        } catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function findById(int $id): ?Car
    {
        $carRow = (new \yii\db\Query())
            ->from($this->table)
            ->where(['id' => $id])
            ->one();

        if (!$carRow) {
            return null;
        }

        $optionsRow = (new \yii\db\Query())
            ->from($this->optionsTable)
            ->where(['car_id' => $id])
            ->one();

        return CarMapper::toEntity($carRow, $optionsRow ?: null);
    }

    public function findAll(int $offset, int $limit): array
    {
        $rows = (new \yii\db\Query())
            ->from($this->table)
            ->offset($offset)
            ->limit($limit)
            ->all();

        $entities = [];
        foreach ($rows as $row) {
            $optionsRow = (new \yii\db\Query())
                ->from($this->optionsTable)
                ->where(['car_id' => $row['id']])
                ->one();
            $entities[] = CarMapper::toEntity($row, $optionsRow ?: null);
        }

        return $entities;
    }
}
