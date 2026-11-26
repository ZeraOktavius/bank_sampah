<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Deposit extends Model
{
    protected $fillable = ['user_id', 'waste_type_id', 'weight_kg', 'total_points', 'deposited_at', 'notes'];
    protected function casts(): array { return ['weight_kg' => 'decimal:2', 'total_points' => 'decimal:2', 'deposited_at' => 'date']; }
    public function user() { return $this->belongsTo(User::class); }
    public function wasteType() { return $this->belongsTo(WasteType::class); }
}
