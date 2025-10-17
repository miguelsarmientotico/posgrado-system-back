<?php

namespace App\Http\Controllers;

use App\Http\Data\UnitData;
use App\Imports\UnitsImport;
use App\Jobs\DeleteTempFile;
use App\Services\UnitService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Spatie\RouteDiscovery\Attributes\DoNotDiscover;
use Spatie\RouteDiscovery\Attributes\Route;
use Spatie\RouteDiscovery\Attributes\Where;
use Illuminate\Support\Str;
use Knuckles\Scribe\Attributes\Authenticated;
use Knuckles\Scribe\Attributes\BodyParam;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Unauthenticated;
use Knuckles\Scribe\Attributes\UrlParam;
use Maatwebsite\Excel\Facades\Excel;

/**
 * @group 2.1. Unidades
 */
class UnitController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected UnitService $unitService,
    )
    {}

    /**
     */
    #[Route(
        uri: '/',
        method: 'get',
        name: 'unit.findAll',
        middleware: ['auth:sanctum'],
    )]
    public function findAll(): JsonResponse {
        $units = $this->unitService->findAll();
        return response()->json(UnitData::collect($units));
    }

    /**
     * @urlParam {integer} unitId required The id of the unit
     */
    #[Route(
        uri: '{unitId}',
        method: 'get',
        name: 'unit.findById',
        middleware: ['auth:sanctum'],
    )]
    #[Where('unitId', constraint: '[0-9]+')]
    public function findById(int $unitId): JsonResponse {
        $unit = $this->unitService->findById($unitId);
        return response()->json(UnitData::from($unit));
    }

    /**
     *
     * @bodyParam name string required Unit name (max 255 chars, auto-uppercased). Example: "Computer Science Department"
     *
     * @response 201 {
     *   "id": 1,
     *   "name": "COMPUTER SCIENCE DEPARTMENT",
     *   "created_at": "2024-05-20T12:00:00Z"
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "name": ["The name field is required."]
     *   }
     * }
     */
    #[Route(
        uri: '/',
        method: 'post',
        name: 'unit.create',
        middleware: ['auth:sanctum'],
    )]
    public function create(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = UnitData::validate($data, UnitData::create());
        $unitData = UnitData::from($validatedData);
        $unit = $this->unitService->create($unitData);
        return response()->json(UnitData::from($unit), 201);
    }

    /**
     *
     * @bodyParam {string} name required Updated unit name (max 255 chars, auto-uppercased). Example: "Engineering Department"
     *
     * @response 200 {
     *   "id": 1,
     *   "name": "ENGINEERING DEPARTMENT",
     *   "updated_at": "2024-05-21T09:30:00Z"
     * }
     *
     * @response 422 {
     *   "message": "Validation errors",
     *   "errors": {
     *     "name": ["The name field is required."],
     *     "created_at": ["The created at field is prohibited."]
     *   }
     * }
     */
    #[Route(
        uri: '{unitId}',
        method: 'patch',
        name: 'unit.update',
        middleware: ['auth:sanctum'],
    )]
    #[Where('unitId', constraint: '[0-9]+')]
    public function update(int $unitId, UnitData $unitData): JsonResponse {
        $unit = $this->unitService->update($unitId, $unitData);
        return response()->json(UnitData::from($unit));
    }

    /**
     *
     * @urlParam {integer} unitId required ID del unidad
     */
    #[Route(
        uri: '{unitId}',
        method: 'delete',
        name: 'unit.delete',
    )]
    #[Where('unitId', constraint: '[0-9]+')]
    public function delete(int $unitId): JsonResponse {
        $this->unitService->delete($unitId);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }

    /**
     * @bodyParam {integer[]} ids required Delete Units. Example: [2,3,4]
     */
    #[Route(
        uri: '/',
        method: 'delete',
        name: 'unit.deleteMultiple',
        middleware: ['auth:sanctum'],
    )]
    #[Where('unitId', constraint: '[0-9]+')]
    public function deleteMultiple(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = UnitData::validate($data, UnitData::deleteMultiple());
        $unitData = UnitData::from($validatedData);
        $this->unitService->deleteMultiple($unitData);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }

    /**
     * @bodyParam file file required Archivo a subir (max. 5MB).
     */
    #[Route(
        uri: 'upload-temp',
        method: 'post',
        name: 'unit.uploadTempFile',
        middleware: ['auth:sanctum'],
    )]
    public function uploadTempFile(Request $request): JsonResponse {
        $request->validate(['file' => 'required|file']);
        /** @var UploadedFile $file */
        $file = $request->file('file');
        $tempFileName = 'temp/' . (string)Str::uuid7() . '.' . $file->extension();
        Storage::disk('public')->put($tempFileName, file_get_contents($file->getRealPath()));
        $url = asset(Storage::url($tempFileName));
        DeleteTempFile::dispatch($tempFileName)
            ->delay(now()->addMinutes(5));
        return response()->json([
            'url' => $url,
            'path' => $tempFileName,
        ], 201);
    }

    /**
     * @bodyParam {string} file_path required Subir al sistema. Example: /tmp/phpkuqid5q3b550blhrUHd
     */
    #[Route(
        uri: 'upload',
        method: 'post',
        name: 'unit.uploadFile',
        middleware: ['auth:sanctum'],
    )]
    public function uploadFile(Request $request): JsonResponse {
        /** @var UploadedFile $file */
        $extension = $request->file('photo')->extension();
        $path = $request->photo->storeAs('test/test',(string)Str::uuid7().'.'.$extension, 'local');
        return response()->json([
            'path' => $path,
        ], 201);
    }

    /**
     * @bodyParam file file required Archivo a subir (max. 5MB).
     */
    #[Route(
        uri: 'import',
        method: 'post',
        name: 'unit.import',
        middleware: ['auth:sanctum'],
    )]
    public function import(Request $request): JsonResponse {
        $request->validate(['file' => 'required|file']);
        /** @var UploadedFile $file */
        $file = $request->file('file');
        $tempFileName = 'temp/' . (string)Str::uuid7() . '.' . $file->extension();
        Storage::disk('public')->put($tempFileName, file_get_contents($file->getRealPath()));
        $url = asset(Storage::url($tempFileName));
        Excel::import(new UnitsImport, $tempFileName, 'public');
        DeleteTempFile::dispatch($tempFileName)
            ->delay(now()->addMinutes(5));
        return response()->json([
            'url' => $url,
            'path' => $tempFileName,
        ], 201);
    }
}

/*
    #[Route(
        middleware: ['auth:sanctum', 'role:Superadmin'],
        uri: '/:unitId',
        method: 'get',
    )]
    #[Where('unitId', constraint: '[0-9]+')]
*/
/*
use Illuminate\Support\Facades\Storage;

public function moverArchivoAPrivado()
{
    $archivoOrigen = 'uploads/imagen.jpg'; // Ruta en 'public'
    $rutaDestino = 'backups/' . basename($archivoOrigen);

    // Verificar si el archivo existe en 'public'
    if (!Storage::disk('public')->exists($archivoOrigen)) {
        return response()->json(['error' => 'El archivo no existe en public'], 404);
    }

    // Mover el archivo
    $contenido = Storage::disk('public')->get($archivoOrigen);
    Storage::disk('local')->put($rutaDestino, $contenido);

    // Opcional: Eliminar el original de 'public' (si ya no se necesita)
    // Storage::disk('public')->delete($archivoOrigen);

    return response()->json([
        'mensaje' => 'Archivo movido a local',
        'ruta' => $rutaDestino,
    ]);
}
*/
