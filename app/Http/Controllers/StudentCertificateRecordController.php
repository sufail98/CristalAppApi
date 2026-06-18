<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class StudentCertificateRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function getById($id)
    {
        try {
            $master = DB::selectOne(
                "SELECT * FROM public.fn_studentcertificaterecord_get_by_id(:id)",
                ['id' => $id]
            );

            if (!$master) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Not found'
                ], 404);
            }

            $details = DB::select(
                "SELECT * FROM public.fn_studentcertificatedetailes_get_by_recordid(:id)",
                ['id' => $id]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => [
                    'master'  => $master,
                    'details' => $details
                ]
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
            $result = DB::transaction(function () use ($request) {

                $master = DB::selectOne(
                    "SELECT public.fn_studentcertificaterecord_insert(
                    :admissionno, :status, :branchid, :createduser
                ) AS id",
                    [
                        'admissionno' => $request->input('admissionno'),
                        'status'      => $request->input('status'),     // varchar in master table
                        'branchid'    => $request->input('branchid'),
                        'createduser' => $request->input('createduser'),
                    ]
                );

                $masterId = $master->id;

                $detailIds = [];
                $details = $request->input('details', []);

                foreach ($details as $i => $d) {

                    $fileUrl = null;

                    $file = $request->file("details.$i.certificate");
                    if ($file) {
                        $path = $file->store('certificates', 'public'); // e.g. certificates/abc.pdf

                        $fileUrl = url(Storage::disk('public')->url($path));
                    } else {
                        $fileUrl = $d['certificate'] ?? null;
                    }

                    $detail = DB::selectOne(
                        "SELECT public.fn_studentcertificatedetailes_insert(
                        :certificaterecordid,
                        :certificatename,
                        :narration,
                        :receivingdate,
                        :returndate,
                        :certificate,
                        :status,
                        :branchid,
                        :createduser
                    ) AS id",
                        [
                            'certificaterecordid' => $masterId,
                            'certificatename'     => $d['certificatename'] ?? null,
                            'narration'           => $d['narration'] ?? null,
                            'receivingdate'       => $d['receivingdate'] ?? null, // YYYY-MM-DD
                            'returndate'          => $d['returndate'] ?? null,    // YYYY-MM-DD
                            'certificate'         => $fileUrl,                  // stored path
                            'status'              => isset($d['status']) ? filter_var($d['status'], FILTER_VALIDATE_BOOLEAN) : null, // boolean
                            'branchid'            => $d['branchid'] ?? $request->input('branchid'),
                            'createduser'         => $request->input('createduser'),
                        ]
                    );

                    $detailIds[] = $detail->id;
                }

                return [
                    'master_id'  => $masterId,
                    'detail_ids' => $detailIds
                ];
            });

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Inserted master + details successfully',
                'data'    => $result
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
    public function getByBranchId(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            // ✅ Get Masters
            $masters = DB::select(
                'SELECT * FROM public.fn_studentcertificaterecord_get_by_branchid(?, ?)',
                [
                    $branchId,
                    $userId
                ]
            );

            $data = [];

            foreach ($masters as $m) {

                // ✅ Get Details (with same userId)
                $details = DB::select(
                    'SELECT * FROM public.fn_studentcertificatedetailes_get_by_recordid(?, ?)',
                    [
                        $m->certificaterecordid,
                        $userId
                    ]
                );

                $data[] = [
                    'master'  => $m,
                    'details' => $details
                ];
            }

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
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

            $result = DB::transaction(function () use ($request, $id) {

                // 1) UPDATE MASTER
                $row = DB::selectOne(
                    "SELECT public.fn_studentcertificaterecord_update(
                    :id, :admissionno, :status, :branchid, :modifeduser
                ) AS updated",
                    [
                        'id'          => $id,
                        'admissionno' => $request->input('admissionno'),
                        'status'      => $request->input('status'),
                        'branchid'    => $request->input('branchid'),
                        'modifeduser' => $request->input('modifeduser'),
                    ]
                );

                if ((int)($row->updated ?? 0) === 0) {
                    return ['not_found' => true];
                }

                // 2) DELETE ALL DETAILS FOR THIS MASTER
                $del = DB::selectOne(
                    "SELECT public.fn_studentcertificatedetailes_delete_by_recordid(:id) AS deleted",
                    ['id' => $id]
                );

                // 3) INSERT DETAILS AGAIN
                $details = $request->input('details', []);
                $insertedAids = [];

                foreach ($details as $i => $d) {

                    // full URL from JSON OR upload file (multipart/form-data)
                    $certificateUrl = $d['certificate'] ?? null;

                    $file = $request->file("details.$i.certificate");
                    if ($file) {
                        $path = $file->store('certificates', 'public');
                        $certificateUrl = url(Storage::disk('public')->url($path)); // full url
                    }

                    $ins = DB::selectOne(
                        "SELECT public.fn_studentcertificatedetailes_insert(
                        :certificaterecordid,
                        :certificatename,
                        :narration,
                        :receivingdate,
                        :returndate,
                        :certificate,
                        :status,
                        :branchid,
                        :createduser
                    ) AS id",
                        [
                            'certificaterecordid' => $id,
                            'certificatename'     => $d['certificatename'] ?? null,
                            'narration'           => $d['narration'] ?? null,
                            'receivingdate'       => $d['receivingdate'] ?? null,
                            'returndate'          => $d['returndate'] ?? null,
                            'certificate'         => $certificateUrl,
                            'status'              => array_key_exists('status', $d)
                                ? filter_var($d['status'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
                                : null,
                            'branchid'            => $d['branchid'] ?? $request->input('branchid'),
                            'createduser'         => $request->input('modifeduser'),
                        ]
                    );

                    $insertedAids[] = $ins->id ?? null;
                }

                return [
                    'not_found'      => false,
                    'master_id'      => $id,
                    'details_deleted' => (int)($del->deleted ?? 0),
                    'details_added'  => count($insertedAids),
                    'detail_aids'    => $insertedAids
                ];
            });

            if (!empty($result['not_found'])) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Not found'
                ], 404);
            }

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Updated successfully',
                'data'    => $result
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
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {

            $details = DB::select(
                "SELECT * FROM public.fn_studentcertificatedetailes_get_by_recordid(:id)",
                ['id' => $id]
            );

            $deleted = DB::transaction(function () use ($id) {

                DB::selectOne(
                    "SELECT public.fn_studentcertificatedetailes_delete_by_recordid(:id) AS deleted_details",
                    ['id' => $id]
                );

                $row = DB::selectOne(
                    "SELECT public.fn_studentcertificaterecord_delete(:id) AS deleted",
                    ['id' => $id]
                );

                return (int)($row->deleted ?? 0);
            });

            if ($deleted === 0) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Not found'
                ], 404);
            }

            foreach ($details as $d) {
                $url = $d->certificate ?? null;
                if (!$url) continue;

                $path = parse_url($url, PHP_URL_PATH);
                if (!$path) continue;

                if (str_starts_with($path, '/storage/')) {
                    $relativePath = substr($path, strlen('/storage/')); // certificates/abc.pdf
                    Storage::disk('public')->delete($relativePath);
                }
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
    public function report(Request $request)
    {
        try {
            $data = DB::select(
                "SELECT * FROM fn_studentcertificatedetailes_report(
                    ?::integer,
                    ?::varchar,
                    ?::varchar,
                    ?::varchar,
                    ?::date,
                    ?::date,
                    ?::boolean
                )",
                [
                    $request->branchid ?: null,
                    $request->userid   ?: null,
                    $request->admissionno    ?: null,
                    $request->certificatename ?: null,
                    $request->receivingdate  ?: null,
                    $request->returndate     ?: null,
                    $request->filled('status')                           // ✅ filled() not has()
                        ? filter_var($request->status, FILTER_VALIDATE_BOOLEAN)
                        : null,
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}