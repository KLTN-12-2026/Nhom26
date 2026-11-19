import { createRouter, createWebHistory } from "vue-router";

const routes = [
    // =========================================================
    // AUTHENTICATION (ĐĂNG NHẬP / ĐĂNG KÝ / XÁC THỰC) — Layout 'blank'
    // =========================================================
    {
        path: '/dang-nhap',
        name: 'DangNhap',
        component: () => import('../components/login/dang-nhap/index.vue'),
        meta: { layout: 'blank' }
    },
    { path: '/login', redirect: '/dang-nhap' },
    {
        path: '/dang-ky',
        name: 'DangKy',
        component: () => import('../components/login/dang-ky/index.vue'),
        meta: { layout: 'blank' }
    },
    {
        path: '/kich-hoat',
        name: 'KichHoat',
        component: () => import('../components/login/makichhoat/index.vue'),
        meta: { layout: 'blank' }
    },
    { path: '/xac-thuc', redirect: '/kich-hoat' },
    { path: '/ma-kich-hoat', redirect: '/kich-hoat' },
    {
        path: '/quen-mat-khau',
        name: 'QuenMatKhau',
        component: () => import('../components/login/quen-mat-khau/index.vue'),
        meta: { layout: 'blank' }
    },
    {
        path: '/ban-do',
        name: 'BanDo',
        component: () => import('../components/map/index.vue'),
        meta: { layout: 'blank' }
    },

    // =========================================================
    // 1. TÁC NHÂN: CLIENT / KHÁCH HÀNG — Layout 'client'
    // =========================================================
    {
        path: '/',
        component: () => import('../components/khachhang/TrangChu/index.vue'),
        meta: { layout: 'blank' }
    },
    {
        path: '/client/home',
        component: () => import('../components/khachhang/TrangChu/index.vue'),
        meta: { layout: 'blank' }
    },
    { path: '/khach-hang', redirect: '/client/home' },

    // 1.1 — Khám Phá & Đánh Giá
    {
        path: '/client/kham-pha-dia-diem',
        component: () => import('../components/khachhang/KhamPhaDiaDiem/index.vue'),
        meta: { layout: 'client' }
    },
    {
        path: '/client/chi-tiet-danh-gia',
        component: () => import('../components/khachhang/ChiTietDanhGia/index.vue'),
        meta: { layout: 'client' }
    },
    {
        path: '/client/danh-muc-tour',
        component: () => import('../components/khachhang/DanhMucTour/index.vue'),
        meta: { layout: 'client' }
    },

    // 1.2 — Lập Kế Hoạch AI (Trọng tâm)
    {
        path: '/client/ai-travel-planner',
        component: () => import('../components/khachhang/AiTravelPlanner/index.vue'),
        meta: { layout: 'client' }
    },
    {
        path: '/client/lich-trinh-toi-uu',
        component: () => import('../components/khachhang/LichTrinhToiUu/index.vue'),
        meta: { layout: 'client' }
    },
    {
        path: '/client/lich-su-ke-hoach',
        component: () => import('../components/khachhang/LichSuKeHoach/index.vue'),
        meta: { layout: 'client' }
    },

    // 1.3 — Trải Nghiệm & Giao Dịch
    {
        path: '/client/don-dat-thanh-toan',
        component: () => import('../components/khachhang/DonDatThanhToan/index.vue'),
        meta: { layout: 'client' }
    },
    {
        path: '/client/diem-den-yeu-thich',
        component: () => import('../components/khachhang/DiemDenYeuThich/index.vue'),
        meta: { layout: 'client' }
    },
    {
        path: '/client/quan-ly-don-dat-tour',
        component: () => import('../components/khachhang/QuanLyDonDatTour/index.vue'),
        meta: { layout: 'client' }
    },
    {
        path: '/client/bao-cao-su-co',
        component: () => import('../components/khachhang/BaoCaoSuCo/index.vue'),
        meta: { layout: 'client' }
    },

    // 1.4 — Cá Nhân & Bảo Mật
    {
        path: '/client/ho-so-so-thich',
        component: () => import('../components/khachhang/HoSoSoThich/index.vue'),
        meta: { layout: 'client' }
    },
    {
        path: '/client/bao-mat-tai-khoan',
        component: () => import('../components/khachhang/BaoMatTaiKhoan/index.vue'),
        meta: { layout: 'client' }
    },

    // =========================================================
    // 2. TÁC NHÂN: DOITAC (ĐỐI TÁC) — Layout 'doitac'
    // =========================================================
    { path: '/doitac', redirect: '/doitac/thong-ke' },

    // Nhóm 1: TỔNG QUAN
    {
        path: '/doitac/thong-ke',
        component: () => import('../components/doitac/ThongKeKinhDoanh/index.vue'),
        meta: { layout: 'doitac' }
    },

    // Nhóm 2: SẢN PHẨM & DỊCH VỤ
    {
        path: '/doitac/tour-du-lich',
        component: () => import('../components/doitac/QuanLyTourDuLich/index.vue'),
        meta: { layout: 'doitac' }
    },
    {
        path: '/doitac/tuyen-diem-tap-trung',
        component: () => import('../components/doitac/TuyenDiemTapTrung/index.vue'),
        meta: { layout: 'doitac' }
    },
    {
        path: '/doitac/lich-khoi-hanh',
        component: () => import('../components/doitac/LichKhoiHanh/index.vue'),
        meta: { layout: 'doitac' }
    },
    {
        path: '/doitac/de-xuat-dia-diem',
        component: () => import('../components/doitac/DeXuatDiaDiem/index.vue'),
        meta: { layout: 'doitac' }
    },

    // Nhóm 3: VẬN HÀNH & KHÁCH HÀNG
    {
        path: '/doitac/xu-ly-dat-tour',
        component: () => import('../components/doitac/XuLyDatTour/index.vue'),
        meta: { layout: 'doitac' }
    },
    {
        path: '/doitac/khach-hang',
        component: () => import('../components/doitac/KhachHang/index.vue'),
        meta: { layout: 'doitac' }
    },
    {
        path: '/doitac/voucher',
        component: () => import('../components/doitac/VoucherKhuyenMai/index.vue'),
        meta: { layout: 'doitac' }
    },
    {
        path: '/doitac/danh-gia',
        component: () => import('../components/doitac/DanhGiaNhanXet/index.vue'),
        meta: { layout: 'doitac' }
    },

    // Nhóm 4: DOANH NGHIỆP & BẢO MẬT
    {
        path: '/doitac/ho-so-doanh-nghiep',
        component: () => import('../components/doitac/HoSoDoanhNghiep/index.vue'),
        meta: { layout: 'doitac' }
    },
    {
        path: '/doitac/tai-khoan',
        component: () => import('../components/doitac/TaiKhoanBaoMat/index.vue'),
        meta: { layout: 'doitac' }
    },

    // =========================================================
    // 3. TÁC NHÂN: ADMIN (QUẢN TRỊ VIÊN) — Layout 'admin'
    // =========================================================
    { path: '/admin', redirect: '/admin/thong-ke' },
    { path: '/dashboard', redirect: '/admin/thong-ke' },

    // Nhóm 1: TỔNG QUAN
    {
        path: '/admin/thong-ke',
        component: () => import('../components/Admin/ThongKe/index.vue'),
        meta: { layout: 'admin' }
    },

    // Nhóm 2: TÀI KHOẢN & PHÂN QUYỀN
    {
        path: '/admin/tai-khoan-admin',
        component: () => import('../components/Admin/TaiKhoanAdmin/index.vue'),
        meta: { layout: 'admin' }
    },
    {
        path: '/admin/chuc-vu',
        component: () => import('../components/Admin/ChucVu/index.vue'),
        meta: { layout: 'admin' }
    },
    {
        path: '/admin/phan-quyen',
        component: () => import('../components/Admin/PhanQuyen/index.vue'),
        meta: { layout: 'admin' }
    },
    {
        path: '/admin/chuc-nang',
        component: () => import('../components/Admin/ChucNang/index.vue'),
        meta: { layout: 'admin' }
    },
    {
        path: '/admin/nguoi-dung',
        component: () => import('../components/Admin/NguoiDung/index.vue'),
        meta: { layout: 'admin' }
    },

    // Nhóm 3: ĐỐI TÁC & KIỂM DUYỆT
    {
        path: '/admin/doi-tac',
        component: () => import('../components/Admin/DoiTac/index.vue'),
        meta: { layout: 'admin' }
    },
    {
        path: '/admin/tour',
        component: () => import('../components/Admin/Tour/index.vue'),
        meta: { layout: 'admin' }
    },
    {
        path: '/admin/de-xuat-dia-diem',
        component: () => import('../components/Admin/DeXuatDiaDiem/index.vue'),
        meta: { layout: 'admin' }
    },
    {
        path: '/admin/danh-gia',
        component: () => import('../components/Admin/DanhGia/index.vue'),
        meta: { layout: 'admin' }
    },
    {
        path: '/admin/bao-cao-vi-pham',
        component: () => import('../components/Admin/BaoCaoViPham/index.vue'),
        meta: { layout: 'admin' }
    },

    // Nhóm 4: KHO DỮ LIỆU ĐÀ NẴNG
    {
        path: '/admin/kho-dia-diem',
        component: () => import('../components/Admin/KhoDiaDiem/index.vue'),
        meta: { layout: 'admin' }
    },
    {
        path: '/admin/danh-muc-dia-diem',
        component: () => import('../components/Admin/DanhMucDiaDiem/index.vue'),
        meta: { layout: 'admin' }
    },
    {
        path: '/admin/tag',
        component: () => import('../components/Admin/Tag/index.vue'),
        meta: { layout: 'admin' }
    },
    {
        path: '/admin/voucher',
        component: () => import('../components/Admin/Voucher/index.vue'),
        meta: { layout: 'admin' }
    },

    // Nhóm 5: CẤU HÌNH & HỆ THỐNG
    {
        path: '/admin/thuat-toan-ai',
        component: () => import('../components/Admin/ThuatToanAi/index.vue'),
        meta: { layout: 'admin' }
    },

    // Fallback Catch-all: Điều hướng các URL không tồn tại về trang chủ
    {
        path: '/:pathMatch(.*)*',
        redirect: '/'
    }
];

const router = createRouter({
    history: createWebHistory(),
    routes: routes
});

export default router;
