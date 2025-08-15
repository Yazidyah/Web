<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\userProfile;
use App\Models\parentDetail;
use App\Models\scoutProfile;
use App\Models\fixingProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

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
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $images = $request->file('images');
if ($images && $images->isValid()) {
    // Buat nama unik untuk gambar yang diunggah
    $imagename = time() . '.' . $images->getClientOriginalExtension();
    
    // Pindahkan file gambar ke folder 'anggota'
    $images->move(public_path('anggota'), $imagename);
}
        $userProfile = userProfile::create([
            'user_id' => $user->id,
            'fullname' => $request->fullname,
            'email' => $request->email,
            'phone' => $request->phone,
            'goldar' => $request->goldar,
            'tb' => $request->tb,
            'bb' => $request->bb,
            'address' => $request->address,
            'kodpos' => $request->kodpos,
            'dom' => $request->dom,
            'agama' => $request->agama,
            'gender' => $request->gender,
            
            'tlahir' => $request->tlahir,
            'tglahir' => $request->tglahir,
            'namesch1' => $request->namesch1,
            'domsch1' => $request->domsch1,
            'thsch1' => $request->thsch1,
            'namesch2' => $request->namesch2,
            'domsch2' => $request->domsch2,
            'thsch2' => $request->thsch2,
            'nameschfo1' => $request->nameschfo1,
            'domschfo1' => $request->domschfo1,
            'thschfo1' => $request->thschfo1,
            'nameschfo2' => $request->nameschfo2,
            'domschfo2' => $request->domschfo2,
            'thschfo2' => $request->thschfo2,
            'images' => $imagename,
        ]);


        // Create parent details
        $parentDetail = parentDetail::create([
            'user_id' => $user->id,
            'namef' => $request->namef,
            'emailf' => $request->emailf,
            'goldarf' => $request->goldarf,
            'addressf' => $request->addressf,
            'phonef' => $request->phonef,
            'kodposf' => $request->kodposf,
            'domf' => $request->domf,
            'agamaf' => $request->agamaf,
            'tlahirf' => $request->tlahirf,
            'tglahirf' => $request->tglahirf,
            'nameschf1' => $request->nameschf1,
            'domschf1' => $request->domschf1,
            'thschf1' => $request->thschf1,
            'nameschf2' => $request->nameschf2,
            'domschf2' => $request->domschf2,
            'thschf2' => $request->thschf2,
            'namem' => $request->namem,
            'emailm' => $request->emailm,
            'goldarm' => $request->goldarm,
            'addressm' => $request->addressm,
            'phonem' => $request->phonem,
            'kodposm' => $request->kodposm,
            'domm' => $request->domm,
            'agamam' => $request->agamam,
            'tlahirm' => $request->tlahirm,
            'tglahirm' => $request->tglahirm,
            'nameschm1' => $request->nameschm1,
            'domschm1' => $request->domschm1,
            'thschm1' => $request->thschm1,
            'nameschm2' => $request->nameschm2,
            'domschm2' => $request->domschm2,
            'thschm2' => $request->thschm2,
        ]);
        
        // Create scout profile
        $scoutProfile = scoutProfile::create([
            'user_id' => $user->id,
            'siaga_cb1' => $request->siaga_cb1,
            'siaga_cb2' => $request->siaga_cb2,
            'siaga_cb3' => $request->siaga_cb3,
            'siaga_cb4' => $request->siaga_cb4,
            'tahunM' => $request->tahunM,
            'tahunB' => $request->tahunB,
            'tahunT' => $request->tahunT,
            'tahunG' => $request->tahunG,
            'jumlahM' => $request->jumlahM,
            'jumlahB' => $request->jumlahB,
            'jumlahT' => $request->jumlahT,
            'jumlah' => $request->jumlah,
            'tkkM' => $request->tkkM,
            'tkkB' => $request->tkkB,
            'tkkT' => $request->tkkT,
            'keg1' => $request->keg1,
            'keg2' => $request->keg2,
            'keg3' => $request->keg3,
            'keg4' => $request->keg4,
            'keg5' => $request->keg5,
            'penggalang_cb1' => $request->penggalang_cb1,
            'penggalang_cb2' => $request->penggalang_cb2,
            'penggalang_cb3' => $request->penggalang_cb3,
            'penggalang_cb4' => $request->penggalang_cb4,
            'tahunRM' => $request->tahunRM,
            'tahunRK' => $request->tahunRK,
            'tahunTR' => $request->tahunTR,
            'tahunpG' => $request->tahunpG,
            'jumlahRM' => $request->jumlahRM,
            'jumlahRK' => $request->jumlahRK,
            'jumlahTR' => $request->jumlahTR,
            'jumlahG' => $request->jumlahG,
            'tkkRM' => $request->tkkRM,
            'tkkRK' => $request->tkkRK,
            'tkkTR' => $request->tkkTR,
            'kegp1' => $request->kegp1,
            'kegp2' => $request->kegp2,
            'kegp3' => $request->kegp3,
            'kegp4' => $request->kegp4,
            'kegp5' => $request->kegp5,
        ]);
        
        // Create fixing profile
        $fixingProfile = fixingProfile::create([
            'user_id' => $user->id,
            'alasan' => $request->alasan,
            'tahun_masuk' => $request->tahun_masuk,
            'kelas' => $request->kelas,
            'tingkatan' => $request->tingkatan,
        ]);
        
        toastr()->addSuccess('Selamat Akun Berhasil dibuat!!!');
        event(new Registered($user));   
        Auth::login($user);
        return redirect(route('anggota.dashboard', absolute: false));
    }
}

