<?php
class VenueRepository {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $result = $this->db->query('SELECT idsede, nomesede FROM sede ORDER BY nomesede');
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
