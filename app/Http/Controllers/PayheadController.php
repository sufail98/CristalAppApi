<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payhead;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use NumberFormatter;

class PayheadController extends Controller
{

    public function index(Request $request)
    {
        try {

            $branchId = $request->branchid ?? null;
            $userId   = $request->userid ?? null;

            $result = DB::select(
                'SELECT * FROM public.get_all_payheads(?, ?)',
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
    public function show($payheadId)
    {
        try {
            $result = DB::select(
                'SELECT * FROM public.get_payhead_by_id(?)',
                [$payheadId]
            );

            if (empty($result)) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message' => 'Payhead not found'
                ], 404);
            }

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $result[0]
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 500,
                'error'  => true,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {


            $result = DB::select(
                'SELECT public.insert_payhead(?, ?, ?, ?, ?, ?, ?) ',
                [
                    (Payhead::max('payheadId') ?? 0) + 1,
                    $request->payheadName,
                    $request->type,
                    $request->narration,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->CreatedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 201,
                'error'   => false,
                'message' => 'payhead Inserted Successfully'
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
    public function update(Request $request, $payheadId)
    {
        DB::beginTransaction();

        try {
            $payhead = Payhead::find($payheadId);

            if (!$payhead) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message' => 'payhead not found',
                ], 404);
            }

            $result = DB::select(
                'SELECT * FROM public.update_payhead(?, ?, ?, ?, ?, ?, ?)',
                [
                    $payheadId,
                    $request->payheadName,
                    $request->type,
                    $request->narration,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                    $request->ModifiedUser
                ]
            );

            //dd($result);


            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message' => 'payhead updated successfully',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => 500,
                'error'  => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            $payhead = Payhead::find($id);

            if (!$payhead) {

                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'Payhead not found',
                ], 404);
            }

            $result = DB::select(
                'SELECT * FROM delete_payhead(?)',
                [$id]
            );

            $response = $result[0];

            if ($response->status != 200) {

                DB::rollBack();

                return response()->json([
                    'status' => $response->status,
                    'error' => true,
                    'message' => $response->message,
                ], $response->status);
            }

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'Payhead deleted successfully',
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
    
    public function getPaySlip(Request $request)
    {
        $employeeId = (int) $request->employee_id;
        $branchId   = (int) $request->branch_id;
        $month      = Carbon::parse($request->month)
            ->startOfMonth()
            ->toDateString();

        $result = DB::select(
            'SELECT * FROM public.get_payslip(?, ?, ?)',
            [$employeeId, $month, $branchId]
        );

        if (empty($result)) {
            return response()->json([
                'status'  => false,
                'message' => 'Payslip not found for this employee and month',
            ], 404);
        }

        $data = (array) $result[0];

        $data['earnings'] = isset($data['earnings'])
            ? json_decode($data['earnings'], true)
            : [];

        $data['deductions'] = isset($data['deductions'])
            ? json_decode($data['deductions'], true)
            : [];

        $data['total_earnings']   = (float) $data['total_earnings'];
        $data['total_deductions'] = (float) $data['total_deductions'];
        $data['net_pay']          = (float) $data['net_pay'];

        $formatter = new NumberFormatter("en", NumberFormatter::SPELLOUT);
        $data['amount_in_words'] =
            ucfirst($formatter->format($data['net_pay'])) . " only";

        return response()->json([
            'status'  => true,
            'message' => 'Payslip fetched successfully',
            'data'    => $data
        ]);
    }
}