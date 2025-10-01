<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model {
    protected $primaryKey = 'id_pembayaran';
    protected $fillable = ['id_komputer','id_aktivitas','metode_pembayaran','harga','waktu_bayar','status'];

    public function user(){ return $this->belongsTo(User::class,'id_user'); }
    public function session(){ return $this->belongsTo(ActivationSession::class,'id_aktivitas','id_aktivasi'); }
}