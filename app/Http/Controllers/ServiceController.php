<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Service;


class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $db_services = Service::all();

        return response()->json([
            'message' => 'loaded collection',
            'status' => true,
            'code' => 200,
            'list' => $db_services
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $data = $request->all();
        error_log($data['sfId']);

        Service::create($data);

        return response()->json([
            'message' => 'added new service',
            'status' => true,
            'code' => 200
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $db_service = Service::find($id);
        if($db_service == null){
            return response()->json([
                'message' => 'service doesnt exist'
            ], 200);
        }

        return response()->json([
            'message' => 'service loaded',
            'service' => $db_service
        ], 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        try{
            $data = $request->all();

            $db_service = Service::findOrFail($data['id']);
            $db_service::update(
                $data
            );

            return response()->json([
                'message' => 'service updated',
                'status' => true,
                'code' => 200
            ]);
        }catch(Exception $err){

            return response()->json([
                'message' => 'service couldnot be found',
                'status' => false,
                'code' => 400
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $db_service = Service::find($id);
        if($db_service == null){
            return response()->json([
                'message' => 'service couldnot be found',
                'status' => false,
                'code' => 400
            ]);
        }

        return response()->json([
            'message' => 'service deleted succesfully',
            'status' => true,
            'code' => 200
        ]);

    }
}
