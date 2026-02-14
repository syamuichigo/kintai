<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttendanceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'rest_start' => 'nullable|date_format:H:i',
            'rest_end' => 'nullable|date_format:H:i|after:rest_start|required_with:rest_start',
            'rest_start2' => 'nullable|date_format:H:i',
            'rest_end2' => 'nullable|date_format:H:i|after:rest_start2|required_with:rest_start2',
            'remarks' => 'required|string|max:1000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'start_time.required' => '開始時刻は必須です。',
            'start_time.date_format' => '開始時刻は正しい時刻形式（HH:MM）で入力してください。',
            'end_time.required' => '終了時刻は必須です。',
            'end_time.date_format' => '終了時刻は正しい時刻形式（HH:MM）で入力してください。',
            'end_time.after' => '終了時刻は開始時刻より後の時刻である必要があります。',
            'rest_start.date_format' => '休憩開始時刻は正しい時刻形式（HH:MM）で入力してください。',
            'rest_end.date_format' => '休憩終了時刻は正しい時刻形式（HH:MM）で入力してください。',
            'rest_end.after' => '休憩終了時刻は休憩開始時刻より後の時刻である必要があります。',
            'rest_end.required_with' => '休憩開始時刻を入力した場合は、休憩終了時刻も入力してください。',
            'rest_start2.date_format' => '休憩開始時刻2は正しい時刻形式（HH:MM）で入力してください。',
            'rest_end2.date_format' => '休憩終了時刻2は正しい時刻形式（HH:MM）で入力してください。',
            'rest_end2.after' => '休憩終了時刻2は休憩開始時刻2より後の時刻である必要があります。',
            'rest_end2.required_with' => '休憩開始時刻2を入力した場合は、休憩終了時刻2も入力してください。',
            'remarks.required' => '修正理由を入力してください。',
            'remarks.string' => '備考は文字列で入力してください。',
            'remarks.max' => '備考は1000文字以内で入力してください。',
        ];
    }
}
