<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller; use App\Models\{Candidate,Setting,Vote,Voter};
class DashboardController extends Controller { public function index(){ $total=Voter::count();$cast=Voter::where('status_memilih',true)->count();$votes=Vote::count();$candidates=Candidate::withCount('votes')->orderBy('nomor_urut')->get();$setting=Setting::current();return view('admin.dashboard',compact('total','cast','votes','candidates','setting')); } }
