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

        // semua angka memakai scope untuk(): operator hanya melihat PD-nya, developer hanya tugasnya
        $perStatus = Permintaan::untuk($user)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $data = [
            'perStatus' => $perStatus,
            'total' => $perStatus->sum(),
            'terbaru' => Permintaan::untuk($user)->with('perangkatDaerah')
                ->orderByDesc('updated_at')->orderByDesc('id')->limit(5)->get(),
        ];

        if ($user->isAdmin()) {
            $data['perPerangkatDaerah'] = PerangkatDaerah::withCount('permintaan')
                ->orderByDesc('permintaan_count')->orderBy('nama')->get();

            $data['perPrioritas'] = Permintaan::whereNotNull('prioritas')
                ->selectRaw('prioritas, count(*) as total')
                ->groupBy('prioritas')
                ->pluck('total', 'prioritas');

            $data['belumPrioritas'] = Permintaan::whereNull('prioritas')->count();
        }

        return view('dashboard', $data);
    }
}
