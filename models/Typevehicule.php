<?php

namespace app\models;

use yii\db\ActiveRecord;

class Typevehicule extends ActiveRecord
{
    public static function tableName()
    {
        return 'fredouil.typevehicule';

    
    }
 ///  un type de véhicule peut être lié à plusieurs voyages 
    public function getVoyages()
    {
        return $this->hasMany(Voyage::class, ['idtypev' => 'id']);
    }
}
