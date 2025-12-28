<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;


use App\Models\FlatCostSheet;

class DashboardController extends Controller
{
     public function index()
    {
        return view('frontpage');
    }

   
         public function flat_cost_fun(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'full_name'       => 'required|string|min:3|max:150',
            'mobile_number'   => 'required|string|min:10|max:15',
            'email'           => 'nullable|email|max:150',
            'flat_num'        => 'nullable|string|max:50',
            'type'            => 'required|string|max:50',
            'area'            => 'required|integer',
            'rate'            => 'required|numeric',
            'carpet_area'     => 'required|numeric',
            'agreement_cost'  => 'required|numeric',
            'mseb'            => 'nullable|numeric',
            'society'         => 'nullable|numeric',
            'club_house'      => 'nullable|numeric',
            'stamp_duty'      => 'nullable|numeric',
            'registration'    => 'nullable|numeric',
            'maintenance'     => 'nullable|numeric',
            'gst'             => 'nullable|numeric',
        ]);

        // Convert nullable values to 0
        $totalCost =
            (float) $validated['agreement_cost'] +
            (float) ($validated['mseb'] ?? 0) +
            (float) ($validated['society'] ?? 0) +
            (float) ($validated['club_house'] ?? 0) +
            (float) ($validated['stamp_duty'] ?? 0) +
            (float) ($validated['registration'] ?? 0) +
            (float) ($validated['maintenance'] ?? 0) +
            (float) ($validated['gst'] ?? 0);

        // OPTIONAL: auto-calculate agreement cost
        // $validated['agreement_cost'] = $validated['area'] * $validated['rate'];

        // Save data
        FlatCostSheet::create(array_merge($validated, [
            'total_cost' => $totalCost
        ]));

        return redirect()
            ->back()
            ->with('success', 'Details saved successfully.');
    }

    public function show_data()
{
    $costSheets = FlatCostSheet::latest()->get();

    return view('contact', compact('costSheets'));
}

public function show_details_fun($id)
{
    $costSheet = FlatCostSheet::findOrFail($id);

    return view('details', compact('costSheet'));
}


public function viewPdf($id)
{
    $costSheet = FlatCostSheet::findOrFail($id);

    $pdf = Pdf::loadView('pdf', compact('costSheet'))
              ->setPaper('A4', 'portrait');


    return $pdf->stream('pdf');
}

 }

