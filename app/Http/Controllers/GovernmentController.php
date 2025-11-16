<?php
namespace App\Http\Controllers;

use App\Aspects\RoleRequired;
use App\Http\Requests\CreateGovernmentRequest;
use App\Http\Requests\UpdateGovernmentRequest;
use App\Models\Government;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

#[RoleRequired('admin')]
class GovernmentController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 1,
            'data' => Government::all(),
        ]);
    }

    public function show($id): JsonResponse
    {
        $agency = Government::find($id);

        if (!$agency) {
            return response()->json([
                'status' => 0,
                'message' => 'Government agency not found'
            ], 404);
        }

        return response()->json([
            'status' => 1,
            'data' => $agency,
        ]);
    }

    public function store(CreateGovernmentRequest $request): JsonResponse
    {
        $agency = Government::create($request->validated());

        return response()->json([
            'status' => 1,
            'message' => 'Government agency created successfully ',
            'data' => $agency,
        ], 201);
    }

    /**
     * @throws ValidationException
     */
    public function update(UpdateGovernmentRequest $request, $id): JsonResponse
    {
        $agency = Government::find($id);

        if (!$agency) {
            return response()->json([
                'status' => 0,
                'message' => 'Government agency not found'
            ], 404);
        }

        $agency->update([
                'name'=> $request->name,
                'contact_email'=> $request->contact_email,
                'description' => $request->description,
                'governorate' => $request->governorate,
                'is_active' => $request->is_active,
            ]
            );

        return response()->json([
            'status' => 1,
            'message' => 'Government agency updated successfully ',
            'data' => $agency,
        ]);
    }



    public function destroy($id): JsonResponse
    {
        $agency = Government::find($id);

        if (!$agency) {
            return response()->json([
                'status' => 0,
                'message' => 'Government agency not found'
            ], 404);
        }

        $agency->delete();

        return response()->json([
            'status' => 1,
            'message' => 'Government agency deleted successfully ',
        ]);
    }
}
