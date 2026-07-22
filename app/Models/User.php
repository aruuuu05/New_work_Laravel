<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use MongoDB\Laravel\Auth\User as Authenticatable;
use MongoDB\Laravel\Relations\BelongsToMany;
use MongoDB\Laravel\Relations\HasMany;
class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $connection='mongodb';
    protected $fillable=['name','email','password'];
    protected $hidden=['password'];
    protected function casts(): array { return ['password'=>'hashed','email_verified_at'=>'datetime']; }
    public function ownedCompanies(): HasMany { return $this->hasMany(Company::class,'owner_id'); }
    public function companies(): BelongsToMany { return $this->belongsToMany(Company::class); }
    public function teams(): BelongsToMany { return $this->belongsToMany(Team::class); }
    public function channels(): BelongsToMany { return $this->belongsToMany(Channel::class); }
    public function messages(): HasMany { return $this->hasMany(Message::class,'sender_id'); }
    public function authTokens(): HasMany { return $this->hasMany(AuthToken::class); }
}
