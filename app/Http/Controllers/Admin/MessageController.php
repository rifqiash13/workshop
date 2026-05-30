<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $bookings = Booking::whereHas('messages')
            ->with(['user', 'messages' => function($q) {
                $q->latest();
            }])
            ->get();
            
        $contactMessages = \App\Models\ContactMessage::latest()->get();

        $chats = collect();
        foreach ($bookings as $b) {
            $lastMsg = $b->messages->first();
            $chats->push((object)[
                'type' => 'booking',
                'id' => $b->id,
                'name' => $b->user->name,
                'subtitle' => '#' . $b->booking_code,
                'last_message' => $lastMsg ? ($lastMsg->sender_type === 'admin' ? 'Anda: ' : '') . $lastMsg->message : '',
                'time' => $lastMsg ? $lastMsg->created_at : $b->created_at,
                'has_unread' => $b->messages->where('sender_type', 'user')->whereNull('read_at')->count() > 0,
                'model' => $b,
            ]);
        }
        foreach ($contactMessages as $c) {
            $chats->push((object)[
                'type' => 'contact',
                'id' => $c->id,
                'name' => $c->name,
                'subtitle' => 'Pesan dari Website',
                'last_message' => $c->admin_reply ? 'Anda: ' . $c->admin_reply : $c->message,
                'time' => $c->created_at,
                'has_unread' => $c->status === 'unread',
                'model' => $c,
            ]);
        }
        $chats = $chats->sortByDesc('time')->values();

        $activeType = null;
        $activeItem = null;

        if ($request->has('booking')) {
            $activeType = 'booking';
            $activeItem = Booking::with(['user', 'messages.sender'])->find($request->booking);
            if ($activeItem) {
                $activeItem->messages()->where('sender_type', 'user')->whereNull('read_at')->update(['read_at' => now()]);
            }
        } elseif ($request->has('contact')) {
            $activeType = 'contact';
            $activeItem = \App\Models\ContactMessage::find($request->contact);
            if ($activeItem && $activeItem->status === 'unread') {
                $activeItem->update(['status' => 'read']);
            }
        } elseif ($chats->isNotEmpty()) {
            $first = $chats->first();
            $activeType = $first->type;
            if ($activeType === 'booking') {
                $activeItem = Booking::with(['user', 'messages.sender'])->find($first->id);
                if ($activeItem) {
                    $activeItem->messages()->where('sender_type', 'user')->whereNull('read_at')->update(['read_at' => now()]);
                }
            } else {
                $activeItem = \App\Models\ContactMessage::find($first->id);
                if ($activeItem && $activeItem->status === 'unread') {
                    $activeItem->update(['status' => 'read']);
                }
            }
        }

        $dashController = app(\App\Http\Controllers\Admin\DashboardController::class);
        $reflection     = new \ReflectionClass($dashController);
        $menuMethod = $reflection->getMethod('getAdminMenuConfig');
        $menuMethod->setAccessible(true);
        $metaMethod = $reflection->getMethod('getPageMeta');
        $metaMethod->setAccessible(true);

        return view('components.dashboard.layouts.app', [
            'current'       => 'messages',
            'currentView'   => 'dashboard.admin.transaksi.pesanMasuk.index',
            'menuConfig'    => $menuMethod->invoke($dashController),
            'pageMeta'      => $metaMethod->invoke($dashController),
            'statCards'     => [],
            'chats'         => $chats,
            'activeType'    => $activeType,
            'activeItem'    => $activeItem,
        ]);
    }

    public function reply(Request $request)
    {
        $request->validate([
            'message'     => 'nullable|string|max:2000',
            'attachment'  => 'nullable|file|max:20480', // up to 20MB
            'reply_to_id' => 'nullable|exists:booking_messages,id',
        ]);

        if ($request->has('booking_id')) {
            $booking = Booking::findOrFail($request->booking_id);
            
            $attachmentPath = null;
            $attachmentName = null;
            $attachmentType = null;
            
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $attachmentPath = $file->store('messages/attachments', 'public');
                $attachmentName = $file->getClientOriginalName();
                
                $mime = $file->getMimeType();
                if (str_contains($mime, 'image/')) {
                    $attachmentType = 'image';
                } elseif (str_contains($mime, 'video/')) {
                    $attachmentType = 'video';
                } else {
                    $attachmentType = 'file';
                }
            }

            if (!$request->message && !$attachmentPath) {
                return response()->json(['error' => 'Pesan atau lampiran harus diisi.'], 422);
            }

            $message = \App\Models\BookingMessage::create([
                'booking_id'      => $booking->id,
                'reply_to_id'     => $request->reply_to_id,
                'sender_type'     => 'admin',
                'sender_id'       => Auth::id(),
                'message'         => $request->message ?? '',
                'attachment_path' => $attachmentPath,
                'attachment_name' => $attachmentName,
                'attachment_type' => $attachmentType,
            ]);

            $message->load('replyTo');

            if ($request->wantsJson()) {
                return response()->json([
                    'success'         => true,
                    'message'         => $message->message,
                    'attachment_path' => $message->attachment_path ? \Illuminate\Support\Facades\Storage::url($message->attachment_path) : null,
                    'attachment_name' => $message->attachment_name,
                    'attachment_type' => $message->attachment_type,
                    'time'            => $message->created_at->format('H:i'),
                    'reply_to'        => $message->replyTo ? [
                        'id'              => $message->replyTo->id,
                        'message'         => $message->replyTo->message,
                        'sender_name'     => $message->replyTo->isFromAdmin() ? 'Admin' : ($booking->user->name ?? 'Pelanggan'),
                        'attachment_type' => $message->replyTo->attachment_type,
                        'attachment_name' => $message->replyTo->attachment_name,
                    ] : null,
                ]);
            }
            return redirect()->route('admin.messages', ['booking' => $booking->id]);
            
        } elseif ($request->has('contact_id')) {
            $contact = \App\Models\ContactMessage::findOrFail($request->contact_id);
            $contact->update([
                'admin_reply' => $request->message,
                'status' => 'replied',
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $request->message,
                    'time'    => now()->format('H:i')
                ]);
            }
            return redirect()->route('admin.messages', ['contact' => $contact->id]);
        }

        return redirect()->route('admin.messages');
    }
}
