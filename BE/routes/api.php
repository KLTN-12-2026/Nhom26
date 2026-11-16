<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NguoiDungController;
use App\Http\Controllers\TaiKhoanAdminController;
use App\Http\Controllers\ChucVuController;
use App\Http\Controllers\ChucNangController;
use App\Http\Controllers\DoiTacController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\DanhGiaController;
use App\Http\Controllers\BaoCaoLoiController;
use App\Http\Controllers\ThongKeController;
use App\Http\Controllers\DiaDiemController;
use App\Http\Controllers\DanhMucDiaDiemController;
use App\Http\Controllers\CauHinhHeThongController;
use App\Http\Controllers\PhanQuyenController;
use App\Http\Controllers\TrangChuController;
use App\Http\Controllers\DiaDiemBanDoController;

/*
|--------------------------------------------------------------------------
| API Routes — Da Nang Smart Trip Planner
|--------------------------------------------------------------------------
|
| Tuân thủ tuyệt đối quy chuẩn BE/CODING_STYLE.md & BE/GIT_WORKFLOW.md:
| 1. URL dùng kebab-case tiếng Việt (Mục 2.5)
| 2. Thứ tự HTTP Method & Action CRUD chuẩn (Mục 3.1, 3.2):
|    - Lấy danh sách:      GET  /get-data          (getData)       checkLogin:1
|    - Thêm mới:           POST /store             (store)         checkLogin:2
|    - Xoá:                POST /delete            (destroy)       checkLogin:3
|    - Cập nhật:           POST /update            (update)        checkLogin:4
|    - Đổi trạng thái:     POST /change-status     (changeStatus)  checkLogin:5
| 3. Action nghiệp vụ đặc biệt: GET/POST /ten-hanh-dong tiếng Việt (kebab-case)
| 4. Tuyệt đối không dùng URL tiếng Anh và loại bỏ hoàn toàn các route dư thừa
| 5. Bảo vệ route bằng middleware checkLogin:{id_chuc_nang} phân quyền theo vai trò
|
*/

// ─── TRANG CHỦ PUBLIC API (Không cần middleware) ──────────
Route::prefix('trang-chu')->group(function () {
    Route::get('/get-data',             [TrangChuController::class, 'getData']);
    Route::match(['get', 'post'], '/tim-kiem', [TrangChuController::class, 'timKiem']);
});
// ─── BẢN ĐỒ DU LỊCH PUBLIC API ──────────
Route::prefix('ban-do')->group(function () {
    Route::get('/get-data', [ DiaDiemBanDoController::class, 'getData'
    ]);
});

// ─── AUTHENTICATION (Không cần middleware - Mục 3.1) ──────────
Route::post('/dang-ky',             [NguoiDungController::class, 'dangKy']);
Route::post('/xac-thuc',            [NguoiDungController::class, 'xacThuc']);
Route::post('/gui-lai-ma',          [NguoiDungController::class, 'guiLaiMa']);
Route::post('/quen-mat-khau',       [NguoiDungController::class, 'quenMatKhau']);
Route::post('/dat-mat-khau-moi',    [NguoiDungController::class, 'datMatKhauMoi']);
Route::post('/dang-nhap',           [NguoiDungController::class, 'dangNhap']);
Route::get('/kiem-tra-dang-nhap',   [NguoiDungController::class, 'kiemTraDangNhap']);
Route::post('/dang-xuat',           [NguoiDungController::class, 'dangXuat']);

// ─── ADMIN ROUTES (Cần đăng nhập & Phân quyền checkLogin theo 12 chức năng chuẩn) ─────
Route::prefix('admin')->group(function () {

    // Chức năng 1: Quản lý Người Dùng & Tài Khoản (quan_ly_nguoi_dung)
    Route::prefix('tai-khoan-admin')->group(function () {
        Route::get('/get-data',         [TaiKhoanAdminController::class, 'getData'])->middleware('checkLogin:1');
        Route::get('/xuat-danh-sach',   [TaiKhoanAdminController::class, 'xuatDanhSach'])->middleware('checkLogin:1');
        Route::post('/store',           [TaiKhoanAdminController::class, 'store'])->middleware('checkLogin:1');
        Route::post('/delete',          [TaiKhoanAdminController::class, 'destroy'])->middleware('checkLogin:1');
        Route::post('/update',          [TaiKhoanAdminController::class, 'update'])->middleware('checkLogin:1');
        Route::post('/change-status',   [TaiKhoanAdminController::class, 'changeStatus'])->middleware('checkLogin:1');
    });

    // Chức năng 1: Quản lý Người Dùng (quan_ly_nguoi_dung)
    Route::prefix('nguoi-dung')->group(function () {
        Route::get('/get-data',         [NguoiDungController::class, 'getData'])->middleware('checkLogin:1');
        Route::get('/select',           [NguoiDungController::class, 'getSelect'])->middleware('checkLogin:1');
        Route::post('/store',           [NguoiDungController::class, 'store'])->middleware('checkLogin:1');
        Route::post('/create',          [NguoiDungController::class, 'create'])->middleware('checkLogin:1');
        Route::post('/delete',          [NguoiDungController::class, 'destroy'])->middleware('checkLogin:1');
        Route::post('/destroy',         [NguoiDungController::class, 'destroy'])->middleware('checkLogin:1');
        Route::post('/update',          [NguoiDungController::class, 'update'])->middleware('checkLogin:1');
        Route::post('/change-status',   [NguoiDungController::class, 'changeStatus'])->middleware('checkLogin:1');
        Route::post('/doi-trang-thai',  [NguoiDungController::class, 'doiTrangThai'])->middleware('checkLogin:1');
    });

    // Chức năng 2: Phân quyền Chức Vụ & Vai Trò (quan_ly_phan_quyen)
    Route::prefix('chuc-vu')->group(function () {
        Route::get('/get-data',         [ChucVuController::class, 'getData'])->middleware('checkLogin:2');
        Route::post('/store',           [ChucVuController::class, 'store'])->middleware('checkLogin:2');
        Route::post('/delete',          [ChucVuController::class, 'destroy'])->middleware('checkLogin:2');
        Route::post('/update',          [ChucVuController::class, 'update'])->middleware('checkLogin:2');
        Route::post('/change-status',   [ChucVuController::class, 'changeStatus'])->middleware('checkLogin:2');
    });

    // Chức năng 2: Quản lý Chức Năng Hệ Thống (quan_ly_phan_quyen)
    Route::prefix('chuc-nang')->group(function () {
        Route::get('/get-data',         [ChucNangController::class, 'getData'])->middleware('checkLogin:2');
        Route::post('/store',           [ChucNangController::class, 'store'])->middleware('checkLogin:2');
        Route::post('/delete',          [ChucNangController::class, 'destroy'])->middleware('checkLogin:2');
        Route::post('/update',          [ChucNangController::class, 'update'])->middleware('checkLogin:2');
        Route::post('/change-status',   [ChucNangController::class, 'changeStatus'])->middleware('checkLogin:2');
    });

    // Chức năng 2: Phân Quyền RBAC (quan_ly_phan_quyen)
    Route::prefix('phan-quyen')->group(function () {
        Route::get('/get-data',          [PhanQuyenController::class, 'getData'])->middleware('checkLogin:2');
        Route::get('/danh-sach-da-cap',  [PhanQuyenController::class, 'getQuyenDaCap'])->middleware('checkLogin:2');
        Route::post('/danh-sach-da-cap', [PhanQuyenController::class, 'getQuyenDaCap'])->middleware('checkLogin:2');
        Route::post('/store',            [PhanQuyenController::class, 'store'])->middleware('checkLogin:2');
        Route::post('/delete',           [PhanQuyenController::class, 'destroy'])->middleware('checkLogin:2');
        Route::post('/cap-quyen',        [PhanQuyenController::class, 'capQuyen'])->middleware('checkLogin:2');
        Route::post('/xoa-quyen',        [PhanQuyenController::class, 'xoaQuyen'])->middleware('checkLogin:2');
        Route::post('/sao-chep',         [PhanQuyenController::class, 'saoChepQuyen'])->middleware('checkLogin:2');
        Route::post('/khoi-phuc-mac-dinh', [PhanQuyenController::class, 'khoiPhucMacDinh'])->middleware('checkLogin:2');
    });

    // Chức năng 3: Phê Duyệt & Quản Lý Đối Tác (duyet_doi_tac & quan_ly_nguoi_dung)
    Route::prefix('doi-tac')->group(function () {
        Route::get('/get-data',         [DoiTacController::class, 'getData'])->middleware('checkLogin:3,1');
        Route::post('/store',           [DoiTacController::class, 'store'])->middleware('checkLogin:3,1');
        Route::post('/delete',          [DoiTacController::class, 'destroy'])->middleware('checkLogin:3,1');
        Route::post('/update',          [DoiTacController::class, 'update'])->middleware('checkLogin:3,1');
        Route::post('/change-status',   [DoiTacController::class, 'changeStatus'])->middleware('checkLogin:3,1');
        Route::post('/duyet',           [DoiTacController::class, 'duyetDoiTac'])->middleware('checkLogin:3');
    });

    // Chức năng 4: Quản Lý Tour & 5: Duyệt Tour (quan_ly_tour & duyet_tour)
    Route::prefix('tour')->group(function () {
        Route::get('/get-data',         [TourController::class, 'getData'])->middleware('checkLogin:4,5');
        Route::post('/store',           [TourController::class, 'store'])->middleware('checkLogin:4');
        Route::post('/delete',          [TourController::class, 'destroy'])->middleware('checkLogin:4');
        Route::post('/update',          [TourController::class, 'update'])->middleware('checkLogin:4');
        Route::post('/change-status',   [TourController::class, 'changeStatus'])->middleware('checkLogin:4');
        Route::post('/duyet',           [TourController::class, 'duyetTour'])->middleware('checkLogin:5');
    });

    // Chức năng 4 & 6: Quản lý Tag Phân Loại Tour & Điểm Đến (quan_ly_tour & quan_ly_dia_diem)
    Route::prefix('tag')->group(function () {
        Route::get('/get-data',         [TagController::class, 'getData'])->middleware('checkLogin:4,6');
        Route::post('/store',           [TagController::class, 'store'])->middleware('checkLogin:4,6');
        Route::post('/delete',          [TagController::class, 'destroy'])->middleware('checkLogin:4,6');
        Route::post('/update',          [TagController::class, 'update'])->middleware('checkLogin:4,6');
    });

    // Chức năng 6: Quản Lý Điểm Đến (quan_ly_dia_diem) & 7: Duyệt Điểm Đến (duyet_dia_diem)
    Route::prefix('kiem-duyet-dia-diem')->group(function () {
        Route::get('/get-data',         [DiaDiemController::class, 'getData'])->middleware('checkLogin:6,7');
        Route::post('/store',           [DiaDiemController::class, 'store'])->middleware('checkLogin:6');
        Route::post('/update',          [DiaDiemController::class, 'update'])->middleware('checkLogin:6');
        Route::post('/duyet',           [DiaDiemController::class, 'duyetDiaDiem'])->middleware('checkLogin:7');
        Route::post('/delete',          [DiaDiemController::class, 'destroy'])->middleware('checkLogin:6');
        Route::post('/change-status',   [DiaDiemController::class, 'changeStatus'])->middleware('checkLogin:6');
    });

    Route::prefix('dia-diem')->group(function () {
        Route::get('/get-data',         [DiaDiemController::class, 'getData'])->middleware('checkLogin:6,7');
        Route::post('/store',           [DiaDiemController::class, 'store'])->middleware('checkLogin:6');
        Route::post('/update',          [DiaDiemController::class, 'update'])->middleware('checkLogin:6');
        Route::post('/duyet',           [DiaDiemController::class, 'duyetDiaDiem'])->middleware('checkLogin:7');
        Route::post('/delete',          [DiaDiemController::class, 'destroy'])->middleware('checkLogin:6');
        Route::post('/change-status',   [DiaDiemController::class, 'changeStatus'])->middleware('checkLogin:6');
    });

    Route::prefix('danh-muc-dia-diem')->group(function () {
        Route::get('/get-data',         [DanhMucDiaDiemController::class, 'getData'])->middleware('checkLogin:6');
        Route::post('/store',           [DanhMucDiaDiemController::class, 'store'])->middleware('checkLogin:6');
        Route::post('/update',          [DanhMucDiaDiemController::class, 'update'])->middleware('checkLogin:6');
        Route::post('/delete',          [DanhMucDiaDiemController::class, 'destroy'])->middleware('checkLogin:6');
    });

    // Chức năng 8: Quản Lý Voucher (quan_ly_voucher)
    Route::prefix('voucher')->group(function () {
        Route::get('/get-data',         [VoucherController::class, 'getData'])->middleware('checkLogin:8');
        Route::post('/store',           [VoucherController::class, 'store'])->middleware('checkLogin:8');
        Route::post('/delete',          [VoucherController::class, 'destroy'])->middleware('checkLogin:8');
        Route::post('/update',          [VoucherController::class, 'update'])->middleware('checkLogin:8');
        Route::post('/change-status',   [VoucherController::class, 'changeStatus'])->middleware('checkLogin:8');
    });

    // Chức năng 11: Kiểm Duyệt Đánh Giá (kiem_duyet_danh_gia)
    Route::prefix('danh-gia')->group(function () {
        Route::get('/get-data',         [DanhGiaController::class, 'getData'])->middleware('checkLogin:11');
        Route::post('/delete',          [DanhGiaController::class, 'destroy'])->middleware('checkLogin:11');
        Route::post('/change-status',   [DanhGiaController::class, 'changeStatus'])->middleware('checkLogin:11');
    });

    // Chức năng 11: Báo Cáo Vi Phạm & Khiếu Nại (kiem_duyet_danh_gia)
    Route::prefix('bao-cao-loi')->group(function () {
        Route::get('/get-data',         [BaoCaoLoiController::class, 'getData'])->middleware('checkLogin:11');
        Route::post('/store',           [BaoCaoLoiController::class, 'store'])->middleware('checkLogin:11');
        Route::post('/delete',          [BaoCaoLoiController::class, 'destroy'])->middleware('checkLogin:11');
        Route::post('/update',          [BaoCaoLoiController::class, 'update'])->middleware('checkLogin:11');
        Route::post('/change-status',   [BaoCaoLoiController::class, 'changeStatus'])->middleware('checkLogin:11');
    });

    Route::prefix('bao-cao-vi-pham')->group(function () {
        Route::get('/get-data',         [BaoCaoLoiController::class, 'getData'])->middleware('checkLogin:11');
        Route::post('/store',           [BaoCaoLoiController::class, 'store'])->middleware('checkLogin:11');
        Route::post('/delete',          [BaoCaoLoiController::class, 'destroy'])->middleware('checkLogin:11');
        Route::post('/update',          [BaoCaoLoiController::class, 'update'])->middleware('checkLogin:11');
        Route::post('/change-status',   [BaoCaoLoiController::class, 'changeStatus'])->middleware('checkLogin:11');
    });

    // Chức năng 12: Thống Kê Doanh Thu (thong_ke_doanh_thu)
    Route::prefix('thong-ke')->group(function () {
        Route::get('/get-data',         [ThongKeController::class, 'getData'])->middleware('checkLogin:12');
    });

    // Cấu hình tham số AI & Hệ thống
    Route::prefix('thuat-toan-ai')->group(function () {
        Route::get('/get-data',         [CauHinhHeThongController::class, 'getData'])->middleware('checkLogin:1');
        Route::post('/update',          [CauHinhHeThongController::class, 'update'])->middleware('checkLogin:1');
    });

    Route::prefix('cau-hinh-he-thong')->group(function () {
        Route::get('/get-data',         [CauHinhHeThongController::class, 'getData'])->middleware('checkLogin:1');
        Route::post('/update',          [CauHinhHeThongController::class, 'update'])->middleware('checkLogin:1');
    });


});
