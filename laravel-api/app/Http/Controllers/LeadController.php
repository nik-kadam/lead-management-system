<?php

namespace App\Http\Controllers;
use App\Models\Lead;
use App\Jobs\SendLeadToCrmJob;
use App\Http\Requests\StoreLeadRequest;
use Illuminate\Container\Attributes\Auth;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $leads = Lead::query()
                ->when(request('search'), function ($query, $search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                ->when(request('source'), function ($query, $source) {
                    $query->where('source', $source);
                })
                ->latest()
                ->paginate(10);

            return response()->json([
                'status' => true,
                'data' => $leads
            ], 200);

        } catch (\Exception $e){
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong'
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLeadRequest  $request)
    {
        try {
        $lead = Lead::create($request->validated());

        // Dispatch job to send lead to CRM
        SendLeadToCrmJob::dispatch($lead);
        return response()->json([
            'status' => true,
            'message' => 'Lead created successfully'
        ], 201);

        } catch (\Exception $e){
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong'
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $leadById = Lead::find($id);

            if($leadById){
                return response()->json([
                    'status' => true,
                    'data' => $leadById->load('crmLogs')
                ], 200);
            }

            return response()->json([
                'status' => false,
                'message' => 'Lead not found',
            ], 404);

        } catch (\Exception $e){
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong'
            ], 500);
        }
    }

}
