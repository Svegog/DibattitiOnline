<?php
class EnrollmentRepository {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function exists($idDibattito, $idUtente) {
        $query = $this->db->prepare('SELECT * FROM iscrizione WHERE dibattito = ? AND utente = ?');
        $query->bind_param('ii', $idDibattito, $idUtente);
        $query->execute();
        $result = $query->get_result()->fetch_assoc();
        return !empty($result);
    }

    public function countBySide($idDibattito) {
        $query = $this->db->prepare('SELECT schieramento, COUNT(schieramento) AS numeroPerSchieramento 
            FROM iscrizione 
            WHERE dibattito = ?
            GROUP BY schieramento');
        $query->bind_param('i', $idDibattito);
        $query->execute();
        $result = $query->get_result();
        $pro = 0;
        $contro = 0;
        while ($riga = $result->fetch_assoc()) {
            $check = $riga['schieramento'];
            if ($check == 'pro') {
                $pro = $riga['numeroPerSchieramento'];
            } else {
                $contro = $riga['numeroPerSchieramento'];
            }
        }
        return array('pro' => $pro, 'contro' => $contro);
    }

    public function create($idDibattito, $idUtente, $schieramento) {
        // TODO
    }

    public function delete($idDibattito, $idUtente) {
        // TODO, DELETE REALE
    }
}
