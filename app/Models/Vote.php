<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Vote extends Model { public $timestamps=false; protected $fillable=['voter_id','candidate_id']; protected $casts=['created_at'=>'datetime']; public function voter(){return $this->belongsTo(Voter::class);} public function candidate(){return $this->belongsTo(Candidate::class);} }
