<?php
namespace App\Service;

use App\Repository\ProductRepository;

class ProductService{
    private $repository;

    public function __construct(ProductRepository $repository)
    {
        $this->repository = $repository;
    }
    public function getTeam(): array{
        return $this->repository->findAll();
    }
}
