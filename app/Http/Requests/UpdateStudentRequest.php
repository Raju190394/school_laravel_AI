<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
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
        $studentId = $this->route('student')->id;
        $userId = $this->route('student')->user_id;
        
        return [
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email:rfc,dns|max:255|unique:users,email,' . $userId,
            'father_name' => 'required|string|min:3|max:255',
            'mother_name' => 'required|string|min:3|max:255',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'required|date|before:today|after:1900-01-01',
            'contact_no' => 'required|string|regex:/^[0-9]{10,15}$/',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'admission_no' => 'required|string|max:50|unique:students,admission_no,' . $studentId,
            'class_id' => 'required|integer|exists:classes,id',
            'section_id' => 'required|integer|exists:sections,id',
            'status' => 'nullable|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Student name is required',
            'name.min' => 'Student name must be at least 3 characters',
            'email.required' => 'Email address is required',
            'email.email' => 'Please provide a valid email address',
            'email.unique' => 'This email is already registered',
            'contact_no.regex' => 'Contact number must be 10-15 digits',
            'date_of_birth.before' => 'Date of birth must be before today',
            'date_of_birth.after' => 'Please enter a valid date of birth',
            'admission_no.unique' => 'This admission number is already in use',
            'class_id.exists' => 'Selected class does not exist',
            'section_id.exists' => 'Selected section does not exist',
        ];
    }
}
