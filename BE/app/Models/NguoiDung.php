<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class NguoiDung extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'nguoi_dungs';

    protected $primaryKey = 'ma_nguoi_dung';

    const CREATED_AT = 'ngay_tao';
    const UPDATED_AT = 'ngay_cap_nhat';
    const DELETED_AT = 'ngay_xoa';

    protected $fillable = [
        'ho_ten',
        'ho_va_ten',
        'email',
        'mat_khau',
        'so_dien_thoai',
        'dia_chi',
        'anh_dai_dien',
        'trang_thai',
        'id_chuc_vu',
        'is_xac_thuc',
        'ma_xac_thuc',
        'ngay_tao',
        'ngay_cap_nhat',
    ];

    protected $hidden = [
        'mat_khau',
    ];

    public function getAuthPassword()
    {
        return $this->mat_khau;
    }

    /**
     * Tự động đồng bộ ho_va_ten và ho_ten khi gán
     */
    public function setHoVaTenAttribute($value)
    {
        $this->attributes['ho_va_ten'] = $value;
        if (empty($this->attributes['ho_ten'])) {
            $this->attributes['ho_ten'] = $value;
        }
    }

    public function setHoTenAttribute($value)
    {
        $this->attributes['ho_ten'] = $value;
        if (empty($this->attributes['ho_va_ten'])) {
            $this->attributes['ho_va_ten'] = $value;
        }
    }

    /**
     * Alias id <-> ma_nguoi_dung
     */
    public function getIdAttribute()
    {
        return $this->attributes['ma_nguoi_dung'] ?? null;
    }
}
