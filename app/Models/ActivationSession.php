<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ActivationSession extends Model {
    protected $primaryKey = 'id_aktivasi';
    protected $fillable = ['id_komputer','waktu_mulai','waktu_selesai','durasi','status'];

    public function user(){ return $this->belongsTo(User::class,'id_user'); }
    public function computer(){ return $this->belongsTo(Computer::class,'id_komputer','id_komputer'); }
    public function payment(){ return $this->hasOne(Payment::class,'id_aktivitas','id_aktivasi'); }
}