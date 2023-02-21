<?php

namespace App\Http\Controllers;

use App\Models\Checkout;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function cetakPdf(Request $request)
    {
        // return $request;
        $start = date('Y-m-d', strtotime($request->start));
        $akhir = date('Y-m-d', strtotime($request->akhir));
        $penjualans = Checkout::where('status', '4')->whereBetween('created_at', [$start, $akhir])->get();

        $total = 0;
        foreach ($penjualans as $penjualan) {
            $total += $penjualan->total;
        }

        // dd($total);

        // dd($penjualans);

        $pdf = FacadePdf::loadView('adminpage.partials.exports.hasilPenjualan', [
            'penjualans' => $penjualans,
            'start' => $start,
            'akhir' => $akhir,
            'total' => $total,
        ]);

        return $pdf->download('PenjualanKue/' . $start . '-' . $akhir . '.pdf');
    }
}
