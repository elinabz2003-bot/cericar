<?php

namespace app\models;

use yii\db\ActiveRecord;

class Internaute extends ActiveRecord
{
    public static function tableName()
    {
        // table fredouil.internaute
        return 'fredouil.internaute';
    }

    // Voyages proposés en tant que conducteur
    public function getVoyagesProposes()
    {
        return $this->hasMany(Voyage::class, ['conducteur' => 'id']);
    }

    // Réservations faites en tant que voyageur
    public function getReservations()
    {
        return $this->hasMany(Reservation::class, ['voyageur' => 'id']);
    }

    // si l'internaute a un permis
    public function hasPermis(): bool
    {
        return !empty($this->permis);
    }

    // appelle  pour retrouver un internaute par son pseudo
    public static function getUserByIdentifiant($pseudo)
    {
        return static::find()
            ->where(['pseudo' => $pseudo])
            ->one();
    }
}
