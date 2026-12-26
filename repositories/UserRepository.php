<?php
class UserRepository {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function authenticate($email, $password) {
        $query = $this->db->prepare(
            'SELECT idutente, email, password, nome, cognome, matricola, corso, ruolo
            FROM utente
            WHERE email = ? AND attivo = 1');
        $query->bind_param('s', $email);
        $query->execute();
        $utente = $query->get_result()->fetch_assoc();

        if (empty($utente) || !password_verify($password, $utente['password'])) {
            return null;
        }

        unset($utente['password']);
        return $utente;
    }

    public function getAll() {
        $result = $this->db->query('SELECT idutente, email, nome, cognome, matricola, corso, ruolo, attivo FROM utente ORDER BY nome');
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $query = $this->db->prepare(
            'SELECT email, nome, cognome, matricola, corso, ruolo 
            FROM utente  
            WHERE idutente = ?');
        $query->bind_param('i', $id);
        $query->execute();
        return $query->get_result()->fetch_assoc();
    }

    public function update($id, $data) {
        $query = $this->db->prepare(
            'UPDATE utente
            SET ruolo = ?, attivo = ?
            WHERE idutente = ?');
        $query->bind_param("sii", $data['ruolo'], $data['attivo'], $id);
        $query->execute();
        // return $query->affected_rows ? vediamo dopo 
        // ricordare in UserController::update:
        // controllo di valori di ruolo
        // controllo di valori di attivo
        // controllo di utente presente con affected rows
    }
}
