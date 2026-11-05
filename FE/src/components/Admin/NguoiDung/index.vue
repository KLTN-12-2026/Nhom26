<template>
    <div class="user-management-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border border-secondary-subtle" style="background-color: #F1F5F9;">
                    <span class="pulse-dot"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider text-dark">HỆ THỐNG QUẢN TRỊ NGƯỜI DÙNG</span>
                </div>
                <h2 class="page-title fw-bold text-dark mb-1 font-24">Quản Lý Tài Khoản Người Dùng</h2>
                <p class="text-muted font-13 mb-0" style="max-width: 820px;">
                    Quản lý định danh thành viên, thông tin liên hệ, phân cấp thứ hạng tiêu dùng tích lũy và kiểm soát trạng thái hoạt động trên toàn sàn.
                </p>
            </div>

            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-2xs d-flex align-items-center gap-1"
                    @click="xuatDanhSach" :disabled="is_exporting">
                    <i class="bx bx-download text-primary font-16"></i>
                    <span>{{ is_exporting ? 'Đang xuất...' : 'Xuất Dữ Liệu (CSV)' }}</span>
                </button>
                <button class="btn btn-dark rounded-pill px-4 py-2 font-12 fw-bold shadow-sm d-flex align-items-center gap-1 text-white"
                    @click="openModalThem">
                    <i class="bx bx-user-plus font-16"></i>
                    <span>+ Thêm Người Dùng Mới</span>
                </button>
            </div>
        </div>

        <!-- 4 KPI Metrics Cards -->
        <div class="row g-3 mb-4">
            <!-- KPI 1: Tổng người dùng -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG NGƯỜI DÙNG</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">{{ list_nguoi_dung.length }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #F1F5F9; color: #475569;">
                                    Tài khoản
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #F8FAFC; width: 44px; height: 44px;">
                            <i class="bx bx-group font-22 text-secondary"></i>
                        </div>
                    </div>
                    <div class="font-11 text-muted border-top pt-2">
                        Đã đăng ký trong hệ sinh thái
                    </div>
                </div>
            </div>

            <!-- KPI 2: Đang hoạt động -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">HOẠT ĐỘNG</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-success">{{ totalActive }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #DCFCE7; color: #16A34A;">
                                    Khả dụng
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #F0FDF4; width: 44px; height: 44px;">
                            <i class="bx bx-check-shield font-22 text-success"></i>
                        </div>
                    </div>
                    <div class="font-11 text-muted border-top pt-2">
                        Tài khoản hợp lệ đang truy cập
                    </div>
                </div>
            </div>

            <!-- KPI 3: Tạm khóa / Ngưng -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TẠM KHÓA</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-danger">{{ totalBlocked }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #FEE2E2; color: #DC2626;">
                                    Đang khóa
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF2F2; width: 44px; height: 44px;">
                            <i class="bx bx-lock-alt font-22 text-danger"></i>
                        </div>
                    </div>
                    <div class="font-11 text-muted border-top pt-2">
                        Bị tạm ngưng hoặc chưa kích hoạt
                    </div>
                </div>
            </div>

            <!-- KPI 4: Tổng chi tiêu toàn sàn -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG CHI TIÊU</div>
                            <div class="d-flex align-items-center gap-1 mt-1">
                                <span class="font-22 fw-bold" style="color: #0284C7;">{{ formatVND(totalChiTieu) }}</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E0F2FE; width: 44px; height: 44px;">
                            <i class="bx bx-wallet font-22" style="color: #0284C7;"></i>
                        </div>
                    </div>
                    <div class="font-11 text-muted border-top pt-2">
                        Tổng tích lũy đơn tour toàn hệ thống
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="card border-0 rounded-4 shadow-xs bg-white mb-4 p-3">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-5">
                    <div class="search-input-box position-relative">
                        <i class="bx bx-search position-absolute top-50 translate-middle-y text-muted font-16" style="left: 14px;"></i>
                        <input 
                            type="text" 
                            class="form-control form-control-sm rounded-pill ps-5 pe-3 font-12 bg-light border-light-subtle" 
                            placeholder="Tìm kiếm theo họ tên, email, số điện thoại..."
                            v-model="key_search"
                        />
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <select class="form-select form-select-sm rounded-3 font-12 bg-light border-light-subtle" v-model="filter_hang">
                        <option value="">-- Tất cả hạng thành viên --</option>
                        <option value="diamond">VIP Kim Cương (≥ 30tr)</option>
                        <option value="gold">VIP Vàng (10tr - 30tr)</option>
                        <option value="silver">Thành viên Bạc (2tr - 10tr)</option>
                        <option value="bronze">Thành viên Đồng (&lt; 2tr)</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <select class="form-select form-select-sm rounded-3 font-12 bg-light border-light-subtle" v-model="filter_status">
                        <option value="">-- Trạng thái --</option>
                        <option value="1">Đang hoạt động</option>
                        <option value="0">Tạm khóa</option>
                    </select>
                </div>

                <div class="col-12 col-md-2 text-end d-flex align-items-center justify-content-end gap-2">
                    <span class="font-12 text-muted">Hiển thị: <b>{{ list_nguoi_dung_loc.length }} / {{ list_nguoi_dung.length }}</b></span>
                    <button class="btn btn-sm btn-icon-round text-muted" @click="resetFilters" title="Làm mới bộ lọc">
                        <i class="bx bx-refresh font-18"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- 1 Bảng Duy Nhất: Master Users Table (Chỉ gồm 7 cột theo đúng yêu cầu) -->
        <div class="card border-0 rounded-4 shadow-xs bg-white overflow-hidden d-flex flex-column justify-content-between mb-4">
            <div>
                <!-- Table Header Bar -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 px-4 border-bottom bg-white">
                    <div>
                        <h6 class="fw-bold text-dark font-14 mb-0.5">Danh Sách Người Dùng &amp; Hạng Thành Viên</h6>
                        <small class="text-muted font-11">Bảng quản lý tài khoản người dùng, thứ hạng chi tiêu và trạng thái tài khoản</small>
                    </div>
                </div>

                <!-- Table Responsive: ĐÚNG 7 CỘT THEO YÊU CẦU: STT, Họ và tên, Email, số điện thoại, Thành viên, trạng thái, ACTION -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 user-table">
                        <thead style="background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                            <tr class="font-11 text-muted text-uppercase tracking-wide">
                                <!-- Cột 1: STT -->
                                <th class="ps-4 py-3 text-center" style="width: 5%;">#</th>
                                <!-- Cột 2: Họ và tên -->
                                <th class="py-3" style="width: 23%;">HỌ VÀ TÊN</th>
                                <!-- Cột 3: Email -->
                                <th class="py-3" style="width: 20%;">EMAIL</th>
                                <!-- Cột 4: Số điện thoại -->
                                <th class="py-3" style="width: 14%;">SỐ ĐIỆN THOẠI</th>
                                <!-- Cột 5: Thành viên -->
                                <th class="py-3" style="width: 18%;">THÀNH VIÊN</th>
                                <!-- Cột 6: Trạng thái -->
                                <th class="py-3 text-center" style="width: 10%;">TRẠNG THÁI</th>
                                <!-- Cột 7: ACTION -->
                                <th class="py-3 pe-4 text-center" style="width: 10%;">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(user, index) in list_nguoi_dung_loc" :key="user.id || user.ma_nguoi_dung" class="table-row-hover">
                                <!-- 1. STT -->
                                <td class="ps-4 py-3 align-middle text-center fw-bold text-muted font-12">
                                    {{ index + 1 }}
                                </td>

                                <!-- 2. Họ và tên -->
                                <td class="py-3 align-middle">
                                    <div class="d-flex align-items-center gap-2-5">
                                        <div class="user-avatar-wrap position-relative flex-shrink-0">
                                            <img v-if="user.anh_dai_dien" :src="user.anh_dai_dien" alt="avatar" class="user-avatar-img rounded-circle object-fit-cover border" />
                                            <div v-else class="user-avatar-fallback rounded-circle d-flex align-items-center justify-content-center fw-bold text-white font-12"
                                                :style="{ backgroundColor: getAvatarColor(user.ho_va_ten || user.ho_ten) }">
                                                {{ getInitials(user.ho_va_ten || user.ho_ten) }}
                                            </div>
                                        </div>
                                        <div>
                                            <div class="font-13 fw-bold text-dark d-flex align-items-center gap-1">
                                                <span>{{ user.ho_va_ten || user.ho_ten || 'Chưa đặt tên' }}</span>
                                                <i v-if="user.is_xac_thuc" class="bx bxs-check-circle text-primary font-14" title="Đã xác thực email"></i>
                                            </div>
                                            <div class="font-11 text-muted d-flex align-items-center gap-1">
                                                <span class="badge rounded-pill bg-light text-secondary border font-10 px-2 py-0.5">
                                                    {{ user.ten_chuc_vu || 'Du khách' }}
                                                </span>
                                                <span v-if="user.dia_chi" class="text-truncate" style="max-width: 160px;" :title="user.dia_chi">
                                                    • {{ user.dia_chi }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- 3. Email -->
                                <td class="py-3 align-middle">
                                    <div class="d-flex align-items-center gap-1-5 font-12 text-dark">
                                        <i class="bx bx-envelope text-secondary font-14"></i>
                                        <span class="font-mono">{{ user.email }}</span>
                                    </div>
                                </td>

                                <!-- 4. Số điện thoại -->
                                <td class="py-3 align-middle">
                                    <div class="d-flex align-items-center gap-1-5 font-12">
                                        <i class="bx bx-phone text-secondary font-14"></i>
                                        <span v-if="user.so_dien_thoai" class="font-mono text-dark fw-medium">{{ formatPhone(user.so_dien_thoai) }}</span>
                                        <span v-else class="text-muted fst-italic font-11">Chưa cập nhật</span>
                                    </div>
                                </td>

                                <!-- 5. Thành viên (Xếp hạng theo mức chi tiêu tích lũy thực tế) -->
                                <td class="py-3 align-middle">
                                    <div>
                                        <!-- Badge Hạng -->
                                        <span class="badge rounded-pill font-11 fw-bold px-2-5 py-1 d-inline-flex align-items-center gap-1 border shadow-2xs"
                                            :style="{
                                                backgroundColor: user.bg_hang || '#FFEDD5',
                                                color: user.color_hang || '#C2410C',
                                                borderColor: user.border_hang || '#FED7AA'
                                            }">
                                            <i :class="user.icon_hang || 'bx bx-award'" class="font-12"></i>
                                            <span>Hạng {{ user.ten_hang || 'Đồng' }}</span>
                                        </span>

                                        <!-- Dòng hiển thị chi tiêu & số đơn đặt -->
                                        <div class="mt-1 font-11">
                                            <span class="fw-bold" style="color: #242424;">
                                                {{ formatVND(user.tong_chi_tieu) }}
                                            </span>
                                            <span class="text-muted font-10 ms-1">
                                                ({{ user.so_don_dat || 0 }} đơn tour)
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <!-- 6. Trạng thái (Toggle Hoạt động / Tạm khóa) -->
                                <td class="py-3 text-center align-middle">
                                    <button @click="changeStatus(user)" v-if="user.trang_thai == 1 || user.trang_thai === 'hoat_dong'"
                                        class="btn btn-sm btn-success rounded-pill px-3 font-11 fw-semibold shadow-2xs"
                                        title="Nhấp để tạm khóa tài khoản này">
                                        Hoạt động
                                    </button>
                                    <button @click="changeStatus(user)" v-else
                                        class="btn btn-sm btn-secondary rounded-pill px-3 font-11 fw-semibold shadow-2xs"
                                        title="Nhấp để kích hoạt lại tài khoản này">
                                        Tạm khóa
                                    </button>
                                </td>

                                <!-- 7. ACTION (Chỉ gồm 2 nút icon tròn Sửa, Xóa tương tự Chức Vụ) -->
                                <td class="py-3 pe-4 text-center align-middle text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-2">
                                        <!-- Sửa -->
                                        <button class="btn btn-sm btn-outline-primary rounded-circle btn-action-pill shadow-2xs"
                                            @click="openModalSua(user)" title="Chỉnh sửa thông tin">
                                            <i class="bx bx-edit font-14"></i>
                                        </button>

                                        <!-- Xóa -->
                                        <button class="btn btn-sm btn-outline-danger rounded-circle btn-action-pill shadow-2xs"
                                            @click="openModalXoa(user)" title="Xóa tài khoản này">
                                            <i class="bx bx-trash font-14"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Empty State -->
                            <tr v-if="list_nguoi_dung_loc.length === 0">
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bx bx-search-alt fs-2 d-block mb-2 text-secondary"></i>
                                    <span class="font-13">Không tìm thấy tài khoản người dùng nào phù hợp với bộ lọc</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Table Footer -->
            <div class="p-3 px-4 border-top bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span class="font-12 text-muted">
                    Tổng cộng: <b>{{ list_nguoi_dung_loc.length }}</b> / {{ list_nguoi_dung.length }} người dùng
                </span>
                <div class="font-11 text-muted d-flex align-items-center gap-3">
                    <span class="d-inline-flex align-items-center gap-1">
                        <span class="tier-dot" style="background-color: #6D28D9;"></span> Kim Cương (≥ 30tr)
                    </span>
                    <span class="d-inline-flex align-items-center gap-1">
                        <span class="tier-dot" style="background-color: #B45309;"></span> Vàng (10tr - 30tr)
                    </span>
                    <span class="d-inline-flex align-items-center gap-1">
                        <span class="tier-dot" style="background-color: #475569;"></span> Bạc (2tr - 10tr)
                    </span>
                    <span class="d-inline-flex align-items-center gap-1">
                        <span class="tier-dot" style="background-color: #C2410C;"></span> Đồng (&lt; 2tr)
                    </span>
                </div>
            </div>
        </div>

        <!-- ==================== MODAL THÊM MỚI NGƯỜI DÙNG ==================== -->
        <div class="modal fade" id="modalThemNguoiDung" tabindex="-1" aria-hidden="true" ref="modalThemNguoiDung">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header border-bottom p-3 px-4 bg-light">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round bg-primary-subtle text-primary">
                                <i class="bx bx-user-plus font-18"></i>
                            </div>
                            <div>
                                <h6 class="modal-title fw-bold text-dark font-15 mb-0">Thêm Mới Tài Khoản Người Dùng</h6>
                                <small class="text-muted font-11">Nhập thông tin cá nhân và thiết lập tài khoản</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label font-12 fw-bold text-dark">Họ và Tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control rounded-3 font-12" placeholder="Ví dụ: Nguyễn Văn A"
                                v-model="create_user.ho_va_ten" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-12 fw-bold text-dark">Địa Chỉ Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control rounded-3 font-12" placeholder="nguyenvana@gmail.com"
                                v-model="create_user.email" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-12 fw-bold text-dark">Mật Khẩu Khởi Tạo <span class="text-danger">*</span></label>
                            <input type="password" class="form-control rounded-3 font-12" placeholder="Tối thiểu 6 ký tự..."
                                v-model="create_user.mat_khau" />
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label font-12 fw-bold text-dark">Số Điện Thoại</label>
                                <input type="text" class="form-control rounded-3 font-12" placeholder="0905123456"
                                    v-model="create_user.so_dien_thoai" />
                            </div>
                            <div class="col-6">
                                <label class="form-label font-12 fw-bold text-dark">Trạng Thái Hoạt Động</label>
                                <select class="form-select rounded-3 font-12" v-model="create_user.trang_thai">
                                    <option :value="1">Hoạt động</option>
                                    <option :value="0">Tạm khóa</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label font-12 fw-bold text-dark">Địa Chỉ Thường Trú</label>
                            <input type="text" class="form-control rounded-3 font-12" placeholder="Ví dụ: Hải Châu, Đà Nẵng"
                                v-model="create_user.dia_chi" />
                        </div>
                    </div>

                    <div class="modal-footer border-top p-3 px-4 bg-light d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 font-12 fw-semibold" data-bs-dismiss="modal">
                            Hủy bỏ
                        </button>
                        <button type="button" class="btn btn-dark rounded-pill px-4 font-12 fw-bold text-white" @click="themMoiNguoiDung">
                            <i class="bx bx-check me-1"></i> Lưu Người Dùng
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== MODAL CẬP NHẬT NGƯỜI DÙNG ==================== -->
        <div class="modal fade" id="modalSuaNguoiDung" tabindex="-1" aria-hidden="true" ref="modalSuaNguoiDung">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header border-bottom p-3 px-4 bg-light">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round bg-primary-subtle text-primary">
                                <i class="bx bx-edit font-18"></i>
                            </div>
                            <div>
                                <h6 class="modal-title fw-bold text-dark font-15 mb-0">Cập Nhật Thông Tin Người Dùng</h6>
                                <small class="text-muted font-11">Chỉnh sửa thông tin hồ sơ và trạng thái tài khoản</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label font-12 fw-bold text-dark">Họ và Tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control rounded-3 font-12" v-model="update_user.ho_va_ten" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-12 fw-bold text-dark">Địa Chỉ Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control rounded-3 font-12" v-model="update_user.email" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-12 fw-bold text-dark">Mật Khẩu Mới</label>
                            <input type="password" class="form-control rounded-3 font-12" placeholder="Để trống nếu không muốn đổi mật khẩu"
                                v-model="update_user.mat_khau" />
                            <small class="text-muted font-10">Chỉ nhập khi muốn thiết lập lại mật khẩu cho người dùng này.</small>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label font-12 fw-bold text-dark">Số Điện Thoại</label>
                                <input type="text" class="form-control rounded-3 font-12" v-model="update_user.so_dien_thoai" />
                            </div>
                            <div class="col-6">
                                <label class="form-label font-12 fw-bold text-dark">Trạng Thái</label>
                                <select class="form-select rounded-3 font-12" v-model="update_user.trang_thai">
                                    <option :value="1">Hoạt động</option>
                                    <option :value="0">Tạm khóa</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label font-12 fw-bold text-dark">Địa Chỉ Thường Trú</label>
                            <input type="text" class="form-control rounded-3 font-12" v-model="update_user.dia_chi" />
                        </div>
                    </div>

                    <div class="modal-footer border-top p-3 px-4 bg-light d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 font-12 fw-semibold" data-bs-dismiss="modal">
                            Hủy bỏ
                        </button>
                        <button type="button" class="btn btn-dark rounded-pill px-4 font-12 fw-bold text-white" @click="capNhatNguoiDung">
                            <i class="bx bx-check me-1"></i> Lưu Thay Đổi
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== MODAL XÁC NHẬN XÓA ==================== -->
        <div class="modal fade" id="modalXoaNguoiDung" tabindex="-1" aria-hidden="true" ref="modalXoaNguoiDung">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-body p-4 text-center">
                        <div class="icon-round bg-danger-subtle text-danger mx-auto mb-3" style="width: 48px; height: 48px;">
                            <i class="bx bx-trash font-24"></i>
                        </div>
                        <h6 class="fw-bold text-dark font-15 mb-2">Xác Nhận Xóa Tài Khoản?</h6>
                        <p class="text-muted font-12 mb-3">
                            Bạn có chắc chắn muốn xóa người dùng <b class="text-dark">{{ delete_user.ho_va_ten || delete_user.ho_ten }}</b> ({{ delete_user.email }}) khỏi hệ thống?
                        </p>
                        <div class="alert alert-warning py-2 px-3 font-11 rounded-3 mb-0 text-start">
                            <i class="bx bx-info-circle me-1"></i> Dữ liệu lịch sử đơn tour đã phát sinh vẫn được lưu trữ theo quy định kế toán.
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 bg-light d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 font-12 fw-semibold" data-bs-dismiss="modal">
                            Hủy bỏ
                        </button>
                        <button type="button" class="btn btn-danger rounded-pill px-4 font-12 fw-bold" @click="xoaNguoiDung">
                            Xác Nhận Xóa
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import api from '@/axios';

export default {
    name: 'QuanLyNguoiDungAdminComponent',
    data() {
        return {
            is_exporting: false,
            key_search: '',
            filter_hang: '',
            filter_status: '',
            list_nguoi_dung: [],

            create_user: {
                ho_va_ten: '',
                email: '',
                mat_khau: '',
                so_dien_thoai: '',
                dia_chi: '',
                trang_thai: 1
            },
            update_user: {
                id: '',
                ma_nguoi_dung: '',
                ho_va_ten: '',
                email: '',
                mat_khau: '',
                so_dien_thoai: '',
                dia_chi: '',
                trang_thai: 1
            },
            delete_user: {
                id: '',
                ma_nguoi_dung: '',
                ho_va_ten: '',
                ho_ten: '',
                email: ''
            },

            modalThemInstance: null,
            modalSuaInstance: null,
            modalXoaInstance: null
        };
    },
    computed: {
        totalActive() {
            return this.list_nguoi_dung.filter(u => u.trang_thai == 1 || u.trang_thai === 'hoat_dong').length;
        },
        totalBlocked() {
            return this.list_nguoi_dung.filter(u => u.trang_thai == 0 || u.trang_thai === 'khoa').length;
        },
        totalChiTieu() {
            return this.list_nguoi_dung.reduce((sum, u) => sum + Number(u.tong_chi_tieu || 0), 0);
        },
        list_nguoi_dung_loc() {
            let result = this.list_nguoi_dung || [];

            if (this.filter_status !== '') {
                result = result.filter(item => {
                    const statusVal = (item.trang_thai == 1 || item.trang_thai === 'hoat_dong') ? '1' : '0';
                    return statusVal === String(this.filter_status);
                });
            }

            if (this.filter_hang) {
                result = result.filter(item => item.hang_thanh_vien === this.filter_hang);
            }

            if (this.key_search) {
                const kw = this.key_search.toLowerCase().trim();
                result = result.filter(item => {
                    const name = (item.ho_va_ten || item.ho_ten || '').toLowerCase();
                    const email = (item.email || '').toLowerCase();
                    const phone = (item.so_dien_thoai || '').toLowerCase();
                    return name.includes(kw) || email.includes(kw) || phone.includes(kw);
                });
            }

            return result;
        }
    },
    mounted() {
        this.loadData();

        if (window.bootstrap) {
            if (this.$refs.modalThemNguoiDung) {
                this.modalThemInstance = new window.bootstrap.Modal(this.$refs.modalThemNguoiDung);
            }
            if (this.$refs.modalSuaNguoiDung) {
                this.modalSuaInstance = new window.bootstrap.Modal(this.$refs.modalSuaNguoiDung);
            }
            if (this.$refs.modalXoaNguoiDung) {
                this.modalXoaInstance = new window.bootstrap.Modal(this.$refs.modalXoaNguoiDung);
            }
        }
    },
    methods: {
        showToast(message, type = 'info') {
            if (this.$toast) {
                if (type === 'success') this.$toast.success(message);
                else if (type === 'error') this.$toast.error(message);
                else if (type === 'warning') this.$toast.warning(message);
                else this.$toast.info(message);
            }
        },
        loadData() {
            api.get('/api/admin/nguoi-dung/get-data')
                .then(res => {
                    if (res.data.status) {
                        this.list_nguoi_dung = res.data.data || [];
                    } else {
                        this.showToast(res.data.message || 'Không thể tải danh sách người dùng', 'error');
                    }
                })
                .catch(error => {
                    console.error('Lỗi khi tải danh sách người dùng:', error);
                    this.showToast('Lỗi máy chủ khi tải danh sách người dùng!', 'error');
                });
        },
        resetFilters() {
            this.key_search = '';
            this.filter_hang = '';
            this.filter_status = '';
        },
        formatVND(value) {
            const num = Number(value || 0);
            return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(num);
        },
        formatPhone(phone) {
            if (!phone) return '';
            const cleaned = ('' + phone).replace(/\D/g, '');
            if (cleaned.length === 10) {
                return cleaned.replace(/(\d{4})(\d{3})(\d{3})/, '$1 $2 $3');
            }
            return phone;
        },
        getInitials(name) {
            if (!name) return 'U';
            const parts = name.trim().split(' ');
            if (parts.length === 1) return parts[0].charAt(0).toUpperCase();
            return (parts[0].charAt(0) + parts[parts.length - 1].charAt(0)).toUpperCase();
        },
        getAvatarColor(name) {
            if (!name) return '#64748B';
            const colors = [
                '#2563EB', '#7C3AED', '#059669', '#D97706',
                '#DC2626', '#DB2777', '#0284C7', '#475569'
            ];
            let hash = 0;
            for (let i = 0; i < name.length; i++) {
                hash = name.charCodeAt(i) + ((hash << 5) - hash);
            }
            return colors[Math.abs(hash) % colors.length];
        },

        // --- Thêm Mới ---
        openModalThem() {
            this.create_user = {
                ho_va_ten: '',
                email: '',
                mat_khau: '',
                so_dien_thoai: '',
                dia_chi: '',
                trang_thai: 1
            };
            if (this.modalThemInstance) {
                this.modalThemInstance.show();
            }
        },
        themMoiNguoiDung() {
            if (!this.create_user.ho_va_ten.trim()) {
                this.showToast('Vui lòng nhập họ và tên người dùng!', 'warning');
                return;
            }
            if (!this.create_user.email.trim()) {
                this.showToast('Vui lòng nhập địa chỉ email!', 'warning');
                return;
            }
            if (!this.create_user.mat_khau || this.create_user.mat_khau.length < 6) {
                this.showToast('Mật khẩu phải có ít nhất 6 ký tự!', 'warning');
                return;
            }

            api.post('/api/admin/nguoi-dung/store', this.create_user)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(res.data.message || 'Thêm mới người dùng thành công!', 'success');
                        this.loadData();
                        if (this.modalThemInstance) this.modalThemInstance.hide();
                    } else {
                        this.showToast(res.data.message || 'Thêm người dùng thất bại!', 'error');
                    }
                })
                .catch(error => {
                    console.error(error);
                    let msg = 'Có lỗi xảy ra khi thêm người dùng!';
                    if (error.response && error.response.data) {
                        if (error.response.data.errors) {
                            const errs = error.response.data.errors;
                            const firstKey = Object.keys(errs)[0];
                            msg = errs[firstKey][0];
                        } else if (error.response.data.message) {
                            msg = error.response.data.message;
                        }
                    }
                    this.showToast(msg, 'error');
                });
        },

        // --- Cập Nhật ---
        openModalSua(user) {
            this.update_user = {
                id: user.id || user.ma_nguoi_dung,
                ma_nguoi_dung: user.id || user.ma_nguoi_dung,
                ho_va_ten: user.ho_va_ten || user.ho_ten || '',
                email: user.email || '',
                mat_khau: '',
                so_dien_thoai: user.so_dien_thoai || '',
                dia_chi: user.dia_chi || '',
                trang_thai: (user.trang_thai == 1 || user.trang_thai === 'hoat_dong') ? 1 : 0
            };
            if (this.modalSuaInstance) {
                this.modalSuaInstance.show();
            }
        },
        capNhatNguoiDung() {
            if (!this.update_user.ho_va_ten.trim()) {
                this.showToast('Vui lòng nhập họ và tên người dùng!', 'warning');
                return;
            }
            if (!this.update_user.email.trim()) {
                this.showToast('Vui lòng nhập địa chỉ email!', 'warning');
                return;
            }

            api.post('/api/admin/nguoi-dung/update', this.update_user)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(res.data.message || 'Cập nhật người dùng thành công!', 'success');
                        this.loadData();
                        if (this.modalSuaInstance) this.modalSuaInstance.hide();
                    } else {
                        this.showToast(res.data.message || 'Cập nhật thất bại!', 'error');
                    }
                })
                .catch(error => {
                    console.error(error);
                    let msg = 'Có lỗi xảy ra khi cập nhật!';
                    if (error.response && error.response.data) {
                        if (error.response.data.errors) {
                            const errs = error.response.data.errors;
                            const firstKey = Object.keys(errs)[0];
                            msg = errs[firstKey][0];
                        } else if (error.response.data.message) {
                            msg = error.response.data.message;
                        }
                    }
                    this.showToast(msg, 'error');
                });
        },

        // --- Xóa ---
        openModalXoa(user) {
            this.delete_user = {
                id: user.id || user.ma_nguoi_dung,
                ma_nguoi_dung: user.id || user.ma_nguoi_dung,
                ho_va_ten: user.ho_va_ten || user.ho_ten,
                ho_ten: user.ho_va_ten || user.ho_ten,
                email: user.email
            };
            if (this.modalXoaInstance) {
                this.modalXoaInstance.show();
            }
        },
        xoaNguoiDung() {
            api.post('/api/admin/nguoi-dung/delete', { id: this.delete_user.id })
                .then(res => {
                    if (res.data.status) {
                        this.showToast(res.data.message || 'Xóa người dùng thành công!', 'success');
                        this.loadData();
                        if (this.modalXoaInstance) this.modalXoaInstance.hide();
                    } else {
                        this.showToast(res.data.message || 'Xóa thất bại!', 'error');
                    }
                })
                .catch(error => {
                    console.error(error);
                    let msg = 'Có lỗi xảy ra khi xóa người dùng!';
                    if (error.response && error.response.data) {
                        if (error.response.data.errors) {
                            const errs = error.response.data.errors;
                            const firstKey = Object.keys(errs)[0];
                            msg = errs[firstKey][0];
                        } else if (error.response.data.message) {
                            msg = error.response.data.message;
                        }
                    }
                    this.showToast(msg, 'error');
                });
        },

        // --- Đổi trạng thái ---
        changeStatus(user) {
            api.post('/api/admin/nguoi-dung/change-status', { id: user.id || user.ma_nguoi_dung })
                .then(res => {
                    if (res.data.status) {
                        this.showToast(res.data.message || 'Đổi trạng thái thành công!', 'success');
                        this.loadData();
                    } else {
                        this.showToast(res.data.message || 'Đổi trạng thái thất bại!', 'error');
                    }
                })
                .catch(error => {
                    console.error(error);
                    this.showToast('Không thể kết nối đến máy chủ!', 'error');
                });
        },

        // --- Xuất CSV ---
        xuatDanhSach() {
            this.is_exporting = true;
            try {
                const dataRows = this.list_nguoi_dung_loc && this.list_nguoi_dung_loc.length > 0 ? this.list_nguoi_dung_loc : this.list_nguoi_dung;
                if (!dataRows || dataRows.length === 0) {
                    this.showToast('Không có dữ liệu người dùng để xuất file!', 'warning');
                    return;
                }

                let csvContent = '\uFEFF';
                csvContent += 'STT,Ho va Ten,Email,So Dien Thoai,Hang Thanh Vien,Tong Chi Tieu (VND),So Don Dat,Trang Thai\n';

                dataRows.forEach((item, index) => {
                    const row = [
                        index + 1,
                        `"${(item.ho_va_ten || item.ho_ten || '').replace(/"/g, '""')}"`,
                        `"${(item.email || '').replace(/"/g, '""')}"`,
                        `"${(item.so_dien_thoai || '').replace(/"/g, '""')}"`,
                        `"${(item.ten_hang || 'Đồng').replace(/"/g, '""')}"`,
                        item.tong_chi_tieu || 0,
                        item.so_don_dat || 0,
                        (item.trang_thai == 1 || item.trang_thai === 'hoat_dong') ? 'Hoạt động' : 'Tạm khóa'
                    ];
                    csvContent += row.join(',') + '\n';
                });

                const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.setAttribute('href', url);
                link.setAttribute('download', `danh_sach_nguoi_dung_${new Date().toISOString().slice(0, 10)}.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

                this.showToast('Xuất file CSV danh sách người dùng thành công!', 'success');
            } catch (err) {
                console.error('Lỗi xuất CSV:', err);
                this.showToast('Lỗi khi xuất file CSV!', 'error');
            } finally {
                this.is_exporting = false;
            }
        }
    }
};
</script>

<style scoped>
.user-management-page {
    background-color: #F8FAFC;
    min-height: 100vh;
}

.font-28 { font-size: 28px !important; }
.font-24 { font-size: 24px !important; }
.font-22 { font-size: 22px !important; }
.font-18 { font-size: 18px !important; }
.font-16 { font-size: 16px !important; }
.font-15 { font-size: 15px !important; }
.font-14 { font-size: 14px !important; }
.font-13 { font-size: 13px !important; }
.font-12 { font-size: 12px !important; }
.font-11 { font-size: 11px !important; }
.font-10 { font-size: 10px !important; }

.font-mono {
    font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, Courier, monospace;
}

.pulse-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #0284C7;
    display: inline-block;
    box-shadow: 0 0 0 0 rgba(2, 132, 199, 0.7);
    animation: pulseCyan 2s infinite;
}

@keyframes pulseCyan {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(2, 132, 199, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(2, 132, 199, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(2, 132, 199, 0); }
}

.shadow-xs { box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05); }
.shadow-2xs { box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04); }

.user-avatar-wrap {
    width: 38px;
    height: 38px;
}

.user-avatar-img,
.user-avatar-fallback {
    width: 38px;
    height: 38px;
}

/* 2 Nút Icon Tròn 32x32px Chuẩn theo ChucVu/index.vue */
.btn-action-pill {
    width: 32px;
    height: 32px;
    min-width: 32px;
    min-height: 32px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50% !important;
    line-height: 1;
    flex-shrink: 0;
    transition: all 0.15s ease-in-out;
}
.btn-action-pill:hover:not(:disabled) {
    transform: translateY(-1px);
}
.btn-action-pill:disabled {
    opacity: 0.45;
    cursor: not-allowed;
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

.icon-round {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.tier-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

.p-2-5 { padding: 10px; }
.gap-1-5 { gap: 6px; }
.gap-2-5 { gap: 10px; }
.tracking-wider { letter-spacing: 0.05em; }
.tracking-wide { letter-spacing: 0.025em; }

.table-row-hover:hover {
    background-color: #F8FAFC;
}
</style>
