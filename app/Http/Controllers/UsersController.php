<?php

namespace App\Http\Controllers;

use App\Enums\User\Role;
use App\Http\Data\UserData;
use App\Jobs\DeleteTempFile;
use App\Services\UserService;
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

/**
 * @group 2.1. Unidades
 */
class UsersController extends Controller
{
    #[DoNotDiscover]
    public function __construct(
        protected UserService $userService,
    )
    {}

    /**
     */
    #[Route(
        uri: '/',
        method: 'get',
        name: 'users.findAll',
        middleware: ['auth:sanctum'],
    )]
    public function findAll(Request $request): JsonResponse {
        $role = $request->user()->roles->first();
        $users = $this->userService->findAll($role);
        return response()->json(UserData::collect($users));
    }

    /**
     * @urlParam {integer} userId required The id of the user
     */
    #[Route(
        uri: '{userId}',
        method: 'get',
        name: 'users.findById',
        middleware: ['auth:sanctum'],
    )]
    #[Where('userId', constraint: '[0-9]+')]
    public function findById(int $userId): JsonResponse {
        $user = $this->userService->findById($userId);
        return response()->json(UserData::from($user));
    }

    /**
     *
     * @bodyParam name string required User name (max 255 chars, auto-uppercased). Example: "Computer Science Department"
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
        uri: 'fromSuperadmin',
        method: 'post',
        name: 'users.createFromSuperadmin',
        middleware: ['auth:sanctum'],
    )]
    public function createFromSuperadmin(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = UserData::validate($data, UserData::createFromSuperadmin());
        $userData = UserData::from($validatedData);
        if($userData->role->value === Role::ESCUELA_ADMIN->value){
            $user = $this->userService->createWithRole($userData);
            return response()->json(UserData::from($user), 201);
        }
        return response()->json([
            'message' => 'Unauthorized: Only ESCUELA_ADMIN role can be created by superadmin'
        ], 401);
    }

    /**
     *
     * @bodyParam name string required User name (max 255 chars, auto-uppercased). Example: "Computer Science Department"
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
        uri: 'fromEscuelaAdmin',
        method: 'post',
        name: 'users.createFromEscuelaAdmin',
        middleware: ['auth:sanctum'],
    )]
    public function createFromEscuelaAdmin(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = UserData::validate($data, UserData::createFromEscuelaAdmin());
        $userData = UserData::from($validatedData);
        if($userData->role === Role::ESCUELA_USER || ($userData->role === Role::UNIDAD_ADMIN && $userData->unit_id)){
            $user = $this->userService->createWithRoleOrUnit($userData);
            return response()->json(UserData::from($user), 201);
        }
        return response()->json([
            'message' => 'Unauthorized: Only ESCUELA_ADMIN role can be created by superadmin'
        ], 401);
    }

    /**
     *
     * @bodyParam name string required User name (max 255 chars, auto-uppercased). Example: "Computer Science Department"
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
        uri: 'fromEscuelaUser',
        method: 'post',
        name: 'users.createFromEscuelaUser',
        middleware: ['auth:sanctum'],
    )]
    public function createFromEscuelaUser(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = UserData::validate($data, UserData::createFromEscuelaUser());
        $userData = UserData::from($validatedData);
        if($userData->role === Role::UNIDAD_ADMIN && $userData->unit_id){
            $user = $this->userService->createWithRoleOrUnit($userData);
            return response()->json(UserData::from($user), 201);
        }
        return response()->json([
            'message' => 'Unauthorized: Only ESCUELA_ADMIN role can be created by superadmin'
        ], 401);
    }

    /**
     *
     * @bodyParam name string required User name (max 255 chars, auto-uppercased). Example: "Computer Science Department"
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
        uri: 'fromUnidadAdmin',
        method: 'post',
        name: 'users.createFromUnidadAdmin',
        middleware: ['auth:sanctum'],
    )]
    public function createFromUnidadAdmin(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = UserData::validate($data, UserData::createFromUnidadAdmin());
        $userData = UserData::from($validatedData);
        $user = $this->userService->create($userData);
        return response()->json(UserData::from($user), 201);
    }

    /**
     *
     * @bodyParam {string} name required Updated user name (max 255 chars, auto-uppercased). Example: "Engineering Department"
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
        uri: '{userId}',
        method: 'patch',
        name: 'users.update',
        middleware: ['auth:sanctum'],
    )]
    #[Where('userId', constraint: '[0-9]+')]
    public function update(int $userId, UserData $userData): JsonResponse {
        $user = $this->userService->update($userId, $userData);
        return response()->json(UserData::from($user));
    }

    /**
     *
     * @urlParam {integer} userId required ID del unidad
     */
    #[Route(
        uri: '{userId}',
        method: 'delete',
        name: 'users.delete',
    )]
    #[Where('userId', constraint: '[0-9]+')]
    public function delete(int $userId): JsonResponse {
        $this->userService->delete($userId);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }

    /**
     * @bodyParam {integer[]} ids required Delete Users. Example: [2,3,4]
     */
    #[Route(
        uri: '/',
        method: 'delete',
        name: 'users.deleteMultiple',
        middleware: ['auth:sanctum'],
    )]
    #[Where('userId', constraint: '[0-9]+')]
    public function deleteMultiple(Request $request): JsonResponse {
        $data = $request->all();
        $validatedData = UserData::validate($data, UserData::deleteMultiple());
        $userData = UserData::from($validatedData);
        $this->userService->deleteMultiple($userData);
        return response()->json(null, Response::HTTP_NO_CONTENT); // 204
    }

    /**
     * @bodyParam file file required Archivo a subir (max. 5MB).
     */
    #[Route(
        uri: 'upload-temp',
        method: 'post',
        name: 'users.uploadTempFile',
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
        name: 'users.uploadFile',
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
}

/*
    #[Route(
        middleware: ['auth:sanctum', 'role:Superadmin'],
        uri: '/:userId',
        method: 'get',
    )]
    #[Where('userId', constraint: '[0-9]+')]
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
