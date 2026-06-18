<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalendarCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class CalendarCategoryController extends Controller
{
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

           
            $iconPath = null;

            if ($request->hasFile('icon')) {

                $file = $request->file('icon');

                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                $file->storeAs(
                    'calendarcategory',
                    $fileName,
                    'public'
                );

                $iconPath = 'calendarcategory/' . $fileName;
            }

            DB::select(
                'SELECT public.insert_calendar_category(?, ?, ?, ?, ?, ?, ?)',
                [
                    (CalendarCategory::max('categoryId') ?? 0) + 1,
                    $request->categoryName,
                    $request->colorCode,
                    $iconPath,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'Inserted Successfully',
                'icon'    => $iconPath
            ], 201);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 500,
                'error'   => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {

            

            $category = CalendarCategory::where('categoryId', $id)->first();

            if (!$category) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Category not found'
                ], 404);
            }

            // Keep old image by default
            $iconPath = $category->icon;

            // Upload new image
            if ($request->hasFile('icon')) {

                // Delete old image
                if (!empty($category->icon) &&
                    Storage::disk('public')->exists($category->icon)) {

                    Storage::disk('public')->delete($category->icon);
                }

                $file = $request->file('icon');

                $fileName = time() . '_' . uniqid() . '.' .
                            $file->getClientOriginalExtension();

                $file->storeAs(
                    'calendarcategory',
                    $fileName,
                    'public'
                );

                $iconPath = 'calendarcategory/' . $fileName;
            }

            DB::select(
                'SELECT public.update_calendar_category(?, ?, ?, ?, ?, ?, ?)',
                [
                    $id,
                    $request->categoryName,
                    $request->colorCode,
                    $iconPath,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Updated Successfully',
                'icon' => $iconPath
            ], 200);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {

            $data = DB::select(
                'SELECT * FROM public.get_calendar_category_by_id(?)',
                [$id]
            );

            if (empty($data)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Category not found'
                ], 404);
            }

            $category = (array) $data[0];

            if (!empty($category['icon'])) {
                $category['icon'] = asset('storage/' . $category['icon']);
            }

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $category
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function index($branchId = null)
    {
        try {

            $branchId = ($branchId === 'null' || $branchId === '') ? null : (int) $branchId;

            $data = DB::select(
                'SELECT * FROM public.get_all_calendar_category(?)',
                [$branchId]
            );

            foreach ($data as $row) {
                if (!empty($row->icon)) {
                    $row->icon = asset('storage/' . $row->icon);
                }
            }

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $data
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            $category = CalendarCategory::where('categoryId', $id)->first();

            if (!$category) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Category not found'
                ], 404);
            }

            // Delete image from storage
            if (!empty($category->icon) &&
                Storage::disk('public')->exists($category->icon)) {

                Storage::disk('public')->delete($category->icon);
            }

            DB::select(
                'SELECT public.delete_calendar_category(?)',
                [$id]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Deleted Successfully'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error' => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
