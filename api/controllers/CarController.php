<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use yii\web\Response;
use app\domain\services\CarService;

class CarController extends Controller
{
    private CarService $carService;

    public function __construct($id, $module, CarService $carService, $config = [])
    {
        $this->carService = $carService;
        parent::__construct($id, $module, $config);
    }

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator']['formats']['application/json'] = Response::FORMAT_JSON;
        return $behaviors;
    }

    public function actionCreate()
    {
        $data = Yii::$app->request->post();
        
        // Basic validation (can be moved to a DTO/Validator layer for stricter SOLID)
        $required = ['title', 'description', 'price', 'contacts'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                Yii::$app->response->statusCode = 400;
                return ['error' => "Field '$field' is required"];
            }
        }

        if (isset($data['options']) && is_array($data['options'])) {
            $optRequired = ['brand', 'model', 'year', 'body', 'mileage'];
            foreach ($optRequired as $field) {
                if (!isset($data['options'][$field])) {
                    Yii::$app->response->statusCode = 400;
                    return ['error' => "Option field '$field' is required when options object is provided"];
                }
            }
        }

        try {
            $car = $this->carService->createCar($data);
            Yii::$app->response->statusCode = 201;
            return $car;
        } catch (\Exception $e) {
            Yii::$app->response->statusCode = 500;
            return ['error' => $e->getMessage()];
        }
    }

    public function actionView($id)
    {
        $car = $this->carService->getCar((int)$id);
        if (!$car) {
            Yii::$app->response->statusCode = 404;
            return ['error' => 'Car not found'];
        }
        return $car;
    }

    public function actionList($page = 1)
    {
        return $this->carService->listCars((int)$page);
    }
}
