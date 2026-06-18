<?php

namespace App\Http\Controllers;
use App\Models\Caste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class CasteController extends Controller
{

   public function index(Request $request)
{
    $branchId = $request->input('branchId');
    $userId   = $request->input('userId');

    $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
    $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

    $result = DB::select(
        'SELECT * FROM public.get_all_castes(?, ?)',
        [$branchId, $userId]
    );

    return response()->json([
        'status' => 200,
        'error'  => false,
        'data'   => $result
    ]);
}
    public function show($CasteId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_caste_byid(?)',
            [$CasteId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'caste
                 not found'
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
        //dd($request->all());
       DB::beginTransaction();
       try {
            $result = DB::select(
                'SELECT public.insert_caste(?, ?, ?, ?, ?)',
                [
                    (Caste::max('CasteId') ?? 0) + 1,

                    $request->Caste,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // CreatedDate
                    $request->CreatedUser   // CreatedUser
                ]
            );



            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Inserted Successfully',
                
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

    public function update(Request $request, $CasteId)
{
    DB::beginTransaction();

    try {
        $Caste = Caste::find($CasteId);

        if (!$Caste) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'Caste not found',
            ], 404);
        }

        DB::select(
            'SELECT public.update_caste(?, ?, ?, ?, ?)',
            [
                $CasteId,               // numeric
                $request->Caste,        // varchar
                $request->branchId,     // integer
                now(),                  // timestamp
                $request->ModifiedUser  // varchar
            ]
        );

        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'Caste updated successfully',
        ]);

    } catch (\Throwable $e) {
        DB::rollBack();

        return response()->json([
            'status' => 500,
            'error'  => true,
            'message'=> $e->getMessage(),
        ], 500);
    }
}

     
    public function destroy($id)
    {
        DB::beginTransaction();
		try {
            $Caste = Caste::find($id);
            
            if (empty($Caste)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'caste not found',
                ], 404);
            }

            DB::select('SELECT delete_caste(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'caste deleted successfully',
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
