<?php
namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Center;
use App\Models\Space;
use Illuminate\Http\Request;

class BookingController extends Controller
{

    private function calculateTotalPrice($startTime, $endTime, $hourlyPrice)
    {
            $start = \Carbon\Carbon::createFromFormat('H:i', $startTime);
            $end = \Carbon\Carbon::createFromFormat('H:i', $endTime);

            $minutes = $start->diffInMinutes($end);

            $hours = $minutes / 60;

            return $hours * $hourlyPrice;
    }
       public function storeBooking(StoreBookingRequest $request, $id)
    {
        $space = Space::query()->findOrFail($id);

        $customer = $request->user()->customer;

        if($space->status =='maintenance'){
          return response()->json([
                'message' => 'you can not make booking for maintenance space'
            ], 400);
        }

        if($space->center->status=='inactive'){
            return response()->json([
                'message' => 'the center is inactive now'
            ], 400);
        }

        if($request->number_of_people > $space->maximum_capacity) {
            return response()->json([
                'message' => 'Number of people exceeds maximum capacity'
            ], 400);
        }

        $isBooked = Booking::query()
        ->where('space_id', $space->id)
        ->where('booking_date', $request->booking_date)
        ->whereIn('status', ['pending', 'confirmed'])
        ->where('start_time', '<', $request->end_time)
        ->where('end_time', '>', $request->start_time)
        ->exists();


    if ($isBooked) {

        return response()->json([
            'message' => 'This space is already booked during this time'
        ], 409);
    }

        $totalPrice = $this->calculateTotalPrice($request->start_time,$request->end_time,$space->hourly_price);

        $booking = Booking::create([
            'customer_id' => $customer->id,
            'space_id' => $space->id,

            'booking_date' => $request->booking_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'number_of_people' => $request->number_of_people,

            'total_price' => $totalPrice,

            'status' => 'pending',
        ]);


        return response()->json([
            'message' => 'Booking created successfully',
            'data' => $booking,
        ], 201);
    }


    public function getBookings(Request $request)
    {
        $customer = $request->user()->customer;

        $bookings = Booking::query()
            ->where('customer_id', $customer->id)
            ->with('space.center')->latest()
            ->get();

        return response()->json([
            'message' => 'Bookings retrieved successfully',
            'data' => $bookings,
        ], 200);
    }

    public function cancelBooking(Request $request, $id)
    {
       $customer = $request->user()->customer;
        $booking = Booking::query()
            ->where('id', $id)
            ->where('customer_id', $customer->id)
            ->firstOrFail();
        if ($booking->status === 'cancelled') {
                return response()->json([
                    'message' => 'Booking is already cancelled'
                ], 400);
            }
            if (!in_array($booking->status, ['confirmed', 'pending']))
             {
                 return response()->json([
                    'message' => 'Only pending or confirmed bookings can be cancelled'
                   ], 400);

            }

        $booking->update([
        'status' => 'cancelled',
        ]);

        return response()->json([
            'message' => 'Booking cancelled successfully',
            'data' => $booking,
        ], 200);
    }

}
