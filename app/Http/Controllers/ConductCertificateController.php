<?php

namespace App\Http\Controllers;
use App\Models\ConductCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ConductCertificateController extends Controller
{

    public function index(Request $request)
    {
        try {
            $branchId = $request->input('branchId');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_conduct_certificate(?, ?)',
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
            'SELECT * FROM public.get_conduct_certificate_by_id(?)',
            [$CertificateId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'conduct certificate not found',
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
            foreach ($request->data as $item) {

                DB::select(
                    'SELECT public.insert_conduct_certificate(?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        (ConductCertificate::max('CertificateId') ?? 0) + 1,

                        $item['AccYear'],
                        $item['Admno'],
                        $item['IssueDate'],
                        $item['ConductDetails'],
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
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ]);
        }
    }


    public function update(Request $request)
    {
        DB::beginTransaction();

        try {
            foreach ($request->data as $item) {

                $Certificate = ConductCertificate::find($item['CertificateId']);

                if (!$Certificate) {
                    continue; // skip if not found (or you can throw error)
                }

                DB::select(
                    'SELECT public.update_conduct_certificate(?, ?, ?, ?, ?, ?, ?, ?)',
                    [
                        $item['CertificateId'],
                        $item['AccYear'],
                        $item['Admno'],
                        $item['IssueDate'],
                        $item['ConductDetails'],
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
            $ConductCertificate = ConductCertificate::find($id);
            
            if (empty($ConductCertificate)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'conduct certificate not found',
                ], 404);
            }

            DB::select('SELECT delete_conduct_certificate_by_id(?)', [$id]);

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
