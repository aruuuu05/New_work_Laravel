<?php
namespace App\Http\Requests\Message;
use Illuminate\Foundation\Http\FormRequest;
class UpdateMessageRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['id'=>['required','string'],'body'=>['required','string','max:10000']]; }
}
