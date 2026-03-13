<?php

namespace app\models;

use yii\db\ActiveRecord;

class Voyage extends ActiveRecord
{
    public static function tableName()
    {
      
        return 'fredouil.voyage';
    }

    // Conducteur (internaute) : colonne voyage.conducteur -> internaute.id
    public function getConducteur0()
    {
        return $this->hasOne(Internaute::class, ['id' => 'conducteur']);
    }

    public function getTrajet0()
    {
        return $this->hasOne(Trajet::class, ['id' => 'trajet']);
    }

    //voyage.trajet, on récupère l'objet Trajet correspondant.
    public function getTypevehicule()
    {
        return $this->hasOne(Typevehicule::class, ['id' => 'idtypev']);
    }

   
    public function getMarquevehicule()
    {
        return $this->hasOne(Marquevehicule::class, ['id' => 'idmarquev']);
    }

    public function getReservations()
    {
        return $this->hasMany(Reservation::class, ['voyage' => 'id']);
    }

    // Nombre total de places déjà réservées pour ce voyage
    public function getPlacesReservees(): int
    {
        $total = 0;

        foreach ($this->reservations as $reservation) {
          // nbplaceresa vient de la table fredouil.reservation
         $total += (int)$reservation->nbplaceresa;
        }

        return $total;
    }

    // Places restantes (disponibles)
    public function getPlacesRestantes(): int
    {
        return (int)$this->nbplacedispo - $this->getPlacesReservees();
    }

    // Voyage complet ?
    public function estComplet(): bool
    {
        return $this->getPlacesReservees() >= (int)$this->nbplacedispo;
    }

}
