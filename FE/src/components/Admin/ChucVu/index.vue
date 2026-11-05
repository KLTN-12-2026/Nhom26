<template>
    <div class="chuc-vu-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border border-pink-subtle" style="background-color: #E7E9EB;">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #242424;">ROLE & HIERARCHY MANAGEMENT</span>
                </div>
                <h2 class="page-title fw-bold text-dark mb-1 font-24">
                    Quản Lý Vai Trò &amp; Chức Vụ Hệ Thống
                </h2>
                <p class="text-muted font-13 mb-0" style="max-width: 860px;">
                    Thiết lập danh mục các chức danh, định nghĩa vai trò điều hành, kiểm soát trạng thái hoạt động và liên kết phân quyền chức năng trong hệ sinh thái SmartTrip Đà Nẵng.
                </p>
            </div>
            
            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" :disabled="is_exporting" @click="xuatDanhSach">
                    <span v-if="is_exporting" class="spinner-border spinner-border-sm text-primary" role="status" aria-hidden="true"></span>
                    <i v-else class="bx bx-download text-primary font-16"></i>
                    <span>{{ is_exporting ? 'Đang Xuất File...' : 'Xuất Danh Sách (CSV)' }}</span>
                </button>
                <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1" @click="openModalThemChucVu">
                    <i class="bx bx-plus font-16"></i>
                    <span>Tạo Chức Vụ Mới</span>
                </button>
            </div>
        </div>

        <!-- 4 KPI Metrics Cards -->
        <div class="row g-3 mb-4">
            <!-- KPI 1: Tổng Vai Trò / Chức Vụ -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG CHỨC VỤ</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">{{ list_chuc_vu.length }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #E7E9EB; color: #242424;">
                                    Định nghĩa RBAC
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E7E9EB; width: 44px; height: 44px;">
                            <i class="bx bx-id-card font-22" style="color: #242424;"></i>
                        </div>
                    </div>
                    <div class="font-11 text-muted border-top pt-2">
                        Cơ cấu thẩm quyền vận hành sàn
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
                                <span class="font-28 fw-bold text-dark">{{ list_chuc_vu.filter(c => c.trang_thai == 1).length }}</span>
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
                        Đang áp dụng phân quyền
                    </div>
                </div>
            </div>

            <!-- KPI 3: Tạm Ngưng -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TẠM NGƯNG</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-danger">{{ list_chuc_vu.filter(c => c.trang_thai == 0).length }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #FEE2E2; color: #DC2626;">
                                    Tạm khóa
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF2F2; width: 44px; height: 44px;">
                            <i class="bx bx-lock-alt font-22 text-danger"></i>
                        </div>
                    </div>
                    <div class="font-11 text-muted border-top pt-2">
                        Chức danh chưa kích hoạt
                    </div>
                </div>
            </div>

            <!-- KPI 4: Nhân Sự Quản Trị Trực Thuộc -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">NHÂN SỰ ĐÃ GÁN</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold" style="color: #0284C7;">{{ totalNhanSu }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #E0F2FE; color: #0284C7;">
                                    Cán bộ
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #EFF6FF; width: 44px; height: 44px;">
                            <i class="bx bx-group font-22" style="color: #0284C7;"></i>
                        </div>
                    </div>
                    <div class="font-11 text-muted border-top pt-2">
                        Đang làm việc trên hệ thống
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="card border-0 rounded-4 shadow-xs bg-white mb-4 p-3">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-6">
                    <div class="search-input-box position-relative">
                        <i class="bx bx-search position-absolute top-50 translate-middle-y text-muted font-16" style="left: 14px;"></i>
                        <input 
                            type="text" 
                            class="form-control form-control-sm rounded-pill ps-5 pe-3 font-12 bg-light border-light-subtle" 
                            placeholder="Tìm kiếm tên chức vụ, mô tả trách nhiệm..."
                            v-model="key_search"
                        />
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <select class="form-select form-select-sm rounded-3 font-12 bg-light border-light-subtle" v-model="filter_status">
                        <option value="">-- Tất cả trạng thái --</option>
                        <option value="1">Đang hoạt động</option>
                        <option value="0">Tạm ngưng</option>
                    </select>
                </div>

                <div class="col-6 col-md-3 text-end d-flex align-items-center justify-content-end gap-2">
                    <span class="font-12 text-muted">Hiển thị: <b>{{ list_chuc_vu_loc.length }} / {{ list_chuc_vu.length }}</b></span>
                    <button class="btn btn-sm btn-icon-round text-muted" @click="resetFilters" title="Làm mới bộ lọc">
                        <i class="bx bx-refresh font-18"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- 1 Bảng Duy Nhất: Master Roles Table (Full Width) -->
        <div class="card border-0 rounded-4 shadow-xs bg-white overflow-hidden d-flex flex-column justify-content-between mb-4">
            <div>
                <!-- Table Header Bar -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 px-4 border-bottom bg-white">
                    <div>
                        <h6 class="fw-bold text-dark font-14 mb-0.5">Danh Sách Vai Trò &amp; Chức Vụ Quản Trị</h6>
                        <small class="text-muted font-11">Bảng thực thể chức vụ, quy định phạm vi thẩm quyền và trạng thái phân quyền RBAC</small>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 chuc-vu-table">
                        <thead style="background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                            <tr class="font-11 text-muted text-uppercase tracking-wide">
                                <th class="ps-4 py-3" style="width: 10%;">#</th>
                                <th class="py-3" style="width: 25%;">TÊN CHỨC VỤ</th>
                                <th class="py-3" style="width: 20%;">MÔ TẢ</th>
                                <th class="py-3 text-center" style="width: 10%;">TRẠNG THÁI</th>
                                <th class="py-3 pe-4 text-center" style="width: 12%;">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(chucVu, index) in list_chuc_vu_loc" :key="chucVu.ma_chuc_vu || chucVu.id" class="table-row-hover">
                                <!-- Col 1: # (STT) -->
                                <td class="ps-4 py-3 align-middle fw-bold text-muted font-12">
                                    {{ index + 1 }}
                                </td>

                                <!-- Col 2: TÊN CHỨC VỤ -->
                                <td class="py-3 align-middle">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge rounded-pill font-11 fw-bold px-3 py-1-5 d-inline-flex align-items-center gap-1 shadow-xs"
                                            :style="getRoleBadgeStyle(chucVu.ten_chuc_vu)">
                                            <i class="bx bx-shield font-13"></i> {{ chucVu.ten_chuc_vu }}
                                        </span>
                                        <span v-if="chucVu.so_nhan_su > 0" class="badge rounded-pill bg-light text-secondary font-10 border px-2 py-0.5" title="Số lượng nhân sự đang giữ vai trò này">
                                            <i class="bx bx-user me-0.5"></i>{{ chucVu.so_nhan_su }} nhân sự
                                        </span>
                                    </div>
                                </td>

                                <!-- Col 3: MÔ TẢ -->
                                <td class="py-3 align-middle">
                                    <span class="font-12 text-secondary text-truncate-2" :title="chucVu.mo_ta">
                                        {{ chucVu.mo_ta || 'Chưa có mô tả cho chức vụ này' }}
                                    </span>
                                </td>

                                <!-- Col 4: TRẠNG THÁI -->
                                <td class="py-3 text-center align-middle">
                                    <button @click="changeStatus(chucVu)" v-if="chucVu.trang_thai == 1"
                                        class="btn btn-sm btn-success rounded-pill px-3 font-11 fw-semibold shadow-2xs"
                                        :title="chucVu.ma_chuc_vu == 1 ? 'Không thể tạm ngưng Super Admin' : 'Nhấp để tạm ngưng'">
                                        Hoạt động
                                    </button>
                                    <button @click="changeStatus(chucVu)" v-else
                                        class="btn btn-sm btn-secondary rounded-pill px-3 font-11 fw-semibold shadow-2xs"
                                        title="Nhấp để kích hoạt lại">
                                        Tạm ngưng
                                    </button>
                                </td>

                                <!-- Col 5: THAO TÁC (Chỉ icon theo yêu cầu) -->
                                <td class="py-3 pe-4 text-end align-middle text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                        <!-- Phân Quyền (Link tới trang phân quyền) -->
                                        <router-link :to="{ path: '/admin/phan-quyen', query: { id_quyen: chucVu.ma_chuc_vu || chucVu.id } }"
                                            class="btn btn-sm btn-outline-secondary rounded-circle btn-action-pill shadow-2xs"
                                            title="Phân quyền cho chức vụ này">
                                            <i class="bx bx-shield-quarter font-14"></i>
                                        </router-link>

                                        <!-- Sửa -->
                                        <button class="btn btn-sm btn-outline-primary rounded-circle btn-action-pill shadow-2xs"
                                            @click="openModalSuaChucVu(chucVu)" title="Chỉnh sửa chức vụ">
                                            <i class="bx bx-edit font-14"></i>
                                        </button>

                                        <!-- Xóa -->
                                        <button class="btn btn-sm btn-outline-danger rounded-circle btn-action-pill shadow-2xs"
                                            @click="openModalXoaChucVu(chucVu)" title="Xóa chức vụ"
                                            :disabled="chucVu.ma_chuc_vu == 1">
                                            <i class="bx bx-trash font-14"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="list_chuc_vu_loc.length === 0">
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bx bx-search-alt fs-2 d-block mb-2 text-secondary"></i>
                                    Không tìm thấy chức vụ nào phù hợp với điều kiện tìm kiếm!
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Table Bottom Pagination -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 p-3 px-4 border-top font-12">
                <div class="text-muted">
                    Hiển thị <b>{{ list_chuc_vu_loc.length }}</b> trên tổng số <b>{{ list_chuc_vu.length }}</b> chức vụ quản trị
                </div>
                <div class="text-muted font-11">
                    Cập nhật thời gian thực từ cơ sở dữ liệu <code>chuc_vus</code>
                </div>
            </div>
        </div>

        <!-- MODAL: THÊM MỚI CHỨC VỤ -->
        <div class="modal fade" id="modalThemChucVu" tabindex="-1" aria-hidden="true" ref="modalThemChucVu">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom p-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round bg-pink-subtle text-pink">
                                <i class="bx bx-plus font-20"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark font-16 mb-0">Thêm Mới Chức Vụ</h5>
                                <small class="text-muted font-11">Định nghĩa vai trò người dùng trong hệ sinh thái SmartTrip</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13">
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Tên Chức Vụ <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                class="form-control rounded-3 font-13" 
                                v-model="create_chuc_vu.ten_chuc_vu" 
                                placeholder="VD: kiem_duyet_tour, quan_ly_voucher..." 
                                required
                            />
                            <small class="text-muted font-11">Định dạng chữ thường hoặc snake_case theo chuẩn phân quyền hệ thống.</small>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Mô Tả Chức Vụ</label>
                            <textarea 
                                class="form-control rounded-3 font-13" 
                                rows="3" 
                                v-model="create_chuc_vu.mo_ta" 
                                placeholder="Mô tả phạm vi quyền hạn và trách nhiệm của vị trí..."
                            ></textarea>
                        </div>
                        <div>
                            <label class="fw-bold mb-1">Trạng Thái Hoạt Động</label>
                            <select class="form-select rounded-3 font-13" v-model="create_chuc_vu.trang_thai">
                                <option :value="1">Hoạt động</option>
                                <option :value="0">Tạm ngưng</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 font-13" data-bs-dismiss="modal">Hủy bỏ</button>
                        <button type="button" class="btn btn-pink-gradient text-white rounded-pill px-4 font-13 fw-bold shadow-sm" @click="themMoiChucVu">
                            Tạo Chức Vụ
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL: CẬP NHẬT / SỬA CHỨC VỤ -->
        <div class="modal fade" id="modalSuaChucVu" tabindex="-1" aria-hidden="true" ref="modalSuaChucVu">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom p-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round bg-primary-subtle text-primary">
                                <i class="bx bx-edit font-20"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark font-16 mb-0">Cập Nhật Thông Tin Chức Vụ</h5>
                                <small class="text-muted font-11">Chỉnh sửa tên gọi, mô tả và trạng thái phân quyền</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13">
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Tên Chức Vụ <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                class="form-control rounded-3 font-13" 
                                v-model="update_chuc_vu.ten_chuc_vu" 
                                placeholder="Nhập tên chức vụ..." 
                                required
                            />
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Mô Tả Chức Vụ</label>
                            <textarea 
                                class="form-control rounded-3 font-13" 
                                rows="3" 
                                v-model="update_chuc_vu.mo_ta" 
                                placeholder="Mô tả phạm vi quyền hạn và trách nhiệm của vị trí..."
                            ></textarea>
                        </div>
                        <div>
                            <label class="fw-bold mb-1">Trạng Thái Hoạt Động</label>
                            <select class="form-select rounded-3 font-13" v-model="update_chuc_vu.trang_thai">
                                <option :value="1">Hoạt động</option>
                                <option :value="0">Tạm ngưng</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 font-13" data-bs-dismiss="modal">Hủy bỏ</button>
                        <button type="button" class="btn btn-pink-gradient text-white rounded-pill px-4 font-13 fw-bold shadow-sm" @click="capNhatChucVu">
                            Lưu Thay Đổi
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL: XÁC NHẬN XÓA CHỨC VỤ -->
        <div class="modal fade" id="modalXoaChucVu" tabindex="-1" aria-hidden="true" ref="modalXoaChucVu">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom p-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round bg-danger-subtle text-danger">
                                <i class="bx bx-trash font-20"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark font-16 mb-0">Xác Nhận Xóa Chức Vụ</h5>
                                <small class="text-muted font-11">Thao tác chuyển chức vụ sang trạng thái xóa mềm</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13">
                        <p class="text-muted mb-2">
                            Bạn có chắc chắn muốn xóa chức vụ sau khỏi hệ thống?
                        </p>
                        <div class="p-3 bg-light rounded-3 mb-3 border">
                            <div class="fw-bold text-dark font-14">{{ delete_chuc_vu.ten_chuc_vu }}</div>
                            <div class="text-muted font-12">{{ delete_chuc_vu.mo_ta || 'Không có mô tả' }}</div>
                        </div>
                        <div class="alert alert-warning font-12 mb-0 d-flex align-items-center gap-2">
                            <i class="bx bx-error font-18 text-warning flex-shrink-0"></i>
                            <span>Lưu ý: Mọi tài khoản nhân sự đang thuộc chức vụ này cần được phân bổ lại vai trò mới trước khi xóa.</span>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 font-13" data-bs-dismiss="modal">Hủy bỏ</button>
                        <button type="button" class="btn btn-danger rounded-pill px-4 font-13 fw-bold shadow-sm" @click="xoaChucVu">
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
    name: 'QuanLyChucVuComponent',
    data() {
        return {
            is_exporting: false,
            key_search: '',
            filter_status: '',
            list_chuc_vu: [],

            create_chuc_vu: {
                ten_chuc_vu: '',
                mo_ta: '',
                trang_thai: 1
            },
            update_chuc_vu: {
                id: '',
                ma_chuc_vu: '',
                ten_chuc_vu: '',
                mo_ta: '',
                trang_thai: 1
            },
            delete_chuc_vu: {
                id: '',
                ma_chuc_vu: '',
                ten_chuc_vu: '',
                mo_ta: ''
            },

            modalThemInstance: null,
            modalSuaInstance: null,
            modalXoaInstance: null
        };
    },
    computed: {
        totalNhanSu() {
            return this.list_chuc_vu.reduce((sum, c) => sum + Number(c.so_nhan_su || 0), 0);
        },
        list_chuc_vu_loc() {
            let result = this.list_chuc_vu || [];

            if (this.filter_status !== '') {
                result = result.filter(item => String(item.trang_thai) === String(this.filter_status));
            }

            if (this.key_search) {
                const kw = this.key_search.toLowerCase().trim();
                result = result.filter(item =>
                    (item.ten_chuc_vu && String(item.ten_chuc_vu).toLowerCase().includes(kw)) ||
                    (item.mo_ta && String(item.mo_ta).toLowerCase().includes(kw))
                );
            }

            return result;
        }
    },
    mounted() {
        this.loadData();

        if (window.bootstrap) {
            if (this.$refs.modalThemChucVu) {
                this.modalThemInstance = new window.bootstrap.Modal(this.$refs.modalThemChucVu);
            }
            if (this.$refs.modalSuaChucVu) {
                this.modalSuaInstance = new window.bootstrap.Modal(this.$refs.modalSuaChucVu);
            }
            if (this.$refs.modalXoaChucVu) {
                this.modalXoaInstance = new window.bootstrap.Modal(this.$refs.modalXoaChucVu);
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
            api.get('/api/admin/chuc-vu/get-data')
                .then(res => {
                    if (res.data.status) {
                        this.list_chuc_vu = res.data.data || [];
                    } else {
                        this.showToast(res.data.message || 'Không thể tải danh sách chức vụ', 'error');
                    }
                })
                .catch(error => {
                    console.error('Lỗi khi tải danh sách chức vụ:', error);
                    this.showToast('Lỗi máy chủ khi tải danh sách chức vụ!', 'error');
                });
        },
        getRoleBadgeStyle(roleName) {
            if (!roleName) {
                return { backgroundColor: '#64748B', color: '#FFFFFF' };
            }
            const colors = [
                '#242424', '#7C3AED', '#0284C7', '#059669',
                '#D97706', '#DC2626', '#DB2777', '#4F46E5',
                '#0891B2', '#475569', '#16A34A', '#EA580C',
                '#9333EA', '#2563EB'
            ];
            let hash = 0;
            for (let i = 0; i < roleName.length; i++) {
                hash = roleName.charCodeAt(i) + ((hash << 5) - hash);
            }
            const color = colors[Math.abs(hash) % colors.length];
            return { backgroundColor: color, color: '#FFFFFF' };
        },
        resetFilters() {
            this.key_search = '';
            this.filter_status = '';
        },
        openModalThemChucVu() {
            this.create_chuc_vu = {
                ten_chuc_vu: '',
                mo_ta: '',
                trang_thai: 1
            };
            if (this.modalThemInstance) {
                this.modalThemInstance.show();
            }
        },
        themMoiChucVu() {
            if (!this.create_chuc_vu.ten_chuc_vu.trim()) {
                this.showToast('Vui lòng nhập tên chức vụ!', 'warning');
                return;
            }

            api.post('/api/admin/chuc-vu/store', this.create_chuc_vu)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(res.data.message || 'Tạo chức vụ thành công!', 'success');
                        this.loadData();
                        this.create_chuc_vu = { ten_chuc_vu: '', mo_ta: '', trang_thai: 1 };
                        if (this.modalThemInstance) this.modalThemInstance.hide();
                    } else {
                        this.showToast(res.data.message || 'Tạo chức vụ thất bại!', 'error');
                    }
                })
                .catch(error => {
                    console.error(error);
                    let msg = 'Có lỗi xảy ra khi tạo chức vụ!';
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
        openModalSuaChucVu(chucVu) {
            this.update_chuc_vu = {
                id: chucVu.ma_chuc_vu || chucVu.id,
                ma_chuc_vu: chucVu.ma_chuc_vu || chucVu.id,
                ten_chuc_vu: chucVu.ten_chuc_vu,
                mo_ta: chucVu.mo_ta || '',
                trang_thai: chucVu.trang_thai ?? 1
            };
            if (this.modalSuaInstance) {
                this.modalSuaInstance.show();
            }
        },
        capNhatChucVu() {
            if (!this.update_chuc_vu.ten_chuc_vu.trim()) {
                this.showToast('Vui lòng nhập tên chức vụ!', 'warning');
                return;
            }

            api.post('/api/admin/chuc-vu/update', this.update_chuc_vu)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(res.data.message || 'Cập nhật chức vụ thành công!', 'success');
                        this.loadData();
                        if (this.modalSuaInstance) this.modalSuaInstance.hide();
                    } else {
                        this.showToast(res.data.message || 'Cập nhật thất bại!', 'error');
                    }
                })
                .catch(error => {
                    console.error(error);
                    let msg = 'Có lỗi xảy ra!';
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
        openModalXoaChucVu(chucVu) {
            if (chucVu.ma_chuc_vu == 1) {
                this.showToast('Không thể xóa chức vụ Quản trị viên tối cao (quan_tri_vien)!', 'warning');
                return;
            }
            this.delete_chuc_vu = {
                id: chucVu.ma_chuc_vu || chucVu.id,
                ma_chuc_vu: chucVu.ma_chuc_vu || chucVu.id,
                ten_chuc_vu: chucVu.ten_chuc_vu,
                mo_ta: chucVu.mo_ta
            };
            if (this.modalXoaInstance) {
                this.modalXoaInstance.show();
            }
        },
        xoaChucVu() {
            api.post('/api/admin/chuc-vu/delete', this.delete_chuc_vu)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(res.data.message || 'Xóa chức vụ thành công!', 'success');
                        this.loadData();
                        if (this.modalXoaInstance) this.modalXoaInstance.hide();
                    } else {
                        this.showToast(res.data.message || 'Xóa thất bại!', 'error');
                    }
                })
                .catch(error => {
                    console.error(error);
                    let msg = 'Có lỗi xảy ra!';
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
        changeStatus(chucVu) {
            if (chucVu.ma_chuc_vu == 1 && chucVu.trang_thai == 1) {
                this.showToast('Không thể tạm ngưng chức vụ Quản trị viên tối cao (quan_tri_vien)!', 'warning');
                return;
            }
            api.post('/api/admin/chuc-vu/change-status', { id: chucVu.ma_chuc_vu || chucVu.id })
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
        xuatDanhSach() {
            this.is_exporting = true;
            try {
                const dataRows = this.list_chuc_vu_loc && this.list_chuc_vu_loc.length > 0 ? this.list_chuc_vu_loc : this.list_chuc_vu;
                if (!dataRows || dataRows.length === 0) {
                    this.showToast('Không có dữ liệu chức vụ để xuất file!', 'warning');
                    return;
                }

                const headers = ['STT', 'Mã Chức Vụ', 'Tên Chức Vụ', 'Mô Tả', 'Số Nhân Sự', 'Trạng Thái'];
                const csvRows = [headers.join(',')];

                dataRows.forEach((item, idx) => {
                    const stt = idx + 1;
                    const ma = `"CV${String(item.ma_chuc_vu || item.id || '').padStart(2, '0')}"`;
                    const ten = `"${(item.ten_chuc_vu || '').replace(/"/g, '""')}"`;
                    const moTa = `"${(item.mo_ta || '').replace(/"/g, '""')}"`;
                    const nhanSu = item.so_nhan_su || 0;
                    const trangThai = item.trang_thai == 1 ? '"Đang hoạt động"' : '"Tạm ngưng"';

                    csvRows.push([stt, ma, ten, moTa, nhanSu, trangThai].join(','));
                });

                const csvContent = '\uFEFF' + csvRows.join('\r\n');
                const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                const url = window.URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;

                const now = new Date();
                const timeStr = `${now.getFullYear()}_${String(now.getMonth() + 1).padStart(2, '0')}_${String(now.getDate()).padStart(2, '0')}`;
                link.setAttribute('download', `danh_sach_chuc_vu_${timeStr}.csv`);

                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                window.URL.revokeObjectURL(url);

                this.showToast('Xuất danh sách chức vụ thành công!', 'success');
            } catch (err) {
                console.error('Lỗi khi xuất file:', err);
                this.showToast('Có lỗi xảy ra khi xuất file!', 'error');
            } finally {
                this.is_exporting = false;
            }
        }
    }
};
</script>

<style scoped>
.chuc-vu-page {
    background-color: #F8FAFC;
    min-height: 100vh;
}

/* Colors & Buttons in Pure Black (#242424) & Pure White (#E7E9EB) */
.border-pink-subtle {
    border-color: rgba(36, 36, 36, 0.15) !important;
}

.text-pink {
    color: #242424 !important;
}

.bg-pink-subtle {
    background-color: #E7E9EB !important;
}

.btn-pink-gradient {
    background: linear-gradient(135deg, #242424 0%, #383838 100%);
    color: #E7E9EB !important;
    border: 1px solid #242424;
    transition: all 0.2s ease;
}
.btn-pink-gradient:hover {
    background: #383838;
    color: #FFFFFF !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(36, 36, 36, 0.25);
}

.pulse-dot-pink {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background-color: #242424;
    display: inline-block;
    box-shadow: 0 0 0 2px rgba(36, 36, 36, 0.2);
}

.kpi-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border-color: #E2E8F0 !important;
}
.kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.chuc-vu-table th {
    font-weight: 600;
}
.table-row-hover:hover {
    background-color: #F8FAFC;
}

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

.shadow-xs {
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}
.shadow-2xs {
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
}

.font-10 { font-size: 10px !important; }
.font-11 { font-size: 11px !important; }
.font-12 { font-size: 12px !important; }
.font-13 { font-size: 13px !important; }
.font-14 { font-size: 14px !important; }
.font-16 { font-size: 16px !important; }
.font-18 { font-size: 18px !important; }
.font-20 { font-size: 20px !important; }
.font-22 { font-size: 22px !important; }
.font-24 { font-size: 24px !important; }
.font-28 { font-size: 28px !important; }

.py-1-5 { padding-top: 6px !important; padding-bottom: 6px !important; }
.tracking-wider { letter-spacing: 0.05em; }

.text-truncate-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
