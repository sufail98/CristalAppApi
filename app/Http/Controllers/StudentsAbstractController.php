<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentsAbstract;
use Illuminate\Support\Facades\DB;


class StudentsAbstractController extends Controller
{
    public function index(Request $request)
    {
        try {

            $data = DB::select(
                'SELECT * FROM public.get_all_students_abstract(?, ?)',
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


    public function show($CertificateId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_students_abstract_by_id(?)',
            [$CertificateId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'StudentsAbstract not found',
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
            $lastId = (StudentsAbstract::max('CertificateId') ?? 0);

            foreach ($request->data as $item) {

                $lastId++; // ✅ increment for each row

                DB::select(
                    'SELECT public.insert_students_abstract(?, ?, ?, ?, ?, ?, ?)',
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

                $studentabstract = StudentsAbstract::find($item['CertificateId']);

                if (!$studentabstract) {
                    continue; // skip missing records (or throw exception if needed)
                }

                DB::select(
                    'SELECT public.update_students_abstract(?, ?, ?, ?, ?, ?, ?)',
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
            $CertificateId = StudentsAbstract::find($id);
            
            if (empty($CertificateId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'studentabstract not found',
                ], 404);
            }

            DB::select('SELECT delete_students_abstract_by_id(?)', [$id]);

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
