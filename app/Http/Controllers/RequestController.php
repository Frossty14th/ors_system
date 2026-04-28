<?php

namespace App\Http\Controllers;

use App\Models\OcnRequest;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function index()
    {
        $requests = OcnRequest::latest()->get();
        return view('requests.index', compact('requests'));
    }

    public function create()
    {
        return view('requests.ocn');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'document_no'        => 'nullable|string',
            'concern_department' => 'required|string',
            'items_list'         => 'nullable|string',
            'requestor_name'     => 'required|string',
            'px_category'        => 'required|string',
            'case_no'            => 'required|string',
            'first_name'         => 'required|string',
            'middle_name'        => 'nullable|string',
            'last_name'          => 'required|string',
        ]);

        $validated['status'] = 'pending';

        OcnRequest::create($validated);

        return redirect()->route('requests.index')->with('success', 'OCN Submitted for Verification!');
    }

    public function show($id)
    {
        $request = OcnRequest::findOrFail($id);
        return view('requests.show', compact('request'));
    }

    public function updateStatus(Request $request, $id)
    {
        $ocnRequest = OcnRequest::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:approved,declined,verified,resubmit'
        ]);

        $ocnRequest->update(['status' => $request->status]);

        return back()->with('success', 'Status updated to ' . ucfirst($request->status));
    }
}