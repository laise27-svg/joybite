<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.banner', [
            'banners' => Banner::orderBy('urutan')->orderByDesc('id_banner')->get(),
            'editingBanner' => $request->filled('edit_id')
                ? Banner::findOrFail($request->integer('edit_id'))
                : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedBanner($request, true);
        $validated['gambar'] = $this->storeImage($request->file('gambar'));
        $validated['aktif'] = $request->boolean('aktif');
        $validated['mulai_pada'] = $validated['mulai_pada'] ?? null;
        $validated['berakhir_pada'] = $validated['berakhir_pada'] ?? null;
        Banner::create($validated);

        return redirect()->route('admin.banners');
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $validated = $this->validatedBanner($request, false);
        $validated['aktif'] = $request->boolean('aktif');
        $validated['mulai_pada'] = $validated['mulai_pada'] ?? null;
        $validated['berakhir_pada'] = $validated['berakhir_pada'] ?? null;
        $oldImage = $banner->gambar;

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $this->storeImage($request->file('gambar'));
        } else {
            unset($validated['gambar']);
        }

        $banner->update($validated);

        if (isset($validated['gambar'])) {
            $this->deleteImage($oldImage);
        }

        return redirect()->route('admin.banners');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $image = $banner->gambar;
        $banner->delete();
        $this->deleteImage($image);

        return redirect()->route('admin.banners');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedBanner(Request $request, bool $creating): array
    {
        $imageRules = ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'gambar' => $creating ? ['required', ...$imageRules] : ['nullable', ...$imageRules],
            'link_url' => ['nullable', 'string', 'max:2048', 'regex:/^(https?:\\/\\/[^\\s]+|\\/(?!\\/)[^\\s]*)$/i'],
            'urutan' => ['required', 'integer', 'min:0'],
            'mulai_pada' => ['nullable', 'date'],
            'berakhir_pada' => ['nullable', 'date', 'after_or_equal:mulai_pada'],
            'aktif' => ['nullable', 'boolean'],
        ]);
    }

    private function storeImage(UploadedFile $image): string
    {
        $directory = public_path('images/banners');
        File::ensureDirectoryExists($directory);

        $filename = $image->hashName();
        $image->move($directory, $filename);

        return 'banners/'.$filename;
    }

    private function deleteImage(string $image): void
    {
        if (str_starts_with($image, 'banners/')) {
            File::delete(public_path('images/'.$image));
        }
    }
}
