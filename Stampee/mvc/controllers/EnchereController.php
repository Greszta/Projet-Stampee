<?php
namespace App\Controllers;

use App\Models\Enchere;
use App\Models\Timbre;
use App\Models\Image;
use App\Models\Certifie;
use App\Models\Etat;
use App\Models\PaysOrigine;
use App\Models\Mise;
use App\Providers\View;


class EnchereController {
    
    public function index() {
        $enchereModel = new Enchere;
        $timbreModel = new Timbre;
        $imageModel = new Image;
        $miseModel = new Mise;

        $encheres = $enchereModel->select();

        foreach ($encheres as &$enchere) {

            $timbre = $timbreModel->selectId($enchere['timbre_id']);
            $enchere['timbre'] = $timbre;

            $image = $imageModel->getImagePrincipale($enchere['timbre_id']);
            $enchere['image_principale'] = $image ? $image['image_url'] : null;

            $lastMise = $miseModel->getLastMise($enchere['id']);

            if ($lastMise) {
                $enchere['prix_actuel'] = $lastMise['montant'];
            } else {
                $enchere['prix_actuel'] = $enchere['prix_plancher'];
            }
        }

        return View::render("enchere/index", ['encheres' => $encheres]);
    }

    public function show($data = []){
        if(!isset($data['id']) || $data['id'] == null) {
            return View::render('error', ['msg'=>'ID enchère manquant']);
        }
         
        $enchereModel = new Enchere;
        $timbreModel = new Timbre;
        $imageModel = new Image;

        $paysModel = new PaysOrigine;
        $etatModel = new Etat;
        $certifieModel = new Certifie;

        $miseModel = new Mise;

        $enchere = $enchereModel->selectId($data['id']);
            if (!$enchere) {
                return View::render('error', ['msg' => 'Enchère introuvable']);
            }

            $timbre = $timbreModel->SelectId($enchere['timbre_id']);

            $images = $imageModel->SelectWhere('timbre_id', $enchere['timbre_id']);

            $paysData = $paysModel->selectId($timbre['pays_origine_id']);
            $pays = $paysData ? $paysData['pays'] : null;

            $etatData = $etatModel->selectId($timbre['etat_id']);
            $etat = $etatData ? $etatData['etat'] : null;

            $certifieData = $certifieModel->selectId($timbre['certifie_id']);
            $certifie = $certifieData ? $certifieData['certifie'] : null;

            $mises = $miseModel->getByEnchere($enchere['id']);

            $lastMise = $miseModel->getLastMise($enchere['id']);
            $min = $lastMise ? $lastMise['montant'] : $enchere['prix_plancher'];

            $dateFin = new \DateTime($enchere['date_fin']);
            $maintenant = new \DateTime();

            $interval = $maintenant->diff($dateFin);
         
            $joursRestantes = $interval->invert ? 0 : $interval->d;
            $heuresRestantes = $interval->invert ? 0 : $interval->h;
            $minutesRestantes = $interval->invert ? 0 : $interval->m;
            $secondesRestantes = $interval->invert ? 0 : $interval->s;
            return View::render("enchere/show", [
                    'enchere' => $enchere,
                    'timbre'=> $timbre, 
                    'images'=> $images,
                    'pays'=> $pays,
                    'etat'=> $etat,
                    'certifie'=> $certifie,
                    'min' => $min,
                    'mises' => $mises,
                    'tempsRestant' => [
                        'jours' => $joursRestantes,
                        'heures' => $heuresRestantes,
                        'minutes' => $minutesRestantes,
                        'secondes' => $secondesRestantes
                    ]
                ]);
        }
}