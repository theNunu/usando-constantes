<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleRequest;
use App\Services\ArticleService;
use Illuminate\Http\JsonResponse;

class ArticleController extends Controller
{
    protected $service;

    public function __construct(ArticleService $service)
    {
        $this->service = $service;
    }

    public function index(): JsonResponse
    {
        return response()->json($this->service->getAll());
    }

    public function store(ArticleRequest $request): JsonResponse
    {
        $article = $this->service->create($request->validated());
        return response()->json($article, 201);
    }

    public function show($id): JsonResponse
    {
        return response()->json($this->service->findById($id));
    }

    public function update(ArticleRequest $request, $id): JsonResponse
    {
        $article = $this->service->update($id, $request->validated());
        return response()->json($article);
    }

    public function destroy($id): JsonResponse
    {
        $this->service->delete($id);
        return response()->json(['message' => 'Artículo eliminado correctamente']);
    }
}
