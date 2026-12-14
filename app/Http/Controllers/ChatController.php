<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $contacts = $user->role === 'pembeli'
            ? User::whereIn('role', ['admin', 'penjual'])->get()
            : User::where('role', 'pembeli')->get();

        $activeContact = $request->filled('with')
            ? User::find($request->with)
            : $contacts->first();

        $messages = collect();
        if ($activeContact) {
            $messages = Message::where(function ($q) use ($user, $activeContact) {
                $q->where('sender_id', $user->id)->where('receiver_id', $activeContact->id);
            })->orWhere(function ($q) use ($user, $activeContact) {
                $q->where('sender_id', $activeContact->id)->where('receiver_id', $user->id);
            })->orderBy('created_at')->get();
        }

        return view('chat.index', compact('contacts', 'activeContact', 'messages'));
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'receiver_id' => ['required', 'exists:users,id'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $data['receiver_id'],
            'message' => $data['message'],
        ]);

        return redirect()->route('chat.index', ['with' => $data['receiver_id']]);
    }
}
