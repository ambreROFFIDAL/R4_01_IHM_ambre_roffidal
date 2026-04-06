<?php
class PlatsUtilisateursService {
    private $url;

    public function __construct() {
        $this->url = API_PLAT_USER; // Défini dans config.php
    }

    public function getPlats() {
        $res = file_get_contents($this->url . "/plats");
        return json_decode($res, true);
    }

    public function getPlat($id) {
        $res = file_get_contents($this->url . "/plats/" . $id);
        return json_decode($res, true);
    }
}