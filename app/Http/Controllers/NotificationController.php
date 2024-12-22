<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // Lista todas as notificações do utilizador autenticado
    public function index()
{
    $notifications = Auth::user()
        ->notifications()
        ->with('responder', 'question') 
        ->orderBy('created_at', 'desc')
        ->get();

    foreach ($notifications as $notification) {
        // Caso precise processar dinamicamente o texto
        if (str_contains($notification->message, 'votou')) {
            $notification->type = 'vote';
        } else {
            $notification->type = 'reply';
        }
    }

    return view('notifications.index', ['notifications' => $notifications]);
}

    // Marcar uma notificação como lida
    public function markAsRead($id)
    {
        $notification = Notification::find($id);

        if (!$notification || $notification->user_id != Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Notificação não encontrada.'], 404);
        }

        $notification->update(['is_read' => true]);

        return response()->json(['success' => true, 'message' => 'Notificação marcada como lida.']);
    }

    // Marcar todas as notificações como lidas
    public function markAllAsRead()
    {
        Auth::user()
            ->notifications()
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true, 'message' => 'Todas as notificações foram marcadas como lidas.']);
    }
}
