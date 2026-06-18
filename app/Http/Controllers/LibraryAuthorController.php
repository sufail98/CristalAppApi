<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LibraryAuthor;
use Illuminate\Support\Facades\DB;


class LibraryAuthorController extends Controller
{

    public function index(Request $request)
    {
        try {

            // ✅ Get values from POST body
            $branchId = $request->branchId ?? null;
            $userId   = $request->userId ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_all_library_author(?, ?)',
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
    public function show($AuthorId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_library_author_by_id(?)',
            [$AuthorId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'AuthorId not found'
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
                'SELECT public.insert_library_author(?, ?, ?, ?, ?, ?)',
                [
                    (LibraryAuthor::max('AuthorId') ?? 0) + 1,

                    $request->AuthorName,
                    $request->Narration,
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

    public function update(Request $request, $AuthorId)
    {
        DB::beginTransaction();

        try {
            $LibraryAuthor = LibraryAuthor::find($AuthorId);

            if (!$LibraryAuthor) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'LibraryAuthorid not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_library_author(?, ?, ?, ?,?, ?)',
                [
                    $AuthorId,              
                    $request->AuthorName,
                    $request->Narration,
                    $request->branchId,    
                    now(),                    // timestamp
                    $request->ModifiedUser    // varchar
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'LibraryAuthorid updated successfully',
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
            $AuthorId = LibraryAuthor::find($id);
            
            if (empty($AuthorId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'AuthorId not found',
                ], 404);
            }

            DB::select('SELECT delete_library_author(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'AuthorId deleted successfully',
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
