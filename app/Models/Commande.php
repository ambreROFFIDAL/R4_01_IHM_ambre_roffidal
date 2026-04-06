<?php
class Commande {
    public $id;
    public $id_abonne;
    public $menus = [];
    public $date_commande;
    public $date_livraison;
    public $adresse_livraison;
    public $prix_total;

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->id_abonne = $data['id_abonne'] ?? null;
        $this->menus = $data['menus'] ?? [];
        $this->date_commande = $data['date_commande'] ?? '';
        $this->date_livraison = $data['date_livraison'] ?? '';
        $this->adresse_livraison = $data['adresse_livraison'] ?? '';
        $this->prix_total = $data['prix_total'] ?? 0;
    }
}