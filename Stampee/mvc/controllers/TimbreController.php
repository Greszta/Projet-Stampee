<?php
namespace App\Controllers;

use App\Models\Timbre;
use App\Models\Certifie;
use App\Models\Etat;
use App\Models\PaysOrigine;
use App\Models\User;
use App\Models\Image;

use App\Providers\Auth;
use App\Providers\View;
use App\Providers\Validator;

class TimbreController {

    public function __construct(){
        Auth::session();
    }

    public function index($data = []) {
        $imageModel = new Image;
        $timbre = new Timbre;
        $timbres = $timbre->selectWhere('user_id', $_SESSION['user_id']);

        foreach ($timbres as &$timbre) {
            $image = $imageModel->getImagePrincipale($timbre['id']);
            $timbre['image_principale'] = $image ? $image['image_url'] : null;
        }
        return View::render("timbre/index", ['timbres' => $timbres]);
}

    public function show($data = []){
        if(isset($data['id']) && $data['id']!=null){
            $timbre = new Timbre;
            $selectId = $timbre->selectId($data['id']);
            if($selectId){
                
                $pays_origine_id =  $selectId['pays_origine_id'];
                
                $pays_origine = new PaysOrigine;
                $selectPays_origine = $pays_origine->selectId($pays_origine_id);
                if($selectPays_origine){
                    $pays_origine = $selectPays_origine['pays'];
                }else{
                    $pays_origine = null;
                }
                
                $etat_id =  $selectId['etat_id'];
                
                $etat = new Etat;
                $selectEtat = $etat->selectId($etat_id);
                if($selectEtat){
                    $etat = $selectEtat['etat'];
                }else{
                    $etat = null;
                }
                
                $certifie_id =  $selectId['certifie_id'];
                
                $certifie = new Certifie;
                $selectCertifie = $certifie->selectId($certifie_id);
                if($selectCertifie){
                    $certifie = $selectCertifie['certifie'];
                }else{
                    $certifie = null;
                }

                    $imageModel = new Image;
                    $images = $imageModel->selectWhere('timbre_id', $selectId['id']);
                
                return View::render("timbre/show", [
                    'timbre' => $selectId,
                    'pays'=> $pays_origine, 
                    'etat'=> $etat,
                    'certifie'=> $certifie,
                    'images'=> $images]);
            }else{
                return View::render('error', ['msg'=>'Timbre not found!']);
            }
            
        }else{
            return View::render('error', ['msg'=>'404 page not found!']);
        }
    }

    public function create(){
        $pays_origine = new PaysOrigine;
        $selectPays = $pays_origine->select('pays');
        
        $etat = new Etat;
        $selectEtat = $etat->select('etat');
        
        $certifie = new Certifie;
        $selectCertifie = $certifie->select('certifie');
        
        return View::render('timbre/create', ['pays'=>$selectPays, 'etats'=>$selectEtat, 'certifies'=>$selectCertifie]);
    }

    public function store($data){
        $validator = new Validator;
        $validator->field('nom', $data['nom'])->required();
        $validator->field('pays_origine_id', $data['pays_origine_id'], 'Pays')->required()->int();
        $validator->field('etat_id', $data['etat_id'], 'Etat')->required()->int();
        $validator->field('certifie_id', $data['certifie_id'], 'Certife')->required()->int();
        
        if($validator->isSuccess()){
            
            $data['user_id'] = $_SESSION['user_id'];

            $timbre = new Timbre;
            $insert = $timbre->insert($data);
            return View::redirect('timbre/createImage?id='. $insert);
        }else{
            $errors = $validator->getErrors();
            
                $pays_origine = new PaysOrigine;
        $selectPays = $pays_origine->select('pays');
        
        $etat = new Etat;
        $selectEtat = $etat->select('etat');
        
        $certifie = new Certifie;
        $selectCertifie = $certifie->select('certifie');
        
        return View::render('timbre/create', ['errors'=>$errors, 'pays'=>$selectPays, 'etats'=>$selectEtat, 'certifies'=>$selectCertifie, 'timbre'=>$data]);
        }
    }

    public function createImage() {
    if(isset($_GET['id'])) {
        $timbreId = $_GET['id'];
        $timbre = (new Timbre())->selectId($timbreId);
        if($timbre){
            return View::render("timbre/createImage", ['timbre' => $timbre]);
        } else {
            return View::render('error', ['msg'=>'Timbre not found']);
        }
    } else {
        return View::render('error', ['msg'=>'ID manquant']);
    }
}

public function storeImage($data) {
    $timbre_id = $data['timbre_id'] ?? null;

    if (!$timbre_id) {
        return View::render('error', ['msg' => 'ID timbre manquant']);
    }

    $imageModel = new Image;

    $baseDir = 'uploads/timbres/' . intval($timbre_id) . '/';
    if (!is_dir($baseDir)) {
        mkdir($baseDir, 0755, true);
    }

    if (!empty($_FILES['image_principale']['name'])) {
        $this->uploadImage(
            $_FILES['image_principale'],
            $baseDir,
            'principale',
            $timbre_id,
            $imageModel
        );
    }

    if (!empty($_FILES['images_supplementaires']['name'][0])) {
        foreach ($_FILES['images_supplementaires']['tmp_name'] as $key => $tmp) {
            $file = [
                'name' => $_FILES['images_supplementaires']['name'][$key],
                'tmp_name' => $tmp
            ];

            $this->uploadImage(
                $file,
                $baseDir,
                'supplementaires',
                $timbre_id,
                $imageModel
            );
        }
    }
     return View::redirect('timbre/show?id=' . $timbre_id);
}

private function uploadImage($file, $dir, $type, $timbre_id, $imageModel) {
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ext, $allowed)) {
        return;
    }

    $filename = ($type === 'principale')
        ? 'principale.' . $ext
        : uniqid('sup_') . '.' . $ext;

    $path = $dir . $filename;

    if (move_uploaded_file($file['tmp_name'], $path)) {
        $imageModel->insert([
            'image_url' => $path,
            'type' => $type,
            'timbre_id' => $timbre_id
        ]);
        }
    }

    public function delete($data){
        $timbre = new Timbre;
        $delete = $timbre->delete($data['id']);
        if($delete){
            return View::redirect('timbres');
        }else{ 
            return View::render('error', ['msg'=>'Could not delete!']);
        }
    }
}