<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\Audit;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $query = Audit::with('user')->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        $logs = $query->paginate(20)->withQueryString();
        $users = User::orderBy('name')->get();

        // Correspond au fichier : resources/views/admin/audit/index.blade.php
        return view('admin.audit.index', compact('logs', 'users'));
    }

    public function exportPDF(Request $request)
    {
        $query = Audit::with('user')->latest();

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        $logs = $query->get();
        
        $data = [
            'title' => "REGISTRE D'AUDIT ET DE TRAÇABILITÉ SÉCURITÉ",
            'date'  => now()->format('d/m/Y H:i'),
            'logs'  => $logs,
            'fcpb'  => 'FCPB - Gestion des Visiteurs'
        ];

        return Pdf::loadView('admin.audit.pdf', $data)
                  ->setPaper('a4', 'landscape')
                  ->download('Rapport_Audit_FCPB_' . now()->format('Ymd_His') . '.pdf');
    }
}