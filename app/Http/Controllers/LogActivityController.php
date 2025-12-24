<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LogActivity;
use App\Models\Jurnal;
use App\Models\JurnalDetail;

class LogActivityController extends Controller
{
    public function index()
    {
        $logs = LogActivity::with('user')
                    ->latest()
                    ->paginate(10); // Tambahkan pagination untuk banyak data
                    
        // Ambil data jurnal berdasarkan no bukti dari log
        $noBuktiList = [];
        foreach ($logs as $log) {
            if (preg_match('/No Bukti: (.*)/', $log->description, $matches)) {
                $noBuktiList[] = trim($matches[1]);
            }
        }
        
        $jurnals = Jurnal::with('details')
                    ->whereIn('no_bukti', $noBuktiList)
                    ->get()
                    ->keyBy('no_bukti');
                    
        return view('log_activity.index', compact('logs', 'jurnals'));
    }
}