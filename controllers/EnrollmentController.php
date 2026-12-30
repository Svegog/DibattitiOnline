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
        
        $utente = $_SESSION['utente']['idutente'];
        $corso = $_SESSION['utente']['corso'];

        $dataCourse = $this->repository->getUsefulData($idDibattito);
        if ($dataCourse === null) {
            ResponseHelper::error('Dibattito non esistente', 404);
            return;
        }
        if ($this->repository->exists($idDibattito, $utente)) {
            ResponseHelper::error('Utente già iscritto al dibattito', 403);
            return;
        }
        if ($dataCourse['statodibattito'] !== 'aperto') {
            ResponseHelper::error('Dibattito non accessibile', 409);
            return;
        }

        $iscrizioni = $this->repository->countBySide($idDibattito);
        if ($iscrizioni[$schieramento] >= $dataCourse['postidibattito']/2) {
            ResponseHelper::error('Posti non disponibili per lo schieramento scelto', 409);
            return;
        } else if ($dataCourse['tipodibattito'] === 'specifico') {
            if ($corso === null || !$this->repository->isCourseAllowed($idDibattito, $corso)) {
                ResponseHelper::error('Corso di laurea non ammesso al dibattito o non inserito', 409);
                return;
            }
        }
        $this->repository->create($idDibattito, $utente, $schieramento);
        $iscrizioni = $this->repository->countBySide($idDibattito);
        $totale = $iscrizioni['pro'] + $iscrizioni['contro'];
        if ($totale === $dataCourse['postidibattito']) {
            $this->repository->setState($idDibattito, 'completo');
        }
        ResponseHelper::json([
            'dibattito' => $idDibattito,
            'utente' => $utente,
            'schieramento' => $schieramento
        ], 201);
    }

    public function destroy($idDibattito) {
        if (!AccessHelper::requireLogin()) {
            return;
        }
        
        $utente = $_SESSION['utente']['idutente'];

        $dataCourse = $this->repository->getUsefulData($idDibattito);
        if ($dataCourse === null) {
            ResponseHelper::error('Dibattito non esistente', 404);
            return;
        }
        if (!$this->repository->exists($idDibattito, $utente)) {
            ResponseHelper::error('Utente non iscritto al dibattito', 403);
            return;
        }
        if (!in_array($dataCourse['statodibattito'], ['aperto', 'completo'])) {
            ResponseHelper::error('Dibattito non accessibile', 409);
            return;
        }

        $iscrizioni = $this->repository->countBySide($idDibattito);
        $totale = $iscrizioni['pro'] + $iscrizioni['contro'];
        $this->repository->delete($idDibattito, $utente);
        if ($totale === $dataCourse['postidibattito']) {
            $this->repository->setState($idDibattito, 'aperto');
        }
        http_response_code(204);
    }
}