<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{

public function index(Request $request){
// يقرأ قيمة status من الرابط.
    $status = $request->get('status', 'pending');

    $allowedStatuses = ['pending','confirmed','rejected','cancelled'];

    if (!in_array($status, $allowedStatuses)) {
        $status = 'pending';
    }

    $bookings = Booking::query()->where('status', $status)->with([
            'customer.user',
            'space.center'
        ])->latest()->get();

    return view('booking.index', compact('bookings','status'));

    }



    public function accept_booking($id){
        $booking=Booking::query()->findOrFail($id);

        if ($booking->status !== 'pending') {
            return redirect()
                ->route('booking.index')
                ->with('error', 'Only pending bookings can be confirmed.');
        }
        $booking->update([
            'status'=>'confirmed'
        ]);
        return redirect()->route('booking.index', ['status' => 'pending'])
            ->with('success', 'Booking accepted successfully.');
        }


    public function reject_booking($id){
   $booking=Booking::query()->findOrFail($id);
   if ($booking->status !== 'pending') {
        return redirect()->route('booking.index')
            ->with('error', 'Only pending bookings can be rejected.');
    }
        $booking->update([
            'status'=>'rejected'
        ]);
        return redirect()->route('booking.index', ['status' => 'pending'])
            ->with('success', 'Booking rejected successfully.');
    }

    public function show_details_booking($id)
{
    $booking = Booking::query()
        ->with([
            'customer.user',
            'space.center',
        ])
        ->findOrFail($id);

    return view('booking.show_details_booking', compact('booking'));
}

}
