<?php
class Menu {
    public $id;
    public $nom_createur;
    public $date_creation;
    public $plats = []; // Liste d'objets Plat

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->nom_createur = $data['nom_createur'] ?? '';
        $this->date_creation = $data['date_creation'] ?? '';
        $this->plats = $data['plats'] ?? [];
    }
}