<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Livre;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class PublicCatalogueController extends Controller
{
    public function nouveautes(): View
    {
        $livres = Livre::query()
            ->with(['auteur', 'categorie'])
            ->where('disponible', true)
            ->latest() // ou ->orderByDesc('date_entree') selon votre schéma
            ->take(6)
            ->get();

        return view('public.nouveautes', compact('livres'));
    }

    public function mediatheque(): View
    {
        return view('public.mediatheque');
    }

    public function tableauDeBord(): View
    {
        $categories = Categorie::query()
            ->where('active', true)
            ->withCount([
                'livres',
                'livres as livres_disponibles_count' => fn (Builder $query) => $query->where('disponible', true),
            ])
            ->orderByDesc('livres_count') // ou livres_disponibles_count selon la règle retenue
            ->get();

        return view('public.tableau-de-bord', compact('categories'));
    }
}
