<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;




class MaterialController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId ?? null;
            $userId   = $request->userId ?? null;

            $materials = DB::select(
                'SELECT * FROM public.get_all_materials(?, ?)',
                [
                    $branchId,
                    $userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $materials
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ]);
        }
    }



    public function show($materialId)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_material_by_id(?)',
                [$materialId]
            );

            if (empty($result)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Material not found'
                ], 404);
            }

            // Add full file URL
            $data = $result[0];
            $data->Material = asset($data->Material);

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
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
        //dd($request->all(), $request->file('Material'));

        try {

            $request->validate([
                'Material' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480'
            ]);

            $destinationPath = public_path('storage/materials');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            $file = $request->file('Material');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move($destinationPath, $fileName);
            $filePath = 'storage/materials/' . $fileName;

            // ✅ CALL UPDATED FUNCTION (13 params)
                    $result = DB::select(
                'SELECT public.insert_material(?,?,?,?,?,?,?,?,?,?,?,?,?,?) AS message',
                [
                    (Material::max('materialId') ?? 0) + 1,
                    $request->StaffId,
                    $request->AccYear,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->SubjectId,
                    $filePath,
                    $request->branchId,
                    now(), // CreatedDate
                    $request->CreatedUser,
                    $request->documentName,
                    $request->notes,
                    $request->link ?? null,
                    $request->boolean('favorite', false)
                ]
            );


            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => $result->message ?? 'Material inserted successfully',
            ], 201);

        } catch (\Throwable $e) {

            DB::rollBack();

            if (isset($filePath) && file_exists(public_path($filePath))) {
                unlink(public_path($filePath));
            }

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


   public function update(Request $request, $materialId)
    {
        DB::beginTransaction();

        try {

            $material = Material::find($materialId);

            if (!$material) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Material not found',
                ], 404);
            }

            $filePath = $material->Material;

            // same as insert
            if ($request->hasFile('Material')) {

                $request->validate([
                    'Material' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480'
                ]);

                if ($filePath && file_exists(public_path($filePath))) {
                    unlink(public_path($filePath));
                }

                $file = $request->file('Material');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('storage/materials'), $fileName);
                $filePath = 'storage/materials/' . $fileName;
            }

            // ✅ SAME STYLE AS INSERT
            $result = DB::selectone(
                'SELECT public.update_material(?,?,?,?,?,?,?,?,?,?,?,?,?,?) AS message',
                [
                    $materialId,
                    $request->StaffId,
                    $request->AccYear,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->SubjectId,
                    $filePath,
                    $request->branchId,
                    now(),
                    $request->ModifiedUser,
                    $request->documentName,
                    $request->notes,
                    $request->link,
                    $request->boolean('favorite', false),
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => $result->message,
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




    public function destroy($materialId)
    {
        DB::beginTransaction();

        try {

            $material = Material::find($materialId);

            if (!$material) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'Material not found',
                ], 404);
            }

            // ✅ Delete Image
            // ✅ Delete Image
            if ($material->Material) {

                $fullPath = public_path($material->Material);

                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }

            // ✅ Delete DB record
            DB::select(
                'SELECT public.delete_material(?)',
                [$materialId]
            );

            DB::commit();

            return response()->json([
                'status'  => 200,
                'error'   => false,
                'message' => 'Material deleted successfully',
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

    public function getMaterialClasswise(Request $request)
    {
        try {


            $materials = DB::select(
            'SELECT * FROM public.get_material_classwise(?, ?, ?, ?, ?)',
            [
                $request->branchId,
                $request->accYear,
                $request->standardId,
                $request->divisionId,
                $request->userId
            ]
        );

        // ✅ Convert path to full URL
        $materials = collect($materials)->map(function ($item) {
            $item->Material = $item->Material 
                ? asset($item->Material) 
                : null;

            return $item;
        });

        return response()->json([
            'status'  => 200,
            'error'   => false,
            'message' => 'Materials fetched successfully',
            'data'    => $materials,
        ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}