<?php
class MenuService {
    private $url;

    public function __construct() {
        $this->url = API_MENUS;
    }

    public function getMenus() {
        $res = file_get_contents($this->url . "/menus");
        return json_decode($res, true);
    }

    public function saveMenu($data) {
        $ch = curl_init($this->url . "/menus");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }
}