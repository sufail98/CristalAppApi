<?php

namespace App\Http\Controllers;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class StateController extends Controller
{
    public function index(Request $request)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_all_states(?, ?)',
                [
                    $request->branchId,
                    $request->userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ]);
        }
    }
    public function show($StateId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_state_byId(?)',
            [$StateId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'state not found'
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
          DB::select(
            'SELECT public.insert_state(?, ?, ?, ?, ?)',
            [
                (State::max('StateId') ?? 0) + 1,
                $request->State,
                $request->branchId,
                now()->format('Y-m-d H:i:s'),
                $request->CreatedUser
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

    public function update(Request $request, $StateId)
    {
       DB::beginTransaction();

     try{
           $state = State::find($StateId);  // get the model

          if (!$state) {
            return response()->json([
                'status' => 404,
                'error'  => true,
                'message'=> 'state not found',
            ], 404);
         }

          DB::select(
            'SELECT public.update_state(?, ?, ?, ?, ?)',
            [
                $StateId,              // ✅ numeric ID
                $request->State,              // varchar
                $request->branchId,           // integer
                now()->format('Y-m-d H:i:s'), // timestamp
                $request->ModifiedUser
            ]
          );

          DB::commit();

          return response()->json([
            'status' => 200,
            'error'  => false,
            'message'=> 'state updated successfully',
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
            $StateId = State::find($id);
            
            if (empty($StateId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'state not found',
                ], 404);
            }

            DB::select('SELECT delete_state(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'state deleted successfully',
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
