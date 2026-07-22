<?php
namespace App\Console\Commands;
use App\Models\AuthToken;
use Illuminate\Console\Command;
class RemoveExpiredTokens extends Command
{
    protected $signature='tokens:cleanup';
    protected $description='Remove expired or revoked authentication tokens';
    public function handle(): int { $count=AuthToken::where(fn($q)=>$q->where('expires_at','<=',now())->orWhereNotNull('revoked_at'))->delete(); $this->info("Removed {$count} token(s)."); return self::SUCCESS; }
}
