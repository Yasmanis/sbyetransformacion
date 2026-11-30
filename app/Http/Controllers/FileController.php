<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Repositories\FileRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    public function getPropertiesFromFile($file)
    {
        $originalName = $file->getClientOriginalName();
        $path = $file->store('files', 'public');
        return array(
            'originalName' => $originalName,
            'path' => $path,
            'type' => mime_content_type(storage_path('app/public/' . $path)),
            'size' => filesize(storage_path('app/public/' . $path))
        );
    }

    public function index(Request $request)
    {
        if (auth()->user()->hasView('file')) {
            $repository = new FileRepository();
            $repository->search($request->search);
            $repository->filters($request->filters);
            if (isset($request->sortBy)) {
                if ($request->sortBy == 'size_str') {
                    $request['sortBy'] = 'size';
                }
                $repository->orderBy($request->sortBy, $request->sortDirection);
                if ($request->sortBy == 'size') {
                    $request['sortBy'] = 'size_str';
                }
            }
            return $this->data_index($repository, $request);
        }
        return $this->deny_access($request);
    }

    public function store(Request $request)
    {
        if (auth()->user()->hasCreate('file')) {
            $repository = new FileRepository();
            $data = $request->only((new ($repository->model()))->getFillable());
            $data['public_access'] = $request->public_access == 'true' ? true : false;
            $pd = $request->input('public_date');
            $data['public_date'] = $pd === 'null' ? null : $pd;

            if ($request->hasFile('file')) {
                $properties = $this->getPropertiesFromFile($request->file('file'));
                $data['name'] = $properties['originalName'];
                $data['path'] = $properties['path'];
                $data['type'] = $properties['type'];
                $data['size'] = $properties['size'];
            } else {
                $data['type'] = 'link';
                if ($request->hasFile('poster')) {
                    $path = $request->file('poster')->store('files/poster', 'public');
                    $data['poster'] = $path;
                }
                if ($request->hasFile('poster_2')) {
                    $path = $request->file('poster_2')->store('files/poster', 'public');
                    $data['poster_2'] = $path;
                }
            }
            $repository->create($data);
            return redirect()->back()->with('success', 'archivo adicionado correctamente');
        }
        return $this->deny_access($request);
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->hasUpdate('file')) {
            $repository = new FileRepository();
            $public_access = $repository->getById($id)->public_access;
            $data = $request->only((new ($repository->model()))->getFillable());
            $old_file = null;
            if ($request->hasFile('file')) {
                $properties = $this->getPropertiesFromFile($request->file('file'));
                $data['path'] = $properties['path'];
                $data['type'] = $properties['type'];
                $data['size'] = $properties['size'];
                $object = $repository->getById($id);
                $old_file = $object->path;
            }
            if ($request->hasFile('poster')) {
                $properties = $this->getPropertiesFromFile($request->file('poster'));
                $data['poster'] = $properties['path'];
                $topic = $repository->getById($id);
                if (isset($topic->poster)) {
                    Storage::delete('public/' . $topic->poster);
                }
            } else if ($request->has('poster') && !isset($request->poster)) {
                $topic = $repository->getById($id);
                if (isset($topic->poster)) {
                    Storage::delete('public/' . $topic->poster);
                }
            }

            if ($request->hasFile('poster_2')) {
                $properties = $this->getPropertiesFromFile($request->file('poster_2'));
                $data['poster_2'] = $properties['path'];
                $topic = $repository->getById($id);
                if (isset($topic->poster_2)) {
                    Storage::delete('public/' . $topic->poster_2);
                }
            } else if (!isset($request->poster_2)) {
                $topic = $repository->getById($id);
                if (isset($topic->poster_2)) {
                    Storage::delete('public/' . $topic->poster_2);
                }
            }
            $file = $repository->updateById($id, $data);
            if (isset($request->public_date) && $file->public_date != $request->public_date) {
                $file->public_access = true;
                $file->save();
            } else if ($file->public_access != $public_access) {
                $file->public_date = $file->public_access ? $file->updated_at : null;
                $file->save();
            }
            if ($old_file) {
                Storage::delete('public/' . $old_file);
            }
            return redirect()->back()->with('success', 'archivo modificado correctamente');
        }
        return $this->deny_access($request);
    }

    public function destroy(Request $request, $ids)
    {
        if (auth()->user()->hasDelete('file')) {
            $repository = new FileRepository();
            $ids = explode(',', $ids);
            if (count($ids) == 1) {
                $repository->deleteById($ids[0]);
            } else {
                $repository->deleteMultipleById($ids);
            }
            return redirect()->back()->with('success', count($ids) == 1 ? 'archivo eliminado correctamente' : 'archivos eliminados correctamente');
        }
        return $this->deny_access($request);
    }

    public function download(Request $request, $id)
    {
        $file = File::find($id);
        return Storage::download(public_path() . '/storage/' . $file->path);
    }

    public function poster(Request $request, $id)
    {
        if (auth()->user()->hasUpdate('file')) {
            $file = File::find($id);
            $has_poster = isset($file->poster);
            if ($request->hasFile('poster')) {
                if ($has_poster) {
                    $file->deletePosterFromDisk();
                    $msg = 'portada cambiada correctamente';
                }
                $path = $request->file('poster')->store('files/poster', 'public');
                $file->poster = $path;
            } else {
                if ($has_poster) {
                    $file->poster = null;
                    $file->deletePosterFromDisk();
                }
            }
            $has_poster_2 = isset($file->has_poster_2);
            if ($request->hasFile('poster_2')) {
                if ($has_poster_2) {
                    $file->deletePosterFromDisk(false);
                }
                $path = $request->file('poster_2')->store('files/poster', 'public');
                $file->poster_2 = $path;
            } else {
                if ($has_poster_2) {
                    $file->poster_2 = null;
                    $file->deletePosterFromDisk(false);
                }
            }
            $file->save();
            return redirect()->back()->with('success', 'portada cambiada correctamente');
        }
        return $this->deny_access($request);
    }

    public function publicAccess(Request $request, $id)
    {
        if (auth()->user()->hasUpdate('file')) {
            $file = File::find($id);
            $file->public_access = !$file->public_access;
            $file->save();
            $file->public_date = $file->public_access ? $file->updated_at : null;
            $file->save();
            return redirect()->back()->with('success', $file->public_access ? 'se ha pasado el archivo al acceso publico correctamente' : 'se ha quitado el archivo del acceso publico correctamente');
        }
        return $this->deny_access($request);
    }

    public function getChilds($id)
    {
        $file = File::find($id);
        return response()->json($file->childs);
    }
}
