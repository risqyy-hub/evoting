<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Setting extends Model { protected $fillable=['status_pemilihan']; public static function current(){return static::first() ?? static::create(['status_pemilihan'=>'ditutup']);} }
