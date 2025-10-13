<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quotation;
use Illuminate\Support\Facades\Auth;

class ServiceHistoryController extends Controller
{
    public function index()
    {
        $historial = Quotation::where('user_id', Auth::id())
            ->with('vehicle')
            ->latest()
            ->get();
        return view('historial.index', compact('historial'));
    }
}
