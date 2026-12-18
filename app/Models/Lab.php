<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Lab extends Model {
    protected $table = 'lab';
    protected $guarded = [];
    public function alat() { return $this->hasMany(Alat::class, 'lab_id'); }
}
