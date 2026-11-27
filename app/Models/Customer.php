<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
class Customer extends Authenticatable
{
    use HasFactory;
    protected $fillable = ['name', 'phone', 'address'];
    protected $hidden = ['password', 'remember_token', 'google_id'];
    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }
    public function orders(): HasMany { return $this->hasMany(Order::class); }
    public function profilLengkap(): bool { return filled($this->phone) && filled($this->address); }
}
