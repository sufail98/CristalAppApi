<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentPermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {

            $data = DB::select(
                'SELECT * FROM public.fn_studentpermission_get_by_branchid(?, ?)',
                [
                    $request->branchId,
                    $request->userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ]);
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
            $row = DB::select(
                "SELECT public.fn_studentpermission_insert(
                :accyear, :admno, :permissiontype, :permissiondate, :permissiontime, :issuedtime,
                :reason, :collectedby, :relation, :idproof, :mobileno, :permissionbystaffid,
                :narration, :branchid, :createduser
            ) AS id",
                [
                    'accyear'             => $request->input('accyear'),
                    'admno'               => $request->input('admno'),
                    'permissiontype'      => $request->input('permissiontype'),
                    'permissiondate'      => $request->input('permissiondate'),   // yyyy-mm-dd
                    'permissiontime'      => $request->input('permissiontime'),   // HH:MM:SS
                    'issuedtime'          => $request->input('issuedtime'),       // HH:MM:SS
                    'reason'              => $request->input('reason'),
                    'collectedby'         => $request->input('collectedby'),
                    'relation'            => $request->input('relation'),
                    'idproof'             => $request->input('idproof'),
                    'mobileno'            => $request->input('mobileno'),
                    'permissionbystaffid' => $request->input('permissionbystaffid'),
                    'narration'           => $request->input('narration'),
                    'branchid'            => $request->input('branchid'),
                    'createduser'         => $request->input('createduser'),
                ]
            );


            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Inserted successfully',
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function getById($id)
    {
        try {
            $row = DB::selectOne(
                "SELECT * FROM public.fn_studentpermission_get_by_id(:id)",
                ['id' => $id]
            );

            if (!$row) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Not found'
                ], 404);
            }

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $row
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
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
            $row = DB::selectOne(
                "SELECT public.fn_studentpermission_update(
                    :studentpermisionid,
                    :accyear, :admno, :permissiontype, :permissiondate, :permissiontime, :issuedtime,
                    :reason, :collectedby, :relation, :idproof, :mobileno, :permissionbystaffid,
                    :narration, :branchid, :modifeduser
                ) AS updated",
                [
                    'studentpermisionid'  => $id,
                    'accyear'             => $request->input('accyear'),
                    'admno'               => $request->input('admno'),
                    'permissiontype'      => $request->input('permissiontype'),
                    'permissiondate'      => $request->input('permissiondate'),
                    'permissiontime'      => $request->input('permissiontime'),
                    'issuedtime'          => $request->input('issuedtime'),
                    'reason'              => $request->input('reason'),
                    'collectedby'         => $request->input('collectedby'),
                    'relation'            => $request->input('relation'),
                    'idproof'             => $request->input('idproof'),
                    'mobileno'            => $request->input('mobileno'),
                    'permissionbystaffid' => $request->input('permissionbystaffid'),
                    'narration'           => $request->input('narration'),
                    'branchid'            => $request->input('branchid'),
                    'modifeduser'         => $request->input('modifeduser'),
                ]
            );

            if ((int)($row->updated ?? 0) === 0) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Not found / not updated'
                ], 404);
            }


            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Updated successfully',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $row = DB::selectOne(
                "SELECT public.fn_studentpermission_delete(:id) AS deleted",
                ['id' => $id]
            );

            if ((int)($row->deleted ?? 0) === 0) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Not found'
                ], 404);
            }

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Deleted successfully'
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function StudentPermissionReport(Request $request)
    {
        try {

            $data = DB::select(
                'SELECT * FROM public.get_student_permission_report(
                    ?::varchar,
                    ?::varchar,
                    ?::varchar,
                    ?::varchar,
                    ?::date,
                    ?::date,
                    ?::varchar
                )',
                [
                    $request->accyear ?? null,
                    $request->admno ?? null,
                    $request->permissiontype ?? null,
                    $request->mobileno ?? null,
                    $request->fromdate ?? null,
                    $request->todate ?? null,
                    $request->userId ?? null
                ]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $data
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}