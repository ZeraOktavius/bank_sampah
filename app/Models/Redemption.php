<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Redemption extends Model
{
    protected $fillable = ['user_id', 'reward_id', 'quantity', 'total_points', 'status', 'ewallet_provider', 'ewallet_number', 'ewallet_amount'];
    protected function casts(): array { return ['quantity' => 'integer', 'total_points' => 'integer', 'ewallet_amount' => 'integer']; }
    public function user() { return $this->belongsTo(User::class); }
    public function reward() { return $this->belongsTo(Reward::class); }
}
