<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateInquiryRequest;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $inquiries = Inquiry::with('property')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('submitted_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'status' => $status,
            'statuses' => ['new', 'contacted', 'qualified', 'closed'],
        ]);
    }

    public function edit(Inquiry $inquiry): View
    {
        $inquiry->load('property');

        return view('admin.inquiries.edit', [
            'inquiry' => $inquiry,
            'statuses' => ['new', 'contacted', 'qualified', 'closed'],
        ]);
    }

    public function update(UpdateInquiryRequest $request, Inquiry $inquiry): RedirectResponse
    {
        $inquiry->update($request->validated());

        return redirect()
            ->route('admin.inquiries.edit', $inquiry)
            ->with('success', 'Inquiry updated successfully.');
    }
}
