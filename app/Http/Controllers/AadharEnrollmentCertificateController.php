<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AadharEnrollmentCertificate;
use Illuminate\Support\Facades\DB;

class AadharEnrollmentCertificateController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->input('branchId');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_aadhar_enrollment_certificate(?, ?)',
                [$branchId, $userId]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result
            ], 200);

        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($CertificateId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_aadhar_enrollment_certificate_by_id(?)',
            [$CertificateId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'AadharEnrollmentCertificate not found',
            ], 404);
            }

         return response()->json([
            'status' => 200,
            'error'  => false,
            'data'   => $result[0]
        ], 200);

        } catch (\Throwable $e) {

        return response()->json([
            'status'  => 500,
            'error'   => true,
            'message' => $e->getMessage(),
        ], 500);
       }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $lastId = (AadharEnrollmentCertificate::max('CertificateId') ?? 0);

            foreach ($request->data as $item) {

                $lastId++; // ✅ prevent duplicate IDs

                DB::select(
                    'SELECT public.insert_aadhar_enrollment_certificate(?, ?, ?, ?, ?, ?, ?)',
                    [
                        $lastId,
                        $item['AccYear'],
                        $item['Admno'],
                        $item['IssueDate'],
                        $item['branchId'],
                        now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                        $item['CreatedUser']
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Inserted successfully',
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request)
    {
        DB::beginTransaction();

        try {
            foreach ($request->data as $item) {

                $record = AadharEnrollmentCertificate::find($item['CertificateId']);

                if (!$record) {
                    continue; // or throw exception if strict validation needed
                }

                DB::select(
                    'SELECT public.update_aadhar_enrollment_certificate(?, ?, ?, ?, ?, ?, ?)',
                    [
                        $item['CertificateId'],
                        $item['AccYear'],
                        $item['Admno'],
                        $item['IssueDate'],
                        $item['branchId'],
                        now(),
                        $item['ModifiedUser']
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Updated successfully',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

     
    public function destroy($id)
    {
        DB::beginTransaction();
		try {
            $CertificateId = AadharEnrollmentCertificate::find($id);
            
            if (empty($CertificateId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'AadharEnrollmentCertificate not found',
                ], 404);
            }

            DB::select('SELECT delete_aadhar_enrollment_certificate_by_id(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => ' deleted successfully',
            ]);
        } catch (\Throwable $e) {
			DB::rollBack();
			return response()->json([
				'status' => 500,
				'error' => true,
				'message' => $e->getMessage(),
			], 500);
		}
    }
}
