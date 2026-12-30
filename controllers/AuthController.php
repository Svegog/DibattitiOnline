<?php
// preso dal lab08
class AuthController {
    private $repository;

    public function __construct($repository) {
        $this->repository = $repository;
    }

    public function login() {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_string($data['email'] ?? null) ||
            !is_string($data['password'] ?? null)
        ) {
            ResponseHelper::error('Credenziali non valide', 400);
            return;
        }
        $utente = $this->repository->authenticate($data['email'], $data['password']);
        if (!$utente) {
            ResponseHelper::error('Credenziali non valide', 401);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['utente'] = $utente;
        ResponseHelper::json($utente, 200);
    }

    public function session() {
        ResponseHelper::json($_SESSION['utente'] ?? null);
    }

    public function logout() {
        $_SESSION = [];
        session_destroy();
        http_response_code(204);
    }
}
