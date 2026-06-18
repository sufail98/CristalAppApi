<?php

namespace App\Http\Controllers;

use App\Models\Section;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class SectionController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId ?? null;
            $userId   = $request->userId ?? null;

            $data = DB::select(
                'SELECT * FROM public.get_all_sections(?, ?)',
                [$branchId, $userId]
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


public function show($SectionId)
    {
        try {

           $result = DB::select(
            'SELECT * FROM public.get_section_byId(?)',
            [$SectionId]
           );

            if (empty($result)) {
             return response()->json([
                'status'  => 404,
                'error'   => true,
                'message' => 'section not found'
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
       DB::beginTransaction();
       try {
            $result = DB::select(
                'SELECT public.insert_section(?, ?, ?, ?, ?, ? 
                    ) AS SectionId',
                [
                    (Section::max('SectionId') ?? 0) + 1,

                    $request->Section,
                    $request->Prefix,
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

    public function update(Request $request, $SectionId)
    {
        DB::beginTransaction();

        try {
            $result = DB::select(
                'SELECT public.update_section(?,?,?,?,?,?)',
                [
                    $SectionId,                                  
                    $request->Section,                       
                    $request->Prefix,                             
                    $request->branchId,                        
                    $request->ModifiedUser,                    
                    now()->setTimezone('Asia/Kolkata')         
                ]
            );

            DB::commit();


            if (empty($result) || $result[0]->update_section === null) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'section not found'
                ], 404);
            }

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'section updated successfully',
            ], 200);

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
            $SectionId = Section::find($id);
            
            if (empty($SectionId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'section not found',
                ], 404);
            }

            DB::select('SELECT delete_section(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'section deleted successfully',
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
