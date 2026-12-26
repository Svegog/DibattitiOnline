<?php
class CourseRepository {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll() {
        $result = $this->db->query('SELECT idcorso, nomecorso FROM corso ORDER BY nomecorso');
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
