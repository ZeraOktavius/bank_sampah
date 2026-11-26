<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WasteType extends Model
{
    protected $fillable = ['name', 'points_per_kg', 'description', 'is_active'];
    protected function casts(): array { return ['points_per_kg' => 'decimal:2', 'is_active' => 'boolean']; }
    public function deposits() { return $this->hasMany(Deposit::class); }
}
