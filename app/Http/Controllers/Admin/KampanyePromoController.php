<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KampanyePromo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KampanyePromoController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.kampanye_promo', [
            'campaigns' => KampanyePromo::orderByDesc('id_kampanye_promo')->get(),
            'editingCampaign' => $request->filled('edit_id')
                ? KampanyePromo::findOrFail($request->integer('edit_id'))
                : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        KampanyePromo::create($this->validatedCampaign($request));

        return redirect()->route('admin.promos');
    }

    public function update(Request $request, KampanyePromo $kampanyePromo): RedirectResponse
    {
        $kampanyePromo->update($this->validatedCampaign($request, $kampanyePromo));

        return redirect()->route('admin.promos');
    }

    public function destroy(KampanyePromo $kampanyePromo): RedirectResponse
    {
        $kampanyePromo->delete();

        return redirect()->route('admin.promos');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedCampaign(Request $request, ?KampanyePromo $campaign = null): array
    {
        $request->merge([
            'kode' => strtoupper(trim((string) $request->input('kode'))),
        ]);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'kode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kampanye_promo', 'kode')->ignore($campaign?->id_kampanye_promo, 'id_kampanye_promo'),
            ],
            'diskon' => ['required', 'numeric', 'gt:0', 'lte:100'],
            'mulai_pada' => ['required', 'date'],
            'berakhir_pada' => ['required', 'date', 'after_or_equal:mulai_pada'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        $validated['aktif'] = $request->boolean('aktif');

        return $validated;
    }
}
