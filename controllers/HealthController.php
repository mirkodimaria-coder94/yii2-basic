<?php

namespace app\controllers;

use app\models\Country;
use Yii;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\ContentNegotiator;
use Throwable;


class HealthController extends Controller
{

    public $enableCsrfValidation = false;


    public function behaviors()
    {
        return [
            'contentNegotiator' => [
                'class' => ContentNegotiator::class,
                'formats' => [
                    'application/json' => Response::FORMAT_JSON,
                ],
            ],
        ];
    }

    /**
     * Endpoint per la livenessProbe:
     * Verifica che l'app sia viva (semplice 200 OK).
     * Esempio: GET /health/alive
     */
    public function actionAlive()
    {
        return [
            'status' => 'ok',
            'message' => 'The applicaion is alive.',
            'timestamp' => date('c')
        ];
    }

    /**
     * Endpoint per la readinessProbe:
     * Verifica che l'app sia pronta a servire richieste.
     * Esempio: GET /health/ready
     */
    public function actionReady()
    {
        try {
            $exists = Country::find()->select('id')->limit(1)->one();

            return [
                'status' => 'ok',
                'message' => 'Application is ready',
                'timestamp' => date('c'),
            ];
        } catch (Throwable $th) {
            Yii::$app->response->statusCode = 500;
            return [
                'status' => 'error',
                'message' => 'Application is not ready: ' . $th->getMessage(),
            ];
        }
    }
}
