<?php
class ApiUtilisateur {
    private $url;

    public function __construct() {
        $this->url = API_PLAT_USER;
    }

    public function getUtilisateurs() {
        $res = file_get_contents($this->url . "/utilisateurs");
        return json_decode($res, true);
    }
}