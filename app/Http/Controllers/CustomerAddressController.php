<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\City;
use App\Models\CustomerAddress;
use App\Models\Division;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CustomerAddressController extends Controller
{
    public function index()
    {
        $customer = Auth::guard('customer')->user();

        return view('account.addresses', [
            'customer' => $customer,
            'addresses' => $customer->addresses()->with(['division', 'city', 'area'])->latest()->get(),
            'divisions' => Division::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $customer = Auth::guard('customer')->user();

        $customer->addresses()->create($this->validated($request));

        return redirect()->route('account.addresses')->with('status', 'Address saved.');
    }

    public function update(Request $request, int $address): RedirectResponse
    {
        $record = Auth::guard('customer')->user()->addresses()->findOrFail($address);

        $record->update($this->validated($request));

        return redirect()->route('account.addresses')->with('status', 'Address updated.');
    }

    public function destroy(int $address): RedirectResponse
    {
        Auth::guard('customer')->user()->addresses()->findOrFail($address)->delete();

        return redirect()->route('account.addresses')->with('status', 'Address deleted.');
    }

    public function cities(Request $request): JsonResponse
    {
        return response()->json(
            City::where('division_id', $request->integer('division_id'))
                ->orderBy('name')
                ->get(['id', 'name'])
        );
    }

    public function areas(Request $request): JsonResponse
    {
        return response()->json(
            Area::where('city_id', $request->integer('city_id'))
                ->orderBy('name')
                ->get(['id', 'name'])
        );
    }

    private function validated(Request $request): array
    {
        $request->merge(['phone' => $this->normalizePhone($request->input('phone'))]);

        return $request->validateWithBag('address', [
            'label' => ['required', Rule::in(array_keys(CustomerAddress::LABELS))],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'address' => ['required', 'string', 'max:255'],
            'division_id' => ['required', 'exists:divisions,id'],
            'city_id' => ['required', Rule::exists('cities', 'id')->where('division_id', $request->input('division_id'))],
            'area_id' => ['required', Rule::exists('areas', 'id')->where('city_id', $request->input('city_id'))],
        ], [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number, e.g. 01712345678.',
            'division_id.required' => 'Select a division.',
            'city_id.required' => 'Select a city.',
            'city_id.exists' => 'This city is not in the selected division.',
            'area_id.required' => 'Select an area.',
            'area_id.exists' => 'This area is not in the selected city.',
        ]);
    }

    private function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if (str_starts_with($digits, '880')) {
            $digits = '0' . substr($digits, 3);
        }

        return $digits;
    }
}
