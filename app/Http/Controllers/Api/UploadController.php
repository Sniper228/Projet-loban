<?php


namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadRequest;
use App\Models\Company;
use App\Models\Pilote;
use App\Models\Transport;
use App\Models\Vehicle;
use App\Models\VehicleType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileCannotBeAdded;

class UploadController extends Controller
{
    public function upload(
        string $resource,
        string $id,
        string $collection,
        UploadRequest $request
    ): JsonResponse {

        try {
            $model = $this->resolveModel($resource, $id);

            // Gate::authorize('create media', $model);

            $media = $model
                ->addMediaFromRequest('file')
                ->usingName($collection)
                ->toMediaCollection($collection);

            return response()->json([
                'data' => [
                    'type' => 'media',
                    'id' => (string) $media->id,
                    'attributes' => [
                        'url' => $media->getFullUrl(),
                        'collection' => $media->collection_name,
                        'mime' => $media->mime_type,
                        'size' => $media->size,
                    ],
                ],
            ], 201);
        } catch (FileCannotBeAdded $e) {
            return response()->json([
                'errors' => [
                    'file' => [$e->getMessage()],
                ],
            ], 422);
        }
    }

    protected function resolveModel(string $resource, string $id): Model
    {
        return match ($resource) {
            'vehicles' => Vehicle::findOrFail($id),
            'pilotes' => Pilote::findOrFail($id),
            'companies' => Company::findOrFail($id),
            'transports' => Transport::findOrFail($id),
            'vehicle-types' => VehicleType::findOrFail($id),
            default => abort(404, 'Resource not allowed'),
        };
    }
}
// POST /media/patients/12/avatar
// POST /media/vaccinations/44/proof
