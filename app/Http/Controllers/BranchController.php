<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->input('branchId');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $data = DB::select(
                'SELECT * FROM public.get_all_branch(?, ?)',
                [$branchId, $userId]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'count'  => count($data),
                'data'   => $data
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'error'  => true,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function show($branchId)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_branch_byid(?)',
                [$branchId]
            );

            if (empty($result)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'branch not found'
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

            $logoUrl = null;
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('branch/logo', 'public');
                $logoUrl = asset('storage/' . $logoPath);
            }

            $bannerUrl = null;
            if ($request->hasFile('bannerImage')) {
                $bannerPath = $request->file('bannerImage')->store('branch/banner', 'public');
                $bannerUrl = asset('storage/' . $bannerPath);
            }

            DB::statement(
                'SELECT public.insert_branch(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                [
                    (Branch::max('branchId') ?? 0) + 1,
                    (int) $request->currencyId,
                    (string) $request->branchName,
                    (string) $request->place,
                    (string) $request->post_Pin,
                    (string) $request->District,
                    (string) $request->State,
                    (string) $request->Phone1,
                    (string) $request->Phone2,
                    (string) $request->Mobile,
                    (string) $request->Email,
                    (string) $request->Website,
                    (string) $request->Sector,
                    (string) $request->BoardDist,
                    (float) $request->MinWorkDays,
                    (bool) $request->WSun,
                    (bool) $request->WMon,
                    (bool) $request->WTue,
                    (bool) $request->WWed,
                    (bool) $request->WThur,
                    (bool) $request->WFri,
                    (bool) $request->WSat,
                    (string) $request->BranchHead,
                    (string) $request->TaxNo,
                    (string) $request->panNo,
                    (string) $logoUrl,
                    (string) $bannerUrl,
                    $request->startDate,
                    (bool) $request->mainBranch,
                    now(),
                    (string) $request->CreatedUser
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


    public function update(Request $request, $branchId)
    {
        DB::beginTransaction();

        try {

            $branch = Branch::find($branchId);

            if (!$branch) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Branch not found',
                ], 404);
            }



            $logoUrl = $branch->logo;

            if ($request->hasFile('logo')) {

                if ($branch->logo) {
                    $oldLogoPath = str_replace(asset('storage/') . '/', '', $branch->logo);
                    Storage::disk('public')->delete($oldLogoPath);
                }

                $path = $request->file('logo')->store('branch/logo', 'public');
                $logoUrl = asset('storage/' . $path);
            }



            $bannerUrl = $branch->bannerImage;

            if ($request->hasFile('bannerImage')) {

                if ($branch->bannerImage) {
                    $oldBannerPath = str_replace(asset('storage/') . '/', '', $branch->bannerImage);
                    Storage::disk('public')->delete($oldBannerPath);
                }

                $path = $request->file('bannerImage')->store('branch/banner', 'public');
                $bannerUrl = asset('storage/' . $path);
            }



            DB::statement(
                'SELECT public.update_branch(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                [
                    $branchId,
                    (int) $request->currencyId,
                    (string) $request->branchName,
                    (string) $request->place,
                    (string) $request->post_Pin,
                    (string) $request->District,
                    (string) $request->State,
                    (string) $request->Phone1,
                    (string) $request->Phone2,
                    (string) $request->Mobile,
                    (string) $request->Email,
                    (string) $request->Website,
                    (string) $request->Sector,
                    (string) $request->BoardDist,
                    (float) $request->MinWorkDays,
                    (bool) $request->WSun,
                    (bool) $request->WMon,
                    (bool) $request->WTue,
                    (bool) $request->WWed,
                    (bool) $request->WThur,
                    (bool) $request->WFri,
                    (bool) $request->WSat,
                    (string) $request->BranchHead,
                    (string) $request->TaxNo,
                    (string) $request->panNo,
                    (string) $logoUrl,
                    (string) $bannerUrl,
                    $request->startDate,
                    (bool) $request->mainBranch,
                    now(),
                    (string) $request->ModifiedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Branch Updated Successfully',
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

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $branchId = Branch::find($id);

            if (empty($branchId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'branch not found',
                ], 404);
            }

            DB::select('SELECT delete_branch(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'branch deleted successfully',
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