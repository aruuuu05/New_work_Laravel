<?php
namespace App\Http\Requests\Team;
use Illuminate\Foundation\Http\FormRequest;
class CreateTeamRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['company_id'=>['required','string'],'name'=>['required','string','max:255'],'description'=>['nullable','string','max:1000'],'member_ids'=>['nullable','array'],'member_ids.*'=>['string']]; }
}
