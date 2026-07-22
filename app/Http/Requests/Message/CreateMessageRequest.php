<?php
namespace App\Http\Requests\Message;
use Illuminate\Foundation\Http\FormRequest;
class CreateMessageRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array { return ['channel_id'=>['required','string'],'body'=>['required','string','max:10000'],'attachment'=>['nullable','array']]; }
}
