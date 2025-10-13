<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quotation;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Quotation::with(['user','vehicle'])->latest();

        if ($request->filled('status') && in_array($request->status, ['pending','approved','rejected'])) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $q = '%'.$request->q.'%';
            $query->where(function($sub) use ($q) {
                $sub->where('problem_description','like',$q)
                    ->orWhereHas('user', function($s) use ($q){ $s->where('name','like',$q)->orWhere('email','like',$q); })
                    ->orWhereHas('vehicle', function($s) use ($q){ $s->where('plate','like',$q)->orWhere('brand','like',$q)->orWhere('model','like',$q); });
            });
        }

        $cotizaciones = $query->paginate(10)->withQueryString();

        return view('admin.index', compact('cotizaciones'));
    }
}

