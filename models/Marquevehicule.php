<?php

namespace app\models;

use yii\db\ActiveRecord;

class Marquevehicule extends ActiveRecord
{
    public static function tableName()
    {
        // table fredouil.marquevehicule
        return 'fredouil.marquevehicule';
    }

    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['idmarquev' => 'id']);
    }
}
