<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMaterialRequest;
use App\Http\Requests\UpdateMaterialRequest;
use App\Models\Classroom;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MaterialController extends Controller
{
    /**
     * Show the form for creating a material in the classroom.
     */
    public function create(Classroom $classroom): View
    {
        $this->authorize('create', [Material::class, $classroom]);

        return view('materials.create', [
            'classroom' => $classroom,
        ]);
    }

    /**
     * Store a new material in the classroom.
     */
    public function store(StoreMaterialRequest $request, Classroom $classroom): RedirectResponse
    {
        $material = $classroom->materials()->create([
            'title' => $request->validated('title'),
            'body' => $request->validated('body'),
            'link' => $request->validated('link'),
            'file_path' => $request->file('file')?->store('materials', 'public'),
        ]);

        return redirect()
            ->route('materials.show', [$classroom, $material])
            ->with('status', 'Material posted.');
    }

    /**
     * Display the material.
     */
    public function show(Classroom $classroom, Material $material): View
    {
        $this->authorize('view', $material);

        return view('materials.show', [
            'classroom' => $classroom,
            'material' => $material,
        ]);
    }

    /**
     * Show the form for editing the material.
     */
    public function edit(Classroom $classroom, Material $material): View
    {
        $this->authorize('update', $material);

        return view('materials.edit', [
            'classroom' => $classroom,
            'material' => $material,
        ]);
    }

    /**
     * Update the material.
     */
    public function update(UpdateMaterialRequest $request, Classroom $classroom, Material $material): RedirectResponse
    {
        $material->fill([
            'title' => $request->validated('title'),
            'body' => $request->validated('body'),
            'link' => $request->validated('link'),
        ]);

        if ($request->hasFile('file')) {
            if ($material->file_path) {
                Storage::disk('public')->delete($material->file_path);
            }

            $material->file_path = $request->file('file')->store('materials', 'public');
        }

        $material->save();

        return redirect()
            ->route('materials.show', [$classroom, $material])
            ->with('status', 'Material updated.');
    }

    /**
     * Delete the material and its uploaded file.
     */
    public function destroy(Classroom $classroom, Material $material): RedirectResponse
    {
        $this->authorize('delete', $material);

        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();

        return redirect()
            ->route('classrooms.show', $classroom)
            ->with('status', 'Material deleted.');
    }
}
