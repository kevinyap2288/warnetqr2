<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Computer extends Model {
    use HasFactory;
    protected $primaryKey = 'id_komputer';
    protected $fillable = ['nomor_pc','qr_code','status'];

    public function sessions(){
        return $this->hasMany(ActivationSession::class,'id_komputer','id_komputer');
    }
}