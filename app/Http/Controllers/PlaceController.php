<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class PlaceController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_all_places(?, ?)',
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
                'status' => 500,
                'error'  => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function show($PlaceId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_place_byId(?)',
            [$PlaceId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'place not found'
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
                'SELECT public.insert_place(?, ?, ?, ?, ?
                    )',
                [
                    (Place::max('PlaceId') ?? 0) + 1,

                    $request->Place,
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

    public function update(Request $request, $PlaceId)
    {
      DB::beginTransaction();

      try {
        $place = Place::find($PlaceId);

        if (!$place) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'Place not found',
            ], 404);
        }

        DB::select(
            'SELECT public.update_place(?, ?, ?, ?, ?)',
            [
                $PlaceId,
                $request->Place,
                $request->branchId,
                now()->setTimezone('Asia/Kolkata'),        
                $request->ModifiededUser   // modifiedUser
            ]
        );

        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'Place updated successfully',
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
            $PlaceId = place::find($id);
            
            if (empty($PlaceId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'place not found',
                ], 404);
            }

            DB::select('SELECT delete_place(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'place deleted successfully',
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
