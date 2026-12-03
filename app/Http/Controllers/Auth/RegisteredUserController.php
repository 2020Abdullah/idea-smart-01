<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => [
                    'required',
                    'string',
                    'lowercase',
                    'email',
                    'max:255',
                    'unique:' . User::class,
                ],
                'password' => ['required', 'confirmed', Password::defaults()],
            ],
            [
                // الاسم
                'name.required' => 'من فضلك أدخل الاسم.',
                'name.string'   => 'الاسم يجب أن يكون نصًا.',
                'name.max'      => 'الاسم يجب ألا يزيد عن 255 حرفًا.',

                // البريد الإلكتروني
                'email.required'  => 'من فضلك أدخل البريد الإلكتروني.',
                'email.string'    => 'البريد الإلكتروني غير صالح.',
                'email.lowercase' => 'يجب كتابة البريد الإلكتروني بحروف صغيرة.',
                'email.email'     => 'صيغة البريد الإلكتروني غير صحيحة.',
                'email.max'       => 'البريد الإلكتروني طويل جدًا.',
                'email.unique'    => 'هذا البريد الإلكتروني مستخدم بالفعل.',

                // كلمة المرور
                'password.required'   => 'من فضلك أدخل كلمة المرور.',
                'password.confirmed'  => 'كلمة المرور غير متطابقة.',
                'password.min'        => 'كلمة المرور يجب ألا تقل عن 8 أحرف.',
                'password.letters'    => 'كلمة المرور يجب أن تحتوي على حروف.',
                'password.mixed'      => 'كلمة المرور يجب أن تحتوي على حروف كبيرة وصغيرة.',
                'password.numbers'    => 'كلمة المرور يجب أن تحتوي على أرقام.',
                'password.symbols'    => 'كلمة المرور يجب أن تحتوي على رموز.',
            ]
        );

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }

    public function authGoogle(){
        return Socialite::driver('google')->redirect();
    }

    public function SignInWithGoole(){
        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = User::updateOrCreate([
            'email' => $googleUser->getEmail(),
        ], [
            'name' => $googleUser->getName(),
            'google_id' => $googleUser->getId(),
            'avatar' => $googleUser->getAvatar(),
            'password' => Hash::make(Str::random(24)),
        ]);

        Auth::login($user);
        return redirect('/dashboard'); 
    }
}
