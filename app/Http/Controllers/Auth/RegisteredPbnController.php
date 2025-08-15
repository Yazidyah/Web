<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\fixingPbn;
use App\Models\Pembina;
use App\Models\pembinaProfile;
use App\Models\scoutPbn;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredPbnController extends Controller
{
    /**
     * Display the registration view.
     */
    public function createpbn(): View
    {
        return view('auth.register-pbn');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function storepbn(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.Pembina::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = Pembina::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        $images = $request->file('images');
if ($images && $images->isValid()) {
    // Buat nama unik untuk gambar yang diunggah
    $imagename = time() . '.' . $images->getClientOriginalExtension();
    
    // Pindahkan file gambar ke folder 'anggota'
    $images->move(public_path('pembina'), $imagename);
}
            
        $pembinaProfile = pembinaProfile::create([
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
        
            

        $scoutPbn = scoutPbn::create([
            'user_id' => $user->id,
            'pbn1' => $request->pbn1,
            'pbn2' => $request->pbn2,
            'pbn3' => $request->pbn3,
            'pbn4' => $request->pbn4,
            'tahunkmd' => $request->tahunkmd,
            'tahunkml' => $request->tahunkml,
            'tahunkpd' => $request->tahunkpd,
            'tahunkpl' => $request->tahunkpl,
            'keg1' => $request->keg1,
            'keg2' => $request->keg2,
            'keg3' => $request->keg3,
            'keg4' => $request->keg4,
            'keg5' => $request->keg5,
            'tp1' => $request->tp1,
            'tp2' => $request->tp2,
            'tp3' => $request->tp3,
            'tp4' => $request->tp4,
            'tp5' => $request->tp5,
        ]);

        
        
        
        // Create fixing profile
        $fixingPbn = fixingPbn::create([
            'user_id' => $user->id,
            'alasan' => $request->alasan,
        ]);
        toastr()->addSuccess('Selamat Akun Berhasil dibuat!!!');

        event(new Registered($user));
        Auth::login($user);
    
        // dd($pembina->id);
        return redirect(route('pembina.dashboard', absolute: false));
    }
    
}

class EditController extends Controller
{
    /**
     * store
     *
     * @param  mixed $request
     * @return RedirectResponse
     */
    public function show(string $id): View
    {
        //get product by ID
        $userProfile = pembinaProfile::findOrFail($id);

        //render view with product
        return view('pembina.show', compact('product'));
    }

     public function update(Request $request, $id): RedirectResponse
    {
        $userProfile = pembinaProfile::findOrFail($id);

        //create product
        $userProfile->update([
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
            'images' => $request->images,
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
        ]);

        //redirect to index
        return redirect()->route('pembina.edit')->with(['success' => 'Data Berhasil Disimpan!']);
    }

      /**
     * show
     *
     * @param  mixed $id
     * @return View
     */
    public function edit(string $id): View
    {
        //get product by ID
        $userProfile = pembinaProfile::findOrFail($id);

        //render view with product
        return view('pembina.edit', compact('userProfile'));
    }
}
