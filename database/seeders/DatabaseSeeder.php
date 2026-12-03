<?php
namespace Database\Seeders;

use App\Models\{Admin,Candidate,Setting,Voter};
use App\Services\TokenService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(TokenService $tokens): void
    {
        Admin::updateOrCreate(['username'=>'admin'],['password'=>Hash::make('SekolahDemo!2026')]);
        $people=[['Alya Putri','XII RPL 1','Berani berinovasi','Ruang aspirasi dan kegiatan kreatif'],['Bima Pratama','XI RPL 2','Sekolah ramah dan berprestasi','Mentoring antarkelas dan kebersihan'],['Citra Maharani','XI DKV 1','Kolaborasi untuk semua','Kegiatan inklusif dan transparan'],['Daffa Wijaya','XII TKJ 1','Teknologi untuk sekolah maju','Klub teknologi, literasi digital, dan layanan aspirasi']];
        foreach($people as $i=>$c) Candidate::updateOrCreate(['nomor_urut'=>$i+1],['nama'=>$c[0],'kelas'=>$c[1],'visi'=>$c[2],'misi'=>$c[3],'program_kerja'=>'Forum aspirasi siswa bulanan; kegiatan kolaborasi lintas kelas; evaluasi program secara terbuka.']);
        $classes=['XII RPL 1','XI RPL 2','XI DKV 1','XII TKJ 1'];
        $names=['Dina Rahma','Eko Saputra','Fira Anjani','Gilang Ramadhan','Hana Putri','Imam Prasetyo','Jihan Lestari','Kevin Aditya','Laras Wulandari','Made Surya','Nadia Safitri','Oki Firmansyah','Putri Amelia','Qori Ramadhan','Raka Pratama','Salsa Nabila','Tegar Nugraha','Uli Kartika','Vino Saputra','Wulan Pertiwi','Yusuf Maulana','Zahra Khairunnisa','Arif Hidayat','Bella Cahyani'];
        foreach($names as $i=>$name){$class=$classes[$i%4];$number=$i+1;$voter=Voter::where('nama',$name)->where('kelas',$class)->first();if(!$voter)Voter::create(['token'=>$tokens->generate(),'nama'=>$name,'kelas'=>$class,'rfid_uid'=>$number===1?'04A1B2C3':($number===2?'04D5E6F7':null)]);}
        if(!Setting::exists())Setting::create(['status_pemilihan'=>'ditutup']);
    }
}
