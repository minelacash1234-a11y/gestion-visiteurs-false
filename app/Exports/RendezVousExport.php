<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Carbon\Carbon;

class RendezVousExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $data;

    /**
     * Initialisation avec la collection de données
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Retourne la collection
     */
    public function collection()
    {
        return $this->data;
    }

    /**
     * Entêtes de colonnes (Majuscules pour un look pro)
     */
    public function headings(): array
    {
        return [
            'DATE DU RDV',
            'HEURE',
            'NOM DU VISITEUR',
            'SOCIÉTÉ / ENTREPRISE',
            'OBJET DU RENDEZ-VOUS',
            'AGENT / HÔTE',
            'STATUT'
        ];
    }

    /**
     * Mapping sécurisé des données
     */
    public function map($rdv): array
    {
        // Concaténation manuelle du nom pour éviter l'erreur si 'nom_complet' n'existe pas
        $nomVisiteur = $rdv->visiteur 
            ? strtoupper($rdv->visiteur->nom) . ' ' . $rdv->visiteur->prenom 
            : 'INCONNU';

        $nomAgent = $rdv->agent 
            ? strtoupper($rdv->agent->nom) 
            : ($rdv->nom_hote ?? 'N/A');

        return [
            $rdv->date_rendez_vous ? Carbon::parse($rdv->date_rendez_vous)->format('d/m/Y') : 'N/A',
            $rdv->heure_debut ? Carbon::parse($rdv->heure_debut)->format('H:i') : '--:--',
            $nomVisiteur,
            ($rdv->visiteur && $rdv->visiteur->societe) ? strtoupper($rdv->visiteur->societe) : 'PARTICULIER',
            $rdv->objet ?? 'NON SPÉCIFIÉ',
            $nomAgent,
            strtoupper($rdv->statut ?? 'EN ATTENTE')
        ];
    }

    /**
     * Mise en forme du document Excel
     */
    public function styles(Worksheet $sheet)
    {
        $lastRow = count($this->data) + 1;
        
        // 1. Alignement général (centré verticalement)
        $sheet->getStyle('A1:G' . $lastRow)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        // 2. Centrage horizontal pour les colonnes courtes
        $sheet->getStyle('A1:B' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G1:G' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        return [
            // Style de la ligne d'en-tête
            1 => [
                'font' => [
                    'bold' => true, 
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 12
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2D43B3'] // Bleu marine FCPB
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ],
            
            // Bordures fines et grises pour tout le tableau
            'A1:G' . $lastRow => [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CCCCCC'],
                    ],
                ],
            ],
        ];
    }
}