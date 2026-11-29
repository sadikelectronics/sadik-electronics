<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\ReferralService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CustomerAuthController extends Controller
{
    public function showRegister(Request $request)
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('account');
        }

        // /register?ref=CODE remembers the code until the customer registers
        if ($ref = trim((string) $request->query('ref'))) {
            session(['referral_code' => strtoupper($ref)]);
        }

        return view('auth.register', ['referralCode' => session('referral_code')]);
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge(['phone' => $this->normalizePhone($request->input('phone'))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/', 'unique:customers,phone'],
            'email' => ['nullable', 'email', 'max:255', 'unique:customers,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'referral_code' => ['nullable', 'string', 'max:20'],
        ], [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number, e.g. 01712345678.',
            'phone.unique' => 'This phone number is already registered. Please log in.',
        ]);

        // A code typed by the customer must be valid; a remembered link code is used only if valid.
        $typed = strtoupper(trim((string) ($data['referral_code'] ?? '')));

        if ($typed !== '' && !ReferralService::exists($typed)) {
            throw ValidationException::withMessages(['referral_code' => 'This referral code is not valid.']);
        }

        $referralCode = $typed !== '' ? $typed : session('referral_code');

        $customer = Customer::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?: null,
            'password' => $data['password'],
        ]);

        ReferralService::codeFor($customer);
        ReferralService::attach($customer, $referralCode);
        session()->forget('referral_code');

        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();

        return redirect()->route('account');
    }

    public function showLogin()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('account');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($request->input('login'));
        $isEmail = filter_var($login, FILTER_VALIDATE_EMAIL);

        $credentials = [
            $isEmail ? 'email' : 'phone' => $isEmail ? $login : $this->normalizePhone($login),
            'password' => $request->input('password'),
        ];

        if (!Auth::guard('customer')->attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'login' => 'These credentials do not match our records.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('account'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function account()
    {
        return view('account.index', ['customer' => Auth::guard('customer')->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $customer = Auth::guard('customer')->user();

        $request->merge(['phone' => $this->normalizePhone($request->input('phone'))]);

        $data = $request->validateWithBag('profile', [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/', Rule::unique('customers', 'phone')->ignore($customer->id)],
            'birthday' => ['nullable', 'date', 'before:today'],
        ], [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number, e.g. 01712345678.',
            'phone.unique' => 'This phone number is already used by another account.',
        ]);

        $customer->update([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'birthday' => $data['birthday'] ?: null,
        ]);

        return redirect()->route('account')->with('status', 'Profile updated.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        $customer = Auth::guard('customer')->user();

        $request->validateWithBag('avatar', [
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'avatar.image' => 'Please choose an image file.',
            'avatar.mimes' => 'Photo must be a JPG, PNG or WebP image.',
            'avatar.max' => 'Photo must be under 4 MB.',
        ]);

        $path = $this->storeAvatar($request->file('avatar'), $customer->id);

        if ($customer->avatar) {
            Storage::disk('public')->delete($customer->avatar);
        }

        $customer->avatar = $path;
        $customer->save();

        return back()->with('status', 'Profile photo updated.');
    }

    public function removeAvatar(): RedirectResponse
    {
        $customer = Auth::guard('customer')->user();

        if ($customer->avatar) {
            Storage::disk('public')->delete($customer->avatar);
            $customer->avatar = null;
            $customer->save();
        }

        return back()->with('status', 'Profile photo removed.');
    }

    public function updateSecurity(Request $request): RedirectResponse
    {
        $customer = Auth::guard('customer')->user();

        $data = $request->validateWithBag('security', [
            'email' => ['nullable', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($customer->id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $customer->email = $data['email'] ?: null;

        if (!empty($data['password'])) {
            $customer->password = $data['password'];
        }

        $customer->save();

        return redirect()->route('account')->with('status', 'Account security updated.');
    }

    /** Crop to a centred square, resize to 300x300 and save as JPEG. */
    private function storeAvatar(UploadedFile $file, int $customerId): string
    {
        $src = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));

        if (!$src) {
            throw ValidationException::withMessages(['avatar' => 'Could not read this image.'])->errorBag('avatar');
        }

        // phone photos: respect the camera orientation
        if (function_exists('exif_read_data') && $file->getMimeType() === 'image/jpeg') {
            $exif = @exif_read_data($file->getRealPath());
            $rotated = match ($exif['Orientation'] ?? 1) {
                3 => imagerotate($src, 180, 0),
                6 => imagerotate($src, -90, 0),
                8 => imagerotate($src, 90, 0),
                default => $src,
            };
            $src = $rotated ?: $src;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $side = min($w, $h);

        $dst = imagecreatetruecolor(300, 300);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, intdiv($w - $side, 2), intdiv($h - $side, 2), 300, 300, $side, $side);

        ob_start();
        imagejpeg($dst, null, 85);
        $jpeg = ob_get_clean();

        $path = 'avatars/' . $customerId . '-' . time() . '.jpg';
        Storage::disk('public')->put($path, $jpeg);

        return $path;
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
