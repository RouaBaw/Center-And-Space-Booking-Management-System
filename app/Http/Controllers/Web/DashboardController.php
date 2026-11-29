<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Center;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Space;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
 public function index()
{
    $centersCount = Center::query()->count();
    $spacesCount = Space::query()->count();
    $employeesCount = Employee::query()->count();
    $customersCount = Customer::query()->count();
    $bookingsCount = Booking::query()->count();

    $centers = Center::query()->withCount('spaces')->get();
    $pendingBookingsCount =Booking::query()->where('status','pending')->count();
    $confirmedBookingsCount =Booking::query()->where('status','confirmed')->count();
    $cancelledBookingsCount =Booking::query()->where('status','cancelled')->count();
    $rejectedBookingsCount =Booking::query()->where('status','rejected')->count();


    return view('dashboard', compact(
        'centersCount',
        'spacesCount',
        'employeesCount',
        'customersCount',
        'bookingsCount',
        'centers',
        'pendingBookingsCount',
        'confirmedBookingsCount',
        'cancelledBookingsCount',
        'rejectedBookingsCount',
    ));
}





}
