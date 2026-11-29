<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShowSpaceRequest;
use App\Http\Requests\StoreSpaceRequest;
use App\Http\Requests\UpdateSpaceRequest;
use App\Models\Booking;
use App\Models\Center;
use App\Models\Space;
use Illuminate\Http\Request;
use function Laravel\Prompts\search;

class SpaceController extends Controller
{
    public function index($center_id)
    {
        $center=Center::query()->findOrFail($center_id);
        $spaces=$center->spaces()->get();
        return view('space.index', compact('spaces','center'));
    }


   public function show_all_spaces(ShowSpaceRequest $request)
    {
    $data = $request->validated();

    $spaces = Space::query()

        // المركز لازم يكون active
        ->whereHas('center', function ($query) {
            $query->where('status', 'active');
        })

        // المساحة مو maintenance
        ->where('status', '!=', 'maintenance')

        // السعة تكفي عدد الأشخاص المطلوب
        ->where('maximum_capacity', '>=', $data['number_of_people'])

        // ما يكون في حجز confirmed متعارض بنفس التاريخ والوقت
        ->whereDoesntHave('bookings', function ($query) use ($data) {

            $query
                ->where('booking_date', $data['booking_date'])
                ->where('status', 'confirmed')

                ->where('start_time', '<', $data['end_time'])
                ->where('end_time', '>', $data['start_time']);

        })

        ->get();


    return response()->json([
        'message' => 'Available spaces retrieved successfully',
        'data' => $spaces,
    ], 200);
    }

    public function create($center_id)
    {
        $center=Center::query()->findOrFail($center_id);

        return view('space.create', compact('center'));
    }

    public function store(StoreSpaceRequest $request,$center_id)
    {

        $center=Center::query()->findOrFail($center_id);
        $center->spaces()->create($request->validated());
         return $this->success(
        'space.index',
        'Space  created successfully.',
        ['center_id' => $center_id]                      );
    }

    public function edit($center_id,$space_id)
    {
        $center=Center::query()->findOrFail($center_id);
        $space = Space::query()->findOrFail($space_id);
        return view('space.edit', compact('center','space'));
    }

    public function update(UpdateSpaceRequest $request, $center_id,$space_id)
    {
        $center=Center::query()->findOrFail($center_id);
        $space = $center->spaces()->findOrFail($space_id);
        $space->update($request->validated());
        return $this->success(
            'space.index',
            'Space updated successfully.',
            ['center_id' => $center_id]
        );
    }

    public function delete($center_id,$space_id)
    {
        $center=Center::query()->findOrFail($center_id);
        $space = $center->spaces()->findOrFail($space_id);
        $space->delete();
        return $this->success(
            'space.index',
            'Space deleted successfully.',
            ['center_id' => $center_id]
        );
}

}
