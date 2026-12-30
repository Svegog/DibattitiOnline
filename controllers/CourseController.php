<?php
class CourseController {
    private $repository;

    public function __construct($repository) {
        $this->repository = $repository;
    }

    public function index() {
        $data = $this->repository->getAll();
        ResponseHelper::json($data, 200);
    }
}
