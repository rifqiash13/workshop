<?php

namespace App\Http\Controllers\Admin\CRM;

use App\Http\Controllers\Admin\DashboardController;
use App\Models\CustomerFeedback;
use Illuminate\Http\Request;

class FeedbackController extends DashboardController
{
    public function index(Request $request, $page = 'dashboard')
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('crm-feedback') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        // Get feedbacks with details
        $feedbacks = CustomerFeedback::with(['user', 'booking'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate statistics
        $averageRating = round($feedbacks->avg('rating'), 1) ?: 0;
        $totalPendingComplaints = $feedbacks->where('status', 'pending')->whereNotNull('complaint')->count();
        $totalResolvedComplaints = $feedbacks->where('status', 'resolved')->whereNotNull('complaint')->count();

        $statCards = [
            ['label' => 'Rata-rata Rating', 'value' => $averageRating . ' / 5.0', 'sub' => 'Dari semua ulasan', 'tone' => 'orange'],
            ['label' => 'Keluhan Pending', 'value' => $totalPendingComplaints, 'sub' => 'Perlu ditangani segera', 'tone' => 'red'],
            ['label' => 'Keluhan Selesai', 'value' => $totalResolvedComplaints, 'sub' => 'Telah diselesaikan', 'tone' => 'emerald'],
            ['label' => 'Total Ulasan', 'value' => $feedbacks->count(), 'sub' => 'Kepuasan pelanggan', 'tone' => 'blue'],
        ];

        return view('components.dashboard.layouts.admin', [
            'current'       => 'crm-feedback',
            'currentView'   => 'dashboard.admin.crm.feedback.index',
            'menuConfig'    => $this->getAdminMenuConfig(),
            'pageMeta'      => $this->getPageMeta(),
            'statCards'     => $statCards,
            'feedbacks'     => $feedbacks,
        ]);
    }

    public function reply(Request $request, CustomerFeedback $feedback)
    {
        $currentUser = auth()->user();
        if (!$currentUser->hasPermission('crm-feedback') && !$currentUser->isSuperAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'response' => 'required|string',
            'status'   => 'required|in:pending,resolved,ignored',
        ]);

        $feedback->update([
            'response' => $validated['response'],
            'status'   => $validated['status'],
        ]);

        return redirect()->route('admin.crm.feedback.index')->with('success', 'Tanggapan berhasil disimpan.');
    }
}
