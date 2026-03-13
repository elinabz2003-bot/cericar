<?php

namespace app\controllers;

use yii\web\Controller;
use app\models\Internaute;

class InternauteController extends Controller
{
    // index.php?r=internaute/test&pseudo=Fourmi
    public function actionTest($pseudo = 'Fourmi')
    {
        $user = Internaute::getUserByIdentifiant($pseudo);

        return $this->render('test', [
            'user' => $user,
        ]);
    }
}
