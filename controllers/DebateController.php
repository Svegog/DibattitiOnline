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

    public function changeState($id) {
        if (!AccessHelper::requireRole(['admin'])) {
            return;
        }        

        $idUtente = $_SESSION['utente']['idutente'];
        $data = json_decode(file_get_contents('php://input'), true);
        $stato = $data['stato'] ?? null;
        if (!in_array($stato, ['aperto', 'rifiutato'], true)) {
            ResponseHelper::error('Opzione non valida', 400);
            return;
        }
        $dibattito = $this->repository->getById($id, $idUtente);
        if ($dibattito === null) {
            ResponseHelper::error('Dibattito non esistente', 404);
            return;
        } else if ($dibattito['statodibattito'] !== 'in_attesa') {
            ResponseHelper::error('Dibattito già valutato', 409);
            return;
        }
        $this->repository->setState($id, $stato);
        http_response_code(204);
    }

    private function readBody() {
        $data = json_decode(file_get_contents('php://input'), true);
        $titolo = $data['titolodibattito'] ?? null;
        $descrizione = $data['descrizionedibattito'] ?? null;
        $tema = $data['temadibattito'] ?? null;
        $dataOra = $data['datadibattito'] ?? null;
        $sede = $data['sede'] ?? null;
        $tipo = $data['tipodibattito'] ?? null;
        $posti = $data['postidibattito'] ?? null;
        $corsi = $data['corsi'] ?? null;
    
        if (!is_string($titolo) || trim($titolo) === '' || mb_strlen($titolo) > 100 || 
            !is_string($descrizione) || trim($descrizione) === '' ||
            !is_string($tema) || trim($tema) === '' || mb_strlen(trim($tema)) < 10 || mb_strlen($tema) > 255 ||
            !is_string($dataOra) ||
            !is_int($sede) ||
            !in_array($tipo, ['generale', 'specifico'], true) ||
            !is_int($posti) || !in_array($posti, [2, 4, 6, 8])
        ) {
            ResponseHelper::error('Valori non validi', 400);
            return;
        }
        if ($tipo === 'generale') {
            $data['corsi'] = [];
        } else {
            if (!is_array($corsi) || $corsi === []) {
                ResponseHelper::error('Corsi non presenti', 400);
                return;
            }
            foreach ($corsi as $corso) {
                if (!is_int($corso)) {
                    ResponseHelper::error('Valore del corso non accettato', 400);
                    return;
                }
            }
        }
        $quando = DateTime::createFromFormat('Y-m-d\TH:i', $dataOra);
        if ($quando === false || $quando <= new DateTime()) {
            ResponseHelper::error('Data errata', 400);
            return;
        }
        $data['titolodibattito'] = trim($titolo);
        $data['descrizionedibattito'] = trim($descrizione);
        $data['temadibattito'] = trim($tema);
        $data['datadibattito'] = $quando->format('Y-m-d H:i:s');
        return $data;
    }

    public function store() {
        // TODO: solo organizzatore, stato iniziale in attesa (il tema lo valuta l'admin)
        ResponseHelper::error('Non implementato', 501);
    }

    public function update($id) {
        // TODO: solo l'organizzatore del dibattito (403 se non e' il proprietario)
        // TODO: solo titolo e descrizione (non il tema), poi torna in attesa di approvazione
        ResponseHelper::error('Non implementato', 501);
    }

    public function destroy($id) {
        if (!AccessHelper::requireRole(['admin'])) {
            return;
        }

        $dibattito = $this->repository->getById($id);
        if ($dibattito === null) {
            ResponseHelper::error('Dibattito non esistente', 404);
            return;
        }  
        $this->repository->setState($id, 'cancellato');
        http_response_code(204);
    }
}
