<?php
class UserController {
    private $repository;

    public function __construct($repository) {
        $this->repository = $repository;
    }

    public function index() {
        if (!AccessHelper::requireRole(['admin'])) {
            return;
        }
        $data = $this->repository->getAll();
        if ($data === null) {
            ResponseHelper::error('Utenti non disponibili', 404);
            return;
        }
        ResponseHelper::json($data, 200);
    }

    public function update($id) {
        if (!AccessHelper::requireRole(['admin'])) {
            return;
        }
        $data = json_decode(file_get_contents('php://input'), true);
        if ($data === null) {
            ResponseHelper::error('Risorsa inviata non presente', 400);
            return;
        } 
        $ruolo = $data['ruolo'] ?? null;
        $attivo = $data['attivo'] ?? null;
        if (!in_array($ruolo, ['organizzatore', 'partecipante', 'admin'], true) || 
            !in_array($attivo, [0, 1], true)
        ) {
            ResponseHelper::error('Dati inviati non corretti', 400);
            return;
        }

        if ($_SESSION['utente']['idutente'] === $id) {
            ResponseHelper::error('Modificare il proprio stato di admin è 
                proibito per motivi di entropia! (Errore reale: Impossibile 
                modificare il proprio stato di admin)', 409);
            return;
        }

        $utente = $this->repository->getById($id);
        if ($utente === null) {
            ResponseHelper::error('Utente non presente', 404);
            return;
        }
        $this->repository->update($id, $data);
        http_response_code(204);
    }
}
