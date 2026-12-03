<?php
namespace App\Services;
use App\Models\{Candidate,Setting,Vote,Voter};
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use RuntimeException;
class VoteService { public function cast(int $voterId,int $candidateId): void { try { DB::transaction(function() use($voterId,$candidateId){ $voter=Voter::whereKey($voterId)->lockForUpdate()->firstOrFail(); if(Setting::current()->status_pemilihan!=='dibuka') throw new RuntimeException('Pemilihan telah ditutup.'); if(Candidate::count()<4||Voter::count()<20) throw new RuntimeException('Pemilihan belum memenuhi jumlah minimum empat kandidat dan 20 pemilih.'); if($voter->status_memilih || Vote::where('voter_id',$voterId)->exists()) throw new RuntimeException('Hak pilih ini sudah digunakan.'); $voter->vote()->create(['candidate_id'=>$candidateId]); $voter->update(['status_memilih'=>true]); }); } catch(QueryException $e) { if(($e->errorInfo[0]??null)==='23000'||($e->errorInfo[0]??null)==='23505') throw new RuntimeException('Hak pilih ini sudah digunakan.', previous:$e); throw $e; } } }
