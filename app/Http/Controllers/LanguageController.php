<?php

namespace App\Http\Controllers;
use App\Models\Language;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class LanguageController extends Controller
{
    public function index(Request $request)
    {
        try {

            // ✅ Get values from POST body
            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_all_languages(?, ?)',
                [
                    $branchId,
                    $userId
                ]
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
    public function show($LanguageId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_language_byid(?)',
            [$LanguageId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'Language not found'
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
                'SELECT public.insert_language(?, ?, ?, ?, ?)',
                [
                    (Language::max('LanguageId') ?? 0) + 1,

                    $request->Language,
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
    public function update(Request $request, $LanguageId)
{
    DB::beginTransaction();

    try {
        $Language = Language::find($LanguageId);

        if (!$Language) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'Language not found',
            ], 404);
        }

        DB::select(
            'SELECT public.update_language(?, ?, ?, ?,?)',
            [
                $LanguageId,              // numeric
                $request->Language,
                $request->branchId,// varchar
                now(),                    // timestamp
                $request->ModifiedUser    // varchar
            ]
        );

        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'Language updated successfully',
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
            $LanguageId = Language::find($id);
            
            if (empty($LanguageId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Language not found',
                ], 404);
            }

            DB::select('SELECT delete_language(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Language deleted successfully',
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
