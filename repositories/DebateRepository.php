<?php
class DebateRepository {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    private function selectSql() {
        return "SELECT d.iddibattito, d.titolodibattito, d.descrizionedibattito, d.temadibattito,
                       d.datadibattito, d.tipodibattito, d.postidibattito, d.statodibattito,
                       s.nomesede, u.idutente AS idorganizzatore,
                       CONCAT(u.nome, ' ', u.cognome) AS organizzatore,
                       GROUP_CONCAT(c.nomecorso ORDER BY c.nomecorso SEPARATOR ', ') AS corsi,
                       (SELECT COUNT(*) FROM iscrizione i
                         WHERE i.dibattito = d.iddibattito AND i.schieramento = 'pro') AS iscrittipro,
                       (SELECT COUNT(*) FROM iscrizione i
                         WHERE i.dibattito = d.iddibattito AND i.schieramento = 'contro') AS iscritticontro,
                       (SELECT i.schieramento FROM iscrizione i
                         WHERE i.dibattito = d.iddibattito AND i.utente = ?) AS schieramento
                FROM dibattito d
                JOIN sede s ON d.sede = s.idsede
                JOIN utente u ON d.organizzatore = u.idutente
                LEFT JOIN dibattito_ha_corso dc ON d.iddibattito = dc.dibattito
                LEFT JOIN corso c ON dc.corso = c.idcorso";
    } // aiuto AI per query complessa

    private function groupSql() {
        return ' GROUP BY d.iddibattito, d.titolodibattito, d.descrizionedibattito, d.temadibattito,
                          d.datadibattito, d.tipodibattito, d.postidibattito, d.statodibattito,
                          s.nomesede, u.idutente, u.nome, u.cognome';
    }

    public function getAll($stati, $idUtente = 0) {
        $segnaposti = implode(', ', array_fill(0, count($stati), '?'));
        $sql = $this->selectSql() . " WHERE d.statodibattito IN ($segnaposti)"
             . $this->groupSql() . ' ORDER BY d.datadibattito';
        $query = $this->db->prepare($sql);
        $query->bind_param('i' . str_repeat('s', count($stati)), $idUtente, ...$stati);
        $query->execute();
        $dibattiti = $query->get_result()->fetch_all(MYSQLI_ASSOC);
        $query->close();
        return $dibattiti;
    }

    public function getById($id, $idUtente = 0) {
        $sql = $this->selectSql() . ' WHERE d.iddibattito = ?' . $this->groupSql();
        $query = $this->db->prepare($sql);
        $query->bind_param('ii', $idUtente, $id);
        $query->execute();
        $dibattito = $query->get_result()->fetch_assoc();
        $query->close();
        return $dibattito ?: null;
    }

    public function getByUser($idUtente) {
        $sql = $this->selectSql() . ' WHERE d.organizzatore = ?'
             . $this->groupSql() . ' ORDER BY d.datadibattito';
        $query = $this->db->prepare($sql);
        $query->bind_param('ii', $idUtente, $idUtente);
        $query->execute();
        $organizzati = $query->get_result()->fetch_all(MYSQLI_ASSOC);
        $query->close();

        $sql = $this->selectSql() . ' WHERE d.iddibattito IN (SELECT dibattito FROM iscrizione WHERE utente = ?)'
             . $this->groupSql() . ' ORDER BY d.datadibattito';
        $query = $this->db->prepare($sql);
        $query->bind_param('ii', $idUtente, $idUtente);
        $query->execute();
        $iscrizioni = $query->get_result()->fetch_all(MYSQLI_ASSOC);
        $query->close();

        return array('organizzati' => $organizzati, 'iscrizioni' => $iscrizioni);
    }

    public function exists($id) {
        $query = $this->db->prepare('SELECT iddibattito FROM dibattito WHERE iddibattito = ?');
        $query->bind_param('i', $id);
        $query->execute();
        $exists = $query->get_result()->fetch_assoc() !== null;
        $query->close();
        return $exists;
    }

    private function replaceCourses($id, $corsi) {
        $query = $this->db->prepare('DELETE FROM dibattito_ha_corso WHERE dibattito = ?');
        $query->bind_param('i', $id);
        $query->execute();
        $query->close();

        $query = $this->db->prepare('INSERT INTO dibattito_ha_corso (dibattito, corso) VALUES (?, ?)');
        foreach ($corsi as $corso) {
            $query->bind_param('ii', $id, $corso);
            $query->execute();
        }
        $query->close();
    }

    public function create($data) {
        $this->db->begin_transaction();
        try {
            $query = $this->db->prepare("INSERT INTO dibattito (titolodibattito, descrizionedibattito, temadibattito, datadibattito, sede, tipodibattito, postidibattito, statodibattito, organizzatore) VALUES (?, ?, ?, ?, ?, ?, ?, 'in_attesa', ?)");
            $query->bind_param('ssssisii', $data['titolodibattito'], $data['descrizionedibattito'], $data['temadibattito'], $data['datadibattito'], $data['sede'], $data['tipodibattito'], $data['postidibattito'], $data['organizzatore']);
            $query->execute();
            $id = $this->db->insert_id;
            $query->close();
            $this->replaceCourses($id, $data['corsi']);
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function update($id, $data) {
        $query = $this->db->prepare("UPDATE dibattito SET titolodibattito = ?, descrizionedibattito = ?, statodibattito = 'in_attesa' WHERE iddibattito = ?");
        $query->bind_param('ssi', $data['titolodibattito'], $data['descrizionedibattito'], $id);
        $query->execute();
        $query->close();
    }

    public function setState($id, $stato) {
        $query = $this->db->prepare('UPDATE dibattito SET statodibattito = ? WHERE iddibattito = ?');
        $query->bind_param('si', $stato, $id);
        $query->execute();
        $query->close();
    }
}
