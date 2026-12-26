<?php
class EnrollmentRepository {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function exists($idDibattito, $idUtente) {
        // TODO
        return false;
    }

    public function countBySide($idDibattito) {
        // TODO
        return array('pro' => 0, 'contro' => 0);
    }

    public function create($idDibattito, $idUtente, $schieramento) {
        // TODO
    }

    public function delete($idDibattito, $idUtente) {
        // TODO, NON REALE DELETE, impostiamo solo il flag a "cancellato"
    }
}
