<?php

namespace App\Exports;

use App\Models\Visite;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class VisitesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $visites;

    public function __construct($visites)
    {
        $this->visites = $visites;
    }

    public function collection()
    {
        return $this->visites;
    }

    // Définit les titres des colonnes Excel
    public function headings(): array
    {
        return [
            'Date',
            'Heure Arrivée',
            'Visiteur',
            'Entreprise',
            'Motif',
            'Hôte / Agent',
            'Statut',
        ];
    }

    // Mappe les données pour chaque ligne
    public function map($visite): array
    {
        return [
            $visite->created_at->format('d/m/Y'),
            $visite->created_at->format('H:i'),
            $visite->visiteur->nom_complet,
            $visite->visiteur->entreprise ?? 'N/A',
            $visite->motif,
            $visite->user->name ?? 'N/A',
            $visite->statut === 'terminee' ? 'Sorti' : 'En cours',
        ];
    }
}