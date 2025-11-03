<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Các dòng ngôn ngữ dưới đây chứa các thông báo lỗi mặc định được sử dụng bởi
    | lớp validator. Bạn có thể tự do chỉnh sửa các thông báo này theo ý muốn.
    |
    */

    'accepted'             => ':attribute phải được chấp nhận.',
    'active_url'           => ':attribute không phải là một URL hợp lệ.',
    'after'                => ':attribute phải là một ngày sau ngày :date.',
    'alpha'                => ':attribute chỉ được chứa ký tự chữ.',
    'alpha_dash'           => ':attribute chỉ được chứa chữ, số, gạch ngang và gạch dưới.',
    'alpha_num'            => ':attribute chỉ được chứa chữ và số.',
    'array'                => ':attribute phải là một mảng.',
    'before'               => ':attribute phải là một ngày trước :date.',
    'between'              => [
        'numeric' => ':attribute phải nằm trong khoảng :min đến :max.',
        'file'    => ':attribute phải có dung lượng từ :min đến :max kilobyte.',
        'string'  => ':attribute phải có từ :min đến :max ký tự.',
        'array'   => ':attribute phải có từ :min đến :max phần tử.',
    ],
    'boolean'              => 'Trường :attribute phải là true hoặc false.',
    'confirmed'            => 'Xác nhận :attribute không khớp.',
    'date'                 => ':attribute không phải là ngày hợp lệ.',
    'date_format'          => ':attribute không đúng định dạng :format.',
    'different'            => ':attribute và :other phải khác nhau.',
    'digits'               => ':attribute phải có :digits chữ số.',
    'digits_between'       => ':attribute phải có từ :min đến :max chữ số.',
    'email'                => ':attribute phải là địa chỉ email hợp lệ.',
    'exists'               => 'Giá trị :attribute đã chọn không hợp lệ.',
    'filled'               => 'Trường :attribute bắt buộc.',
    'image'                => ':attribute phải là hình ảnh.',
    'in'                   => 'Giá trị :attribute đã chọn không hợp lệ.',
    'integer'              => ':attribute phải là số nguyên.',
    'ip'                   => ':attribute phải là địa chỉ IP hợp lệ.',
    'json'                 => ':attribute phải là chuỗi JSON hợp lệ.',
    'max'                  => [
        'numeric' => ':attribute không được lớn hơn :max.',
        'file'    => ':attribute không được lớn hơn :max kilobyte.',
        'string'  => ':attribute không được vượt quá :max ký tự.',
        'array'   => ':attribute không được có nhiều hơn :max phần tử.',
    ],
    'min'                  => [
        'numeric' => ':attribute phải ít nhất là :min.',
        'file'    => ':attribute phải có dung lượng tối thiểu :min kilobyte.',
        'string'  => ':attribute phải có ít nhất :min ký tự.',
        'array'   => ':attribute phải có ít nhất :min phần tử.',
    ],
    'not_in'               => 'Giá trị :attribute đã chọn không hợp lệ.',
    'numeric'              => ':attribute phải là số.',
    'present'              => 'Trường :attribute phải tồn tại.',
    'regex'                => 'Định dạng :attribute không hợp lệ.',
    'required'             => 'Trường :attribute là bắt buộc.',
    'required_if'          => 'Trường :attribute là bắt buộc khi :other là :value.',
    'required_with'        => 'Trường :attribute là bắt buộc khi có :values.',
    'required_without'     => 'Trường :attribute là bắt buộc khi không có :values.',
    'same'                 => ':attribute và :other phải giống nhau.',
    'size'                 => [
        'numeric' => ':attribute phải có kích thước :size.',
        'file'    => ':attribute phải có dung lượng :size kilobyte.',
        'string'  => ':attribute phải có :size ký tự.',
        'array'   => ':attribute phải chứa :size phần tử.',
    ],
    'string'               => ':attribute phải là chuỗi ký tự.',
    'timezone'             => ':attribute phải là múi giờ hợp lệ.',
    'unique'               => ':attribute đã tồn tại.',
    'uploaded'             => 'Không thể tải lên :attribute.',
    'url'                  => 'Định dạng :attribute không hợp lệ.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | Dưới đây bạn có thể định nghĩa tên hiển thị tiếng Việt cho các thuộc tính.
    |
    */

    'attributes' => [
        'email' => 'địa chỉ email',
        'password' => 'mật khẩu',
        'title' => 'tiêu đề',
        'body' => 'nội dung',
        'image' => 'ảnh minh họa',
    ],
];
