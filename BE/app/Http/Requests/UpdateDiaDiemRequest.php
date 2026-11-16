<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDiaDiemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (!$this->filled('ma_dia_diem') && $this->filled('id')) {
            $this->merge(['ma_dia_diem' => $this->id]);
        }
        if (!$this->filled('ten_dia_diem') && $this->filled('name')) {
            $this->merge(['ten_dia_diem' => $this->name]);
        }
        if (!$this->filled('dia_chi') && $this->filled('address')) {
            $this->merge(['dia_chi' => $this->address]);
        }
        if (!$this->filled('mo_ta') && $this->filled('subTag')) {
            $this->merge(['mo_ta' => $this->subTag]);
        }
        if (!$this->filled('hinh_anh') && $this->filled('image')) {
            $this->merge(['hinh_anh' => $this->image]);
        }
        if (!$this->has('gia_tham_khao') && $this->has('price') && is_numeric($this->price)) {
            $this->merge(['gia_tham_khao' => $this->price]);
        }
        if (!$this->filled('ma_huyen_cu') && $this->filled('ma_huyen')) {
            $this->merge(['ma_huyen_cu' => $this->ma_huyen]);
        }
    }

    public function rules(): array
    {
        return [
            'ma_dia_diem'          => 'required|integer|exists:dia_diems,ma_dia_diem',
            'ten_dia_diem'         => 'sometimes|required|string|max:255',
            'ma_danh_muc'          => 'sometimes|required|integer|exists:danh_muc_dia_diems,ma_danh_muc',
            'ma_xa'                => 'sometimes|required|string|max:10|exists:xa_phuongs,ma_xa',
            'ma_huyen_cu'          => 'nullable|string|max:10|exists:quan_huyens,ma_huyen',
            'hinh_anh'             => 'nullable|string',
            'mo_ta'                => 'nullable|string',
            'dia_chi'              => 'sometimes|required|string|max:255',
            'kinh_do'              => 'sometimes|required|numeric|between:-180,180',
            'vi_do'                => 'sometimes|required|numeric|between:-90,90',
            'osm_id'               => 'nullable|string|max:100',
            'gio_mo_cua'           => ['nullable', 'regex:/^([01]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/'],
            'gio_dong_cua'         => ['nullable', 'regex:/^([01]?[0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/'],
            'gia_tham_khao'        => 'nullable|numeric|min:0',
            'thoi_luong_tham_quan' => 'nullable|integer|min:1',
            'trang_thai_duyet'     => 'nullable|string|in:cho_duyet,da_duyet,tu_choi,can_bo_sung',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống.',
            'string'   => ':attribute phải là chuỗi ký tự.',
            'integer'  => ':attribute phải là số nguyên.',
            'numeric'  => ':attribute phải là định dạng số.',
            'max'      => ':attribute không được vượt quá :max ký tự.',
            'min'      => ':attribute phải có giá trị tối thiểu là :min.',
            'between'  => ':attribute phải nằm trong khoảng :min đến :max.',
            'exists'   => ':attribute không tồn tại trong hệ thống.',
            'in'       => ':attribute không hợp lệ.',
            'regex'    => ':attribute không đúng định dạng giờ (HH:MM hoặc HH:MM:SS).',
        ];
    }

    public function attributes(): array
    {
        return [
            'ma_dia_diem'          => 'Mã địa điểm',
            'ten_dia_diem'         => 'Tên địa điểm',
            'ma_danh_muc'          => 'Danh mục địa điểm',
            'ma_xa'                => 'Mã xã/phường',
            'ma_huyen_cu'          => 'Mã quận/huyện cũ',
            'hinh_anh'             => 'Hình ảnh',
            'mo_ta'                => 'Mô tả',
            'dia_chi'              => 'Địa chỉ',
            'kinh_do'              => 'Kinh độ',
            'vi_do'                => 'Vĩ độ',
            'osm_id'               => 'Mã OpenStreetMap',
            'gio_mo_cua'           => 'Giờ mở cửa',
            'gio_dong_cua'         => 'Giờ đóng cửa',
            'gia_tham_khao'        => 'Giá tham khảo',
            'thoi_luong_tham_quan' => 'Thời lượng tham quan',
            'trang_thai_duyet'     => 'Trạng thái duyệt',
        ];
    }
}
