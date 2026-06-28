<?php

namespace App\Http\Controllers;

use App\Services\MqttService;
use Illuminate\Http\Request;

class BroadcastController extends Controller
{
    public function broadcastMessage(Request $request, MqttService $mqtt)
    {
        $message = $request->input('message');

        // save the message to the database
        \App\Models\Message::create(['content' => $message]);

        $mqtt->publish(
            'chat/messages', $message
        );

        return redirect()->route('welcome')->with('success', 'Message broadcasted successfully!');
    }
}
