<?php
namespace App\Http\Requests\Channel;
use Illuminate\Foundation\Http\FormRequest;
class CreateChannelRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['type'=>['required','in:direct,public,private'],'company_id'=>['required','string'],'team_id'=>['nullable','string'],'name'=>['nullable','string','max:255'],'description'=>['nullable','string','max:1000'],'member_ids'=>['required','array','min:1'],'member_ids.*'=>['string']]; }
}
