<?php

namespace App\Http\Controllers\Rektor\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Rektor\ExecutiveDisposition;
use App\Traits\RektorAjaxResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExecutiveDispositionController extends Controller
{
    use RektorAjaxResponse;

    public function index(Request $request)
    {
        $query = ExecutiveDisposition::with(['programUnitTarget.rectorProgram', 'sender', 'recipientUnitKerja']);

        if ($request->filled('recipient_unit_kerja_id')) {
            $query->where('recipient_unit_kerja_id', $request->recipient_unit_kerja_id);
        }

        return $this->successResponse($query->latest()->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'program_unit_target_id'  => 'required|exists:program_unit_targets,id',
            'recipient_unit_kerja_id' => 'required|exists:unit_kerjas,id',
            'instruction'             => 'required|string',
            'deadline_date'           => 'nullable|date',
        ]);

        $disposition = ExecutiveDisposition::create([
            ...$validated,
            'sender_id' => Auth::id(),
        ]);

        return $this->successResponse($disposition, 'Disposisi pimpinan berhasil dikirim', 201);
    }

    public function resolve(Request $request, $id)
    {
        $disposition = ExecutiveDisposition::findOrFail($this->resolveId($id));

        $validated = $request->validate([
            'resolved_notes' => 'required|string',
        ]);

        $disposition->update([
            'is_resolved'    => true,
            'resolved_notes' => $validated['resolved_notes'],
        ]);

        return $this->successResponse($disposition, 'Tindak lanjut disposisi berhasil dilaporkan');
    }

    public function destroy($id)
    {
        $disposition = ExecutiveDisposition::findOrFail($this->resolveId($id));
        $disposition->delete();

        return $this->successResponse(null, 'Disposisi dihapus');
    }
}