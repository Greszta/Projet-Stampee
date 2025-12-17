<?php
namespace App\Providers;

class Validator {
    private $errors = array();
    private $key;
    private $value;
    private $name;
    
    public function field($key, $value, $name = null){
        $this->key = $key;
        $this->value = $value;
        if($name == null){
            $this->name = ucfirst($key);
        }else{
            $this->name = ucfirst($name);
        }
        return $this;
    }
    
    //regles
    public function required(){
        if(empty($this->value)){
            $this->errors[$this->key]="$this->name est requis.";
        }
        return $this;
    }
    
    public function max($length){
        if(strlen($this->value) > $length){
            $this->errors[$this->key]="$this->name doit être $length caractere.";
        }
        return $this;
    }
    
    public function min($length){
        if(strlen($this->value) < $length){
            $this->errors[$this->key]="$this->name doit être $length caractere.";
        }
        return $this;
    }
    
    public function int(){
        if(!filter_var($this->value, FILTER_VALIDATE_INT)){
            $this->errors[$this->key]="$this->name must be a interger";
        }
        return $this;
    }

    public function email() {
        if (!empty($this->value) && !filter_var($this->value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$this->key]="Invalid $this->name format.";
        }
        return $this;
    }
    
    public function unique($model){
        $model = 'App\\Models\\'.$model;
        $model = new $model;
        $unique = $model->unique($this->key, $this->value);
        if($unique){
            $this->errors[$this->key]="$this->name doit être unique.";
        }
        return $this;
    }

    public function minValue($min){
        if(!is_numeric($this->value) || $this->value < $min) {
            $this->errors[$this->key]="$this->name doit être superieur à $min.";
        }
        return $this;
    }

    //regles fin
    
    public function isSuccess(){
        if(empty($this->errors)) return true;
    }
    
    public function getErrors(){
        if(!$this->isSuccess()) return $this->errors;
    }
}

?>