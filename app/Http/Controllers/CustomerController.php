<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;

use function PHPUnit\Framework\isEmpty;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $getListCustomer = Customer::orderBy('created_at', 'desc')->paginate(20);
        return view('crm.customer', [
                'title' => "Customer",
                'data' => $getListCustomer
            ]
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validation = $request->validate([
            'customer_name' => 'required',
            'company_name' => 'required',
            'customer_email' => 'required',
            'phone' => 'required',
        ]);
        Customer::create($validation);
        return redirect()
            ->route('customer.index')
            ->with('success', "Successfully added new Customer.");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function search(Request $request): JsonResponse{
        $term = trim((string) $request->input('term', ''));

        if($term === ''){
            return response()->json([
                'results' => []
            ]);
        }

        $customers = Customer::query()
                    ->where('customer_name', 'like', '%'. $term . '%')
                    ->orderBy('customer_name')
                    ->limit(10)
                    ->get(['id', 'customer_name', 'company_name', 'customer_email', 'phone']);

        return response()->json([
            'results' => $customers->map(function ($customers){
                return [
                    'id' => $customers->id,
                    'customer_name' => $customers->customer_name,
                    'company_name' => $customers->company_name,
                    'customer_email' => $customers->customer_email,
                    'phone' => $customers->phone
                ];
            }),
        ]);
    }
}
