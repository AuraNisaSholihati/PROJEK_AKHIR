<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Antrian;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {

        // ambil nomor yang terakhir dipanggil
        $dipanggil = Antrian::where('status','selesai')
                    ->orderBy('updated_at','desc')
                    ->first();

        $nomorDipanggil = $dipanggil ? $dipanggil->no_antrian : '-';


        // total antrian hari ini
        $totalAntrian = Antrian::whereDate('tanggal', date('Y-m-d'))->count();


        // antrian terbaru
        $antrianTerbaru = Antrian::orderBy('id','desc')
                            ->take(5)
                            ->get();


        // grafik 7 hari terakhir
        $dataChart = Antrian::select(
                        DB::raw('DATE(tanggal) as tanggal'),
                        DB::raw('count(*) as total')
                    )
                    ->where('tanggal','>=', Carbon::now()->subDays(6))
                    ->groupBy('tanggal')
                    ->orderBy('tanggal')
                    ->get();


        $chartLabels = [];
        $chartData = [];

        for($i = 6; $i >= 0; $i--){

            $tanggal = Carbon::now()->subDays($i)->format('Y-m-d');

            $chartLabels[] = Carbon::parse($tanggal)->format('d M');

            $jumlah = $dataChart->where('tanggal', $tanggal)->first();

            $chartData[] = $jumlah ? $jumlah->total : 0;
        }


        return view('home.dashboard', compact(
            'nomorDipanggil',
            'totalAntrian',
            'antrianTerbaru',
            'chartLabels',
            'chartData'
        ));
    }

    public function __construct()
{
    if(!session('login')){
        redirect('/login')->send();
    }
}
}