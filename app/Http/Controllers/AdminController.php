<?php

namespace App\Http\Controllers;

use App\Models\fixingPbn;
use App\Models\parentDetail;
use App\Models\Pembina;
use App\Models\pembinaProfile;
use App\Models\Prestasi;
use App\Models\scoutPbn;
use App\Models\scoutProfile;
use App\Models\userProfile;
use App\Models\fixingProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Kegiatan;
use App\Models\User;
use App\Models\Carousel;


class AdminController extends Controller
{
    public function anggotakegiatan(){
        
        return view('anggota.postkegiatan');
    }
    public function anggotatampilkegiatan()
    {
        $data = Kegiatan::all();
        return view('anggota.kegiatan', compact('data'));
    }
    public function anggotadetailkegiatan($slug)
{
    $data = Kegiatan::where('slug', $slug)->with('user')->firstOrFail();
    return view('anggota.detail-kegiatan', compact('data'));
}
    
    public function postkegiatan(Request $request){     
        // Ambil pengguna yang sedang login
        $user = Auth::user();
        // Pastikan pengguna memiliki UserProfile
        $kegiatan = new Kegiatan;

        $kegiatan->penulis = $request->penulis;
        $kegiatan->judulkeg = $request->judulkeg;
        $kegiatan->tanggalkeg = $request->tanggalkeg;
        $kegiatan->ambalan = $request->ambalan;
        $kegiatan->keterangan = $request->keterangan;
        $kegiatan->images = $request->images;

        $images = $request->file('images');
    if ($images && $images->isValid()) {
        // Buat nama unik untuk gambar yang diunggah
        $imagename = time() . '.' . $images->getClientOriginalExtension();
        
        // Pindahkan file gambar ke folder 'kegiatan'
        $images->move(public_path('kegiatan'), $imagename);
        
        // Simpan nama file gambar ke dalam database
        $kegiatan->images = $imagename;
    }
        $kegiatan->save();
        toastr()->addSuccess('Kegiatan Berhasil dibuat!!!');
        return redirect()->back();
    }
    public function carianggota(Request $request)
    {
        $search = $request->search;
        
        $data = userProfile::where('fullname','LIKE', '%'.$search.'%')
        ->orWhere('gender','LIKE', '%'.$search.'%')->paginate(5);
        return view('pembina.anggota-khalansa',compact('data'));
    }

    public function detailkegiatan($slug)
    {
        $data = Kegiatan::where('slug', $slug)->with('user')->firstOrFail();
        return view('detail-kegiatan', compact('data'));
    }
    public function tampilkegiatan(){

        $data = Kegiatan::all();
        return view('kegiatan',compact('data'));
    }

    public function kegiatanpembina(){
    
        return view('pembina.postkegiatan');
    }
    public function pembinakegiatan()
{
    $data = Kegiatan::all();

    // Merging fullnames from both profiles
    $data = $data->map(function ($item) {
        $item->fullname = $item->pembinaProfile->fullname ?? $item->userProfile->fullname ?? 'N/A';
        return $item;
    });

    return view('pembina.kegiatan', compact('data'));
}
    public function pembinadetailkegiatan($slug)
    {
        $data = Kegiatan::where('slug', $slug)->with('user')->firstOrFail();
        return view('pembina.detail-kegiatan', compact('data'));
    }
    public function pembinacekanggota()
    {
        $data = userProfile::with('fixingProfile')->paginate(10);
        return view('pembina.anggota-khalansa', compact('data'));
    }
    public function pembinadetailanggota($id)
    {
        $profile = userProfile::where('id', $id)->with('fixingProfile')->with('parentDetail')->with('scoutProfile')->firstOrFail();
        return view('pembina.detail-anggota', compact('profile'));
    }


public function adminkegiatan()
    {
        $data = Kegiatan::all();
        return view('admin.kegiatan', compact('data'));
    }
    public function admindetailkegiatan($slug)
    {
        $data = Kegiatan::where('slug', $slug)->with('user')->firstOrFail();
        return view('admin.detail-kegiatan', compact('data'));
    }
    public function adminshow()
    {
        return view('admin.show');
    }
public function admincekanggota()
{
    $pembina = pembinaProfile::with('fixingPbn')->paginate(10);
    $data = userProfile::with('fixingProfile')->paginate(10);
    return view('admin.anggota-khalansa', compact('data'),compact('pembina'));
}
public function admindeleteanggota($id)
{
    // Mencari data di setiap tabel yang berhubungan dengan user
    $user = User::find($id);
    $userProfile = userProfile::find($id);
    $parentDetail = parentDetail::find($id);
    $scoutProfile = scoutProfile::find($id);
    $fixingProfile = fixingProfile::find($id);

    // Menghapus data dari setiap tabel jika ditemukan
    if ($user) $user->delete();
    if ($userProfile) $userProfile->delete();
    if ($parentDetail) $parentDetail->delete();
    if ($scoutProfile) $scoutProfile->delete();
    if ($fixingProfile) $fixingProfile->delete();

    toastr()->addSuccess('Data Anggota Berhasil dihapus!!!');
    return redirect()->back();
}
public function admindeletepembina($id)
{
    // Mencari data di setiap tabel yang berhubungan dengan user
    $Pembina = Pembina::find($id);
    $pembinaProfile = pembinaProfile::find($id);
    $scoutPbn = scoutPbn::find($id);
    $fixingPbn = fixingPbn::find($id);

    // Menghapus data dari setiap tabel jika ditemukan
    if ($Pembina) $Pembina->delete();
    if ($pembinaProfile) $pembinaProfile->delete();
    if ($scoutPbn) $scoutPbn->delete();
    if ($fixingPbn) $fixingPbn->delete();

    toastr()->addSuccess('Data Pembina Berhasil dihapus!!!');
    return redirect()->back();
}

    public function adminpembina($id)
    {
        $profile = pembinaProfile::where('id', $id)->with('fixingPbn')->with('scoutPbn')->firstOrFail();
        return view('admin.admin-pembina', compact('profile'));
    }
    public function adminanggota($id)
    {
        $profile = userProfile::where('id', $id)->with('fixingProfile')->with('parentDetail')->with('scoutProfile')->firstOrFail();
        return view('admin.admin-anggota', compact('profile'));
    }

    
public function adminkegiatanshow()
    {
        $data = Kegiatan::paginate(10);
        return view('admin.kegiatan-show', compact('data'));
    }
    public function deletekegiatan($id)
    {
        $data = Kegiatan::find($id);
        $data->delete();
        toastr()->addSuccess('Kegiatan Berhasil dihapus!!!');
        return redirect()->back();
    }
    public function adminpostkegiatan(){
        

        return view('admin.postkegiatan');
    }
    public function admincarouselshow(){
        $data = Carousel::orderBy('id', 'asc')->paginate(10);
        return view('admin.carousel-show',compact('data'));
    }
    public function admincarousel(){
        
        return view('admin.bikin-carousel');
    }
    public function deletecarousel($id){
        $data = Carousel::find($id);
        $data->delete();
        toastr()->addSuccess('Caorusel Berhasil dihapus!!!');
        return redirect()->back();
    }
    public function adminbikincarousel(Request $request){
         // Ambil pengguna yang sedang login
         $user = Auth::user();
    // Buat instance Carousel
    $carousel = new Carousel;

    $carousel->judulcarousel = $request->judulcarousel;

    $images = $request->file('images');
    if ($images && $images->isValid()) {
        // Buat nama unik untuk gambar yang diunggah
        $imagename = time() . '.' . $images->getClientOriginalExtension();
        
        // Pindahkan file gambar ke folder 'carousel'
        $images->move(public_path('carousel'), $imagename);
        
        // Simpan nama file gambar ke dalam database
        $carousel->images = $imagename;

    $carousel->user_id = $user->id;
         $carousel->save();
     
         return redirect()->back();
    }
}

    public function adminprestasi(){
        
        return view('admin.bikin-prestasi');
    }
    public function adminbikinprestasi(Request $request){
        $user = Auth::user();
        $Prestasi = Prestasi::create([
            'user_profile_id' => $user->id,
            'kegiatan' => $request->kegiatan,
            'tanggalkeg' => $request->tanggalkeg,
            'tempatkeg' => $request->tempatkeg,
            'tingkat' => $request->tingkat,
            'tahunkeg' => $request->tahunkeg,
            'juara' => $request->juara,
            'kategori' => $request->kategori,
        ]);
        $Prestasi->save();
        return view('admin.bikin-prestasi');
    }
    public function adminprestasishow(){
        $data = Prestasi::paginate(10);
        return view('admin.prestasicek',compact('data'));
    }
    
    public function tamuambalan($id){
        $pembina = pembinaProfile::with('fixingPbn')->paginate(10);
        $data = fixingProfile::find($id);
        $data->Tingkatan = 'Tamu Ambalan';
        $data->save();
        return redirect()->back();
    }
    public function calonpenegak($id){
        $pembina = pembinaProfile::with('fixingPbn')->paginate(10);
        $data = fixingProfile::find($id);
        $data->Tingkatan = 'Calon Penegak';
        $data->save();
        return redirect()->back();
    }
    public function penegakbantara($id){
        $pembina = pembinaProfile::with('fixingPbn')->paginate(10);
        $data = fixingProfile::find($id);
        $data->Tingkatan = 'Penegak Bantara';
        $data->save();
        return redirect()->back();
    }
    public function penegaklaksana($id){
        $pembina = pembinaProfile::with('fixingPbn')->paginate(10);
        $data = fixingProfile::find($id);
        $data->Tingkatan = 'Penegak Laksana';
        $data->save();
        return redirect()->back();
    }
    public function penegakgaruda($id){
        $pembina = pembinaProfile::with('fixingPbn')->paginate(10);
        $data = fixingProfile::find($id);
        $data->Tingkatan = 'Penegak Garuda';
        $data->save();
        return redirect()->back();
    }
    
    
}
