<?php

namespace App\Services;

use App\Models\Cloth;
use App\Repositories\ClothRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ClothService
{
    public function __construct(
        private ClothRepository $repository
    ) {}

    /**
     * Lista todas as roupas com paginação
     */
    public function getAllPaginated(int $perPage = 12)
    {
        return $this->repository->getAllPaginated($perPage);
    }

    /**
     * Busca uma roupa por ID
     */
    public function findById(int $id): ?Cloth
    {
        return $this->repository->findById($id);
    }

    /**
     * Cria uma nova roupa
     */
    public function create(array $data): Cloth
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = $this->uploadImage($data['image']);
        }

        return $this->repository->create($data);
    }

    /**
     * Atualiza uma roupa existente
     */
    public function update(Cloth $cloth, array $data): Cloth
    {
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            // Remove imagem antiga se existir
            if ($cloth->image) {
                $this->deleteImage($cloth->image);
            }
            
            $data['image'] = $this->uploadImage($data['image']);
        }

        return $this->repository->update($cloth, $data);
    }

    /**
     * Deleta uma roupa
     */
    public function delete(Cloth $cloth): bool
    {
        if ($cloth->image) {
            $this->deleteImage($cloth->image);
        }

        return $this->repository->delete($cloth);
    }

    /**
     * Upload de imagem
     */
    private function uploadImage(UploadedFile $file): string
    {
        return $file->store('clothes', 'public');
    }

    /**
     * Remove imagem do storage
     */
    private function deleteImage(string $path): bool
    {
        return Storage::disk('public')->delete($path);
    }
}
