<?php

namespace App\Http\Controllers;

use App\Models\AksesPengguna;
use App\Models\AksesPeranan;
use App\Models\User;
use App\Support\Akses;
use App\Support\Peranan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Tetapan > Akses Pengguna: kebenaran lalai ikut peranan + pengecualian ikut pengguna.
 * SYSTEM sentiasa ada akses penuh dan tidak boleh diubah.
 */
class TetapanAksesController extends Controller
{
    public function index(Request $request): View
    {
        $bilangan = User::query()
            ->selectRaw('usr_level, COUNT(*) as jumlah')
            ->groupBy('usr_level')
            ->pluck('jumlah', 'usr_level');

        $peranan = collect(Akses::PERANAN)->mapWithKeys(function (string $kod) use ($bilangan) {
            $set = Akses::bagiPeranan($kod);

            return [$kod => [
                'nama' => Peranan::nama($kod),
                'bilangan' => (int) ($bilangan[$kod] ?? 0),
                'set' => $set,
                'tahap' => collect(Akses::MODUL)->mapWithKeys(fn ($m, $modul) => [$modul => Akses::tahapDaripada($set, $modul)])->all(),
            ]];
        });

        $pengecualian = AksesPengguna::query()
            ->get()
            ->groupBy('usr_id')
            ->map(fn ($senarai) => $senarai->pluck('aku_dibenarkan', 'aku_kebenaran')->map(fn ($v) => (bool) $v)->all());

        $pengguna = User::query()
            ->where('usr_level', '!=', 'SYSTEM')
            ->orderByDesc('usr_status')
            ->orderBy('usr_name')
            ->get(['usr_id', 'usr_name', 'usr_level', 'usr_status'])
            ->map(function (User $user) use ($pengecualian) {
                $senarai = $pengecualian->get($user->usr_id, []);

                return [
                    'model' => $user,
                    'bilangan' => count($this->labelPengecualian($senarai)),
                    'ringkasan' => $this->ringkasanPengecualian($senarai),
                ];
            });

        $perananAktif = in_array($request->query('peranan'), Akses::PERANAN, true) ? $request->query('peranan') : Akses::PERANAN[0];

        return view('tetapan.akses', [
            'modul' => Akses::MODUL,
            'tahap' => Akses::TAHAP,
            'peranan' => $peranan,
            'perananAktif' => $perananAktif,
            'pengguna' => $pengguna,
            'jumlahPengecualian' => $pengguna->where('bilangan', '>', 0)->count(),
        ]);
    }

    /**
     * Halaman pengecualian akses bagi seorang pengguna.
     */
    public function pengguna(User $pengguna): View
    {
        abort_if($pengguna->usr_level === 'SYSTEM', 403);

        $pengecualian = Akses::pengecualian($pengguna);
        $lalai = Akses::bagiPeranan((string) $pengguna->usr_level);
        $berkesan = Akses::untuk($pengguna);

        $baris = collect(Akses::MODUL)->map(function (array $m, string $kod) use ($pengecualian, $lalai, $berkesan) {
            $tahapSemasa = 'IKUT';

            if (array_key_exists("{$kod}.lihat", $pengecualian)) {
                $tahapSemasa = ($pengecualian["{$kod}.ubah"] ?? false)
                    ? Akses::UBAH
                    : ($pengecualian["{$kod}.lihat"] ? Akses::LIHAT : Akses::TIADA);
            }

            return [
                'label' => $m['label'],
                'ikon' => $m['ikon'],
                'jenis' => $m['jenis'],
                'pilihan' => $m['jenis'] === 'asas'
                    ? array_diff_key(Akses::TAHAP, [Akses::UBAH => true])
                    : Akses::TAHAP,
                'tahapSemasa' => $tahapSemasa,
                'tahapLalai' => Akses::TAHAP[Akses::tahapDaripada($lalai, $kod)],
                'tahapBerkesan' => Akses::TAHAP[Akses::tahapDaripada($berkesan, $kod)],
                'tambahan' => collect($m['tambahan'])->map(fn ($label, $kunci) => [
                    'label' => $label,
                    'semasa' => array_key_exists($kunci, $pengecualian) ? ($pengecualian[$kunci] ? 'YA' : 'TIDAK') : 'IKUT',
                    'lalai' => in_array($kunci, $lalai, true) ? 'Ya' : 'Tidak',
                    'berkesan' => in_array($kunci, $berkesan, true),
                ])->all(),
            ];
        });

        return view('tetapan.akses-pengguna', [
            'pengguna' => $pengguna,
            'namaPerananPengguna' => Peranan::nama($pengguna->usr_level),
            'baris' => $baris,
            'adaPengecualian' => $pengecualian !== [],
        ]);
    }

    /**
     * Simpan jadual akses ikut peranan.
     */
    public function kemaskiniPeranan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'akses' => ['nullable', 'array'],
            'akses.*' => ['array'],
            'akses.*.tahap' => ['nullable', 'array'],
            'akses.*.tahap.*' => [Rule::in(array_keys(Akses::TAHAP))],
            'akses.*.tambahan' => ['nullable', 'array'],
            'akses.*.tambahan.*' => [Rule::in(Akses::semuaKebenaran())],
        ]);

        DB::transaction(function () use ($data, $request): void {
            foreach (Akses::PERANAN as $peranan) {
                $input = $data['akses'][$peranan] ?? [];
                $set = $this->setDaripadaInput($input['tahap'] ?? [], $input['tambahan'] ?? []);

                AksesPeranan::query()->where('akp_peranan', $peranan)->delete();

                foreach ($set as $kebenaran) {
                    AksesPeranan::create([
                        'akp_peranan' => $peranan,
                        'akp_kebenaran' => $kebenaran,
                        'updated_by' => $request->user()->usr_id,
                    ]);
                }
            }
        });

        Akses::lupakanCache();

        return redirect()
            ->route('tetapan.akses', ['peranan' => $request->input('peranan_aktif')])
            ->with('berjaya', 'Akses ikut peranan berjaya dikemaskini.');
    }

    /**
     * Simpan pengecualian bagi seorang pengguna.
     * Nilai: IKUT (ikut peranan) atau nilai tetap bagi pengguna ini.
     */
    public function kemaskiniPengguna(Request $request, User $pengguna): RedirectResponse
    {
        abort_if($pengguna->usr_level === 'SYSTEM', 403);

        $data = $request->validate([
            'tahap' => ['nullable', 'array'],
            'tahap.*' => [Rule::in(['IKUT', ...array_keys(Akses::TAHAP)])],
            'tambahan' => ['nullable', 'array'],
            'tambahan.*' => [Rule::in(['IKUT', 'YA', 'TIDAK'])],
        ]);

        $pengecualian = [];

        foreach (Akses::MODUL as $kod => $modul) {
            $pilihan = $data['tahap'][$kod] ?? 'IKUT';

            if ($modul['jenis'] !== 'senarai' && $pilihan !== 'IKUT') {
                $pengecualian["{$kod}.lihat"] = $pilihan !== Akses::TIADA;

                if ($modul['jenis'] === 'tahap') {
                    $pengecualian["{$kod}.ubah"] = $pilihan === Akses::UBAH;
                }
            }

            foreach (array_keys($modul['tambahan']) as $kunci) {
                $nilai = $data['tambahan'][$kunci] ?? 'IKUT';

                if ($nilai !== 'IKUT') {
                    $pengecualian[$kunci] = $nilai === 'YA';
                }
            }
        }

        DB::transaction(function () use ($pengguna, $pengecualian, $request): void {
            AksesPengguna::query()->where('usr_id', $pengguna->usr_id)->delete();

            foreach ($pengecualian as $kebenaran => $dibenarkan) {
                AksesPengguna::create([
                    'usr_id' => $pengguna->usr_id,
                    'aku_kebenaran' => $kebenaran,
                    'aku_dibenarkan' => $dibenarkan,
                    'updated_by' => $request->user()->usr_id,
                ]);
            }
        });

        Akses::lupakanCache();

        return redirect()
            ->route('tetapan.akses.pengguna.edit', $pengguna)
            ->with('berjaya', "Akses untuk {$pengguna->usr_name} berjaya dikemaskini.");
    }

    private function setDaripadaInput(array $tahap, array $tambahan): array
    {
        $set = [];

        foreach (Akses::MODUL as $kod => $modul) {
            $nilai = $tahap[$kod] ?? Akses::TIADA;

            if ($modul['jenis'] !== 'senarai' && $nilai !== Akses::TIADA) {
                $set[] = "{$kod}.lihat";
            }

            if ($modul['jenis'] === 'tahap' && $nilai === Akses::UBAH) {
                $set[] = "{$kod}.ubah";
            }

            foreach (array_keys($modul['tambahan']) as $kunci) {
                if (in_array($kunci, $tambahan, true)) {
                    $set[] = $kunci;
                }
            }
        }

        return $set;
    }

    private function labelPengecualian(array $pengecualian): array
    {
        $label = [];

        foreach (Akses::MODUL as $kod => $modul) {
            if (array_key_exists("{$kod}.lihat", $pengecualian) || array_key_exists("{$kod}.ubah", $pengecualian)) {
                $label[] = $modul['label'];
            }

            foreach ($modul['tambahan'] as $kunci => $nama) {
                if (array_key_exists($kunci, $pengecualian)) {
                    $label[] = $nama;
                }
            }
        }

        return array_values(array_unique($label));
    }

    private function ringkasanPengecualian(array $pengecualian): string
    {
        $label = $this->labelPengecualian($pengecualian);

        if ($label === []) {
            return 'Ikut peranan';
        }

        return implode(', ', array_slice($label, 0, 2)) . (count($label) > 2 ? ' +' . (count($label) - 2) : '');
    }
}
