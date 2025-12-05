<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNilaiHarianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // nanti dicegah di controller (cek mapel guru)
    }

    public function rules(): array
    {
        return [
            'Id_Siswa'   => 'required|exists:siswa,Id_Siswa',
            'Id_Kelas'   => 'required|exists:kelas,Id_Kelas',
            'Id_CP'      => 'required|exists:cp_mapel,Id_CP',
            'Id_Mapel'   => 'required|exists:mapel,Id_Mapel',

            'jenis_nilai' => 'required|in:Tugas,Quiz,UTS,UAS',
            'nilai'       => 'required|numeric|min:0|max:100',
            'tanggal'     => 'required|date|before_or_equal:today',
            'keterangan'  => 'nullable|string|max:255',
        ];
    }
}
