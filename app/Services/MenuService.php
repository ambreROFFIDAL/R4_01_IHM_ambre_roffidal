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
        $options = [
            'http' => [
                'method'  => 'POST',
                'header'  => 'Content-Type: application/json',
                'content' => json_encode($data)
            ]
        ];
        $context  = stream_context_create($options);
        return file_get_contents($this->url . "/menus", false, $context);
    }
}