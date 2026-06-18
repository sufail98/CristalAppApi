<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LibraryPublisher;
use Illuminate\Support\Facades\DB;


class LibraryPublisherController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_all_library_publisher(?, ?)',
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

     public function show($PublisherId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_library_publisher_by_id(?)',
            [$PublisherId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'PublisherId not found'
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
                'SELECT public.insert_library_publisher(?, ?, ?, ?, ?, ?, ?, ?, ?
                    )',
                [
                    (LibraryPublisher::max('PublisherId') ?? 0) + 1,

                    $request->PublisherName,
                    $request->Address,
                    $request->Phone,
                    $request->email,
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

    public function update(Request $request, $PublisherId)
    {
        DB::beginTransaction();

        try {

            $LibraryPublisher = LibraryPublisher::find($PublisherId);

            if (!$LibraryPublisher) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'LibraryPublisherId not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_library_publisher(?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $PublisherId, // ✅ FIXED

                    $request->PublisherName,
                    $request->Address,
                    $request->Phone,
                    $request->email,
                    $request->Narration,
                    $request->branchId,

                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'LibraryPublisher updated successfully',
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
            $PublisherId = LibraryPublisher::find($id);
            
            if (empty($PublisherId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'PublisherId not found',
                ], 404);
            }

            DB::select('SELECT delete_library_publisher(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'PublisherId deleted successfully',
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
