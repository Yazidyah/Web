<?php

namespace App\Http\Controllers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\fixingProfile;
use App\Models\parentDetail;
use App\Models\scoutProfile;
use App\Models\userProfile;
use App\Models\User;

class FormController extends Controller
{
    public function showForm()
    {
        return view('register');
    }

    public function handleForm(Request $request): RedirectResponse
    {
        

        // Validasi data
        // $data = $request->validate([
            // 'username' => 'required|string|max:255',
            // 'email' => 'required|email|max:255',
            // 'password' => 'required|string|min:8',
            // 'images' => 'mimes:jpg,png,jpeg|max:3000']);
        //     'fullname' => 'required|string|max:255',
        //     'phone' => 'required|string|max:20',
        //     'goldar' => 'required|string|max:2',
        //     'tb' => 'required|string|max:255',
        //     'bb' => 'required|string|max:255',
        //     'address' => 'required|string|max:255',
        //     'kodpos' => 'required|string|max:255',
        //     'dom' => 'required|string|max:255',
        //     'agama' => 'required|string|max:255',
        //     'gender' => 'required|string|max:255',
        //     'tglahir' => 'required|date',
        //     'namesch1' => 'required|string|max:255',
        //     'domsch1' => 'required|string|max:255',
        //     'thsch1' => 'required|string|max:255',
        //     'namesch2' => 'required|string|max:255',
        //     'domsch2' => 'required|string|max:255',
        //     'thsch2' => 'required|string|max:255',
        //     'nameschfo1' => 'required|string|max:255',
        //     'domschfo1' => 'required|string|max:255',
        //     'thschfo1' => 'required|string|max:255',
        //     'nameschfo2' => 'required|string|max:255',
        //     'domschfo2' => 'required|string|max:255',
        //     'thschfo2' => 'required|string|max:255',
            
        //     'namef' => 'required|string|max:255',
        //     'emailf' => 'required|email|max:255',
        //     'goldarf' => 'required|string|max:3',
        //     'addressf' => 'required|string|max:255',
        //     'phonef' => 'required|string|max:15',
        //     'kodposf' => 'required|string|max:10',
        //     'domf' => 'required|string|max:255',
        //     'agamaf' => 'required|string|max:50',
        //     'tlahirf' => 'required|string|max:255',
        //     'tglahirf' => 'required|date',
        //     'nameschf1' => 'required|string|max:255',
        //     'domschf1' => 'required|string|max:255',
        //     'thschf1' => 'required|string|max:4',
        //     'nameschf2' => 'nullable|string|max:255',
        //     'domschf2' => 'nullable|string|max:255',
        //     'thschf2' => 'nullable|string|max:4',
        //     'namem' => 'required|string|max:255',
        //     'emailm' => 'required|email|max:255',
        //     'goldarm' => 'required|string|max:3',
        //     'addressm' => 'required|string|max:255',
        //     'phonem' => 'required|string|max:15',
        //     'kodposm' => 'required|string|max:10',
        //     'domm' => 'required|string|max:255',
        //     'agamam' => 'required|string|max:50',
        //     'tlahirm' => 'required|string|max:255',
        //     'tglahirm' => 'required|date',
        //     'nameschm1' => 'required|string|max:255',
        //     'domschm1' => 'required|string|max:255',
        //     'thschm1' => 'required|string|max:4',
        //     'nameschm2' => 'nullable|string|max:255',
        //     'domschm2' => 'nullable|string|max:255',
        //     'thschm2' => 'nullable|string|max:4',

        //     'siaga_cb1'=> 'nullable|string|max:50',
        //     'siaga_cb2'=> 'nullable|string|max:50',
        //     'siaga_cb3'=> 'nullable|string|max:50',
        //     'siaga_cb4'=> 'nullable|string|max:50',
        //     'tahunM'=> 'required|string|max:50',
        //     'tahunB'=> 'required|string|max:50',
        //     'tahunT'=> 'required|string|max:50',
        //     'tahunG'=> 'required|string|max:50',
        //     'jumlahM'=> 'required|string|max:50',
        //     'jumlahB'=> 'required|string|max:50',
        //     'jumlahT'=> 'required|string|max:50',
        //     'jumlah'=> 'required|string|max:50',
        //     'tkkM'=> 'required|string|max:50',
        //     'tkkB'=> 'required|string|max:50',
        //     'tkkT'=> 'required|string|max:50',
        //     'keg1'=> 'required|string|max:50',
        //     'keg2'=> 'required|string|max:50',
        //     'keg3'=> 'required|string|max:50',
        //     'keg4'=> 'required|string|max:50',
        //     'keg5'=> 'required|string|max:50',
        //     'penggalang_cb1'=> 'required|string|max:50',
        //     'penggalang_cb2'=> 'required|string|max:50',
        //     'penggalang_cb3'=> 'required|string|max:50',
        //     'penggalang_cb4'=> 'required|string|max:50',
        //     'tahunRM'=> 'required|string|max:50',
        //     'tahunRK'=> 'required|string|max:50',
        //     'tahunTR'=> 'required|string|max:50',
        //     'tahunpG'=> 'required|string|max:50',
        //     'jumlahRM'=> 'required|string|max:50',
        //     'jumlahRK'=> 'required|string|max:50',
        //     'jumlahTR'=> 'required|string|max:50',
        //     'jumlahG'=> 'required|string|max:50',
        //     'tkkRM'=> 'required|string|max:50',
        //     'tkkRK'=> 'required|string|max:50',
        //     'tkkTR'=> 'required|string|max:50',
        //     'kegp1'=> 'required|string|max:50',
        //     'kegp2'=> 'required|string|max:50',
        //     'kegp3'=> 'required|string|max:50',
        //     'kegp4'=> 'required|string|max:50',
        //     'kegp5'=> 'required|string|max:50',
        //     'alasan'=> 'required|string|max:255',
        // ]);
        // Create user
        // dd($request->all());
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt('password'), // You should replace this with actual password handling
        ]);
        
        // Create user profile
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
        ]);
        
        return redirect()->to(route('login'))->with('success', 'Registration successful.');
        // Proses data atau simpan ke database
        
    }
}
