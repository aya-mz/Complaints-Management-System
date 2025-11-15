<?php

namespace App\Http\Controllers;

use App\Models\employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string',
            'father_name' => 'required|string',
            'last_name' => 'required|string',
            'Government_id' => 'required|integer|exists:governments,id',
            'email' => 'required|email|unique:employees,email',
            'is_active' => 'boolean',
            'password' => 'required|string|min:6',
        ]);

        $employee = Employee::create($validated);

        return response()->json([
            'status' => 1,
            'message' => 'Employee created successfully ',
            'data' => $employee,
        ], 201);
    }

    // 🟧 Update Employee
    public function update(Request $request, $id): JsonResponse
    {
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json([
                'status' => 0,
                'message' => 'Employee not found'
            ], 404);
        }

        $validated = $request->validate([
            'first_name' => 'string',
            'father_name' => 'string',
            'last_name' => 'string',
            'Government_id' => 'integer|exists:governments,id',
            'email' => 'email|unique:employees,email,' . $id,
            'is_active' => 'boolean',
            'password' => 'string|min:6',
        ]);

        $employee->update($validated);

        return response()->json([
            'status' => 1,
            'message' => 'Employee updated successfully ',
            'data' => $employee,
        ]);
    }

    // 🟥 Delete Employee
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
