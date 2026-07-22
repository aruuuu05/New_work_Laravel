<?php
namespace App\Models;
use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;
use MongoDB\Laravel\Relations\BelongsToMany;
use MongoDB\Laravel\Relations\HasMany;
class Channel extends Model
{
    public const TYPES=['direct','public','private'];
    protected $connection='mongodb';
    protected $fillable=['company_id','team_id','name','type','description','direct_key'];
    public function company(): BelongsTo { return $this->belongsTo(Company::class); }
    public function team(): BelongsTo { return $this->belongsTo(Team::class); }
    public function members(): BelongsToMany { return $this->belongsToMany(User::class); }
    public function messages(): HasMany { return $this->hasMany(Message::class); }
}
