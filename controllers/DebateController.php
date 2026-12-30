<?php
class DebateController {
    private $repository;

    public function __construct($repository) {
        $this->repository = $repository;
    }

    public function index() {
        $stati = ['aperto', 'completo', 'concluso'];
        $idUtente = $_SESSION['utente']['idutente'] ?? 0; // o utente loggato o utente guest
        $dibattiti = $this->repository->getAll($stati, $idUtente); 
        ResponseHelper::json($dibattiti, 200);
    }

    public function show($id) {
        $idUtente = $_SESSION['utente']['idutente'] ?? 0;   
        $dibattito = $this->repository->getById($id, $idUtente);
        $ruolo = $_SESSION['utente']['ruolo'] ?? null;
        if ($dibattito === null || $dibattito['statodibattito'] === 'cancellato') {
            ResponseHelper::error('Dibattito non disponibile', 404);
            return;
        } else if (
            in_array($dibattito['statodibattito'], ['in_attesa', 'rifiutato']) && 
            $idUtente !== $dibattito['idorganizzatore'] &&
            $ruolo !== 'admin') {
                ResponseHelper::error('Dibattito non disponibile', 404);
                return;
        }
        ResponseHelper::json($dibattito, 200);
    }

    public function mine() {
        if (!AccessHelper::requireLogin()) {
            return;
        }
        $idUtente = $_SESSION['utente']['idutente'];
        $dibattiti = $this->repository->getByUser($idUtente);
        ResponseHelper::json($dibattiti, 200);
    }

    public function pending() {
        if (!AccessHelper::requireRole(['admin'])) {
            return;
        }
        $idUtente = $_SESSION['utente']['idutente'];
        $dibattiti = $this->repository->getAll(['in_attesa'], $idUtente); 
        ResponseHelper::json($dibattiti, 200);
    }
}
