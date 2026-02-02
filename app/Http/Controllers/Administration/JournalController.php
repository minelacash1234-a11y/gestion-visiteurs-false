<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Models\JournalAction;

class JournalController extends Controller
{
    public function index()
    {
        $journaux = JournalAction::with('utilisateur')->orderByDesc('created_at')->get();
        return view('journaux.index', compact('journaux'));
    }
}
