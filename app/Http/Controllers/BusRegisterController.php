<?php

namespace App\Http\Controllers;

use App\Models\BusRegister;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class BusRegisterController extends Controller
{
    public function index(Request $request)
    {
        try {

            $branchId = $request->input('branchId');
            $userId   = $request->input('userId');

            $branchId = ($branchId === 'null' || $branchId === null) ? null : (int) $branchId;
            $userId   = ($userId === 'null' || $userId === null) ? null : (int) $userId;

            $result = DB::select(
                'SELECT * FROM public.get_all_busregister(?, ?)',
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
    public function show($BusRegisterId)
    {
        try {

            $result = DB::select(
                'SELECT * FROM public.get_busregister_byid(?)',
                [$BusRegisterId]
            );

            if (empty($result)) {
                return response()->json([
                    'status'  => 404,
                    'error'   => true,
                    'message' => 'busregister not found'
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
                'SELECT public.insert_busregister(?, ?, ?, ?, ?,?,?,?,?,?,?,?,?,?,?,?)',
                [
                    (BusRegister::max('BusRegisterId') ?? 0) + 1,
                    $request->AdmNo,
                    $request->VehicleId,
                    $request->RouteId,
                    $request->BoardingPointId,
                    $request->DOJ,
                    $request->Fare,
                    $request->Remark,
                    $request->Status,
                    $request->AccYear,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->UpdateStatus,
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

    public function update(Request $request, $BusRegisterId)
    {
        DB::beginTransaction();

        try {
            $BusRegister = BusRegister::find($BusRegisterId);

            if (!$BusRegister) {
                return response()->json([
                    'status' => 404,
                    'error'  => true,
                    'message' => 'busregister not found',
                ], 404);
            }

            DB::select(
                'SELECT public.update_busregister(?, ?, ?, ?,?,?,?,?,?,?,?,?,?,?,?,?)',
                [
                    $BusRegisterId,              // numeric
                    $request->AdmNo,
                    $request->VehicleId,
                    $request->RouteId,
                    $request->BoardingPointId,
                    $request->DOJ,
                    $request->Fare,
                    $request->Remark,
                    $request->Status,
                    $request->AccYear,
                    $request->StandardId,
                    $request->DivisionId,
                    $request->UpdateStatus,
                    $request->branchId,
                    now()->setTimezone('Asia/Kolkata')->format('Y-m-d H:i:s'),   // CreatedDate
                    $request->ModifiedUser   // CreatedUser
                ]
            );

            DB::commit();

            return response()->json([
                'status' => 200,
                'error'  => false,
                'message' => 'busregister updated successfully',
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
            $BusRegisterId = BusRegister::find($id);

            if (empty($BusRegisterId)) {
                return response()->json([
                    'status' => 404,
                    'error' => true,
                    'message' => 'busregister not found',
                ], 404);
            }

            DB::select('SELECT delete_busregister(?)', [$id]);

            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'message' => 'busregister deleted successfully',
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

    public function busRegisterReport(Request $request)
    {
        try {

            $accYear          = $request->AccYear ?? '2026-2027';
            $standardId       = $request->StandardId ?? 0;
            $divisionId       = $request->DivisionId ?? 0;
            $vehicleId        = $request->VehicleId ?? 0;
            $routeId          = $request->RouteId ?? 0;
            $boardingPointId  = $request->BoardingPointId ?? 0;
            $placeId          = $request->PlaceId ?? 0;
            $orderBy          = $request->OrderBy ?? '';
            $userId           = $request->userId ?? null;

            $data = DB::select(
                'SELECT * FROM busregisterreportfill(?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $accYear,
                    $standardId,
                    $divisionId,
                    $vehicleId,
                    $routeId,
                    $boardingPointId,
                    $placeId,
                    $orderBy,
                    $userId
                ]
            );

            return response()->json([
                'status' => 200,
                'error'  => false,
                'data'   => $data
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'error'  => true,
                'message'=> $e->getMessage()
            ], 500);
        }
    }
}
