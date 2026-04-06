<?php
class Plat {
    public $id;
    public $nom;
    public $description;
    public $prix;

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->nom = $data['nom'] ?? '';
        $this->description = $data['description'] ?? '';
        $this->prix = $data['prix'] ?? 0;
    }
}