<?php
class CourseController {
    private $repository;

    public function __construct($repository) {
        $this->repository = $repository;
    }

    public function index() {
        ResponseHelper::error('Non implementato', 501);
    }
}