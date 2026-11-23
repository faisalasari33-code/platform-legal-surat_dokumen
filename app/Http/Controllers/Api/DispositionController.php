<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Models\Disposition;
use Illuminate\Http\Request;

class DispositionController extends Controller
{
    //
    public function index()
    {
        $dispositions = Disposition::with(['mail', 'sender', 'receiver'])->latest()->get();

        return response()->json([
            'succes' => true,
            'data' => $dispositions
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mail_id' => 'required|exists:mails,id',
            'sender_id' => 'required|exists:users,id',
            'receiver' => 'required|exists:users,id',
            'instruction' => 'required|string',
            'due_date' => 'nullable|date'
        ]);

        $dispositions = Disposition::create($validated);
    }
}
