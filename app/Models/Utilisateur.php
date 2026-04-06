<?php
class Utilisateur {
    public $id;
    public $nom;
    public $prenom;
    public $email;

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->nom = $data['nom'] ?? '';
        $this->prenom = $data['prenom'] ?? '';
        $this->email = $data['email'] ?? '';
    }
}