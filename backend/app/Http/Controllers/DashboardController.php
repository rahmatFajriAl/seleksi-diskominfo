<?php

namespace App\Http\Controllers;

use App\Models\PerangkatDaerah;
use App\Models\Permintaan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        // jumlah per status, otomatis dibatasi sesuai peran lewat scope untuk()
        $perStatus = Permintaan::untuk($user)
            ->selectRaw('status, count(*) as n')
            ->groupBy('status')
            ->pluck('n', 'status');

        $data = [
            'perStatus' => $perStatus,
            'total' => $perStatus->sum(),
        ];

        if ($user->isAdmin()) {
            $data['perPd'] = PerangkatDaerah::withCount('permintaan')->orderBy('nama')->get();
            $data['perPrioritas'] = Permintaan::selectRaw('prioritas, count(*) as n')
                ->groupBy('prioritas')
                ->get()
                ->mapWithKeys(fn ($r) => [($r->prioritas ?? 'belum') => $r->n]);
        }

        return view('dashboard', $data);
    }
}
