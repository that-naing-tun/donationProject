<?php

namespace App\Http\Controllers\Auth;

// use Storage;
use App\Models\User;
use App\Traits\Media;
use App\Services\users;
use Illuminate\Http\File;
use Illuminate\View\View;
use App\Traits\HasMessage;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Mail\VerificationCodeMail;
use App\Traits\HasCustomVariables;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Storage;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\UploadedFile;



class RegisteredUserController extends Controller
{

    use Media;

    public function __construct()
    {
        parent::__construct(null, false, [], [], []);
        // $this->initCustomVariables();
        // $this->initCustomMessages();
    }

    public function create(): View
    {
        return view('auth.register');
    }



    public function showVerificationForm(Request $request)
    {
        // The user’s email can be passed as a query parameter.
        $email = $request->email;

        return view('auth.verify-email', compact('email'));
    }


    //public function store(Request $request): RedirectResponse

    /**
     * Handle the verification code submission.
     */
    // public function verifyCode(Request $request)
    // {
    //     // dd($request->all());
    //     // dd($request->file('image'));
    //     // $images = $data[$validated['image']] ?? null;
    //     // unset($validated['image']);
    //     $request->validate([
    //         'email'             => 'required|email',
    //         'verification_code' => 'required|string|size:6',
    //     ]);

    //     // Retrieve from Redis
    //     $stored = Redis::get("register:{$request->email}");

    //     if (!$stored) {
    //          return redirect()->back()->withErrors([
    //         'email' => $this->customMessages->getMessage($this->customVariables->SESSION_EXPIRED)
    //     ]);
    //     }

    //     $data = json_decode($stored, true);
    //     // dd($data);

    //     if ($data['code'] !== $request->verification_code) {
    //         return back()->withErrors(['verification_code' => $this->customMessages->getMessage($this->customVariables->INVALID_CODE)]);
    //     }
    //     // dd($data['password']);

    //     // Create the user in database
    //     $user = User::create([
    //         'name'              => $data['name'],
    //         'email'             => $data['email'],
    //         'password'          => $data['password'],
    //         'email_verified_at' => now(),
    //         'is_verified'       => true,
    //     ]);

    //     if (!empty($data['image_path']) && Storage::disk('public')->exists($data['image_path'])) {
    //     $finalPath = 'uploads/users/' . basename($data['image_path']);
    //     Storage::disk('public')->move($data['image_path'], $finalPath);

    //     $finalFullPath = storage_path('app/public/' . $finalPath);

    //     $uploadedFile = new UploadedFile(
    //         $finalFullPath,
    //         basename($finalFullPath),
    //         null,
    //         null,
    //         true
    //     );

    //     $this->attachMedia($user, $uploadedFile, 'avatar');
    // }

    public function store(Request $request): RedirectResponse

    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'image' => ['nullable', 'image', 'max:2048'],
            'terms' => 'required',
        ]);

        // Store uploaded image temporarily if exists
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('temp', 'public');
        }

        // Generate 6-digit verification code
        $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store registration data + code in Redis for 1 minute
        $dataToStore = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'code' => $verificationCode,
            'image_path' => $imagePath,
        ];
        // dd($dataToStore);

        Redis::setex("register:{$validated['email']}", 60, json_encode($dataToStore));

        // Send verification code email
        Mail::to($validated['email'])->send(new VerificationCodeMail($verificationCode));

        // Redirect to verification form
        return redirect()->route('verify.email.form', ['email' => $validated['email']]);
    }

    public function verifyCode(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'verification_code' => 'required|string|size:6',
        ]);

        $stored = Redis::get("register:{$request->email}");

        if (!$stored) {
            return redirect()->back()->withErrors([
                'email' => $this->customMessages->getMessage($this->customVariables->SESSION_EXPIRED)
            ]);
        }

        $data = json_decode($stored, true);
        // dd($data);

        if ($data['code'] !== $request->verification_code) {
            return back()->withErrors(['verification_code' => $this->customMessages->getMessage($this->customVariables->INVALID_CODE)]);
        }

        // Create the user
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'email_verified_at' => now(),
            'is_verified' => true,
        ]);

        // If image exists, move it from temp to final folder and attach media
        if (!empty($data['image_path']) && Storage::disk('public')->exists($data['image_path'])) {
            $finalPath = 'uploads/users/' . basename($data['image_path']);
            Storage::disk('public')->move($data['image_path'], $finalPath);

            $finalFullPath = storage_path('app/public/' . $finalPath);

            // Create UploadedFile instance for attachMedia method
            $uploadedFile = new UploadedFile(
                $finalFullPath,
                basename($finalFullPath),
                null,
                null,
                true // Mark as test to bypass HTTP upload checks
            );
            // dd($uploadedFile);

            // Attach media record linked to user
            $this->attachMedia($user, $uploadedFile, 'image');
        }

        // Cleanup Redis
        Redis::del("register:{$request->email}");

        // Log the user in
        Auth::login($user);

        // Fire registration event
        event(new Registered($user));

        return redirect()->route('welcome');
    }

    public function resendCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        //  Rate-limit check
        $key = "resend_limit:{$request->email}";
        if (Redis::exists($key)) {
            return redirect()->back()->withErrors([
                'email' => $this->customMessages->getMessage($this->customVariables->RATE_LIMITED)
            ]);
        }
        Redis::setex($key, 45, true); // 45 second cooldown

        //  Check if registration data still exists
        $stored = Redis::get("register:{$request->email}");

        if (!$stored) {
            return redirect()->back()->withErrors([
                'email' => $this->customMessages->getMessage($this->customVariables->SESSION_EXPIRED)
            ]);
        }

        $data = json_decode($stored, true);

        //Generate new verification code
        $newCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $data['code'] = $newCode;

        //  Save updated data back to Redis (with reset 1-minute expiration)
        Redis::setex("register:{$request->email}", 60, json_encode($data));

        //  Send email
        Mail::to($request->email)->send(new VerificationCodeMail($newCode));

        return redirect()->back()->with('success', $this->customMessages->getMessage($this->customVariables->CODE_RESENT));
    }
}
