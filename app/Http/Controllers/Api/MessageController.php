<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::with(['sender', 'receiver'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $messages,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sender_id' => 'required|exists:users,id',
            'receiver_id' => 'required|exists:users,id|different:sender_id',
            'order_id' => 'nullable|exists:orders,id',
            'message' => 'required|string',
        ]);

        $message = Message::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dikirim',
            'data' => $message->load(['sender', 'receiver']),
        ], 201);
    }

    public function show(Message $message)
    {
        return response()->json([
            'success' => true,
            'data' => $message->load(['sender', 'receiver']),
        ]);
    }

    public function update(Request $request, Message $message)
    {
        $validated = $request->validate([
            'read_at' => 'nullable|date',
        ]);

        $message->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Status pesan diperbarui',
            'data' => $message,
        ]);
    }

    public function destroy(Message $message)
    {
        $message->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pesan berhasil dihapus',
        ]);
    }
}