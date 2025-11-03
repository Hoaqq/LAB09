<?php

namespace App\Http\Requests;

use App\Rules\NoForbiddenWords;
use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Nếu chỉ user đã đăng nhập mới được tạo, trả về auth()->check()
        // return auth()->check();
        return true; // cho bài lab là OK
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                'unique:articles,title',
                new NoForbiddenWords(),
            ],

            'body' => [
                'required',
                'string',
                'min:10',
            ],

            // tags: tùy chọn, chuỗi, tối đa 255 ký tự
            'tags' => [
                'nullable',
                'string',
                'max:255',
            ],

            // ảnh: tùy chọn
            'image' => [
                'sometimes',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048', // đơn vị KB
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề không được để trống',
            'title.unique' => 'Tiêu đề đã tồn tại, vui lòng chọn tiêu đề khác',
            'title.max' => 'Tiêu đề không được dài quá :max ký tự',

            'body.required' => 'Nội dung không được để trống',
            'body.min' => 'Nội dung tối thiểu phải có :min ký tự',

            'tags.string' => 'Tags phải là chuỗi',
            'tags.max' => 'Tags không được dài quá :max ký tự',

            'image.image' => 'Tệp tải lên phải là hình ảnh.',
            'image.mimes' => 'Ảnh phải có định dạng: jpg, jpeg hoặc png.',
            'image.max' => 'Kích thước ảnh tối đa là :max KB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Tiêu đề',
            'body' => 'Nội dung',
            'tags' => 'Tags',
            'image' => 'Ảnh minh hoạ',
        ];
    }
}
