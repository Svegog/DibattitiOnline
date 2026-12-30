<?php
class AccessHelper {
    public static function requireLogin() {
        if (!isset($_SESSION["utente"])) {
            ResponseHelper::error('Devi effettuare il login', 401);
            return false;
        }
        return true;
    }

    public static function requireRole($ruoli) {
        if (!self::requireLogin()) {
            return false;
        }
        $utente = $_SESSION['utente'];
        if (!in_array($utente['ruolo'], $ruoli)) {
            ResponseHelper::error('Non possiedi autorizzazione corretta', 403);
            return false;
        }
        return true;
    }
}
