<?php

namespace App\Services;

use App\Models\TujuanPembelajaran;
use Illuminate\Support\Collection;

class CurriculumService
{
    /**
     * Bangun struktur kurikulum flat dan per jenis raport.
     *
     * @return array{tujuanList: Collection, flat: array<string, array<int, array<string, mixed>>>, sections: array<string, array<string, array<int, array<string, mixed>>>>}
     */
    public function build(int $kelasId, int $tahunAjaranId): array
    {
        $tujuanList = TujuanPembelajaran::where(function ($query) use ($kelasId) {
            $query->where('kelas_id', $kelasId)->orWhereNull('kelas_id');
        })
            ->whereHas('tema', function ($query) use ($tahunAjaranId) {
                $query->where('tahun_ajaran_id', $tahunAjaranId);
            })
            ->with(['tema', 'elemen', 'narasis'])
            ->orderBy('id')
            ->get();

        return [
            'tujuanList' => $tujuanList,
            'flat'       => $this->groupByElemen($tujuanList),
            'sections'   => $this->groupByJenis($tujuanList),
        ];
    }

    /**
     * Kelompokkan tujuan per elemen.
     *
     * @param Collection<int, TujuanPembelajaran> $tujuanList
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function groupByElemen(Collection $tujuanList): array
    {
        return $tujuanList
            ->groupBy(fn ($tujuan) => $tujuan->elemen->nama ?? 'Umum')
            ->map(function (Collection $items) {
                return $items->map(function ($tujuan) {
                    return [
                        'id'      => $tujuan->id,
                        'tujuan'  => $tujuan->deskripsi,
                        'narasis' => $tujuan->narasis->keyBy('nilai')->map(fn ($narasi) => $narasi->narasi)->all(),
                    ];
                })->values()->all();
            })
            ->all();
    }

    /**
     * Kelompokkan tujuan berdasarkan jenis tema: intrakurikuler/kokurikuler.
     *
     * @param Collection<int, TujuanPembelajaran> $tujuanList
     * @return array<string, array<string, array<int, array<string, mixed>>>>
     */
    private function groupByJenis(Collection $tujuanList): array
    {
        $groupedByJenis = $tujuanList->groupBy(function ($tujuan) {
            return $tujuan->tema?->jenis ?: 'Intrakurikuler';
        });

        $orderedJenis = ['Intrakurikuler', 'Kokurikuler'];
        $result = [];

        foreach ($orderedJenis as $jenis) {
            $items = $groupedByJenis->get($jenis, collect());
            $result[$jenis] = $this->groupByElemen($items);
        }

        foreach ($groupedByJenis->keys()->diff($orderedJenis) as $jenis) {
            $result[$jenis] = $this->groupByElemen($groupedByJenis->get($jenis, collect()));
        }

        return $result;
    }
}