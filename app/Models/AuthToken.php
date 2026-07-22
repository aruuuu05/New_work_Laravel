<?php
namespace App\Models;
use MongoDB\Laravel\Eloquent\Model;
class AuthToken extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'auth_tokens';
    protected $fillable = ['user_id','name','token_hash','expires_at','last_used_at','revoked_at'];
    protected function casts(): array { return ['expires_at'=>'datetime','last_used_at'=>'datetime','revoked_at'=>'datetime']; }
}
