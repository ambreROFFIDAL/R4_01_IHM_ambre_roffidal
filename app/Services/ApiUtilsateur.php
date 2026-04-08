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

    public function verifyUser($email, $password) {
        $utilisateurs = $this->getUtilisateurs(); // Ton service qui tape sur le port 3003

        foreach ($utilisateurs as $user) {
            // Dans un vrai projet, on utiliserait password_verify()
            // Ici, on compare directement pour le mock
            if ($user['email'] === $email && $user['password'] === $password) {
                return $user;
            }
        }
        return null;
    }
}