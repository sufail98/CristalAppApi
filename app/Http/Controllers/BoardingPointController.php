<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BoardingPoint;
use Illuminate\Support\Facades\DB;


class BoardingPointController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->input('branchId');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_boarding_points(?, ?)',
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
    public function show($BoardingPointId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_boarding_point_by_id(?)',
            [$BoardingPointId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'BoardingPoint not found'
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
                'SELECT public.insert_boarding_point(?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    (BoardingPoint::max('BoardingPointId') ?? 0) + 1,
                    $request->OrdeNo,
                    $request->PlaceId,
                    $request->RouteId,
                    $request->Fare,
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

    public function update(Request $request, $BoardingPointId)
    {
        DB::beginTransaction();

         try {
         $BoardingPoint = BoardingPoint::find($BoardingPointId);

         if (!$BoardingPoint) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'BoardingPoint not found',
            ], 404);
        }

          DB::select(
            'SELECT public.update_boarding_point(?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                    $BoardingPointId,              // numeric
                    $request->OrdeNo,
                    $request->PlaceId,
                    $request->RouteId,
                    $request->Fare,
                    $request->Narration,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // CreatedDate
                    $request->ModifiedUser   // CreatedUser
            ]
        );

        DB::commit();

        return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'BoardingPoint updated successfully',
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
            $BoardingPointId = BoardingPoint::find($id);
            
            if (empty($BoardingPointId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'BoardingPointId not found',
                ], 404);
            }

            DB::select('SELECT delete_boarding_point(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'BoardingPoint deleted successfully',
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
    public function getBoardingPointList($routeId)
    {
        try {
            $data = DB::select(
                'SELECT * FROM public.get_boardingpoint_list(?)',
                [$routeId]
            );

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $data
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ]);
        }
    }

}
