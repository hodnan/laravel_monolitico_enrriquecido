<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;

// Broadcast::channel('private-chat.{id}', function ($user, $id) {
//     Log::info('Broadcast auth chamado', ['user' => $user?->id, 'id' => $id]);
//     return true; // ← força aceitar tudo (só pra testar!)
// });

Broadcast::channel('chat.{to_id}', function ($user, $to_id) {
    
    return (int) $user->id === (int) $to_id;
});
