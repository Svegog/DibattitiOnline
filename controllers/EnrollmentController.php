<?php
class EnrollmentController {
    private $repository;

    public function __construct($repository) {
        $this->repository = $repository;
    }

    public function store($idDibattito) {
        if (!AccessHelper::requireLogin()) {
            return;
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        $schieramento = $data['schieramento'] ?? null;
        if (!in_array($schieramento, ['pro', 'contro'], true)) {
            ResponseHelper::error('Valore di schieramento non valido', 400);
            return;
        }
        
        $idUtente = $_SESSION['idUtente']['idutente'];
        $corso = $_SESSION['idUtente']['corso'];

        $dibattito = $this->repository->getUsefulData($idDibattito);
        if ($dibattito === null) {
            ResponseHelper::error('Dibattito non esistente', 404);
            return;
        }
        if ($this->repository->exists($idDibattito, $idUtente)) {
            ResponseHelper::error('Utente già iscritto al dibattito', 409);
            return;
        }
        if ($dibattito['statodibattito'] !== 'aperto') {
            ResponseHelper::error('Dibattito non accessibile', 409);
            return;
        }

        $iscrizioni = $this->repository->countBySide($idDibattito);
        if ($iscrizioni[$schieramento] >= $dibattito['postidibattito']/2) {
            ResponseHelper::error('Posti non disponibili per lo schieramento scelto', 409);
            return;
        } else if ($dibattito['tipodibattito'] === 'specifico' && 
            ($corso === null || !$this->repository->isCourseAllowed($idDibattito, $corso))) {
            ResponseHelper::error('Corso di laurea non ammesso al dibattito o non inserito', 403);
            return;
        }
        $this->repository->create($idDibattito, $idUtente, $schieramento);
        $iscrizioni = $this->repository->countBySide($idDibattito);
        $totale = $iscrizioni['pro'] + $iscrizioni['contro'];
        if ($totale === $dibattito['postidibattito']) {
            $this->repository->setState($idDibattito, 'completo');
        }
        ResponseHelper::json([
            'dibattito' => $idDibattito,
            'idUtente' => $idUtente,
            'schieramento' => $schieramento
        ], 201);
    }

    public function destroy($idDibattito) {
        if (!AccessHelper::requireLogin()) {
            return;
        }
        
        $idUtente = $_SESSION['idUtente']['idutente'];

        $dibattito = $this->repository->getUsefulData($idDibattito);
        if ($dibattito === null) {
            ResponseHelper::error('Dibattito non esistente', 404);
            return;
        }
        if (!$this->repository->exists($idDibattito, $idUtente)) {
            ResponseHelper::error('Utente non iscritto al dibattito', 404);
            return;
        }
        if (!in_array($dibattito['statodibattito'], ['aperto', 'completo'])) {
            ResponseHelper::error('Dibattito non accessibile', 409);
            return;
        }

        $this->repository->delete($idDibattito, $idUtente);
        if ($dibattito['statodibattito'] === 'completo') {
            $this->repository->setState($idDibattito, 'aperto');
        }
        http_response_code(204);
    }
}