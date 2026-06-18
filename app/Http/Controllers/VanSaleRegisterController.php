<?php

namespace App\Http\Controllers;

use App\Models\VanSaleRegister;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VanSaleRegisterController extends Controller
{
    public function checkRegistration(Request $request)
    {
        //dd($request->all());
       DB::beginTransaction();
       try {
            $deviceId = $request->deviceId;

            $result = DB::select(
                "SELECT * FROM public.get_van_sale_registration(?)",
                [$deviceId]
            );
            DB::commit();

            return response()->json([
                'status' => 200,
                'error' => false,
                'data' => $result[0] ?? null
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
}
