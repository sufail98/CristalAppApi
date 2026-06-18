<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class PostController extends Controller
{
   
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_all_posts(?, ?)',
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
    public function show($PostId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_post_byId(?)',
            [$PostId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'post not found'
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

    //
    public function store(Request $request)
    {
        //dd($request->all());
       DB::beginTransaction();
       try {
            $result = DB::select(
                'SELECT public.insert_post(?, ?, ?, ?, ?, ?
                    )',
                [
                    (Post::max('PostId') ?? 0) + 1,

                    $request->Post,
                    $request->PinCode,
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


    public function update(Request $request, $PostId)
    {
       DB::beginTransaction();

      try {
        $post = Post::find($PostId);

        if (!$post) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'Post not found',
            ], 404);
        }

        DB::select(
            'SELECT public.update_post(?, ?, ?, ?, ?, ?)',
            [
                $PostId,                    // ✅ numeric
                $request->Post,             // varchar
                $request->PinCode,          // varchar
                $request->branchId,         // integer
                now(),                      // timestamp
                $request->ModifiedUser                      
                
            ]
        );

        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'Post updated successfully',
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
            $PostId = post::find($id);
            
            if (empty($PostId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'post not found',
                ], 404);
            }

            DB::select('SELECT delete_post(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'post deleted successfully',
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
