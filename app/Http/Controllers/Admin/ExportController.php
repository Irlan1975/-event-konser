<?php

namespace App\Http\Controllers\Admin;

use App\Exports\BuyerExport;
use App\Exports\SalesExport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function sales(): BinaryFileResponse
    {
        return Excel::download(new SalesExport, 'laporan-penjualan-'.now()->format('Ymd-His').'.xlsx');
    }

    public function buyers(): BinaryFileResponse
    {
        return Excel::download(new BuyerExport, 'daftar-pembeli-'.now()->format('Ymd-His').'.xlsx');
    }
}
