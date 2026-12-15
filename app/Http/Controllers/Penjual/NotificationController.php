<?php

namespace App\Http\Controllers\Penjual;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * API: List notifications of one user.
     */
    public function apiGet(Request $request): JsonResponse
    {
        $idUser = $request->integer('id_user');

        $notifications = Notifikasi::when($idUser, fn ($query) => $query->where('id_user', $idUser))
            ->orderByDesc('id_notifikasi')
            ->get();

        return response()->json([
            'status' => 'success',
            'unread' => $notifications->where('dibaca', false)->count(),
            'data' => $notifications,
        ]);
    }

    /**
     * API: Mark one notification or all notifications as read.
     */
    public function apiStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_user' => ['required', 'integer', 'exists:users,id_user'],
            'id_notifikasi' => ['nullable', 'integer', 'exists:notifikasi,id_notifikasi'],
        ]);

        Notifikasi::where('id_user', $validated['id_user'])
            ->when($validated['id_notifikasi'] ?? null, fn ($query, $id) => $query->where('id_notifikasi', $id))
            ->update(['dibaca' => true]);

        return response()->json(['status' => 'success', 'message' => 'Notifikasi ditandai sudah dibaca']);
    }
}
