<?php

namespace App\Http\Controllers\Painel\System;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Notificações do utilizador autenticado — notificações nativas do Laravel
 * (tabela notifications: notifiable, data, read_at), as que a migração cria.
 */
class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user          = $request->user();
        $notifications = $user->notifications()->latest()->paginate(20);
        $unreadCount   = $user->unreadNotifications()->count();

        return view('system.notifications.index', compact('notifications', 'unreadCount'));
    }

    public function markAsRead(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $request->user()->notifications()->findOrFail($id)->markAsRead();

        return $request->expectsJson() ? response()->json(['ok' => true]) : back();
    }

    public function markAllAsRead(Request $request): JsonResponse|RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return $request->expectsJson() ? response()->json(['ok' => true]) : back();
    }

    public function destroy(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $request->user()->notifications()->findOrFail($id)->delete();

        return $request->expectsJson() ? response()->json(['ok' => true]) : back();
    }
}