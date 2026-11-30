<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\File;
use App\Models\PublicationSubcategory;
use App\Repositories\PublicationSubcategoryRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PublicationSubcategoryController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->hasView('publicationsubcategory')) {
            $repository = new PublicationSubcategoryRepository();
            $repository->search($request->search);
            $repository->filters($request->filters);
            $sortBy = $request->sortBy;
            $sortDirection = $request->sortDirection;
            if (!isset($sortBy)) {
                $sortBy = 'order';
                $sortDirection = 'ASC';
            }
            $repository->orderBy($sortBy, $sortDirection);
            $families = Family::with('subcategories')->orderBy('order', 'ASC')->get();
            return $this->data_index($repository, $request, ['*'], [
                'families' => $families
            ]);
        }
        return $this->deny_access($request);
    }

    public function store(Request $request)
    {
        if (auth()->user()->hasCreate('publicationsubcategory')) {
            $request->validate([
                'name' => [
                    'required',
                    Rule::unique('publication_subcategories')->where('category_id', $request->category_id)
                ],
            ]);
            $repository = new PublicationSubcategoryRepository();
            $data = $request->only((new ($repository->model()))->getFillable());
            $obj = $repository->create($data);
            if (isset($request->families_id)) {
                $obj->families()->attach($request->families_id);
            }
            $filesId = $request->input('files_id', []);
            if (!empty($filesId)) {
                File::whereIn('id', $filesId)->update([
                    'subcategory_id' => $obj->id
                ]);
            }
            return redirect()->back()->with('success', 'subcategoria adicionada correctamente');
        }
        return $this->deny_access($request);
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->hasUpdate('publicationsubcategory')) {
            $request->validate([
                'name' => ['required', Rule::unique('publication_subcategories')->where('category_id', $request->category_id)->ignore($id)],
            ]);
            $repository = new PublicationSubcategoryRepository();
            $data = $request->only((new ($repository->model()))->getFillable());
            $obj = $repository->updateById($id, $data);
            if (isset($request->families_id)) {
                $obj->families()->sync($request->families_id);
            } else {
                $obj->families()->detach();
            }
            $filesId = $request->input('files_id', []);

            File::where('subcategory_id', $obj->id)
                ->when(!empty($filesId), fn($q) => $q->whereNotIn('id', $filesId))
                ->update(['subcategory_id' => null]);

            if (!empty($filesId)) {
                File::whereIn('id', $filesId)->update(['subcategory_id' => $obj->id]);
            }

            return redirect()->back()->with('success', 'subcategoria modificada correctamente');
        }
        return $this->deny_access($request);
    }

    public function destroy(Request $request, $ids)
    {
        if (auth()->user()->hasDelete('publicationsubcategory')) {
            $repository = new PublicationSubcategoryRepository();
            $ids = explode(',', $ids);
            if (count($ids) == 1) {
                $repository->deleteById($ids[0]);
            } else {
                $repository->deleteMultipleById($ids);
            }
            return redirect()->back()->with('success', count($ids) == 1 ? 'subcategoria eliminada correctamente' : 'subcategorias eliminadas correctamente');
        }
        return $this->deny_access($request);
    }

    public function files($id)
    {
        return response()->json(File::where('subcategory_id', $id)->get());
    }

    public function addFiles(Request $request, $id)
    {
        $validated = $request->validate([
            'files'   => ['array'],
            'files.*' => ['integer', 'exists:file,id'],
        ]);

        $fileIds = $validated['files'] ?? [];

        DB::transaction(function () use ($fileIds, $id) {
            File::where('subcategory_id', $id)
                ->whereNotIn('id', $fileIds)
                ->update(['subcategory_id' => null]);

            if (!empty($fileIds)) {
                File::whereIn('id', $fileIds)
                    ->update(['subcategory_id' => $id]);
            }
        });

        return redirect()->back()
            ->with('success', 'Archivos añadidos a la subcategoría correctamente');
    }
}
