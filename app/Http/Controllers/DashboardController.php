<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SensorLog;

class DashboardController extends Controller
{
    public function index()
    {
        $latest = SensorLog::latest('detected_at')->first();

        $history = SensorLog::latest('detected_at')
            ->take(10)
            ->get();

        return view('dashboard', compact('latest', 'history'));
    }

    public function data()
    {
        return response()->json([
            'latest' => SensorLog::latest('detected_at')->first(),
            'history' => SensorLog::latest('detected_at')
                ->take(10)
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gas' => 'required|integer',
            'status' => 'required|in:aman,asap,api',
            'flame' => 'required|boolean',
        ]);

        $status = $validated['status'] === 'asap'
            ? 'gas'
            : $validated['status'];

        $sensor = SensorLog::create([
            'status' => $status,
            'mq2_value' => $validated['gas'],
            'flame_value' => $validated['flame'] ? 1 : 0,
            'detected_at' => now(),
        ]);

        return response()->json([
            'message' => 'Data sensor berhasil diterima',
            'data' => $sensor,
        ], 201);
    }
}
