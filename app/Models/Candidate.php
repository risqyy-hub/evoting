<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Candidate extends Model { protected $fillable=['nomor_urut','nama','kelas','foto','visi','misi','program_kerja']; public function getPhotoUrlAttribute(): string { $photo=$this->foto; if(!$photo)return asset('images/candidate-placeholder.svg'); if(str_starts_with($photo,'assets/'))return asset($photo); if(str_starts_with($photo,'http://')||str_starts_with($photo,'https://'))return $photo; return asset('storage/'.ltrim($photo,'/')); } public function votes(){return $this->hasMany(Vote::class);} }
