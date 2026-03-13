<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    /**
     * Table utilisée pour l'authentification
     */
    public static function tableName()
    {
        return 'fredouil.internaute';
    }

    /**
     * {@inheritdoc}
     * Trouver un utilisateur par son ID (clé primaire)
     */
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id]);
    }

    /**
     * {@inheritdoc}
     * Non utilisé 
     */
    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    
    public static function findByUsername($username)
    {
        return static::find()->where(['pseudo' => $username])->one();
    }

    /**
     * {@inheritdoc}
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     
     */
    public function getAuthKey()
    {
        return null;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey)
    {
        return true;
    }

    
    public function validatePassword($password)
    {
        

        return $this->pass === sha1($password);
    }

    public function getUsername()
    {
        return $this->pseudo; // colonne réelle dans fredouil.internaute
    }

}
