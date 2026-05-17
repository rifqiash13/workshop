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

        return view('dashboard.admin.layout', [
            'current'       => 'messages',
            'currentView'   => 'dashboard.admin.pages.messages',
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
            'message' => 'required|string|max:2000',
        ]);

        if ($request->has('booking_id')) {
            $booking = Booking::findOrFail($request->booking_id);
            $message = \App\Models\BookingMessage::create([
                'booking_id'  => $booking->id,
                'sender_type' => 'admin',
                'sender_id'   => Auth::id(),
                'message'     => $request->message,
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message->message,
                    'time'    => $message->created_at->format('H:i')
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
