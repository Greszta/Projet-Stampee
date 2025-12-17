<?php
namespace App\Controllers;

use App\Models\Mise;
use App\Models\Enchere;
use App\Providers\Auth;
use App\Providers\View;
use App\Providers\Validator;

class MiseController {
    public function store($data = []) {

        if (!isset($_SESSION['user_id'])) {
            return View::redirect('login');
        }

        $enchereModel = new Enchere;
        $enchere = $enchereModel->selectId($data['enchere_id']);

        if (!$enchere) {
            return View::render('error', ['msg' => 'Enchère introuvable']);
        }

        $miseModel = new Mise;
        $lastMise = $miseModel->getLastMise($enchere['id']);

        $min = $enchere['prix_plancher'];
        if ($lastMise) {
            $min = $lastMise['montant'];
        }

        $validator = new Validator;
        $validator->field('montant', $data['montant'])->required()->minValue($min);
        $validator->field('enchere_id', $data['enchere_id'], 'Enchère')->required()->int();
         
        if (!$validator->isSuccess()) {
            return View::render('error', [
                'errors' => $validator->getErrors()
            ]);
        }

        $miseModel->insert([
            'montant' => $data['montant'],
            'enchere_id' => $enchere['id'],
            'user_id' => $_SESSION['user_id']
        ]);

        return View::redirect("enchere/show?id=" . $enchere['id']);
    }
}