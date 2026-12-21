<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PhotographyPackageController extends Controller
{
    public function index()
    {
        $packages = DB::table('photography_packages')->whereNull('deleted_at')->orderBy('price')->get();

        return view('packages.index', compact('packages'));
    }

    public function store(Request $request)
    {
        $values = $this->validated($request);
        $values['slug'] = Str::slug($values['name']).'-'.Str::lower(Str::random(5));
        $values['features'] = json_encode(array_values(array_filter(array_map('trim', explode("\n", $values['features_text'] ?? '')))));
        unset($values['features_text']);
        $values['is_active'] = $request->boolean('is_active');
        $values['created_at'] = now();
        $values['updated_at'] = now();
        DB::table('photography_packages')->insert($values);

        return back()->with('success', 'Paket berhasil ditambahkan.');
    }

    public function update(Request $request, int $package)
    {
        $values = $this->validated($request);
        $values['features'] = json_encode(array_values(array_filter(array_map('trim', explode("\n", $values['features_text'] ?? '')))));
        unset($values['features_text']);
        $values['is_active'] = $request->boolean('is_active');
        $values['updated_at'] = now();
        DB::table('photography_packages')->where('id', $package)->whereNull('deleted_at')->update($values);

        return back()->with('success', 'Paket berhasil diperbarui.');
    }

    public function toggle(int $package)
    {
        $item = DB::table('photography_packages')->where('id', $package)->whereNull('deleted_at')->first();
        abort_unless($item, 404);
        DB::table('photography_packages')->where('id', $package)->update(['is_active' => ! $item->is_active, 'updated_at' => now()]);

        return back()->with('success', 'Status paket diperbarui.');
    }

    public function destroy(int $package)
    {
        DB::table('photography_packages')->where('id', $package)->whereNull('deleted_at')->update(['deleted_at' => now(), 'is_active' => false]);

        return back()->with('success', 'Paket diarsipkan.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:1'],
            'photo_count' => ['required', 'integer', 'min:0'],
            'features_text' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
