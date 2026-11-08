<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class HoSoDoiTac extends Model
{
    use HasFactory, SoftDeletes;

    public const TRANG_THAI_TAM_TAT   = 0;
    public const TRANG_THAI_HOAT_DONG = 1;

    protected $table = 'ho_so_doi_tacs';

    protected $primaryKey = 'ma_doi_tac';

    public $timestamps = true;

    protected $fillable = [
        'ma_nguoi_dai_dien',
        'ten_cong_ty',
        'ma_so_thue',
        'giay_phep_kinh_doanh_url',
        'dia_chi',
        'email_lien_he',
        'so_dien_thoai',
        'trang_thai_duyet',
        'trang_thai',
        'ngay_duyet',
        'ly_do_tu_choi',
        'nguoi_duyet_id',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['ma_doi_tac'] ?? null;
    }

    public function nguoiDaiDien()
    {
        return $this->belongsTo(NguoiDung::class, 'ma_nguoi_dai_dien', 'ma_nguoi_dung');
    }
}
