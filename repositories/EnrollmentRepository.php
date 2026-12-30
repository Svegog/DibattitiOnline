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
    }

    public function delete($idDibattito, $idUtente) {
        $query = $this->db->prepare('DELETE FROM iscrizione WHERE dibattito = ? AND utente = ?');
        $query->bind_param('ii', $idDibattito, $idUtente);
        $query->execute();
    }

    public function getUsefulData($idDibattito) {
        $query = $this->db->prepare('SELECT tipodibattito, postidibattito, statodibattito 
            FROM dibattito 
            WHERE iddibattito = ?'
        );
        $query->bind_param('i', $idDibattito);
        $query->execute();
        return $query->get_result()->fetch_assoc();
    }

    public function isCourseAllowed($idDibattito, $idCorso) {
        $query = $this->db->prepare('SELECT 1 FROM dibattito_ha_corso
            WHERE dibattito = ? AND corso = ?'
        );
        $query->bind_param('ii', $idDibattito, $idCorso);
        $query->execute();
        $result = $query->get_result()->fetch_assoc();
        return !empty($result);
    }

    public function setState($idDibattito, $stato) {
        $query = $this->db->prepare('UPDATE dibattito SET statodibattito = ? WHERE iddibattito = ?');
        $query->bind_param('si', $stato, $idDibattito);
        $query->execute();
        $query->close();
    }
}
