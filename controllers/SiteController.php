<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\Voyage;
use app\models\Reservation;
use app\models\Trajet;
use yii\helpers\Url;
use app\models\SignupForm;




class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }
        #effacer mot de passe pour securité
        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    public function actionSignup()
{
    $model = new SignupForm();

    if ($model->load(Yii::$app->request->post())) {
        if ($user = $model->signup()) {

            // Connexion automatique
            Yii::$app->user->login($user);

            Yii::$app->session->setFlash('success', "Inscription réussie !");
            return $this->redirect(['site/index']);
        }

        // Si signup() a échoué, on affiche les erreurs du User
        Yii::$app->session->setFlash('error', "Inscription impossible. Vérifie les champs.");
    }

    return $this->render('signup', [
        'model' => $model,
    ]);
}

public function actionRechercheVoyage()
{
    $request = Yii::$app->request;

    // Liste de toutes les villes disponibles dans la base
    $villesDepart = Trajet::find()
        ->select('depart')
        ->distinct()
        ->orderBy('depart')
        ->column();

    $villesArrivee = Trajet::find()
        ->select('arrivee')
        ->distinct()
        ->orderBy('arrivee')
        ->column();

    // On fusionne les deux listes pour avoir toutes les villes possibles
    $villes = array_unique(array_merge($villesDepart, $villesArrivee));
    sort($villes);

    // Format adapté pour dropDownList : ['Avignon' => 'Avignon', ...]
    $villesOptions = array_combine($villes, $villes);

    // Valeurs envoyées par le formulaire
    $depart      = trim($request->get('depart', ''));
    $arrivee     = trim($request->get('arrivee', ''));
    $nbPersonnes = (int) $request->get('nb_personnes', 1);

    // Tableau des résultats envoyés à la vue
    $voyagesTrouves = [];

    // correspondances
    $correspondancesTrouvees = [];

    // messages d'erreur
    $errorDepart  = false;
    $errorArrivee = false;
    $aucunVoyage  = false;

    // On cherche seulement si tous les champs sont remplis
    if ($depart !== '' && $arrivee !== '' && $nbPersonnes > 0) {

        // Ville de départ existe
        $villeDepartExiste = Trajet::find()
            ->where(['ilike', 'depart', $depart])
            ->exists();

        // Ville d'arrivée existe
        $villeArriveeExiste = Trajet::find()
            ->where(['ilike', 'arrivee', $arrivee])
            ->exists();

        // Erreurs
        $errorDepart  = !$villeDepartExiste;
        $errorArrivee = !$villeArriveeExiste;

        // On ne cherche les voyages que si les deux villes existent
        if ($villeDepartExiste && $villeArriveeExiste) {

            // Voyages directs
            $voyages = Voyage::find()
                ->joinWith('trajet0')
                ->with(['conducteur0', 'typevehicule', 'marquevehicule'])
                ->where(['ilike', 'trajet.depart', $depart])
                ->andWhere(['ilike', 'trajet.arrivee', $arrivee])
                ->all();

            if (empty($voyages)) {
                $aucunVoyage = true;
            }

            foreach ($voyages as $voyage) {

                $trajet = $voyage->trajet0;
                if (!$trajet) continue;

                $placesReservees = (int) Reservation::find()
                    ->where(['voyage' => $voyage->id])
                    ->sum('nbplaceresa');

                $placesTotales = (int) $voyage->nbplacedispo;
                $placesDisponibles = max(0, $placesTotales - $placesReservees);

                // si total < demande => on n'affiche pas
                if ($placesTotales < $nbPersonnes) {
                    continue;
                }

                $complet = ($placesDisponibles < $nbPersonnes);

                $coutTotal = ($trajet->distance * $voyage->tarif * $nbPersonnes);

                $voyagesTrouves[] = [
                    'voyage'            => $voyage,
                    'trajet'            => $trajet,
                    'placesTotales'     => $placesTotales,
                    'placesDisponibles' => $placesDisponibles,
                    'complet'           => $complet,
                    'coutTotal'         => $coutTotal,
                ];
            }

            // ---------------------------
            // CORRESPONDANCES A -> C -> B
            // ---------------------------

            // calcule places totales + dispo
            $calcPlaces = function($voyage) {
                $placesReservees = (int) Reservation::find()
                    ->where(['voyage' => $voyage->id])
                    ->sum('nbplaceresa');

                $placesTotales = (int) $voyage->nbplacedispo;
                $placesDisponibles = max(0, $placesTotales - $placesReservees);

                return [$placesTotales, $placesDisponibles];
            };

            $margeMin      = 10;         // minutes minimum entre deux voyages
            $maxAttenteMin = 24 * 60;    // on limite à 24h d'attente 

            // heure (entier) -> minutes
            $toMinutes = function($heure) {
                return ((int)$heure) * 60; 
            };
            // arrivée = départ + distanceKm minutes
             $arriveeMinutes = function($heureDepart, $distanceKm) use ($toMinutes) {
                $departMin = $toMinutes($heureDepart);
                $dureeMin  = (int) round((float)$distanceKm); 
                return $departMin + $dureeMin; // peut dépasser 24h
            };

            // minutes -> "HH:MM" une heure de la journee
            $formatHM = function($minutes) {
                $minutes = $minutes % (24 * 60);
                $h = intdiv($minutes, 60);
                $m = $minutes % 60;
                return sprintf('%02d:%02d', $h, $m);
            };

            $formatDuree = function($minutes) { //duree
                $minutes = max(0, (int)$minutes);
                $h = intdiv($minutes, 60);
                $m = $minutes % 60;
                return $h . 'h' . sprintf('%02d', $m);
            };

            // toutes les villes C atteignables depuis A
            $villesC = Trajet::find()
                ->select(['arrivee'])
                ->where(['ilike', 'depart', $depart])
                ->distinct()
                ->column();

            $maxCorrespondances = 10;

            foreach ($villesC as $villeC) {
                $villeC = trim((string)$villeC);
                if ($villeC === '') continue;

                // évite A->A->B
                if (mb_strtolower($villeC) === mb_strtolower($depart)) continue;

                // Voyages A -> C
                $voyages1 = Voyage::find()
                    ->joinWith('trajet0')
                    ->with(['conducteur0', 'typevehicule', 'marquevehicule'])
                    ->where(['ilike', 'trajet.depart', $depart])
                    ->andWhere(['ilike', 'trajet.arrivee', $villeC])
                    ->all();

                if (empty($voyages1)) continue;

                // Voyages C -> B
                $voyages2 = Voyage::find()
                    ->joinWith('trajet0')
                    ->with(['conducteur0', 'typevehicule', 'marquevehicule'])
                    ->where(['ilike', 'trajet.depart', $villeC])
                    ->andWhere(['ilike', 'trajet.arrivee', $arrivee])
                    ->all();

                if (empty($voyages2)) continue;

                foreach ($voyages1 as $v1) {
                    foreach ($voyages2 as $v2) {

                        $t1 = $v1->trajet0;
                        $t2 = $v2->trajet0;
                        if (!$t1 || !$t2) continue;

                        // temps étape 1
                        $depart1Min  = $toMinutes($v1->heuredepart);
                        $arrivee1Min = $arriveeMinutes($v1->heuredepart, $t1->distance); 

                        // départ étape 2
                        $depart2Min  = $toMinutes($v2->heuredepart);

                        // si le départ 2 est "avant" l'arrivée 1, alors c'est le lendemain 
                        while ($depart2Min < $arrivee1Min) {
                            $depart2Min += 24 * 60;
                        }

                        // correspondance possible 
                        if (($arrivee1Min + $margeMin) > $depart2Min) {
                            continue;
                        }

                        // attente (entre arrivée1 et départ2)
                        $attenteMin = $depart2Min - $arrivee1Min;

                        // limite attente max (optionnel)
                        if ($attenteMin > $maxAttenteMin) {
                            continue;
                        }

                        // On calcule les places pour le voyage 2 : total et disponibles
                        [$tot1, $dispo1] = $calcPlaces($v1);
                        [$tot2, $dispo2] = $calcPlaces($v2);

                        if ($dispo1 < $nbPersonnes || $dispo2 < $nbPersonnes) {
                            continue;
                        }
                        // Calcul du coût du trajet 
                        $cout1 = $t1->distance * $v1->tarif * $nbPersonnes;
                        $cout2 = $t2->distance * $v2->tarif * $nbPersonnes;

                        $correspondancesTrouvees[] = [
                              // Infos sur les voyages
                            'voyage1' => $v1,
                            'trajet1' => $t1,
                            'placesTotales1' => $tot1,
                            'placesDisponibles1' => $dispo1,

                            'voyage2' => $v2,
                            'trajet2' => $t2,
                            'placesTotales2' => $tot2,
                            'placesDisponibles2' => $dispo2,

                            'complet' => false,
                            'coutTotal' => ($cout1 + $cout2),
                            'villeC' => $villeC,

                            // affichage horaires
                            'heureArriveeC' => $formatHM($arrivee1Min),
                            'heureDepart2'  => $formatHM($depart2Min),

                            // attente estimée
                            'attenteMin'     => $attenteMin,
                            'attenteEstimee' => $formatDuree($attenteMin),
                        ];

                        if (count($correspondancesTrouvees) >= $maxCorrespondances) {
                            break 3;
                        }
                    }
                }
            }

            if (empty($voyagesTrouves) && empty($correspondancesTrouvees)) {
                $aucunVoyage = true;
            }
        }
    }

    $viewData = [
        'depart'         => $depart,
        'arrivee'        => $arrivee,
        'nbPersonnes'    => $nbPersonnes,
        'voyagesTrouves' => $voyagesTrouves,
        'correspondancesTrouvees' => $correspondancesTrouvees,
        'errorDepart'    => $errorDepart,
        'errorArrivee'   => $errorArrivee,
        'aucunVoyage'    => $aucunVoyage,
        'villesOptions' => $villesOptions,
    ];

    // Message
    $notif = '';
    $notifType = 'info';

    if ($errorDepart && $errorArrivee) {
        $notif = "Villes inconnues : depart et arrivee";
        $notifType = 'danger';
    } elseif ($errorDepart) {
        $notif = "Ville de depart inconnue";
        $notifType = 'danger';
    } elseif ($errorArrivee) {
        $notif = "Ville d'arrive inconnue";
        $notifType = 'danger';
    } elseif (empty($voyagesTrouves) && !empty($correspondancesTrouvees)) {
        $notif = "Voyages trouvés avec correspondance";
        $notifType = 'success';
    } elseif (empty($voyagesTrouves) && empty($correspondancesTrouvees)) {
        $notif = "Aucun voyage disponible";
        $notifType = 'danger';
    } else {
        $notif = "Voyage trouvé";
        $notifType = 'success';
    }

    Yii::$app->response->headers->set('X-Notif', $notif);
    Yii::$app->response->headers->set('X-Notif-Type', $notifType);

    if (Yii::$app->request->isAjax) {
        return $this->renderAjax('recherche-voyage', $viewData);
    }

    return $this->render('recherche-voyage', $viewData);
}



    
    /**
     * Page de profil de l'utilisateur connecté.
     */
    public function actionProfil()
    {
        // On vérifie simplement si l'utilisateur n'est pas "guest"
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        // On récupère Internaute
        $userId = Yii::$app->user->id;
        
        // On récupère toutes les réservations de cet internaute
        $reservations = \app\models\Reservation::find()
            ->where(['voyageur' => $userId])
            ->all();

        return $this->render('profile', [   
            'reservations' => $reservations,
        ]);
    }

    /**
     * Action pour réserver 1 place sur un voyage
     */
    public function actionReserver($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $voyage = \app\models\Voyage::findOne($id); #verifier voyage si il existe
        if (!$voyage) {
            throw new \yii\web\NotFoundHttpException("Voyage introuvable.");
        }

        // Vérifier si il reste de la place ?
        if ($voyage->getPlacesRestantes() > 0) {
            
            $resa = new \app\models\Reservation();
            $resa->voyage = $voyage->id;
            $resa->voyageur = Yii::$app->user->id;
            $resa->nbplaceresa = 1; #reservation automatique pour une personne

            if ($resa->save()) {
                Yii::$app->session->setFlash('success', "Réservation effectuée avec succès !");
            } else {
                Yii::$app->session->setFlash('error', "Erreur lors de la réservation.");
            }

        } else {
            Yii::$app->session->setFlash('error', "Ce voyage est complet.");
        }

        return $this->redirect(['site/profil']);
    }

    # réserver une correspondance (2 voyages)
    
    public function actionReserverCorrespondance($id1, $id2, $nb = 1)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $nb = (int)$nb;
        if ($nb <= 0) $nb = 1;

        $v1 = \app\models\Voyage::findOne((int)$id1);
        $v2 = \app\models\Voyage::findOne((int)$id2);

        if (!$v1 || !$v2) { #si l'un des deux existe pas on stop
            throw new \yii\web\NotFoundHttpException("Voyage(s) introuvable(s).");
        }

        # places restantes pour un voyage
        $placesRestantes = function($voyage) { 
            $reservees = (int) \app\models\Reservation::find()
                ->where(['voyage' => $voyage->id])
                ->sum('nbplaceresa'); #additionner le nombre de place

            return ((int)$voyage->nbplacedispo) - $reservees; #place restant
        };

        if ($placesRestantes($v1) < $nb || $placesRestantes($v2) < $nb) {
            Yii::$app->session->setFlash('error', "Impossible : une des deux étapes n'a plus assez de places.");
            return $this->redirect(['site/recherche-voyage']);
        }

        $transaction = Yii::$app->db->beginTransaction(); #soit faire les deux reservation soit aucun

        try {
            $r1 = new \app\models\Reservation();
            $r1->voyage = $v1->id;
            $r1->voyageur = Yii::$app->user->id;
            $r1->nbplaceresa = $nb;

            $r2 = new \app\models\Reservation();
            $r2->voyage = $v2->id; #pour idintifier celui qui reserve
            $r2->voyageur = Yii::$app->user->id;
            $r2->nbplaceresa = $nb;

            if (!$r1->save() || !$r2->save()) { //si un voyage nest pas enregistrer
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', "Erreur lors de la réservation de la correspondance.");
                return $this->redirect(['site/recherche-voyage']);
            }

            $transaction->commit();
            Yii::$app->session->setFlash('success', "Correspondance réservée avec succès !");
            return $this->redirect(['site/profil']);

        } catch (\Throwable $e) {
            $transaction->rollBack();
            Yii::$app->session->setFlash('error', "Exception : " . $e->getMessage());
            return $this->redirect(['site/recherche-voyage']);
        }
    }

    /**
     * Proposer un voyage (Conducteur).
     */
    public function actionProposerVoyage()
{
    if (Yii::$app->user->isGuest) {
        return $this->redirect(['site/login']);
    }

    $request = Yii::$app->request;

    //  si Ajax => JSON
    if ($request->isAjax) {
        Yii::$app->response->format = Response::FORMAT_JSON;
    }

    // Vérifier que l'utilisateur a un permis
    $user = \app\models\User::findOne(Yii::$app->user->id);
    if (!$user) {
        if ($request->isAjax) {
            Yii::$app->response->statusCode = 400;
            return ['success' => false, 'message' => "Utilisateur introuvable.", 'type' => 'danger'];
        }
         //  flash + redirection vers la page proposer
        Yii::$app->session->setFlash('error', "Utilisateur introuvable.");
        return $this->redirect(['site/proposer-voyage']);
    }
    // Si le permis est vide ou vaut "AUCUN", l'utilisateur ne peut pas proposer de voyage
    $permis = trim((string)$user->permis);
    if ($permis === '' || strtoupper($permis) === 'AUCUN') {
        if ($request->isAjax) {
            Yii::$app->response->statusCode = 400;
            return ['success' => false, 'message' => "Vous devez avoir un permis pour proposer un voyage.", 'type' => 'danger'];
        }
        Yii::$app->session->setFlash('error', "Vous devez avoir un permis pour proposer un voyage.");
        return $this->redirect(['site/proposer-voyage']);
    }

    if ($request->isPost) {
         // On récupère et nettoie les champs envoyés par le formulaire

        $depart = trim((string)$request->post('depart'));
        $arrivee = trim((string)$request->post('arrivee'));
        $distanceSaisie = (int)$request->post('distance');

        $heuredepart = (int)$request->post('heuredepart');
        $nbplacedispo = (int)$request->post('nbplacedispo');
        $tarif = (float)$request->post('tarif');
        $nbbagage = (int)$request->post('nbbagage');
        $contraintes = (string)$request->post('contraintes');

        $idtypev = (int)$request->post('idtypev');
        $idmarquev = (int)$request->post('idmarquev');

        // 1) On tente trajet EXACT avec distance
        $trajet = \app\models\Trajet::find()
            ->where(['ilike', 'depart', $depart])
            ->andWhere(['ilike', 'arrivee', $arrivee])
            ->andWhere(['distance' => $distanceSaisie])
            ->one();

        $messageDistance = null;

        // 2) Si pas trouvé, on tente trajet SANS distance (pour éviter erreur juste parce que distance différente)
        if (!$trajet) {
            $trajet2 = \app\models\Trajet::find()
                ->where(['ilike', 'depart', $depart])
                ->andWhere(['ilike', 'arrivee', $arrivee])
                ->one();

            if ($trajet2) {
                $trajet = $trajet2; // il prend le trajet autorisé
                $messageDistance = "Distance corrigée : trajet autorisé = " . (int)$trajet->distance . " km (vous aviez saisi $distanceSaisie).";
            } else {
                if ($request->isAjax) {
                    Yii::$app->response->statusCode = 400;
                    return [
                        'success' => false,
                        'message' => "Trajet introuvable : $depart → $arrivee (distance $distanceSaisie).",
                        'type' => 'danger',
                    ];
                }
                Yii::$app->session->setFlash('error', "Trajet non autorisé ou inexistant (il doit être pré-défini).");
                return $this->redirect(['site/proposer-voyage']);
            }
        }
         // Champs du formulaire
        $voyage = new \app\models\Voyage();
        $voyage->conducteur = Yii::$app->user->id;
        $voyage->trajet = $trajet->id;

        $voyage->heuredepart = $heuredepart;
        $voyage->nbplacedispo = $nbplacedispo;
        $voyage->tarif = $tarif;
        $voyage->nbbagage = $nbbagage;
        $voyage->contraintes = $contraintes;

        $voyage->idtypev = $idtypev;
        $voyage->idmarquev = $idmarquev;

        if ($voyage->save()) {

             // Si c'est un appel AJAX : on renvoie du JSON 
            if ($request->isAjax) {
                return [
                    'success' => true,
                    'message' => $messageDistance ? ("Voyage publié ! " . $messageDistance) : "Voyage publié ! Redirection...",
                    'type' => $messageDistance ? 'warning' : 'success',
                    'redirect' => \yii\helpers\Url::to(['site/recherche-voyage']),
                ];
            }

            Yii::$app->session->setFlash('success', "Votre voyage a été publié !");
            return $this->redirect(['site/recherche-voyage']);   // Page vers laquelle on veut aller après succès
        }

        //  échec save donc pas enregistrer
        if ($request->isAjax) {
            Yii::$app->response->statusCode = 400;
            return [
                'success' => false,
                'message' => "Erreur lors de la création du voyage.",
                'type' => 'danger',
            ];
        }

        Yii::$app->session->setFlash('error', "Erreur lors de la création du voyage.");
    }

    return $this->render('proposer-voyage');
}

    
}
