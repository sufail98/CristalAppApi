<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolCertificate;
use Illuminate\Support\Facades\DB;

class SchoolCertificateController extends Controller
{
  public function index(Request $request)
{
    try {

        // ✅ Correct keys
        $branchId = $request->branchId;
        $userId   = $request->userId;

        // ✅ Normalize branch
        if ($branchId === 'null' || $branchId === '' || $branchId === null) {
            $branchId = null;
        } else {
            $branchId = (int) $branchId;
        }

        // ✅ Normalize user
        if ($userId === 'null' || $userId === '' || $userId === null) {
            $userId = null;
        }

        // 🔍 Debug
        // dd($branchId, $userId);

        $result = DB::select(
            'SELECT * FROM public.get_all_school_certificate(?, ?)',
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
            'SELECT * FROM public.get_school_certificate_by_id(?)',
            [$CertificateId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'Schoolcertificate not found',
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
            $lastId = (SchoolCertificate::max('CertificateId') ?? 0);

            foreach ($request->data as $item) {

                $lastId++; // ✅ avoid duplicate ID

                DB::select(
                    'SELECT public.insert_school_certificate(?, ?, ?, ?, ?, ?, ?)',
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

                $SchoolCertificate = SchoolCertificate::find($item['CertificateId']);

                if (!$SchoolCertificate) {
                    continue; // or throw exception if required
                }

                DB::select(
                    'SELECT public.update_school_certificate(?, ?, ?, ?, ?, ?, ?)',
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
            $CertificateId = SchoolCertificate::find($id);
            
            if (empty($CertificateId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'SchoolCertificate not found',
                ], 404);
            }

            DB::select('SELECT delete_school_certificate_by_id(?)', [$id]);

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

