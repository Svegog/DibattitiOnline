<?php
class CourseController {
    private $repository;

    public function __construct($repository) {
        $this->repository = $repository;
    }

    public function index() {
        $data = $this->repository->getAll();
        if ($data === null) {
            ResponseHelper::error('Corsi non disponibili', 404);
            return;
        }
        ResponseHelper::json($data, 200);
    }
}