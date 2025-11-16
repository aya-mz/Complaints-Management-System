<?php

namespace App\Http\Controllers;

use App\Aspects\RoleRequired;
use App\Http\Requests\CreateEmployeesRequest;
use App\Http\Requests\UpdateEmployeesRequest;
use App\Models\employee;
use Illuminate\Http\JsonResponse;

#[RoleRequired('admin')]
class EmployeesController extends Controller
{

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 1,
            'data' => Employee::all(),
        ]);
    }

    public function show($id): JsonResponse
    {
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json([
                'status' => 0,
                'message' => 'Employee not found'
            ], 404);
        }

        return response()->json([
            'status' => 1,
            'data' => $employee,
        ]);
    }

    public function store(CreateEmployeesRequest $request): JsonResponse
    {
        $employee = Employee::create($request->validated());

        return response()->json([
            'status' => 1,
            'message' => 'Employee created successfully ',
            'data' => $employee,
        ], 201);
    }

    public function update(UpdateEmployeesRequest $request, $id): JsonResponse
    {
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json([
                'status' => 0,
                'message' => 'Employee not found'
            ], 404);
        }

        $employee->update([$request->validated()]);

        return response()->json([
            'status' => 1,
            'message' => 'Employee updated successfully ',
            'data' => $employee,
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json([
                'status' => 0,
                'message' => 'Employee not found'
            ], 404);
        }

        $employee->delete();

        return response()->json([
            'status' => 1,
            'message' => 'Employee deleted successfully '
        ]);
    }


}
