<?php
namespace App\Http\Requests\Team;
use Illuminate\Foundation\Http\FormRequest;
class UpdateTeamRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['id'=>['required','string'],'name'=>['sometimes','required','string','max:255'],'description'=>['nullable','string','max:1000'],'member_ids'=>['sometimes','array'],'member_ids.*'=>['string']]; }
}
