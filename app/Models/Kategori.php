<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Kategori extends Model {
    protected $table = 'kategori';
    protected $guarded = [];
    public function alat() { return $this->hasMany(Alat::class, 'kategori_id'); }
}
