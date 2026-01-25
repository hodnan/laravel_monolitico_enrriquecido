<?php

namespace App\Http\Controllers;

use App\Events\CountVelueEvent;
use App\Events\MessageSent;
use App\Models\Chat;
use App\Models\CountValue;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;


class ChatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userId = Auth::user()->id;
        $toId = $request->to_id ?? null;

        $users = User::whereNot('id', $userId)->get(['id', 'name']);

        $chatList = Chat::where(function ($query) use ($userId, $toId) {            
            $query->whereRaw(DB::raw("'" . $userId . "' in (from_id, to_id)"));
            $query->whereRaw(DB::raw("'" . $toId . "' in (from_id, to_id)"));
        })
        ->get();

        return Inertia::render('Chat', [
            'users' => $users,
            'chatList' => $chatList,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $form = [
            'from_id' => Auth::user()->id,
            'to_id' =>  $request->to_id,
            'message' =>  $request->message,
        ];

        try {
            //code...
            $chat =  Chat::create($form);
            broadcast(new MessageSent($chat));
        } catch (\Throwable $th) {
            Log::error('', [$th->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Chat $chat)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chat $chat)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chat $chat)
    {
        //
    }
}
