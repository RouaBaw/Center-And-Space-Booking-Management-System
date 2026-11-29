<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCenterRequest;
use App\Http\Requests\UpdateCenterRequest;
use App\Models\Center;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class CenterController extends Controller
{
       public function index(){
        $centers=Center::query()->get();
        return view('center.index',compact('centers'));

    }

    public function create(){
        return view('center.create');

    }


    public function edit($id){
        $center=Center::query()->findOrFail($id);
        return view('center.edit',compact('center'));
    }

    public function store(StoreCenterRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('centers', 'public');
        }

        Center::query()->create($data);

        return $this->success(
            'center.index',
            'center created successfully.',
        );
    }


    public function update(UpdateCenterRequest $request, $id)
    {
        $center = Center::query()->findOrFail($id);

        $data = $request->validated();

        if ($request->hasFile('image')) {

            // نخزن الصورة الجديدة أولاً
            $newImage = $request->file('image')->store('centers', 'public');

            // إذا كان عند المركز صورة قديمة نحذفها
            if ($center->image) {
                Storage::disk('public')->delete($center->image);
            }

            // نحفظ مسار الصورة الجديدة
            $data['image'] = $newImage;
        }

        $center->update($data);

        return $this->success(
            'center.index',
            'center updated successfully.',
        );    }


    public function delete($id)
    {
        $center = Center::query()->findOrFail($id);
        if ($center->image) {
            Storage::disk('public')->delete($center->image);
        }
        $center->delete();
        return $this->success(
            'center.index',
            'center deleted successfully.',
        );
    }

    public function getCenters(){
        $centers=Center::query()->get();
        return response()->json([
            'message' => 'Centers retrieved successfully',
            'data' => $centers
        ], 200);
    }

    public function getSpacesByCenter($id){
        $center=Center::query()->findOrFail($id);
        $spaces=$center->spaces;
        return response()->json([
            'message' => 'Spaces retrieved successfully',
            'data' => $spaces
        ], 200);
    }

}
