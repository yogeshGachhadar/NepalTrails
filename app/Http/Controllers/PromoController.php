<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Promo;
use App\Models\Package;

class PromoController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'           => 'required|string|unique:promos,code',
            'discount_type'  => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0',
            'package_id'     => 'required|exists:packages,id',
            'expiry_date'    => 'nullable|date|after:today',
            'usage_limit'    => 'nullable|integer|min:1',
        ]);

        Promo::create([
            'code'           => $validated['code'],
            'discount_type'  => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'package_id'     => $validated['package_id'],
            'agency_id'      => Auth::id(),
            'expiry_date'    => $validated['expiry_date'],
            'usage_limit'    => $validated['usage_limit'],
        ]);

            return redirect()->back()
                ->with('success', 'Promo code created successfully!')
                ->with('activeSection', 'promos');
    }

    public function update(Request $request, Promo $promo)
    {
        if ($promo->agency_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'discount_type'  => 'required|in:percent,fixed',
            'discount_value' => 'required|numeric|min:0',
            'expiry_date'    => 'nullable|date|after:today',
            'usage_limit'    => 'nullable|integer|min:1',
        ]);

        $promo->update($validated);

            return redirect()->route('agency.dashboard')
                     ->with('success', 'Promo updated successfully!')
                     ->with('activeSection', 'promos');
    }

    public function destroy(Promo $promo)
    {
        if ($promo->agency_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $promo->delete();

            return redirect()->route('agency.dashboard')
                     ->with('success', 'Promo deleted successfully!')
                     ->with('activeSection', 'promos');
    }

    public function validatePromo(Request $request)
    {
        $promo = Promo::where('code', $request->promo_code)
                    ->where('package_id', $request->package_id)
                    ->first();

        if (!$promo) {
            return response()->json(['valid' => false, 'message' => 'Invalid promo code']);
        }

        if ($promo->isExpired()) {
            return response()->json(['valid' => false, 'message' => 'Promo code expired']);
        }

        if ($promo->usage_limit && $promo->used_count >= $promo->usage_limit) {
            return response()->json(['valid' => false, 'message' => 'Promo code usage limit reached']);
        }

        return response()->json([
            'valid' => true,
            'discount_type' => $promo->discount_type,
            'discount_value' => $promo->discount_value,
            'message' => 'Promo applied successfully!'
        ]);
    }
}
