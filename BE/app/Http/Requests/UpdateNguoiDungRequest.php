<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNguoiDungRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if (!$this->has('id') && $this->has('ma_nguoi_dung')) {
            $this->merge(['id' => $this->ma_nguoi_dung]);
        }
    }

    public function rules(): array
    {
        $id = $this->id ?? $this->ma_nguoi_dung;
        return [
            'id'            => 'required|integer|exists:nguoi_dungs,ma_nguoi_dung',
            'ho_va_ten'     => 'required|string|max:255',
            'email'         => 'required|email|max:255|unique:nguoi_dungs,email,' . $id . ',ma_nguoi_dung',
            'so_dien_thoai' => 'nullable|string|max:20',
            'dia_chi'       => 'nullable|string|max:255',
            'ngay_sinh'     => 'nullable|date',
            'mat_khau'      => 'nullable|string|min:6',
            'anh_dai_dien'  => 'nullable|string|max:500',
            'trang_thai'    => 'nullable',
            'is_kich_hoat'  => 'nullable',
            'is_xac_thuc'   => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'id.required' => 'Mã người dùng không được để trống.',
            'id.exists'   => 'Người dùng không tồn tại trên hệ thống.',
            'required'    => ':attribute không được để trống.',
            'string'      => ':attribute phải là chuỗi ký tự.',
            'max'         => ':attribute không được vượt quá :max ký tự.',
            'min'         => ':attribute phải có ít nhất :min ký tự.',
            'email'       => ':attribute không đúng định dạng email.',
            'unique'      => ':attribute đã tồn tại trên hệ thống.',
            'date'        => ':attribute không đúng định dạng ngày tháng.',
            'integer'     => ':attribute phải là số nguyên.',
        ];
    }

    public function attributes(): array
    {
        return [
            'id'            => 'Mã người dùng',
            'ho_va_ten'     => 'Họ và tên',
            'email'         => 'Địa chỉ email',
            'so_dien_thoai' => 'Số điện thoại',
            'dia_chi'       => 'Địa chỉ',
            'ngay_sinh'     => 'Ngày sinh',
            'mat_khau'      => 'Mật khẩu',
            'anh_dai_dien'  => 'Ảnh đại diện',
            'trang_thai'    => 'Trạng thái',
        ];
    }
}
