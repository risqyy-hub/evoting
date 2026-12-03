<?php
namespace App\Services;
use App\Models\Voter;
use Illuminate\Support\Str;
class TokenService { public function generate(): string { do {$token=strtoupper(Str::random(10));} while(Voter::where('token',$token)->exists()); return $token; } }
