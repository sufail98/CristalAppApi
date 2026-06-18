<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class SchoolController extends Controller
{
    public function GetSchool(Request $request)
    {
        $slno = $request->slno;
        $school = DB::select('SELECT * FROM public.get_school_by_serial(?)', [$slno]);

        // Check if found
        if (empty($school)) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'messages' => 'School Not Found',
            ], 200);
        }

        // Encrypt DatabaseName for each company
        $school_details = array_map(function ($school) {
            // Convert stdClass to array first if needed
            $school = (array) $school;

            if (!empty($school['dbName'])) {
                $school['dbNameDecrypt'] = $school['dbName'];
                $school['dbName'] = Crypt::encryptString($school['dbName']);
            }

            return $school;
        }, $school);

        return response()->json([
            'status' => 200,
            'error' => false,
            'messages' => 'School Retrieved Successfully',
            'school_details' => $school_details,
        ], 200);
    }
    public function store(Request $request)
    {

        $school = School::create([
            'AppStoreVersion' => $request->AppStoreVersion,
            'PlayStoreVersion' => $request->PlayStoreVersion,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Version Added successfully',
            'data' => $school
        ]);
    }
    public function update(Request $request, $id)
    {

        $school = School::find($id);

        if (!$school) {
            return response()->json([
                'status' => false,
                'message' => 'School not found'
            ], 404);
        }

        $school->update([
            'AppStoreVersion' => $request->AppStoreVersion,
            'PlayStoreVersion' => $request->PlayStoreVersion,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Version updated successfully',
            'data' => $school
        ]);
    }
}