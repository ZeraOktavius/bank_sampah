<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Reward extends Model
{
    protected $fillable = ['name', 'description', 'points_required', 'stock', 'is_active', 'is_system'];
    protected function casts(): array { return ['points_required' => 'integer', 'stock' => 'integer', 'is_active' => 'boolean', 'is_system' => 'boolean']; }
    public function redemptions() { return $this->hasMany(Redemption::class); }
}
