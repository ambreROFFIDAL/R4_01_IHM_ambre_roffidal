<?php
class CommandeService {
    private $url = "http://localhost:3005";

    public function getCommandes() {
        $json = file_get_contents($this->url . "/commandes");
        $data = json_decode($json, true);
        return $data;
    }

    public function saveCommande($data) {
        $ch = curl_init($this->url . "/commandes");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }
}