<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;use App\Models\{Candidate,Setting,Voter};use Illuminate\Http\Request;
class ElectionController extends Controller { public function update(Request $r){$d=$r->validate(['status_pemilihan'=>'required|in:dibuka,ditutup']);if($d['status_pemilihan']==='dibuka'&&(Candidate::count()<4||Voter::count()<20))return back()->withErrors(['status_pemilihan'=>'Pemilihan hanya dapat dibuka jika tersedia minimal 4 kandidat dan 20 pemilih.']);Setting::current()->update($d);return back()->with('success','Status pemilihan diperbarui.');} }
