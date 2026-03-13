<?php

namespace app\models;

use yii\db\ActiveRecord;

class Reservation extends ActiveRecord
{
    
    public static function tableName()
    {
        return 'fredouil.reservation';
    }
     
      // crée la relation vers le Voyage .
    public function getVoyage0()
    {
        return $this->hasOne(Voyage::class, ['id' => 'voyage']);
    }

    public function getVoyageur()
    {
        return $this->hasOne(Internaute::class, ['id' => 'voyageur']); //récupérer l’objet Internaute qui a effectué la réservation.
    }
}
