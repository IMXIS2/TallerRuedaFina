<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quotation;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;

class QuotationController extends Controller
{
    public function index(Request $request)
    {
        $query = Quotation::where('user_id', Auth::id())->with('vehicle');

        if ($request->filled('status') && in_array($request->status, ['pending','approved','rejected'])) {
            $query->where('status', $request->status);
        }
        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        $cotizaciones = $query->latest()->get();

        if ($request->boolean('export') && $request->export === 'csv') {
            $filename = 'cotizaciones_'.date('Ymd_His').'.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];
            $callback = function () use ($cotizaciones) {
                $out = fopen('php://output', 'w');
                fputcsv($out, ['Fecha','Vehículo','Placa','Marca','Modelo','Monto','Estado','Descripción']);
                foreach ($cotizaciones as $c) {
                    fputcsv($out, [
                        optional($c->created_at)->format('Y-m-d H:i'),
                        optional($c->vehicle)->id,
                        optional($c->vehicle)->plate,
                        optional($c->vehicle)->brand,
                        optional($c->vehicle)->model,
                        $c->amount,
                        $c->status,
                        $c->problem_description,
                    ]);
                }
                fclose($out);
            };
            return response()->stream($callback, 200, $headers);
        }

        $vehicles = Auth::user()->vehicles()->orderBy('plate')->get();
        return view('cotizaciones.index', compact('cotizaciones','vehicles'));
    }

    public function create()
    {
        $vehicles = Auth::user()->vehicles;
        $brands = [
            'Toyota','Honda','Ford','Chevrolet','Nissan','Hyundai','Kia','Volkswagen','BMW','Mercedes-Benz','Audi','Mazda','Subaru','Renault','Peugeot'
        ];
        return view('cotizaciones.create', compact('vehicles','brands'));
    }

    public function store(Request $request)
    {
        $isNew = $request->input('vehicle_id') === 'new';

        $rules = [
            'problem_description' => 'required|string|max:255',
        ];
        if ($isNew) {
            $rules = array_merge($rules, [
                'new_plate' => 'required|string|max:20',
                'new_brand' => 'required|string|max:100',
                'new_model' => 'required|string|max:100',
                'new_year' => 'nullable|integer|min:1900|max:'.(date('Y')+1),
                'new_vin' => 'nullable|string|max:50',
            ]);
        } else {
            $rules = array_merge($rules, [
                'vehicle_id' => 'required|exists:vehicles,id',
            ]);
        }

        $validated = $request->validate($rules);

        if ($isNew) {
            $vehicle = Vehicle::create([
                'user_id' => Auth::id(),
                'plate' => $validated['new_plate'],
                'brand' => $validated['new_brand'],
                'model' => $validated['new_model'],
                'year' => $validated['new_year'] ?? null,
                'vin' => $validated['new_vin'] ?? null,
            ]);
            $vehicleId = $vehicle->id;
        } else {
            $vehicleId = $validated['vehicle_id'];
        }

        $amount = rand(5000, 33000);

        Quotation::create([
            'user_id' => Auth::id(),
            'vehicle_id' => $vehicleId,
            'problem_description' => $validated['problem_description'],
            'amount' => $amount,
            'status' => 'pending',
        ]);

        return redirect()->route('cotizaciones.index')->with('success', 'Cotización creada correctamente.');
    }
}
