@extends('layouts.master')

@section('content')
    <h1>Frais Hors Forfait de la fiche : {{ $frais->anneemois }} / {{ $frais->titre }}</h1>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Date</th>
            <th>Libellé</th>
            <th>Montant</th>
            <th></th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @foreach($listeHF as $fraisHF)
            <tr>
                <td>{{ $fraisHF->date_fraishorsforfait }}</td>
                <td>{{ $fraisHF->lib_fraishorsforfait }}</td>
                <td class="text-end">{{ $fraisHF->montant_fraishorsforfait }}</td>
                <td>
                    <a href="{{ route('editFraisHF', $fraisHF->id_fraishorsforfait) }}"><i class="bi bi-pencil"></i></a>
                </td>
                <td>
                    <a href="{{ route('removeFraisHF', $fraisHF->id_fraishorsforfait) }}" class="text-danger"
                       onclick="return confirm('Supprimer ce frais Hors forfait ?')"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        @endforeach
        <tr>
            <td></td>
            <td class="text-end"><b>Montant total</b></td>
            <td class="text-end"><b>{{ number_format($totalHF, 2, '.', '') }}</b></td>
            <td></td>
            <td></td>
        </tr>
        </tbody>
    </table>

    <a href="{{ route('addFraisHF', $frais->id_frais) }}" class="btn btn-info">Ajouter</a>
    <a href="{{ url('/editerFrais/' . $frais->id_frais) }}" class="btn btn-secondary">Retour</a>
@endsection
