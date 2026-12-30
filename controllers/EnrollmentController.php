<?php
class EnrollmentController {
    private $repository;

    public function __construct($repository) {
        $this->repository = $repository;
    }

    public function store($idDibattito) {
        if (!AccessHelper::requireLogin()) {
            return;
        }
    }

    public function destroy($idDibattito) {
        if (!AccessHelper::requireLogin()) {
            return;
        }
    }
}