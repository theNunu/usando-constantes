<?php

namespace App\Services;

use App\Repositories\ArticleRepository;

class ArticleService
{
    const TYPE_ID = 14;
    const CODE_SECTION = "actualidad juridica";

    protected $repository;

    public function __construct(ArticleRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function findById($id)
    {
        return $this->repository->findById($id);
    }

    public function create(array $data)
    {
        // dd('llego al servicio');
        // Asignar constantes automáticamente
        $data['type_id'] = self::TYPE_ID;
        $data['code_section'] = self::CODE_SECTION;

        return $this->repository->create($data);
    }

    public function update($id, array $data)
    {
        $data['type_id'] = self::TYPE_ID;
        $data['code_section'] = self::CODE_SECTION;

        return $this->repository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}
