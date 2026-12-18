<?php
namespace App\Http\Controllers;
use App\Models\{Alat, Kategori, Lab, Peminjaman, Perawatan};
use Illuminate\Http\Request;
class DashboardController extends Controller {
    public function index(Request $r) {
        $u = auth()->user();
        $admin = $u->isAdmin();

        // Filter dari URL: ?lab=1&kategori=4&periode=6 (nilai yang tidak valid diabaikan)
        $labId = Lab::whereKey((int) $r->query('lab'))->value('id');
        $katId = Kategori::whereKey((int) $r->query('kategori'))->value('id');
        $periode = in_array((int) $r->query('periode'), [3, 6, 12], true) ? (int) $r->query('periode') : 6;

        $alat = fn () => Alat::query()
            ->when($labId, fn ($q) => $q->where('alat.lab_id', $labId))
            ->when($katId, fn ($q) => $q->where('alat.kategori_id', $katId));
        $filterAlat = fn ($q) => $q->when($labId || $katId, fn ($w) => $w->whereHas('alat',
            fn ($a) => $a->when($labId, fn ($x) => $x->where('lab_id', $labId))->when($katId, fn ($x) => $x->where('kategori_id', $katId))));
        $milik = fn ($q) => $admin ? $q : $q->where('user_id', $u->id);

        // Diagram: status alat
        $perStatus = $alat()->selectRaw('alat.status, count(*) as total')->groupBy('alat.status')->pluck('total', 'status');
        $status = collect(Alat::STATUS)->map(fn ($s) => (int) ($perStatus[$s] ?? 0))->all();

        // Diagram: alat per lab
        $perLab = $alat()->join('lab', 'lab.id', '=', 'alat.lab_id')->selectRaw('lab.nama as nama_lab, count(*) as total')->groupBy('lab.nama')->pluck('total', 'nama_lab');
        $namaLab = Lab::orderBy('nama')->pluck('nama');
        $dataLab = $namaLab->map(fn ($n) => (int) ($perLab[$n] ?? 0))->all();

        // Diagram: kondisi alat per kategori
        $kk = $alat()->join('kategori', 'kategori.id', '=', 'alat.kategori_id')
            ->selectRaw('kategori.nama as nama_kat, alat.kondisi, count(*) as total')->groupBy('kategori.nama', 'alat.kondisi')->get();
        $labelKat = $kk->pluck('nama_kat')->unique()->sort()->values();
        $kondisi = [];
        foreach (Alat::KONDISI as $k) {
            $kondisi[$k] = $labelKat->map(fn ($kat) => (int) ($kk->where('nama_kat', $kat)->where('kondisi', $k)->first()->total ?? 0))->all();
        }

        // Diagram: aktivitas bulanan (peminjaman vs perawatan)
        $awal = now()->startOfMonth()->subMonths($periode - 1);
        $bulan = [];
        for ($i = 0; $i < $periode; $i++) $bulan[] = $awal->copy()->addMonths($i)->format('Y-m');
        $pinjamBulan = $filterAlat($milik(Peminjaman::query()))->where('tanggal_pinjam', '>=', $awal->toDateString())
            ->selectRaw("DATE_FORMAT(tanggal_pinjam, '%Y-%m') as bulan, count(*) as total")->groupBy('bulan')->pluck('total', 'bulan');
        $rawatBulan = $filterAlat($milik(Perawatan::query()))->where('tanggal', '>=', $awal->toDateString())
            ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as bulan, count(*) as total")->groupBy('bulan')->pluck('total', 'bulan');
        $dataPinjam = collect($bulan)->map(fn ($b) => (int) ($pinjamBulan[$b] ?? 0))->all();
        $dataRawat = collect($bulan)->map(fn ($b) => (int) ($rawatBulan[$b] ?? 0))->all();

        return view('dashboard', [
            'labs' => Lab::orderBy('nama')->get(),
            'kategoris' => Kategori::orderBy('nama')->get(),
            'labDipilih' => $labId,
            'katDipilih' => $katId,
            'periode' => $periode,
            'totalAlat' => $alat()->count(),
            'tersedia' => $alat()->where('alat.status', 'Tersedia')->count(),
            'dipinjam' => $alat()->where('alat.status', 'Dipinjam')->count(),
            'perawatanAlat' => $alat()->where('alat.status', 'Perawatan')->count(),
            // Pengajuan menunggu = pengajuan peminjaman baru + permintaan perpanjangan
            'menunggu' => $filterAlat($milik(Peminjaman::query()))
                ->where(fn ($q) => $q->where('status', 'Diajukan')->orWhere('status_perpanjangan', 'Menunggu'))->count(),
            'laporanAktif' => $filterAlat($milik(Perawatan::where('status', '!=', 'Selesai')))->count(),
            'peminjamanBaru' => $filterAlat($milik(Peminjaman::with(['alat', 'user'])->latest()))->take(5)->get(),
            'perawatanBaru' => $filterAlat($milik(Perawatan::with(['alat', 'user'])->latest()))->take(5)->get(),
            'adaAlat' => array_sum($status) > 0,
            'adaAktivitas' => (array_sum($dataPinjam) + array_sum($dataRawat)) > 0,
            'chart' => [
                'aktivitas' => ['labels' => $bulan, 'peminjaman' => $dataPinjam, 'perawatan' => $dataRawat],
                'status' => ['labels' => Alat::STATUS, 'data' => $status],
                'lab' => ['labels' => $namaLab->all(), 'data' => $dataLab],
                'kondisi' => ['labels' => $labelKat->all(), 'baik' => $kondisi['Baik'], 'ringan' => $kondisi['Rusak Ringan'], 'berat' => $kondisi['Rusak Berat']],
            ],
        ]);
    }
}
