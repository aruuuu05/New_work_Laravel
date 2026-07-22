<?php
namespace App\Models;
use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;
use MongoDB\Laravel\Relations\BelongsToMany;
use MongoDB\Laravel\Relations\HasMany;
class Team extends Model
{
    protected $connection='mongodb';
    protected $fillable=['company_id','name','description'];
    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function members(): BelongsToMany { return $this->belongsToMany(User::class); }
    public function channels(): HasMany { return $this->hasMany(Channel::class); }
}
