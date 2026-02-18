<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class VisitesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $visites;

    public function __construct($visites)
    {
        $this->visites = $visites;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->visites;
    }

    /**
    * Définit les titres des colonnes Excel
    */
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

    /**
    * Mappe les données pour chaque ligne
    * Ajout de sécurités pour éviter l'écran blanc si une donnée est nulle
    */
    public function map($visite): array
    {
        return [
            $visite->created_at ? $visite->created_at->format('d/m/Y') : 'N/A',
            $visite->created_at ? $visite->created_at->format('H:i') : 'N/A',
            optional($visite->visiteur)->nom_complet ?? 'Visiteur inconnu',
            optional($visite->visiteur)->entreprise ?? 'N/A',
            $visite->motif ?? 'Non spécifié',
            optional($visite->agent)->name ?? optional($visite->user)->name ?? 'N/A',
            ($visite->statut === 'terminee' || $visite->statut === 'termine') ? 'Sorti' : 'En cours',
        ];
    }
}