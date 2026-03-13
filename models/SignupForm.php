<?php
namespace app\models;

use yii\base\Model;

class SignupForm extends Model
{
    public $nomprenom;
    public $pseudo;
    public $mail;
    public $pass;

    public $permis;       // optionnel
    public $photoprofil;  // optionnel

    public function rules()
    {
        return [ //obligatoire
            [['nomprenom', 'pseudo', 'mail', 'pass'], 'required'],
            [['nomprenom', 'pseudo'], 'string', 'max' => 255],
            ['mail', 'email'],
            ['pass', 'string', 'min' => 3],

            // optionnels
            ['permis', 'filter', 'filter' => function ($v) {
                $v = trim((string)$v);
                // si vide ou "aucun" => on met null 
                if ($v === '' || strcasecmp($v, 'aucun') === 0) {
                    return null;
                }
                return $v;
            }],
            [['permis'], 'string', 'max' => 12],
            [['photoprofil'], 'string', 'max' => 255],

            ['pseudo', 'validatePseudoUnique'],
        ];
    }

    public function validatePseudoUnique($attribute) // verifie si pseudo existe pas
    {
        if (User::find()->where(['pseudo' => $this->pseudo])->exists()) {
            $this->addError($attribute, 'Ce pseudo est déjà utilisé.');
        }
    }

    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }

        // User = fredouil.internaute
        $u = new User();

        // On sépare nomprenom en nom + prénom
        $parts = explode(' ', trim($this->nomprenom), 2);

        // Si on a qu'un seul mot
        if (count($parts) < 2) {
            $u->prenom = $parts[0];
            $u->nom    = '';
        } else {
            $u->prenom = $parts[0];
            $u->nom    = $parts[1];
        }

        $u->pseudo = $this->pseudo;
        $u->mail   = $this->mail;
        $u->pass   = sha1($this->pass);

        // optionnels
        $u->permis = $this->permis; // null si vide ou "aucun" grâce au filter


        if ($u->hasAttribute('photo')) { //optionnelle pour mettre un photo
            $u->photo = $this->photoprofil ?: '';
        }

        return $u->save() ? $u : null;
    }
}
