<?php
namespace App\Http\Requests\Company;
use Illuminate\Foundation\Http\FormRequest;
class UpdateCompanyRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['id'=>['required','string'],'name'=>['sometimes','required','string','max:255'],'email'=>['nullable','email','max:255'],'phone'=>['nullable','string','max:30'],'address'=>['nullable','string','max:500'],'member_ids'=>['sometimes','array'],'member_ids.*'=>['string']]; }
}
