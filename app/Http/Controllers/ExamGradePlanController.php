<?php

namespace App\Http\Controllers;

use App\Models\ExamGradePlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamGradePlanController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->branchId;
            $userId   = $request->userId;

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_examgradeplan_bybranchid(?, ?)',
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

    public function show($Id)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_all_examgradeplan_byid(?)',
                [$Id]
            );

            if (empty($result)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'GradePlan not found'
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

            // Case-insensitive duplicate check in same branch
            $exists = DB::table('tbl_ExamGradePlan')
                ->whereRaw('LOWER("GradePlanName") = LOWER(?)', [$request->GradePlanName])
                ->where('branchId', $request->branchId)
                ->exists();

            if ($exists) {
                return response()->json([
                    'status'  => 409,
                    'error'   => true,
                    'message' => 'Grade Plan Name already exists '
                ], 409);
            }

            DB::select(
                'SELECT public.insert_examgradeplan(?, ?, ?, ?, ?, ?)',
                [
                    (ExamGradePlan::max('GradePlanId') ?? 0) + 1,
                    $request->GradePlanName,
                    $request->Status,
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


    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {

            $ExamGradePlan = ExamGradePlan::find($id);

            if (!$ExamGradePlan) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message'=> 'ExamGradePlan not found',
                ], 404);
            }

            // Duplicate check (ignore current record)
            $exists = DB::table('tbl_ExamGradePlan')
                ->whereRaw('LOWER("GradePlanName") = LOWER(?)', [$request->GradePlanName])
                ->where('branchId', $request->branchId)
                ->where('GradePlanId', '!=', $id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'status' => 409,
                    'error'  => true,
                    'message'=> 'Grade Plan Name already exists '
                ], 409);
            }

            DB::select(
                'SELECT public.update_examgradeplan(?, ?, ?, ?, ?, ?)',
                [
                    $id,
                    $request->GradePlanName,
                    $request->Status,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message'=> 'Updated Successfully',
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
            $ExamGradePlan = ExamGradePlan::find($id);

            if (empty($ExamGradePlan)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'ExamGradePlan not found',
                ], 404);
            }

            DB::select('SELECT delete_examgradeplan(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'deleted successfully',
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

    public function getPlans($branchId)
    {
        try {
            $plans = DB::select(
                'SELECT * FROM public.get_exam_grade_plans(?)',
                [$branchId]
            );

            $formattedPlans = collect($plans)->map(function ($plan) {

                if (isset($plan->Settings) && is_string($plan->Settings)) {
                    $plan->Settings = json_decode($plan->Settings, true);
                }

                if (is_null($plan->Settings)) {
                    $plan->Settings = [];
                }

                return $plan;
            });

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $formattedPlans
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
