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
        $query = $this->db->prepare('INSERT INTO iscrizione (dibattito, utente, schieramento)
            VALUES (?, ?, ?)');
        $query->bind_param('iis', $idDibattito, $idUtente, $schieramento);
        $query->execute();
        // aggiungere qualcosa? magari affect_rows? da vedere
    }

    public function delete($idDibattito, $idUtente) {
        $query = $this->db->prepare('DELETE FROM iscrizione WHERE dibattito = ? AND utente = ?');
        $query->bind_param('ii', $idDibattito, $idUtente);
        $query->execute();
    }
}
