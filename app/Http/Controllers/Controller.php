<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;

abstract class Controller
{
    /**
     * Menghapus data master dengan aman: ditolak bila masih dipakai data lain.
     * Foreign key ON DELETE RESTRICT di database menjadi pengaman lapis kedua.
     *
     * @param  array<string, string>  $relations  nama relasi => label untuk pesan
     */
    protected function deleteSafely(Model $model, string $label, string $redirectRoute, array $relations): RedirectResponse
    {
        foreach ($relations as $relation => $relationLabel) {
            $count = $model->{$relation}()->count();
            if ($count > 0) {
                return redirect()->route($redirectRoute)->with('error', sprintf(
                    '%s tidak bisa dihapus karena masih dipakai di %d data %s. Nonaktifkan saja bila sudah tidak dipakai.',
                    $label, $count, $relationLabel
                ));
            }
        }

        try {
            $model->delete();
        } catch (QueryException) {
            return redirect()->route($redirectRoute)->with('error', "{$label} tidak bisa dihapus karena masih memiliki riwayat.");
        }

        return redirect()->route($redirectRoute)->with('ok', "{$label} dihapus.");
    }
}
