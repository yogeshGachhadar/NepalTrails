<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
//    public function store($packageId)
//     {
//         /** @var \App\Models\User $user */
//         $user = Auth::user();

//         // Prevent duplicates
//         // if (! $user->wishlist()->where('package_id', $packageId)->exists()) {
//         //     $user->wishlist()->create([
//         //         'package_id' => $packageId
//         //     ]);

//         //     return back()->with('success', 'Added to wishlist!');
//         // }

//         // // If already exists, show error
//         // return back()->with('error', 'This package is already in your wishlist.');

//         if (! $user->wishlist()->where('package_id', $packageId)->exists()) {
//         $user->wishlist()->create(['package_id' => $packageId]);
//         return request()->expectsJson()
//             ? response()->json(['success' => true, 'message' => 'Added to wishlist'])
//             : back()->with('success', 'Added to wishlist!');
//     }

//     return request()->expectsJson()
//         ? response()->json(['success' => false, 'message' => 'Already in wishlist'])
//         : back()->with('error', 'Already in wishlist');

//     }

    public function store($packageId)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    if (! $user->wishlist()->where('package_id', $packageId)->exists()) {
        $wishlist = $user->wishlist()->create(['package_id' => $packageId]);

        return request()->expectsJson()
            ? response()->json([
                'success' => true,
                'message' => 'Added to wishlist',
                'wishlist_id' => $wishlist->id // return ID for JS
            ])
            : back()->with('success', 'Added to wishlist!');
    }

    return request()->expectsJson()
        ? response()->json(['success' => false, 'message' => 'Already in wishlist'])
        : back()->with('error', 'Already in wishlist');
}



    // public function index()
    // {
    //     $wishlist = Auth::user()
    //         ->wishlist()
    //         ->with('package')
    //         ->get();

    //     return view('wishlist.index', compact('wishlist'));
    // }

    public function index()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $wishlist = $user->wishlist()
        ->with('package')
        ->get();

    return view('wishlist.index', compact('wishlist'));
}


    // public function destroy($id)
    // {
    //     // Ensure user owns the wishlist item
    //     $wishlist = Wishlist::where('id', $id)
    //         ->where('user_id', Auth::id())
    //         ->first();

    //     if (! $wishlist) {
    //         return back()->with('error', 'You cannot remove this item.');
    //     }

    //     $wishlist->delete();

    //     return back()->with('success', 'Removed from wishlist');
    // }

    public function destroy($id)
{
    $wishlist = Wishlist::where('id', $id)
        ->where('user_id', Auth::id())
        ->first();

    if (! $wishlist) {
        return request()->expectsJson()
            ? response()->json(['success' => false, 'message' => 'Not found'])
            : back()->with('error', 'You cannot remove this item.');
    }

    $wishlist->delete();

    return request()->expectsJson()
        ? response()->json(['success' => true, 'message' => 'Removed from wishlist'])
        : back()->with('success', 'Removed from wishlist');
}
}
