<?php

namespace App\Http\Controllers;

use App\Models\Lampiran;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class LampiranController extends Controller
{
    public function unduh(Lampiran $lampiran)
    {
        Gate::authorize('view', $lampiran->permintaan);

        abort_unless(Storage::disk('local')->exists($lampiran->path), 404);

        // download() = Content-Disposition: attachment, file tidak dieksekusi/ditampilkan di browser
        return Storage::disk('local')->download($lampiran->path, $lampiran->nama_file);
    }
}
