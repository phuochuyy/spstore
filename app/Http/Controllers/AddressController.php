<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    /**
     * List user's addresses (shipping).
     */
    public function index()
    {
        $addresses = Auth::user()
            ->addresses()
            ->where('type', 'shipping')
            ->orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('addresses.index', compact('addresses'));
    }

    /**
     * Show create address form.
     */
    public function create()
    {
        return view('addresses.create');
    }

    /**
     * Store a new address.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:100'],
            'is_default' => ['nullable', 'in:1'],
        ]);

        $user = Auth::user();
        $validated['user_id'] = $user->id;
        $validated['type'] = 'shipping';
        $validated['is_default'] = $request->boolean('is_default');

        if ($validated['is_default']) {
            Address::where('user_id', $user->id)->where('type', 'shipping')->update(['is_default' => false]);
        } elseif ($user->addresses()->where('type', 'shipping')->count() === 0) {
            $validated['is_default'] = true;
        }

        Address::create($validated);

        return redirect()->route('addresses.index')
            ->with('success', 'Address added successfully.');
    }

    /**
     * Show edit address form.
     */
    public function edit(Address $address)
    {
        if ($address->user_id !== Auth::id()) {
            abort(403);
        }
        if ($address->type !== 'shipping') {
            abort(404);
        }
        return view('addresses.edit', compact('address'));
    }

    /**
     * Update an address.
     */
    public function update(Request $request, Address $address)
    {
        if ($address->user_id !== Auth::id() || $address->type !== 'shipping') {
            abort(403);
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:100'],
            'is_default' => ['nullable', 'in:1'],
        ]);

        $validated['is_default'] = $request->boolean('is_default');
        $user = Auth::user();

        if ($validated['is_default']) {
            Address::where('user_id', $user->id)->where('type', 'shipping')->update(['is_default' => false]);
        }

        $address->update($validated);

        return redirect()->route('addresses.index')
            ->with('success', 'Address updated successfully.');
    }

    /**
     * Delete an address.
     */
    public function destroy(Address $address)
    {
        if ($address->user_id !== Auth::id() || $address->type !== 'shipping') {
            abort(403);
        }

        $user = Auth::user();
        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $first = $user->addresses()->where('type', 'shipping')->first();
            if ($first) {
                $first->update(['is_default' => true]);
            }
        }

        return redirect()->route('addresses.index')
            ->with('success', 'Address removed.');
    }

    /**
     * Set address as default.
     */
    public function setDefault(Address $address)
    {
        if ($address->user_id !== Auth::id() || $address->type !== 'shipping') {
            abort(403);
        }

        Address::where('user_id', Auth::id())->where('type', 'shipping')->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return redirect()->route('addresses.index')
            ->with('success', 'Default address updated.');
    }
}
