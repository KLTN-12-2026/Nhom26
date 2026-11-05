<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NguoiDungController;
use App\Http\Controllers\TaiKhoanAdminController;
use App\Http\Controllers\ChucVuController;
use App\Http\Controllers\ChucNangController;
use App\Http\Controllers\KhachHangController;
use App\Http\Controllers\DoiTacController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\DanhGiaController;
use App\Http\Controllers\BaoCaoLoiController;
use App\Http\Controllers\TaiChinhController;
use App\Http\Controllers\ThongKeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiaDiemController;
use App\Http\Controllers\PhanQuyenController;

/*
|--------------------------------------------------------------------------
| API Routes — SmartTrip Đà Nẵng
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

// ─── AUTHENTICATION (Không cần middleware - Mục 3.1) ──────────
Route::post('/dang-ky',             [NguoiDungController::class, 'dangKy']);
Route::post('/xac-thuc',            [NguoiDungController::class, 'xacThuc']);
Route::post('/gui-lai-ma',          [KhachHangController::class, 'guiLaiMa']);
Route::post('/dang-nhap',           [NguoiDungController::class, 'dangNhap']);
Route::get('/kiem-tra-dang-nhap',   [NguoiDungController::class, 'kiemTraDangNhap']);
Route::post('/dang-xuat',           [NguoiDungController::class, 'dangXuat']);

// ─── ADMIN ROUTES (Cần đăng nhập & Phân quyền checkLogin) ─────
Route::prefix('admin')->group(function () {

    // 1..5: Quản lý Tài Khoản Quản Trị Viên (Admin)
    Route::prefix('tai-khoan-admin')->group(function () {
        Route::get('/get-data',         [TaiKhoanAdminController::class, 'getData'])->middleware('checkLogin:1');
        Route::get('/xuat-danh-sach',   [TaiKhoanAdminController::class, 'xuatDanhSach'])->middleware('checkLogin:1');
        Route::post('/store',           [TaiKhoanAdminController::class, 'store'])->middleware('checkLogin:2');
        Route::post('/delete',          [TaiKhoanAdminController::class, 'destroy'])->middleware('checkLogin:3');
        Route::post('/update',          [TaiKhoanAdminController::class, 'update'])->middleware('checkLogin:4');
        Route::post('/change-status',   [TaiKhoanAdminController::class, 'changeStatus'])->middleware('checkLogin:5');
    });

    // 6..10: Quản lý Chức Vụ
    Route::prefix('chuc-vu')->group(function () {
        Route::get('/get-data',         [ChucVuController::class, 'getData'])->middleware('checkLogin:6,1,71');
        Route::post('/store',           [ChucVuController::class, 'store'])->middleware('checkLogin:7');
        Route::post('/delete',          [ChucVuController::class, 'destroy'])->middleware('checkLogin:8');
        Route::post('/update',          [ChucVuController::class, 'update'])->middleware('checkLogin:9');
        Route::post('/change-status',   [ChucVuController::class, 'changeStatus'])->middleware('checkLogin:10');
    });

    // 11..15: Quản lý Chức Năng
    Route::prefix('chuc-nang')->group(function () {
        Route::get('/get-data',         [ChucNangController::class, 'getData'])->middleware('checkLogin:11,1,71');
        Route::post('/store',           [ChucNangController::class, 'store'])->middleware('checkLogin:12');
        Route::post('/delete',          [ChucNangController::class, 'destroy'])->middleware('checkLogin:13');
        Route::post('/update',          [ChucNangController::class, 'update'])->middleware('checkLogin:14');
        Route::post('/change-status',   [ChucNangController::class, 'changeStatus'])->middleware('checkLogin:15');
    });

    // Quản lý Người Dùng
    Route::prefix('nguoi-dung')->group(function () {
        Route::get('/get-data',         [NguoiDungController::class, 'getData'])->middleware('checkLogin:16');
        Route::get('/select',           [NguoiDungController::class, 'getSelect'])->middleware('checkLogin:16');
        Route::post('/store',           [NguoiDungController::class, 'store'])->middleware('checkLogin:17');
        Route::post('/create',          [NguoiDungController::class, 'create'])->middleware('checkLogin:17');
        Route::post('/delete',          [NguoiDungController::class, 'destroy'])->middleware('checkLogin:18');
        Route::post('/destroy',         [NguoiDungController::class, 'destroy'])->middleware('checkLogin:18');
        Route::post('/update',          [NguoiDungController::class, 'update'])->middleware('checkLogin:19');
        Route::post('/change-status',   [NguoiDungController::class, 'changeStatus'])->middleware('checkLogin:20');
        Route::post('/doi-trang-thai',  [NguoiDungController::class, 'doiTrangThai'])->middleware('checkLogin:20');
    });

    // 16..20: Quản lý Khách Hàng
    Route::prefix('khach-hang')->group(function () {
        Route::get('/get-data',         [KhachHangController::class, 'getData'])->middleware('checkLogin:16');
        Route::post('/store',           [KhachHangController::class, 'store'])->middleware('checkLogin:17');
        Route::post('/delete',          [KhachHangController::class, 'destroy'])->middleware('checkLogin:18');
        Route::post('/update',          [KhachHangController::class, 'update'])->middleware('checkLogin:19');
        Route::post('/change-status',   [KhachHangController::class, 'changeStatus'])->middleware('checkLogin:20');
    });

    // 21..25: Quản lý Đối Tác
    Route::prefix('doi-tac')->group(function () {
        Route::get('/get-data',         [DoiTacController::class, 'getData'])->middleware('checkLogin:21,26');
        Route::post('/store',           [DoiTacController::class, 'store'])->middleware('checkLogin:22');
        Route::post('/delete',          [DoiTacController::class, 'destroy'])->middleware('checkLogin:23');
        Route::post('/update',          [DoiTacController::class, 'update'])->middleware('checkLogin:24');
        Route::post('/change-status',   [DoiTacController::class, 'changeStatus'])->middleware('checkLogin:25');
        Route::post('/duyet',           [DoiTacController::class, 'duyetDoiTac'])->middleware('checkLogin:25');
    });

    // 26..30: Quản lý Tour Du Lịch
    Route::prefix('tour')->group(function () {
        Route::get('/get-data',         [TourController::class, 'getData'])->middleware('checkLogin:26,21,31,36');
        Route::post('/store',           [TourController::class, 'store'])->middleware('checkLogin:27');
        Route::post('/delete',          [TourController::class, 'destroy'])->middleware('checkLogin:28');
        Route::post('/update',          [TourController::class, 'update'])->middleware('checkLogin:29');
        Route::post('/change-status',   [TourController::class, 'changeStatus'])->middleware('checkLogin:30');
        Route::post('/duyet',           [TourController::class, 'duyetTour'])->middleware('checkLogin:30');
    });

    // 31..35: Quản lý Tag
    Route::prefix('tag')->group(function () {
        Route::get('/get-data',         [TagController::class, 'getData'])->middleware('checkLogin:31,26');
        Route::post('/store',           [TagController::class, 'store'])->middleware('checkLogin:32');
        Route::post('/delete',          [TagController::class, 'destroy'])->middleware('checkLogin:33');
        Route::post('/update',          [TagController::class, 'update'])->middleware('checkLogin:34');
    });

    // 36..40: Quản lý Voucher Khuyến Mãi
    Route::prefix('voucher')->group(function () {
        Route::get('/get-data',         [VoucherController::class, 'getData'])->middleware('checkLogin:36,26');
        Route::post('/store',           [VoucherController::class, 'store'])->middleware('checkLogin:37');
        Route::post('/delete',          [VoucherController::class, 'destroy'])->middleware('checkLogin:38');
        Route::post('/update',          [VoucherController::class, 'update'])->middleware('checkLogin:39');
        Route::post('/change-status',   [VoucherController::class, 'changeStatus'])->middleware('checkLogin:40');
    });

    // 41..45: Quản lý Đánh Giá
    Route::prefix('danh-gia')->group(function () {
        Route::get('/get-data',         [DanhGiaController::class, 'getData'])->middleware('checkLogin:41,26');
        Route::post('/delete',          [DanhGiaController::class, 'destroy'])->middleware('checkLogin:43');
        Route::post('/change-status',   [DanhGiaController::class, 'changeStatus'])->middleware('checkLogin:45');
    });

    // 46..50: Quản lý Báo Cáo Lỗi & Khiếu Nại
    Route::prefix('bao-cao-loi')->group(function () {
        Route::get('/get-data',         [BaoCaoLoiController::class, 'getData'])->middleware('checkLogin:46');
        Route::post('/store',           [BaoCaoLoiController::class, 'store'])->middleware('checkLogin:47');
        Route::post('/delete',          [BaoCaoLoiController::class, 'destroy'])->middleware('checkLogin:48');
        Route::post('/update',          [BaoCaoLoiController::class, 'update'])->middleware('checkLogin:49');
        Route::post('/change-status',   [BaoCaoLoiController::class, 'changeStatus'])->middleware('checkLogin:50');
    });

    // 51..55: Quản lý Tài Chính & Đối Soát
    Route::prefix('tai-chinh')->group(function () {
        Route::get('/get-data',         [TaiChinhController::class, 'getData'])->middleware('checkLogin:51');
        Route::post('/duyet-chi-tra',   [TaiChinhController::class, 'approvePayout'])->middleware('checkLogin:52');
        Route::post('/huy-chi-tra',     [TaiChinhController::class, 'cancelPayout'])->middleware('checkLogin:53');
        Route::post('/chay-doi-soat',   [TaiChinhController::class, 'runSettlement'])->middleware('checkLogin:54');
    });

    // 56..60: Thống Kê & Báo Cáo
    Route::prefix('thong-ke')->group(function () {
        Route::get('/get-data',         [ThongKeController::class, 'getData'])->middleware('checkLogin:56');
    });

    // 61..65: Dashboard Tổng Quan
    Route::prefix('dashboard')->group(function () {
        Route::get('/get-data',         [DashboardController::class, 'getData'])->middleware('checkLogin:61');
    });

    // 66..70: Kiểm Duyệt Địa Điểm Du Lịch (POI)
    Route::prefix('kiem-duyet-dia-diem')->group(function () {
        Route::get('/get-data',         [DiaDiemController::class, 'getData'])->middleware('checkLogin:66,26');
        Route::post('/duyet',           [DiaDiemController::class, 'duyetDiaDiem'])->middleware('checkLogin:67');
        Route::post('/delete',          [DiaDiemController::class, 'destroy'])->middleware('checkLogin:68');
        Route::post('/change-status',   [DiaDiemController::class, 'changeStatus'])->middleware('checkLogin:69');
    });

    // 71..75: Quản lý Phân Quyền (RBAC phân bổ quyền cho chức vụ)
    Route::prefix('phan-quyen')->group(function () {
        Route::get('/get-data',          [PhanQuyenController::class, 'getData'])->middleware('checkLogin:71,1,6');
        Route::get('/danh-sach-da-cap',  [PhanQuyenController::class, 'getQuyenDaCap'])->middleware('checkLogin:71,1,6');
        Route::post('/danh-sach-da-cap', [PhanQuyenController::class, 'getQuyenDaCap'])->middleware('checkLogin:71,1,6');
        Route::post('/store',            [PhanQuyenController::class, 'store'])->middleware('checkLogin:72,1');
        Route::post('/delete',           [PhanQuyenController::class, 'destroy'])->middleware('checkLogin:73,1');
        Route::post('/cap-quyen',        [PhanQuyenController::class, 'capQuyen'])->middleware('checkLogin:72,1');
        Route::post('/xoa-quyen',        [PhanQuyenController::class, 'xoaQuyen'])->middleware('checkLogin:73,1');
        Route::post('/sao-chep',         [PhanQuyenController::class, 'saoChepQuyen'])->middleware('checkLogin:72,1');
        Route::post('/khoi-phuc-mac-dinh', [PhanQuyenController::class, 'khoiPhucMacDinh'])->middleware('checkLogin:72,1');
    });

});
