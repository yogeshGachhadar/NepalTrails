<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Agency;
use App\Models\Booking;
use App\Models\Refund;
use App\Mail\AgencyApprovedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Fetch all registered users
        // $users = User::where('role', 'traveler')->get();
        // $agencies = User::where('role', 'travel agency')->get();

        $users = User::where('role', 'traveler')->paginate(10);
        $agencies = User::where('role', 'travel agency')->paginate(10);

        $refunds = Refund::with('booking.user', 'booking.package')
            ->latest()
            ->paginate(20);

         // Dynamic counts for dashboard cards
        $totalTravelers = User::where('role', 'traveler')->count();
        $totalAgencies  = User::where('role', 'travel agency')->count();
        // $totalBookings  = \App\Models\Booking::count();
        // $totalPayments  = \App\Models\Payment::sum('amount');

        $bookings = Booking::with(['package.agency'])->latest()->paginate(10);
        $totalBookings  = Booking::count();
        $totalPayments  = Booking::where('status', 'paid')->sum('final_amount');

        return view('admin.dashboard', compact(
            'users',
            'agencies',
            'totalTravelers',
            'totalAgencies',
            'bookings',
            'totalBookings',
            'totalPayments',
            'refunds'

        ));

        // return view('admin.dashboard', compact('users', 'agencies'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully')
         ->with('activeSection', 'traveler');;
    }

    public function agencies()
    {
        $agencies = Agency::all();
        return view('admin.dashboard', compact('agencies'));
    }

    // public function approveAgency($id)
    // {
    //     $agency = User::where('role', 'travel agency')->findOrFail($id);
    //     $agency->is_approved = true;
    //     $agency->save();

    //    // Send email notification
    //     Mail::to($agency->email)->send(new AgencyApprovedMail($agency));


    //     return redirect()->back()
    //         ->with('success', 'Agency approved successfully')
    //         ->with('activeSection', 'agencies');
    // }



public function approveAgency($id)
{
    $agency = User::where('role', 'travel agency')->findOrFail($id);
    $agency->is_approved = true;
    $agency->save();

    Log::info('Before sending mail');

    Mail::to($agency->email)->send(new AgencyApprovedMail($agency));

    Log::info('After sending mail');

    return redirect()->back()
        ->with('success', 'Agency approved successfully')
        ->with('activeSection', 'agencies');
}

    public function destroyAgency($id)
    {
        $agency = User::where('role', 'travel agency')->findOrFail($id);
        $agency->delete();

        return redirect()->back()
            ->with('success', 'Agency deleted successfully')
            ->with('activeSection', 'agencies');
    }
}
