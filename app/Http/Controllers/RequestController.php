<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request as HttpRequest;
use App\Models\Request as OcnRequest; // We alias it to avoid confusion with the HttpRequest
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    public function store(HttpRequest $request)
    {
        // 1. Validate the input
        $request->validate([
            'ocn_type' => 'required',
            'purpose' => 'required|min:5',
        ]);

        // 2. Save to database
        OcnRequest::create([
            'requestor_name' => Auth::user()->name,
            'employee_no' => Auth::user()->employee_no,
            'ocn_type' => $request->ocn_type,
            'purpose' => $request->purpose,
            'status' => 'pending',

            // New fields from
            'concern_department' => $request->concern_department,
            'px_category' => $request->px_category,
            'case_no' => $request->case_no,
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'document_no' => $request->document_no,
            'item_description' => $request->item_description,
            'quantity' => $request->quantity,
        ]);

        // 3. Go back with a success message
        return redirect()->back()->with('success', 'OCN Request submitted successfully!');
    }
}