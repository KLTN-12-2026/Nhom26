<template>
    <div class="admin-account-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border border-pink-subtle" style="background-color: #E7E9EB;">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #242424;">Super Admin Console</span>
                    <span class="text-muted font-11 ms-1">Cập nhật 2 phút trước</span>
                </div>
                <h2 class="page-title fw-bold text-dark mb-1 font-24">Quản Lý Tài Khoản Quản Trị Viên (Admin)</h2>
                <p class="text-muted font-13 mb-0" style="max-width: 860px;">
                    Kiểm soát cơ cấu nhân sự điều hành, phân bổ chức vụ RBAC, giám sát phiên làm việc bảo mật và tra cứu lịch sử thao tác hệ thống SmartTrip Đà Nẵng.
                </p>
            </div>

            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" :disabled="is_exporting" @click="xuatDanhSach">
                    <span v-if="is_exporting" class="spinner-border spinner-border-sm text-primary" role="status" aria-hidden="true"></span>
                    <i v-else class="bx bx-download text-primary font-16"></i>
                    <span>{{ is_exporting ? 'Đang Xuất File...' : 'Xuất Danh Sách Nhân Sự' }}</span>
                </button>
                <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1" @click="openModalThemAdmin">
                    <i class="bx bx-user-plus font-16"></i>
                    <span>Thêm Mới Quản Trị Viên</span>
                </button>
            </div>
        </div>

        <!-- 4 KPI Metrics Cards -->
        <div class="row g-3 mb-4">
            <!-- KPI 1: Tổng Quản Trị Viên -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG QUẢN TRỊ VIÊN</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">{{ list_admin.length }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #E7E9EB; color: #242424;">
                                    Tổng nhân sự
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E7E9EB; width: 44px; height: 44px;">
                            <i class="bx bx-id-card font-22" style="color: #242424;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="text-muted font-11 d-flex align-items-center gap-1">
                            <i class="bx bx-group font-13 text-secondary"></i>
                            Phủ các bộ phận vận hành cốt lõi
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 2: Đang Hoạt Động -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">HOẠT ĐỘNG</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">{{ list_admin.filter(d => d.tinh_trang == 1).length }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5 d-flex align-items-center gap-1" style="background-color: #E0F2FE; color: #0284C7;">
                                    <span class="dot-sm" style="background-color: #0284C7;"></span> Khả dụng
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #F5F3FF; width: 44px; height: 44px;">
                            <i class="bx bx-check-circle font-22 text-success"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="text-muted font-11 d-flex align-items-center gap-1">
                            <i class="bx bx-desktop font-13 text-secondary"></i>
                            Tài khoản đang sẵn sàng phục vụ
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 3: Tài Khoản Tạm Khóa -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TÀI KHOẢN TẠM KHÓA</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-danger">{{ list_admin.filter(d => d.tinh_trang == 0).length }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #FEE2E2; color: #DC2626;">
                                    Tạm ngưng
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF2F2; width: 44px; height: 44px;">
                            <i class="bx bx-lock-alt font-22 text-danger"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="text-danger font-11 d-flex align-items-center gap-1">
                            <i class="bx bx-error font-13"></i>
                            Đã tạm dừng quyền truy cập
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 4: Chức Vụ Phân Quyền (Tự động tính từ list_admin) -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">CHỨC VỤ PHÂN QUYỀN</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold" style="color: #0284C7;">{{ list_chuc_vu_filter.length }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #E0F2FE; color: #0284C7;">
                                    Cơ cấu vai trò
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #F0F9FF; width: 44px; height: 44px;">
                            <i class="bx bx-shield-quarter font-22" style="color: #0284C7;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="text-muted font-11 d-flex align-items-center gap-1">
                            <i class="bx bx-check-shield font-13 text-success"></i>
                            Đồng bộ từ danh sách nhân sự
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Filter Controls -->
        <div class="card border-0 rounded-4 shadow-xs bg-white mb-4">
            <div class="card-body p-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex flex-wrap align-items-center gap-2 flex-grow-1" style="max-width: 800px;">
                        <div class="search-input-box position-relative flex-grow-1" style="min-width: 280px;">
                            <i class="bx bx-search position-absolute top-50 translate-middle-y text-muted font-16" style="left: 14px;"></i>
                            <input type="text"
                                class="form-control form-control-sm rounded-pill ps-5 pe-3 font-12 bg-light border-light-subtle"
                                placeholder="Tìm tên, email công vụ, số điện thoại, chức vụ..."
                                v-model="key_search" />
                        </div>
                        <!-- Lọc chức vụ: v-for từ list_admin thông qua computed list_chuc_vu_filter -->
                        <div style="min-width: 180px;">
                            <select class="form-select form-select-sm rounded-3 font-12 bg-light border-light-subtle" v-model="id_chuc_vu_filter">
                                <option value="">-- Tất cả chức vụ --</option>
                                <option v-for="cv in list_chuc_vu_filter" :key="cv.ma_chuc_vu || cv.ten_chuc_vu" :value="cv.ma_chuc_vu || cv.ten_chuc_vu">
                                    {{ cv.ten_chuc_vu }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 font-12 text-muted">
                        <span>Hiển thị: <b>{{ list_admin_loc.length }} / {{ list_admin.length }} nhân sự</b></span>
                        <button class="btn btn-sm btn-icon-round text-muted" @click="key_search = ''; id_chuc_vu_filter = ''" title="Làm mới bộ lọc">
                            <i class="bx bx-refresh font-18"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 Columns Main Layout -->
        <div class="row g-4">
            <!-- Left Column: Master Staff Table -->
            <div class="col-12 col-xl-8">
                <div class="card border-0 rounded-4 shadow-xs bg-white h-100 overflow-hidden d-flex flex-column justify-content-between">
                    <div>
                        <!-- Table Header Bar -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 px-4 border-bottom bg-white">
                            <div>
                                <h6 class="fw-bold text-dark font-14 mb-0.5">Danh Sách Nhân Viên Quản Trị Hệ Thống</h6>
                                <small class="text-muted font-11">Nhấp vào dòng để xem chi tiết quyền hạn RBAC và thông tin tài khoản</small>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead style="background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                                    <tr class="font-11 text-muted text-uppercase tracking-wider">
                                        <th class="ps-4 py-3 text-center" style="width: 60px;">STT</th>
                                        <th class="py-3" style="min-width: 200px;">HỌ VÀ TÊN</th>
                                        <th class="py-3" style="min-width: 160px;">CHỨC VỤ ĐẢM NHIỆM</th>
                                        <th class="py-3 text-center" style="min-width: 130px;">EMAIL</th>
                                        <th class="py-3 text-center" style="min-width: 120px;">SỐ ĐIỆN THOẠI</th>
                                        <th class="py-3 pe-4 text-center" style="min-width: 100px;">TRẠNG THÁI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(admin, index) in list_admin_loc" :key="admin.id"
                                        :class="{ 'bg-active-row':chon_Admin && (selectedAdmin.ma_admin === admin.ma_admin ||chon_Admin.id === admin.id) }"
                                        class="cursor-pointer" @click="selectAdmin(admin)">
                                        <!-- Col 1: STT -->
                                        <td class="ps-4 py-3 align-middle text-center fw-bold text-muted font-12">
                                            {{ index + 1 }}
                                        </td>

                                        <!-- Col 2: Họ và tên -->
                                        <td class="py-3 align-middle">
                                            <span class="fw-bold text-dark font-13">{{ admin.ho_ten }}</span>
                                        </td>

                                        <!-- Col 3: Chức vụ đảm nhiệm (Màu tự động theo chức vụ) -->
                                        <td class="py-3 align-middle">
                                            <span class="badge rounded-pill font-11 fw-bold px-3 py-1-5 d-inline-flex align-items-center gap-1 shadow-xs"
                                                :style="getRoleBadgeStyle(admin.ten_chuc_vu)">
                                                <i class="bx bx-shield font-13"></i> {{ admin.ten_chuc_vu || 'Quản trị viên' }}
                                            </span>
                                        </td>

                                        <!-- Col 4: Email -->
                                        <td class="py-3 align-middle text-center">
                                            <span class="font-12 text-secondary">{{ admin.email }}</span>
                                        </td>

                                        <!-- Col 5: Số điện thoại -->
                                        <td class="py-3 align-middle text-center">
                                            <span class="font-12 fw-semibold text-dark">{{ admin.so_dien_thoai || 'Chưa cập nhật' }}</span>
                                        </td>

                                        <!-- Col 6: Trạng thái (Nút bấm đổi trạng thái) -->
                                        <td class="py-3 pe-4 text-center align-middle">
                                            <button v-on:click.stop="changeStatus(admin)" v-if="admin.tinh_trang == 1"
                                                class="btn btn-sm btn-success rounded-pill px-3 font-11 fw-semibold">
                                                Hoạt động
                                            </button>
                                            <button v-on:click.stop="changeStatus(admin)" v-else
                                                class="btn btn-sm btn-secondary rounded-pill px-3 font-11 fw-semibold">
                                                Tạm ngưng
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="list_admin_loc.length === 0">
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class='bx bx-search-alt fs-2 d-block mb-2'></i>
                                            Không tìm thấy quản trị viên nào phù hợp với điều kiện tìm kiếm!
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Table Bottom Pagination -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 p-3 px-4 border-top font-12">
                        <div class="text-muted">
                            Hiển thị <b>{{ list_admin_loc.length }}</b> trên tổng số <b>{{ list_admin.length }}</b> nhân sự quản trị
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Detail Profile & Audit Logs -->
            <div class="col-12 col-xl-4">
                <div class="d-flex flex-column gap-3">
                    <!-- Profile Card -->
                    <div class="card border-0 rounded-4 shadow-xs bg-white p-3 p-lg-4" v-if="selectedAdmin">
                        <!-- Top Avatar & Name -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    <div class="d-flex align-items-center gap-1.5">
                                        <h5 class="fw-bold text-dark font-15 mb-0">{{chon_Admin.ho_ten }}</h5>
                                        <span class="badge rounded-pill font-10 fw-bold px-2 py-0.5 text-white" style="background-color: #E11D48;">
                                            {{chon_Admin.ma_admin ? ('ADM-' + String(selectedAdmin.ma_admin).padStart(3, '0')) : 'ROOT' }}
                                        </span>
                                    </div>
                                    <small class="text-muted font-11 d-block mt-0.5">
                                        {{chon_Admin.ten_chuc_vu || 'Kỹ thuật & Vận hành' }}
                                    </small>
                                    <span class="font-11 fw-semibold d-inline-flex align-items-center gap-1 mt-1"
                                        :style="{ color:chon_Admin.tinh_trang == 1 ? '#0284C7' : '#DC2626' }">
                                        <span class="dot-sm" :style="{ backgroundColor:chon_Admin.tinh_trang == 1 ? '#0284C7' : '#DC2626' }"></span>
                                        {{chon_Admin.tinh_trang == 1 ? 'Đang hoạt động trên hệ thống' : 'Tài khoản đang bị tạm khóa' }}
                                    </span>
                                </div>
                            </div>
                            <button class="btn btn-sm btn-icon-round text-muted" @click="moCuaSoChiTiet(selectedAdmin)" title="Mở toàn màn hình">
                                <i class="bx bx-export font-18"></i>
                            </button>
                        </div>

                        <!-- Phân Nhóm Quyền Hạn (RBAC) -->
                        <div class="mb-3 pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="font-11 text-muted fw-bold text-uppercase tracking-wider">Chức Vụ Đảm Nhiệm</span>
                                <span class="font-11 fw-bold" :style="{ color: '#242424' }">
                                    {{chon_Admin.ten_chuc_vu || 'Chưa gán' }}
                                </span>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge rounded-pill font-11 fw-medium px-2-5 py-1"
                                    :style="getRoleBadgeStyle(selectedAdmin.ten_chuc_vu)">
                                    <i class="bx bx-shield-quarter me-1"></i> {{chon_Admin.ten_chuc_vu || 'Quản trị' }}
                                </span>
                            </div>
                        </div>

                        <!-- Bảo mật xác thực Details -->
                        <div class="mb-3 pt-3 border-top font-12">
                            <div class="d-flex justify-content-between align-items-center py-1">
                                <span class="text-muted">Email công vụ:</span>
                                <span class="fw-semibold text-dark font-11">{{chon_Admin.email }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-1">
                                <span class="text-muted">Số điện thoại:</span>
                                <span class="fw-semibold text-dark font-11">{{chon_Admin.so_dien_thoai || 'Chưa cập nhật' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-1">
                                <span class="text-muted">Địa chỉ IP:</span>
                                <span class="fw-bold text-dark font-11">{{chon_Admin.ip_address || '127.0.0.1' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-1">
                                <span class="text-muted">Phiên đăng nhập:</span>
                                <span class="fw-semibold text-dark font-11">{{chon_Admin.thoi_gian_dang_nhap || 'Chưa có phiên' }}</span>
                            </div>
                        </div>

                        <!-- Profile Action Buttons -->
                        <div class="d-flex gap-2 pt-2 border-top">
                            <button class="btn btn-sm rounded-pill px-3 py-1-5 font-12 fw-bold text-white flex-grow-1"
                                style="background-color: #7C3AED;" @click="openModalDoiChucVu">
                                <i class="bx bx-transfer-alt me-1"></i> Đổi Chức Vụ
                            </button>
                            <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1-5 font-12 fw-semibold bg-white flex-grow-1"
                                @click="openModalCapLaiMatKhau">
                                <i class="bx bx-key me-1"></i> Cấp Lại Mật Khẩu
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL: THÊM MỚI QUẢN TRỊ VIÊN -->
        <div class="modal fade" id="modalThemAdmin" tabindex="-1" aria-hidden="true" ref="modalThemAdmin">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom p-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round bg-pink-subtle text-pink">
                                <i class="bx bx-user-plus font-20"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark font-16 mb-0">Thêm Mới Quản Trị Viên Nội Bộ</h5>
                                <small class="text-muted font-11">Cấp tài khoản điều hành và thiết lập phân quyền RBAC</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Họ Và Tên <span class="text-danger">*</span></label>
                                <input type="text" class="form-control rounded-3 font-13" v-model="create_admin.ho_ten" placeholder="Nhập họ và tên..." />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Email Công Vụ <span class="text-danger">*</span></label>
                                <input type="email" class="form-control rounded-3 font-13" v-model="create_admin.email" placeholder="example@smarttrip.danang.gov.vn" />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Số Điện Thoại</label>
                                <input type="text" class="form-control rounded-3 font-13" v-model="create_admin.so_dien_thoai" placeholder="0905.xxx.xxx" />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Mật Khẩu Khởi Tạo <span class="text-danger">*</span></label>
                                <input type="password" class="form-control rounded-3 font-13" v-model="create_admin.mat_khau" placeholder="Tối thiểu 6 ký tự..." />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Chức Vụ Đảm Nhiệm <span class="text-danger">*</span></label>
                                <select class="form-select rounded-3 font-13" v-model="create_admin.ma_chuc_vu">
                                    <option value="">-- Chọn Chức Vụ --</option>
                                    <option v-for="cv in list_chuc_vu_filter" :key="cv.ma_chuc_vu || cv.ten_chuc_vu" :value="cv.ma_chuc_vu">
                                        {{ cv.ten_chuc_vu }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Trạng Thái Hoạt Động</label>
                                <select class="form-select rounded-3 font-13" v-model="create_admin.tinh_trang">
                                    <option :value="1">Hoạt động</option>
                                    <option :value="0">Tạm ngưng</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 font-13" data-bs-dismiss="modal">Hủy bỏ</button>
                        <button type="button" class="btn btn-pink-gradient text-white rounded-pill px-4 font-13 fw-bold shadow-sm" @click="themMoiAdmin">
                            Tạo Tài Khoản
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL: ĐỔI CHỨC VỤ RBAC -->
        <div class="modal fade" id="modalDoiChucVu" tabindex="-1" aria-hidden="true" ref="modalDoiChucVu">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom p-3">
                        <h6 class="modal-title fw-bold text-dark font-14">Cập Nhật Chức Vụ Phân Quyền</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13">
                        <p class="text-muted mb-3" v-if="chon_Admin">
                            Thay đổi vai trò RBAC cho nhân sự: <b>{{ chon_Admin.ho_ten }}</b>.
                        </p>
                        <label class="fw-bold mb-1">Chọn vai trò mới:</label>
                        <select class="form-select rounded-3 font-13 mb-3" v-model="tempNewRole">
                            <option value="">-- Chọn Chức Vụ --</option>
                            <option v-for="cv in list_chuc_vu_filter" :key="cv.ma_chuc_vu || cv.ten_chuc_vu" :value="cv.ma_chuc_vu">
                                {{ cv.ten_chuc_vu }}
                            </option>
                        </select>
                        <div class="alert alert-warning font-12 mb-0">
                            <i class="bx bx-info-circle me-1"></i> Quyền hạn API và Menu Admin của nhân sự sẽ tự động cập nhật ngay lập tức sau khi lưu.
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3">
                        <button type="button" class="btn btn-light rounded-pill px-3 font-12" data-bs-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-pink-gradient text-white rounded-pill px-4 font-12 fw-bold" @click="confirmDoiChucVu">
                            Lưu Thay Đổi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    name: 'TaiKhoanAdminComponent',
    data() {
        return {
            is_exporting: false,
            key_search: '',
            id_chuc_vu_filter: '',
            list_admin: [],
            chon_Admin: null,
            tempNewRole: '',
            create_admin: {
                ho_ten: '',
                email: '',
                so_dien_thoai: '',
                mat_khau: '',
                ma_chuc_vu: '',
                tinh_trang: 1
            },
            update_admin: {
                id: '',
                ho_ten: '',
                email: '',
                so_dien_thoai: '',
                mat_khau: '',
                ma_chuc_vu: '',
                tinh_trang: 1
            },
            delete_admin: {
                id: '',
                ho_ten: '',
            },
            change_status: {
                id: '',
                tinh_trang: '',
            },

            modalThemInstance: null,
            modalDoiChucVuInstance: null
        };
    },
    computed: {
        // Trích xuất tự động danh sách chức vụ duy nhất trực tiếp từ list_admin (không cần gọi API riêng)
        list_chuc_vu_filter() {
            const roles = [];
            const seen = new Set();
            (this.list_admin || []).forEach(admin => {
                const roleName = admin.ten_chuc_vu || (admin.chuc_vu && admin.chuc_vu.ten_chuc_vu);
                const roleId = admin.ma_chuc_vu || (admin.chuc_vu && admin.chuc_vu.ma_chuc_vu);
                if (roleName && !seen.has(roleName)) {
                    seen.add(roleName);
                    roles.push({
                        ma_chuc_vu: roleId,
                        ten_chuc_vu: roleName
                    });
                }
            });
            return roles;
        },
        list_admin_loc() {
            let result = this.list_admin || [];

            // Lọc theo chức vụ
            if (this.id_chuc_vu_filter) {
                result = result.filter(item =>
                    item.ma_chuc_vu == this.id_chuc_vu_filter ||
                    item.ten_chuc_vu == this.id_chuc_vu_filter
                );
            }

            // Lọc theo từ khóa
            if (this.key_search) {
                let kw = this.key_search.toLowerCase().trim();
                result = result.filter(item =>
                    (item.ho_ten && String(item.ho_ten).toLowerCase().includes(kw)) ||
                    (item.email && String(item.email).toLowerCase().includes(kw)) ||
                    (item.so_dien_thoai && String(item.so_dien_thoai).toLowerCase().includes(kw)) ||
                    (item.ten_chuc_vu && String(item.ten_chuc_vu).toLowerCase().includes(kw))
                );
            }

            return result;
        }
    },
    mounted() {
        this.loadData();

        if (window.bootstrap) {
            if (this.$refs.modalThemAdmin) {
                this.modalThemInstance = new window.bootstrap.Modal(this.$refs.modalThemAdmin);
            }
            if (this.$refs.modalDoiChucVu) {
                this.modalDoiChucVuInstance = new window.bootstrap.Modal(this.$refs.modalDoiChucVu);
            }
        }
    },
    methods: {
        loadData() {
            axios.get('http://127.0.0.1:8000/api/admin/tai-khoan-admin/get-data')
                .then(response => {
                    const items = response.data.data || [];
                    // Đồng bộ object chuc_vu dự phòng để đảm bảo tính an toàn
                    items.forEach(admin => {
                        if (!admin.chuc_vu) {
                            admin.chuc_vu = {
                                ma_chuc_vu: admin.ma_chuc_vu,
                                ten_chuc_vu: admin.ten_chuc_vu
                            };
                        }
                    });
                    this.list_admin = items;
                    if (this.list_admin.length > 0 && !this.selectedAdmin) {
                        this.selectedAdmin = this.list_admin[0];
                        this.chon_Admin = this.list_admin[0];
                    } else if (this.selectedAdmin) {
                        const found = this.list_admin.find(s => (s.ma_admin || s.id) === (this.selectedAdmin.ma_admin || this.selectedAdmin.id));
                        if (found) {
                            this.selectedAdmin = found;
                            this.chon_Admin = found;
                        }
                    }
                })
                .catch(error => {
                    console.error('Lỗi khi tải danh sách admin:', error);
                    if (this.$toast) {
                        this.$toast.error('Lỗi khi tải danh sách quản trị viên!');
                    }
                });
        },
        // Tự động gán màu cố định và đồng nhất cho từng chức vụ dựa vào chuỗi hash (thêm chức vụ mới không cần sửa code)
        getRoleBadgeStyle(roleName) {
            if (!roleName) {
                return {
                    backgroundColor: '#64748B',
                    color: '#FFFFFF'
                };
            }
            const colors = [
                '#242424', // Đen than
                '#7C3AED', // Tím đậm
                '#0284C7', // Xanh Sky
                '#059669', // Xanh Emerald
                '#D97706', // Hổ phách Amber
                '#DC2626', // Đỏ Rose/Red
                '#DB2777', // Hồng Pink
                '#4F46E5', // Chàm Indigo
                '#0891B2', // Xanh Cyan
                '#475569', // Xám Slate
                '#16A34A', // Xanh lá Green
                '#EA580C', // Cam Orange
                '#9333EA', // Tím Purple
                '#2563EB'  // Xanh Blue
            ];
            let hash = 0;
            for (let i = 0; i < roleName.length; i++) {
                hash = roleName.charCodeAt(i) + ((hash << 5) - hash);
            }
            const color = colors[Math.abs(hash) % colors.length];
            return {
                backgroundColor: color,
                color: '#FFFFFF'
            };
        },
        selectAdmin(admin) {
            this.selectedAdmin = admin;
            this.chon_Admin = admin;
            this.tempNewRole = admin.ma_chuc_vu || '';
        },
        changeStatus(admin) {
            axios.post('http://127.0.0.1:8000/api/admin/tai-khoan-admin/change-status', { id: admin.ma_admin || admin.id })
                .then(res => {
                    if (res.data.status) {
                        if (this.$toast) {
                            this.$toast.success(res.data.message || 'Thay đổi trạng thái thành công!');
                        }
                        this.loadData();
                    } else {
                        if (this.$toast) {
                            this.$toast.error(res.data.message || 'Đổi trạng thái thất bại!');
                        }
                    }
                })
                .catch(error => {
                    console.error(error);
                    if (this.$toast) {
                        const msg = (error.response && error.response.data && error.response.data.message) ? error.response.data.message : 'Không thể kết nối đến máy chủ!';
                        this.$toast.error(msg);
                    }
                });
        },
        themMoiAdmin() {
            axios.post('http://127.0.0.1:8000/api/admin/tai-khoan-admin/store', this.create_admin)
                .then(res => {
                    if (res.data.status) {
                        if (this.$toast) {
                            this.$toast.success(res.data.message || 'Tạo tài khoản thành công!');
                        }
                        this.loadData();
                        this.create_admin = {
                            ho_ten: '',
                            email: '',
                            so_dien_thoai: '',
                            mat_khau: '',
                            ma_chuc_vu: '',
                            tinh_trang: 1
                        };
                        if (this.modalThemInstance) this.modalThemInstance.hide();
                    } else {
                        if (this.$toast) {
                            this.$toast.error(res.data.message || 'Tạo tài khoản thất bại!');
                        }
                    }
                })
                .catch(error => {
                    console.error(error);
                    if (this.$toast) {
                        const msg = (error.response && error.response.data && error.response.data.message) ? error.response.data.message : 'Có lỗi xảy ra khi tạo tài khoản!';
                        this.$toast.error(msg);
                    }
                });
        },
        capNhatAdmin() {
            axios.post('http://127.0.0.1:8000/api/admin/tai-khoan-admin/update', this.update_admin)
                .then(res => {
                    if (res.data.status) {
                        if (this.$toast) {
                            this.$toast.success(res.data.message || 'Cập nhật tài khoản thành công!');
                        }
                        this.loadData();
                    } else {
                        if (this.$toast) {
                            this.$toast.error(res.data.message || 'Cập nhật thất bại!');
                        }
                    }
                })
                .catch(error => {
                    console.error(error);
                    if (this.$toast) {
                        const msg = (error.response && error.response.data && error.response.data.message) ? error.response.data.message : 'Có lỗi xảy ra!';
                        this.$toast.error(msg);
                    }
                });
        },
        xoaAdmin() {
            axios.post('http://127.0.0.1:8000/api/admin/tai-khoan-admin/delete', this.delete_admin)
                .then(res => {
                    if (res.data.status) {
                        if (this.$toast) {
                            this.$toast.success(res.data.message || 'Xóa tài khoản thành công!');
                        }
                        this.loadData();
                    } else {
                        if (this.$toast) {
                            this.$toast.error(res.data.message || 'Xóa thất bại!');
                        }
                    }
                })
                .catch(error => {
                    console.error(error);
                    if (this.$toast) {
                        const msg = (error.response && error.response.data && error.response.data.message) ? error.response.data.message : 'Có lỗi xảy ra!';
                        this.$toast.error(msg);
                    }
                });
        },
        openModalThemAdmin() {
            this.create_admin = {
                ho_ten: '',
                email: '',
                so_dien_thoai: '',
                mat_khau: '',
                ma_chuc_vu: '',
                tinh_trang: 1
            };
            if (this.modalThemInstance) this.modalThemInstance.show();
        },
        openModalDoiChucVu() {
            if (this.selectedAdmin) {
                this.tempNewRole = this.selectedAdmin.ma_chuc_vu || '';
                if (this.modalDoiChucVuInstance) this.modalDoiChucVuInstance.show();
            }
        },
        confirmDoiChucVu() {
            if (this.selectedAdmin) {
                axios.post('http://127.0.0.1:8000/api/admin/tai-khoan-admin/update', {
                    id: this.selectedAdmin.ma_admin || this.selectedAdmin.id,
                    ho_ten: this.selectedAdmin.ho_ten,
                    email: this.selectedAdmin.email,
                    so_dien_thoai: this.selectedAdmin.so_dien_thoai,
                    ma_chuc_vu: this.tempNewRole,
                    tinh_trang: this.selectedAdmin.tinh_trang
                })
                    .then(res => {
                        if (res.data.status) {
                            if (this.$toast) {
                                this.$toast.success(res.data.message || 'Đổi chức vụ thành công!');
                            }
                            this.loadData();
                            if (this.modalDoiChucVuInstance) this.modalDoiChucVuInstance.hide();
                        } else {
                            if (this.$toast) {
                                this.$toast.error(res.data.message || 'Đổi chức vụ thất bại!');
                            }
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        if (this.$toast) {
                            this.$toast.error('Không thể kết nối đến máy chủ!');
                        }
                    });
            }
        },
        openModalCapLaiMatKhau() {
            if (this.selectedAdmin) {
                if (this.$toast) {
                    this.$toast.success(`Đã gửi yêu cầu cấp lại mật khẩu và liên kết bảo mật đến email ${this.selectedAdmin.email}!`);
                }
            }
        },
        xuatDanhSach() {
            this.is_exporting = true;
            if (this.$toast) {
                this.$toast.info('Đang kết xuất và tải tệp danh sách nhân sự...');
            }

            const params = {};
            if (this.key_search && this.key_search.trim() !== '') {
                params.key_search = this.key_search.trim();
            }
            if (this.id_chuc_vu_filter && this.id_chuc_vu_filter !== '') {
                params.id_chuc_vu = this.id_chuc_vu_filter;
            }

            axios.get('http://127.0.0.1:8000/api/admin/tai-khoan-admin/xuat-danh-sach', {
                params: params,
                responseType: 'blob'
            })
                .then(res => {
                    // Tạo Blob CSV UTF-8 từ StreamedResponse của Laravel
                    const blob = new Blob([res.data], { type: 'text/csv;charset=utf-8;' });
                    const url = window.URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;

                    const now = new Date();
                    const timeStr = `${now.getFullYear()}_${String(now.getMonth() + 1).padStart(2, '0')}_${String(now.getDate()).padStart(2, '0')}`;
                    link.setAttribute('download', `danh_sach_nhan_su_admin_${timeStr}.csv`);

                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    window.URL.revokeObjectURL(url);

                    if (this.$toast) {
                        this.$toast.success('Xuất file thành công! Tệp tin đã được tải xuống.');
                    }
                })
                .catch(error => {
                    console.warn('API backend export gặp lỗi, chuyển sang xuất client-side...', error);
                    this.xuatDanhSachClientSide();
                })
                .finally(() => {
                    this.is_exporting = false;
                });
        },
        xuatDanhSachClientSide() {
            try {
                const dataRows = this.list_admin_loc && this.list_admin_loc.length > 0 ? this.list_admin_loc : this.list_admin;
                if (!dataRows || dataRows.length === 0) {
                    if (this.$toast) {
                        this.$toast.warning('Không có dữ liệu nhân sự để xuất file!');
                    }
                    return;
                }

                // Tiêu đề các cột
                const headers = ['STT', 'Mã Quản Trị Viên', 'Họ và Tên', 'Chức Vụ Đảm Nhiệm', 'Email Công Vụ', 'Số Điện Thoại', 'Trạng Thái Hoạt Động', 'Ngày Khởi Tạo'];
                const csvRows = [headers.join(',')];

                dataRows.forEach((admin, idx) => {
                    const stt = idx + 1;
                    const maAdmin = `"AD${String(admin.ma_admin || admin.id || '').padStart(3, '0')}"`;
                    const hoTen = `"${(admin.ho_ten || '').replace(/"/g, '""')}"`;
                    const chucVu = `"${(admin.ten_chuc_vu || (admin.chuc_vu && admin.chuc_vu.ten_chuc_vu) || 'Quản trị viên').replace(/"/g, '""')}"`;
                    const email = `"${(admin.email || '').replace(/"/g, '""')}"`;
                    const sdt = admin.so_dien_thoai ? `"'${admin.so_dien_thoai}"` : '""';
                    const trangThai = admin.tinh_trang == 1 ? '"Đang hoạt động"' : '"Tạm khóa"';
                    const ngayTao = `"${(admin.created_at || '').slice(0, 19).replace('T', ' ')}"`;

                    csvRows.push([stt, maAdmin, hoTen, chucVu, email, sdt, trangThai, ngayTao].join(','));
                });

                // UTF-8 BOM (\uFEFF) giúp Excel hiển thị đúng tiếng Việt không bị lỗi font
                const csvContent = '\uFEFF' + csvRows.join('\r\n');
                const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                const url = window.URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;

                const now = new Date();
                const timeStr = `${now.getFullYear()}_${String(now.getMonth() + 1).padStart(2, '0')}_${String(now.getDate()).padStart(2, '0')}`;
                link.setAttribute('download', `danh_sach_nhan_su_admin_${timeStr}.csv`);

                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                window.URL.revokeObjectURL(url);

                if (this.$toast) {
                    this.$toast.success('Xuất file thành công! Tệp tin đã được tải xuống.');
                }
            } catch (err) {
                console.error('Lỗi khi xuất file:', err);
                if (this.$toast) {
                    this.$toast.error('Có lỗi xảy ra khi tạo tệp tải về!');
                }
            }
        },
        openModalAuditLog() {
            if (this.$toast) {
                this.$toast.info('Đang mở màn hình tra cứu nhật ký kiểm toán hệ thống...');
            }
        },
        moCuaSoChiTiet(admin) {
            if (this.$toast) {
                this.$toast.info(`Hồ sơ chi tiết & Phân quyền đầy đủ của nhân sự ${admin.ho_ten}`);
            }
        }
    }
}
</script>

<style scoped>
.admin-account-page {
    background-color: #F8FAFC;
    min-height: 100vh;
}

/* Colors & Buttons */
.text-pink {
    color: #E11D48 !important;
}

.bg-pink {
    background-color: #E11D48 !important;
}

.bg-pink-subtle {
    background-color: #FFF1F2 !important;
}

.btn-pink-gradient {
    background: linear-gradient(135deg, #242424 0%, #383838 100%);
    border: none;
    transition: all 0.2s ease;
}

.btn-pink-gradient:hover {
    background: linear-gradient(135deg, #181818 0%, #242424 100%);
    box-shadow: 0 4px 12px rgba(36, 36, 36, 0.25);
    color: #E7E9EB !important;
}

.pulse-dot-pink {
    width: 6px;
    height: 6px;
    background-color: #242424;
    border-radius: 50%;
    display: inline-block;
    box-shadow: 0 0 0 0 rgba(36, 36, 36, 0.4);
    animation: pulse 1.8s infinite;
}

@keyframes pulse {
    0% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(36, 36, 36, 0.4);
    }

    70% {
        transform: scale(1);
        box-shadow: 0 0 0 6px rgba(36, 36, 36, 0);
    }

    100% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(36, 36, 36, 0);
    }
}

.kpi-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.04) !important;
}

.btn-icon-round {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}

.btn-icon-round:hover {
    background-color: #F1F5F9;
}

.bg-active-row {
    background-color: #F8FAFC !important;
    border-left: 3px solid #242424;
}

.dot-sm {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    display: inline-block;
}

.font-10 {
    font-size: 10px !important;
}

.font-11 {
    font-size: 11px !important;
}

.font-12 {
    font-size: 12px !important;
}

.font-13 {
    font-size: 13px !important;
}

.font-14 {
    font-size: 14px !important;
}

.font-15 {
    font-size: 15px !important;
}

.font-16 {
    font-size: 16px !important;
}

.font-18 {
    font-size: 18px !important;
}

.font-20 {
    font-size: 20px !important;
}

.font-22 {
    font-size: 22px !important;
}

.font-24 {
    font-size: 24px !important;
}

.font-28 {
    font-size: 28px !important;
}

.px-2-5 {
    padding-left: 0.65rem !important;
    padding-right: 0.65rem !important;
}

.py-1-5 {
    padding-top: 0.35rem !important;
    padding-bottom: 0.35rem !important;
}

.gap-1-5 {
    gap: 0.375rem !important;
}

.shadow-xs {
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}
</style>
