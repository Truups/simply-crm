<?php

namespace App\Http\Controllers;

use App\Models\Leads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadsController extends Controller
{
    public function getListLeads()
    {
        $getLeads = Leads::with([
            'customerLeads:id,customer_name,company_name,customer_email,phone',
            'assignedTo:id,name',
        ])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('crm.leads', [
            'title' => 'Leads',
            'data' => $getLeads
        ]);
    }

    public function createLeadsPage()
    {
        return view('crm.form.index', [
            'lead' => null,
            'title' => 'Create New Lead',
            'action' => route('leads.store'),
            'method' => 'POST'
        ]);
    }

    public function editLeads(Leads $lead)
    {
        return view('crm.form.index', [
            'lead' => $lead,
            'title' => 'Edit Lead',
            'action' => route('leads.update', $lead),
            'method' => 'PUT'
        ]);
    }

    public function storeLeads(Request $request)
    {
        $validateInput = $request->validate([
            'lead' => 'required',
            'company_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'source' => 'required',
            'status' => 'required',
            'customer-id' => 'required|integer',
            'description' => 'required',
            'assigned_to' => 'nullable|integer|exists:users,id',
        ]);
        $customer_code = $validateInput['customer-id'];
        $assigned_to = $request->filled('assigned_to') ? $request->assigned_to : Auth::user()->id;

        unset($validateInput['customer-id']);
        $validateInput['assigned_to'] = $assigned_to;
        $validateInput['customer_code'] = $customer_code;

        Leads::create($validateInput);
        return redirect('/leads')
            ->with('success', 'Lead Created!');
    }

    public function updateLeads(Request $request, Leads $lead)
    {
        $validateInput = $request->validate([
            'lead' => 'required',
            'company_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'source' => 'required',
            'status' => 'required',
            'customer-id' => 'required|integer'
        ]);
        $customer_code = $validateInput['customer-id'];
        $assigned_to = $request->assigned_to;

        unset($validateInput['customer-id']);
        $validateInput['assigned_to'] = $assigned_to;
        $validateInput['customer_code'] = $customer_code;

        $lead->update($validateInput);
        return redirect('/leads')
            ->with('success', 'Leads Updated!');
    }


    public function delete($id)
    {
        Leads::find($id)->delete();
        return redirect('leads')
            ->with('success', "Leads deleted succesfully");
    }
}
