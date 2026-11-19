<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SchoolSection;
use App\Repositories\FileRepository;
use App\Traits\FileSave;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PlatformController extends LifeController
{

    use FileSave;

    public function addFileToPublication(Request $request)
    {
        $repository = new FileRepository();
        $data = $request->only((new ($repository->model()))->getFillable());
        $data['public_access'] = true;
        $data['public_date'] = now();

        if ($data['fixed'] === 'true') {
            $data['fixed'] = 1;
        } else if ($data['fixed'] === 'false') {
            $data['fixed'] = 0;
        }

        if ($request->hasFile('file')) {
            $properties = $this->getPropertiesFromFile($request->file('file'), 'files', 'public');
            if (!isset($request->name)) {
                $data['name'] = $properties['originalName'];
            }
            $data['path'] = $properties['path'];
            $data['type'] = $properties['type'];
            $data['size'] = $properties['size'];
        } else {
            $data['type'] = 'link';
        }
        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('files/poster', 'public');
            $data['poster'] = $path;
        }

        if ($request->input('public_date', null)) {
            $data['public_date'] = Carbon::createFromFormat('Y-m-d', $request->input('public_date'));
        }

        $data['principal'] = $request->input('principal', 1) === 1 || $request->input('principal', '1') === '1';

        $obj = $repository->create($data);
        return $obj;
    }

    public function getCategory()
    {
        return Category::firstWhere('name', $this->segment());
    }

    public function getSections($module)
    {
        return SchoolSection::where('module_id', $module->id)->orderBy('fixed', 'DESC')->orderBy('order', 'asc')->get();
    }
}
