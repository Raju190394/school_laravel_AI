<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStaffRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $staffId = $this->route('staff');
        
        return [
            'prefix' => 'required|in:Mr.,Dr.,Miss,Mrs.,Prof.',
            'name' => 'required|string|min:3|max:255',
            'father_or_husband_name' => 'required|string|min:3|max:255',
            'gender' => 'required|in:male,female,other',
            'contact' => 'required|string|regex:/^[0-9]{10,15}$/',
            'email' => 'required|email:rfc,dns|max:255|unique:staff,email,' . $staffId,
            'qualification' => 'required|string|min:2|max:255',
            'specialization' => 'required|string|min:2|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'position_id' => 'required|integer|exists:positions,id',
            'salary' => 'nullable|numeric|min:0|max:9999999.99',
            'status' => 'nullable|in:active,inactive',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120',
            'document_types.*' => 'required_with:documents.*|in:marksheet,adhar_card,experience_letter,certificate,other',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Staff name is required',
            'name.min' => 'Staff name must be at least 3 characters',
            'father_or_husband_name.required' => 'Father/Husband name is required',
            'contact.regex' => 'Contact number must be 10-15 digits',
            'email.required' => 'Email address is required',
            'email.email' => 'Please provide a valid email address',
            'email.unique' => 'This email is already registered',
            'qualification.required' => 'Qualification is required',
            'specialization.required' => 'Specialization is required',
            'position_id.exists' => 'Selected position does not exist',
            'salary.numeric' => 'Salary must be a valid number',
            'documents.*.max' => 'Each document must not exceed 5MB',
            'document_types.*.required_with' => 'Document type is required when uploading a document',
        ];
    }
}
