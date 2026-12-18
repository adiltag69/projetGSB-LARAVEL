<?php

namespace App\Services;

use Illuminate\Database\QueryException;
use App\Models\FraisHF;
use App\Exceptions\UserException;

class FraisHFService
{
    public function getListFraisHF($id)
    {
        try {
            $liste = FraisHF::query()
                ->where('id_frais', '=', $id)
                ->orderBy('date_fraishorsforfait', 'desc')
                ->get();
            return $liste;
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'accès à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getFraisHF($idHF)
    {
        try {
            $fraisHF = FraisHF::query()->find($idHF);
            return $fraisHF;
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'accès à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function saveFraisHF(FraisHF $fraisHF)
    {
        try {
            $fraisHF->save();
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'enregistrement dans la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function deleteFraisHF($idHF)
    {
        try {
            $fraisHF = FraisHF::query()->find($idHF);
            $fraisHF->delete();
        } catch (QueryException $exception) {
            $userMessage = "Erreur de suppression dans la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }

    public function getTotalHF($id)
    {
        try {
            $total = FraisHF::query()->where('id_frais', '=', $id)->sum('montant_fraishorsforfait');
            return $total;
        } catch (QueryException $exception) {
            $userMessage = "Erreur d'accès à la base de données";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
    }
}
