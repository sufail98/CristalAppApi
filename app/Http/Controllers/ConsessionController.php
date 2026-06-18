<?php

namespace App\Http\Controllers;

use App\Models\ConsessionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsessionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $branchId = $request->input('branchId');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $data = DB::select(
                'SELECT * FROM public.fn_get_consession_type_by_branchid(?, ?)',
                [$branchId, $userId]
            );

            return response()->json([
                'status' => true,
                'message' => 'Consession types fetched successfully',
                'data' => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch consession types',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        try {
            $result = DB::select(
                'SELECT public.fn_insert_consession_type(?, ?, ?, ?) AS id',
                [
                    $request->ConsessionType,
                    $request->Percentage,
                    $request->branchId,
                    $request->CreatedUser
                ]
            );

            $insertedId = $result[0]->id ?? null;

            $data = DB::select(
                'SELECT * FROM public."tbl_ConsessionType" WHERE "ConsessionTypeId" = ?',
                [$insertedId]
            );

            return response()->json([
                'status' => true,
                'message' => 'Consession type created successfully',
                'data' => $data[0] ?? null
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to create consession type',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $data = DB::select(
                'SELECT * FROM public.fn_get_consession_type_by_id(?)',
                [$id]
            );

            if (empty($data)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Consession type not found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Consession type fetched successfully',
                'data' => $data[0]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch consession type',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {


        try {
            $result = DB::select(
                'SELECT public.fn_update_consession_type(?, ?, ?, ?, ?) AS updated',
                [
                    $id,
                    $request->ConsessionType,
                    $request->Percentage,
                    $request->branchId,
                    $request->ModifiedUser
                ]
            );

            $updated = $result[0]->updated ?? false;

            if (!$updated) {
                return response()->json([
                    'status' => false,
                    'message' => 'Consession type not found'
                ], 404);
            }



            return response()->json([
                'status' => true,
                'message' => 'Consession type updated successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update consession type',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $result = DB::select(
                'SELECT public.fn_delete_consession_type(?) AS deleted',
                [$id]
            );

            $deleted = $result[0]->deleted ?? false;

            if (!$deleted) {
                return response()->json([
                    'status' => false,
                    'message' => 'Consession type not found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Consession type deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to delete consession type',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
