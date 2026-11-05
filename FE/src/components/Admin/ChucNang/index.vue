<template>
    <div class="chuc-nang-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border border-pink-subtle" style="background-color: #E7E9EB;">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #242424;">FUNCTION & PERMISSION CATALOG</span>
                </div>
                <h2 class="page-title fw-bold text-dark mb-1 font-24">
                    Quản Lý Danh Mục Chức Năng Hệ Thống
                </h2>
                <p class="text-muted font-13 mb-0" style="max-width: 860px;">
                    Khai báo, giám sát thực thể chức năng hệ thống, quản lý danh mục phân quyền và trạng thái khả dụng của các tính năng trong hệ sinh thái SmartTrip Đà Nẵng.
                </p>
            </div>
            
            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" :disabled="is_exporting" @click="xuatDanhSach">
                    <span v-if="is_exporting" class="spinner-border spinner-border-sm text-primary" role="status" aria-hidden="true"></span>
                    <i v-else class="bx bx-download text-primary font-16"></i>
                    <span>{{ is_exporting ? 'Đang Xuất File...' : 'Xuất Danh Sách (CSV)' }}</span>
                </button>
                <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1" @click="openModalThemChucNang">
                    <i class="bx bx-plus font-16"></i>
                    <span>Tạo Chức Năng Mới</span>
                </button>
            </div>
        </div>

        <!-- 4 KPI Metrics Cards -->
        <div class="row g-3 mb-4">
            <!-- KPI 1: Tổng Chức Năng -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG CHỨC NĂNG</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">{{ list_chuc_nang.length }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #E7E9EB; color: #242424;">
                                    Định nghĩa RBAC
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E7E9EB; width: 44px; height: 44px;">
                            <i class="bx bx-grid-alt font-22" style="color: #242424;"></i>
                        </div>
                    </div>
                    <div class="font-11 text-muted border-top pt-2">
                        Tính năng lõi toàn sàn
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
                                <span class="font-28 fw-bold text-dark">{{ list_chuc_nang.filter(c => c.trang_thai == 1).length }}</span>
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
                        Đang áp dụng cấp quyền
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
                                <span class="font-28 fw-bold text-danger">{{ list_chuc_nang.filter(c => c.trang_thai == 0).length }}</span>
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
                        Tính năng đang bảo trì
                    </div>
                </div>
            </div>

            <!-- KPI 4: Nhóm Module Nghiệp Vụ -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">NHÓM MODULE</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold" style="color: #7C3AED;">{{ totalModules }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #F5F3FF; color: #7C3AED;">
                                    Phân nhóm
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #F5F3FF; width: 44px; height: 44px;">
                            <i class="bx bx-folder font-22" style="color: #7C3AED;"></i>
                        </div>
                    </div>
                    <div class="font-11 text-muted border-top pt-2">
                        Hạng mục nghiệp vụ hệ thống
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
                            placeholder="Tìm kiếm tên chức năng, nhóm module, mô tả..."
                            v-model="key_search"
                        />
                    </div>
                </div>

                <div class="col-6 col-md-3">
                    <select class="form-select form-select-sm rounded-3 font-12 bg-light border-light-subtle" v-model="filter_module">
                        <option value="">-- Tất cả nhóm module --</option>
                        <option v-for="mod in list_modules" :key="mod" :value="mod">{{ formatModuleName(mod) }}</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <select class="form-select form-select-sm rounded-3 font-12 bg-light border-light-subtle" v-model="filter_status">
                        <option value="">-- Tất cả trạng thái --</option>
                        <option value="1">Đang hoạt động</option>
                        <option value="0">Tạm ngưng</option>
                    </select>
                </div>

                <div class="col-12 col-md-2 text-end d-flex align-items-center justify-content-end gap-2">
                    <span class="font-12 text-muted">Hiển thị: <b>{{ list_chuc_nang_loc.length }} / {{ list_chuc_nang.length }}</b></span>
                    <button class="btn btn-sm btn-icon-round text-muted" @click="resetFilters" title="Làm mới bộ lọc">
                        <i class="bx bx-refresh font-18"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Master Table Card (Full Width) -->
        <div class="card border-0 rounded-4 shadow-xs bg-white overflow-hidden d-flex flex-column justify-content-between mb-4">
            <div>
                <!-- Table Header Bar -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 px-4 border-bottom bg-white">
                    <div>
                        <h6 class="fw-bold text-dark font-14 mb-0.5">Danh Sách Thực Thể Chức Năng Hệ Thống</h6>
                        <small class="text-muted font-11">Bảng thực thể chức năng cơ sở và định danh nghiệp vụ RBAC</small>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 chuc-nang-table">
                        <thead style="background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                            <tr class="font-11 text-muted text-uppercase tracking-wider">
                                <th class="ps-4 py-3" style="min-width: 100px;">#</th>
                                <th class="py-3" style="min-width: 130px;">TÊN CHỨC NĂNG</th>
                                <th class="py-3" style="min-width: 130px;">NHÓM MODULE</th>
                                <th class="py-3" style="min-width: 320px;">MÔ TẢ CHỨC NĂNG</th>
                                <th class="py-3 pe-4 text-center" style="min-width: 100px;">TRẠNG THÁI</th>
                                <th class="py-3 pe-4 text-end" style="min-width: 120px;">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(chucNang, index) in list_chuc_nang_loc" :key="chucNang.ma_chuc_nang || chucNang.id" class="table-row-hover">
                                <!-- Col 1: # (STT) -->
                                <td class="ps-4 py-3 align-middle fw-bold text-muted font-12">
                                    {{ index + 1 }}
                                </td>

                                <!-- Col 2: TÊN CHỨC NĂNG -->
                                <td class="py-3 align-middle">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge rounded-pill font-11 fw-bold px-3 py-1-5 d-inline-flex align-items-center gap-1 shadow-xs"
                                            :style="getFuncBadgeStyle(chucNang.nhom_chuc_nang)">
                                             {{ chucNang.ten_chuc_nang }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Col 3: NHÓM MODULE -->
                                <td class="py-3 align-middle">
                                    <span class="badge rounded-pill font-11 fw-semibold px-2-5 py-1"
                                        :style="getModuleBadgeStyle(chucNang.nhom_chuc_nang)">
                                        <i class="bx bx-folder-open me-1"></i>{{ formatModuleName(chucNang.nhom_chuc_nang) }}
                                    </span>
                                </td>

                                <!-- Col 4: MÔ TẢ CHỨC NĂNG -->
                                <td class="py-3 align-middle">
                                    <div class="d-flex flex-column gap-1">
                                        <span class="font-12 text-secondary text-truncate-2" :title="chucNang.mo_ta">
                                            {{ chucNang.mo_ta || 'Chưa có mô tả cho chức năng này' }}
                                        </span>
                                        <span v-if="chucNang.duong_dan" class="font-11 text-muted font-monospace text-truncate" style="max-width: 320px;" :title="chucNang.duong_dan">
                                            <i class="bx bx-link me-1"></i>{{ chucNang.duong_dan }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Col 5: TRẠNG THÁI -->
                                <td class="py-3 pe-4 text-center align-middle">
                                    <button @click="changeStatus(chucNang)" v-if="chucNang.trang_thai == 1"
                                        class="btn btn-sm btn-success rounded-pill px-3 font-11 fw-semibold shadow-2xs"
                                        title="Nhấp để tạm ngưng">
                                        Hoạt động
                                    </button>
                                    <button @click="changeStatus(chucNang)" v-else
                                        class="btn btn-sm btn-secondary rounded-pill px-3 font-11 fw-semibold shadow-2xs"
                                        title="Nhấp để kích hoạt lại">
                                        Tạm ngưng
                                    </button>
                                </td>

                                <!-- Col 6: ACTION (Chỉ icon theo chuẩn yêu cầu) -->
                                <td class="py-3 pe-4 text-end align-middle text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                        <!-- Sửa -->
                                        <button class="btn btn-sm btn-outline-primary rounded-circle btn-action-pill shadow-2xs"
                                            @click="openModalSuaChucNang(chucNang)" title="Chỉnh sửa chức năng">
                                            <i class="bx bx-edit font-14"></i>
                                        </button>

                                        <!-- Xóa -->
                                        <button class="btn btn-sm btn-outline-danger rounded-circle btn-action-pill shadow-2xs"
                                            @click="openModalXoaChucNang(chucNang)" title="Xóa chức năng">
                                            <i class="bx bx-trash font-14"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="list_chuc_nang_loc.length === 0">
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bx bx-search-alt fs-2 d-block mb-2 text-secondary"></i>
                                    Không tìm thấy chức năng nào phù hợp với điều kiện tìm kiếm!
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Table Bottom Pagination -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 p-3 px-4 border-top font-12">
                <div class="text-muted">
                    Hiển thị <b>{{ list_chuc_nang_loc.length }}</b> trên tổng số <b>{{ list_chuc_nang.length }}</b> chức năng hệ thống
                </div>
                <div class="text-muted font-11">
                    Cập nhật thời gian thực từ cơ sở dữ liệu <code>chuc_nangs</code>
                </div>
            </div>
        </div>

        <!-- MODAL: THÊM MỚI CHỨC NĂNG -->
        <div class="modal fade" id="modalThemChucNang" tabindex="-1" aria-hidden="true" ref="modalThemChucNang">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom p-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round bg-pink-subtle text-pink">
                                <i class="bx bx-plus font-20"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark font-16 mb-0">Thêm Mới Chức Năng</h5>
                                <small class="text-muted font-11">Khai báo tính năng và phân quyền RBAC</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13">
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Tên Chức Năng <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                class="form-control rounded-3 font-13" 
                                v-model="create_chuc_nang.ten_chuc_nang" 
                                placeholder="VD: quan_ly_tour, duyet_doi_tac..." 
                                required
                            />
                            <small class="text-muted font-11">Định dạng chữ thường hoặc snake_case chuẩn hệ thống.</small>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Nhóm Module <span class="text-danger">*</span></label>
                            <select class="form-select rounded-3 font-13" v-model="create_chuc_nang.nhom_chuc_nang">
                                <option value="nguoi_dung">Người dùng & Phân quyền (nguoi_dung)</option>
                                <option value="tour">Quản lý Tour & Lịch trình (tour)</option>
                                <option value="dia_diem">Điểm đến & POI GIS (dia_diem)</option>
                                <option value="voucher">Voucher & Khuyến mãi (voucher)</option>
                                <option value="danh_gia">Đánh giá & Review (danh_gia)</option>
                                <option value="bao_cao">Báo cáo & Tài chính (bao_cao)</option>
                                <option value="he_thong">Hệ thống & Cấu hình (he_thong)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Đường Dẫn / Route API</label>
                            <input 
                                type="text" 
                                class="form-control rounded-3 font-13 font-monospace" 
                                v-model="create_chuc_nang.duong_dan" 
                                placeholder="VD: /api/admin/tour/..." 
                            />
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Mô Tả Chức Năng</label>
                            <textarea 
                                class="form-control rounded-3 font-13" 
                                rows="3" 
                                v-model="create_chuc_nang.mo_ta" 
                                placeholder="Mô tả phạm vi quyền hạn và trách nhiệm của tính năng..."
                            ></textarea>
                        </div>
                        <div>
                            <label class="fw-bold mb-1">Trạng Thái Hoạt Động</label>
                            <select class="form-select rounded-3 font-13" v-model="create_chuc_nang.trang_thai">
                                <option :value="1">Hoạt động</option>
                                <option :value="0">Tạm ngưng</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 font-13" data-bs-dismiss="modal">Hủy bỏ</button>
                        <button type="button" class="btn btn-pink-gradient text-white rounded-pill px-4 font-13 fw-bold shadow-sm" @click="themMoiChucNang">
                            Tạo Chức Năng
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL: CẬP NHẬT CHỨC NĂNG -->
        <div class="modal fade" id="modalSuaChucNang" tabindex="-1" aria-hidden="true" ref="modalSuaChucNang">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom p-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round bg-primary-subtle text-primary">
                                <i class="bx bx-edit font-20"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark font-16 mb-0">Chỉnh Sửa Chức Năng</h5>
                                <small class="text-muted font-11">Cập nhật thông tin thực thể chức năng</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13">
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Tên Chức Năng <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                class="form-control rounded-3 font-13" 
                                v-model="update_chuc_nang.ten_chuc_nang" 
                                placeholder="Nhập tên chức năng..." 
                                required
                            />
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Nhóm Module <span class="text-danger">*</span></label>
                            <select class="form-select rounded-3 font-13" v-model="update_chuc_nang.nhom_chuc_nang">
                                <option value="nguoi_dung">Người dùng & Phân quyền (nguoi_dung)</option>
                                <option value="tour">Quản lý Tour & Lịch trình (tour)</option>
                                <option value="dia_diem">Điểm đến & POI GIS (dia_diem)</option>
                                <option value="voucher">Voucher & Khuyến mãi (voucher)</option>
                                <option value="danh_gia">Đánh giá & Review (danh_gia)</option>
                                <option value="bao_cao">Báo cáo & Tài chính (bao_cao)</option>
                                <option value="he_thong">Hệ thống & Cấu hình (he_thong)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Đường Dẫn / Route API</label>
                            <input 
                                type="text" 
                                class="form-control rounded-3 font-13 font-monospace" 
                                v-model="update_chuc_nang.duong_dan" 
                                placeholder="VD: /api/admin/tour/..." 
                            />
                        </div>
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Mô Tả Chức Năng</label>
                            <textarea 
                                class="form-control rounded-3 font-13" 
                                rows="3" 
                                v-model="update_chuc_nang.mo_ta" 
                                placeholder="Mô tả phạm vi quyền hạn và trách nhiệm của tính năng..."
                            ></textarea>
                        </div>
                        <div>
                            <label class="fw-bold mb-1">Trạng Thái Hoạt Động</label>
                            <select class="form-select rounded-3 font-13" v-model="update_chuc_nang.trang_thai">
                                <option :value="1">Hoạt động</option>
                                <option :value="0">Tạm ngưng</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 font-13" data-bs-dismiss="modal">Hủy bỏ</button>
                        <button type="button" class="btn btn-pink-gradient text-white rounded-pill px-4 font-13 fw-bold shadow-sm" @click="capNhatChucNang">
                            Lưu Thay Đổi
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL: XÁC NHẬN XÓA CHỨC NĂNG -->
        <div class="modal fade" id="modalXoaChucNang" tabindex="-1" aria-hidden="true" ref="modalXoaChucNang">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom p-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round bg-danger-subtle text-danger">
                                <i class="bx bx-trash font-20"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark font-16 mb-0">Xác Nhận Xóa Chức Năng</h5>
                                <small class="text-muted font-11">Thao tác chuyển chức năng sang trạng thái xóa mềm</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13">
                        <p class="text-muted mb-2">
                            Bạn có chắc chắn muốn xóa chức năng sau khỏi hệ thống?
                        </p>
                        <div class="p-3 bg-light rounded-3 mb-3 border">
                            <div class="fw-bold text-dark font-14">{{ delete_chuc_nang.ten_chuc_nang }}</div>
                            <div class="text-muted font-12">{{ delete_chuc_nang.mo_ta || 'Không có mô tả' }}</div>
                        </div>
                        <div class="alert alert-warning font-12 mb-0 d-flex align-items-center gap-2">
                            <i class="bx bx-error font-18 text-warning flex-shrink-0"></i>
                            <span>Lưu ý: Các vai trò đã được phân quyền theo chức năng này sẽ mất quyền truy cập tương ứng.</span>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 font-13" data-bs-dismiss="modal">Hủy bỏ</button>
                        <button type="button" class="btn btn-danger rounded-pill px-4 font-13 fw-bold shadow-sm" @click="xoaChucNang">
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
    name: 'QuanLyChucNangComponent',
    data() {
        return {
            is_exporting: false,
            key_search: '',
            filter_module: '',
            filter_status: '',
            list_chuc_nang: [],

            create_chuc_nang: {
                ten_chuc_nang: '',
                nhom_chuc_nang: 'tour',
                duong_dan: '',
                mo_ta: '',
                trang_thai: 1
            },
            update_chuc_nang: {
                id: '',
                ma_chuc_nang: '',
                ten_chuc_nang: '',
                nhom_chuc_nang: '',
                duong_dan: '',
                mo_ta: '',
                trang_thai: 1
            },
            delete_chuc_nang: {
                id: '',
                ma_chuc_nang: '',
                ten_chuc_nang: '',
                mo_ta: ''
            },

            modalThemInstance: null,
            modalSuaInstance: null,
            modalXoaInstance: null
        };
    },
    computed: {
        list_modules() {
            const modules = new Set();
            this.list_chuc_nang.forEach(item => {
                if (item.nhom_chuc_nang) modules.add(item.nhom_chuc_nang);
            });
            return Array.from(modules);
        },
        totalModules() {
            return this.list_modules.length;
        },
        list_chuc_nang_loc() {
            let result = this.list_chuc_nang || [];

            if (this.filter_module !== '') {
                result = result.filter(item => String(item.nhom_chuc_nang) === String(this.filter_module));
            }

            if (this.filter_status !== '') {
                result = result.filter(item => String(item.trang_thai) === String(this.filter_status));
            }

            if (this.key_search) {
                const kw = this.key_search.toLowerCase().trim();
                result = result.filter(item =>
                    (item.ten_chuc_nang && String(item.ten_chuc_nang).toLowerCase().includes(kw)) ||
                    (item.nhom_chuc_nang && String(item.nhom_chuc_nang).toLowerCase().includes(kw)) ||
                    (item.mo_ta && String(item.mo_ta).toLowerCase().includes(kw)) ||
                    (item.duong_dan && String(item.duong_dan).toLowerCase().includes(kw))
                );
            }

            return result;
        }
    },
    mounted() {
        this.loadData();

        if (window.bootstrap) {
            if (this.$refs.modalThemChucNang) {
                this.modalThemInstance = new window.bootstrap.Modal(this.$refs.modalThemChucNang);
            }
            if (this.$refs.modalSuaChucNang) {
                this.modalSuaInstance = new window.bootstrap.Modal(this.$refs.modalSuaChucNang);
            }
            if (this.$refs.modalXoaChucNang) {
                this.modalXoaInstance = new window.bootstrap.Modal(this.$refs.modalXoaChucNang);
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
            api.get('/api/admin/chuc-nang/get-data')
                .then(res => {
                    if (res.data.status) {
                        this.list_chuc_nang = res.data.data || [];
                    } else {
                        this.showToast(res.data.message || 'Không thể tải danh sách chức năng', 'error');
                    }
                })
                .catch(error => {
                    console.error('Lỗi khi tải danh sách chức năng:', error);
                    this.showToast('Lỗi máy chủ khi tải danh sách chức năng!', 'error');
                });
        },
        formatModuleName(mod) {
            if (!mod) return 'Hệ thống';
            const map = {
                'nguoi_dung': 'Người Dùng & Phân Quyền',
                'tour': 'Quản Lý Tour',
                'dia_diem': 'Địa Điểm & POI',
                'voucher': 'Voucher Khuyến Mãi',
                'danh_gia': 'Đánh Giá Review',
                'bao_cao': 'Báo Cáo & Thống Kê',
                'he_thong': 'Cấu Hình Hệ Thống'
            };
            return map[mod] || mod;
        },
        getModuleBadgeStyle(mod) {
            const modKey = String(mod || '').toLowerCase().trim();
            const styles = {
                'nguoi_dung': { backgroundColor: '#EDE9FE', color: '#6D28D9', border: '1px solid #DDD6FE' },
                'tour':       { backgroundColor: '#E0F2FE', color: '#0369A1', border: '1px solid #BAE6FD' },
                'dia_diem':   { backgroundColor: '#DCFCE7', color: '#15803D', border: '1px solid #BBF7D0' },
                'voucher':    { backgroundColor: '#FEF3C7', color: '#B45309', border: '1px solid #FDE68A' },
                'danh_gia':   { backgroundColor: '#FCE7F3', color: '#BE185D', border: '1px solid #FBCFE8' },
                'bao_cao':    { backgroundColor: '#EEF2FF', color: '#4338CA', border: '1px solid #E0E7FF' },
                'he_thong':   { backgroundColor: '#F1F5F9', color: '#334155', border: '1px solid #E2E8F0' }
            };
            return styles[modKey] || { backgroundColor: '#F1F5F9', color: '#475569', border: '1px solid #E2E8F0' };
        },
        getFuncBadgeStyle(mod) {
            const modKey = String(mod || '').toLowerCase().trim();
            const solidColors = {
                'nguoi_dung': { backgroundColor: '#6D28D9', color: '#FFFFFF' }, // Tím - Người dùng & Phân quyền
                'tour':       { backgroundColor: '#0284C7', color: '#FFFFFF' }, // Xanh dương - Quản lý Tour
                'dia_diem':   { backgroundColor: '#059669', color: '#FFFFFF' }, // Xanh lá - Địa điểm & POI
                'voucher':    { backgroundColor: '#D97706', color: '#FFFFFF' }, // Vàng cam - Voucher khuyến mãi
                'danh_gia':   { backgroundColor: '#DB2777', color: '#FFFFFF' }, // Hồng cánh sen - Đánh giá review
                'bao_cao':    { backgroundColor: '#4F46E5', color: '#FFFFFF' }, // Xanh chàm - Báo cáo & Thống kê
                'he_thong':   { backgroundColor: '#334155', color: '#FFFFFF' }  // Xám than - Cấu hình hệ thống
            };
            if (solidColors[modKey]) {
                return solidColors[modKey];
            }
            // Fallback theo tên nhóm (cùng nhóm sẽ luôn cùng 1 màu)
            const fallbackColors = [
                '#6D28D9', '#0284C7', '#059669', '#D97706',
                '#DB2777', '#4F46E5', '#0891B2', '#EA580C', '#334155'
            ];
            let hash = 0;
            for (let i = 0; i < modKey.length; i++) {
                hash = modKey.charCodeAt(i) + ((hash << 5) - hash);
            }
            const color = fallbackColors[Math.abs(hash) % fallbackColors.length];
            return { backgroundColor: color, color: '#FFFFFF' };
        },
        resetFilters() {
            this.key_search = '';
            this.filter_module = '';
            this.filter_status = '';
        },
        openModalThemChucNang() {
            this.create_chuc_nang = {
                ten_chuc_nang: '',
                nhom_chuc_nang: 'tour',
                duong_dan: '',
                mo_ta: '',
                trang_thai: 1
            };
            if (this.modalThemInstance) {
                this.modalThemInstance.show();
            }
        },
        themMoiChucNang() {
            if (!this.create_chuc_nang.ten_chuc_nang.trim()) {
                this.showToast('Vui lòng nhập tên chức năng!', 'warning');
                return;
            }

            api.post('/api/admin/chuc-nang/store', this.create_chuc_nang)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(res.data.message || 'Tạo chức năng thành công!', 'success');
                        this.loadData();
                        this.create_chuc_nang = { ten_chuc_nang: '', nhom_chuc_nang: 'tour', duong_dan: '', mo_ta: '', trang_thai: 1 };
                        if (this.modalThemInstance) this.modalThemInstance.hide();
                    } else {
                        this.showToast(res.data.message || 'Tạo chức năng thất bại!', 'error');
                    }
                })
                .catch(error => {
                    console.error(error);
                    let msg = 'Có lỗi xảy ra khi tạo chức năng!';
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
        openModalSuaChucNang(chucNang) {
            this.update_chuc_nang = {
                id: chucNang.ma_chuc_nang || chucNang.id,
                ma_chuc_nang: chucNang.ma_chuc_nang || chucNang.id,
                ten_chuc_nang: chucNang.ten_chuc_nang,
                nhom_chuc_nang: chucNang.nhom_chuc_nang || 'tour',
                duong_dan: chucNang.duong_dan || '',
                mo_ta: chucNang.mo_ta || '',
                trang_thai: chucNang.trang_thai ?? 1
            };
            if (this.modalSuaInstance) {
                this.modalSuaInstance.show();
            }
        },
        capNhatChucNang() {
            if (!this.update_chuc_nang.ten_chuc_nang.trim()) {
                this.showToast('Vui lòng nhập tên chức năng!', 'warning');
                return;
            }

            api.post('/api/admin/chuc-nang/update', this.update_chuc_nang)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(res.data.message || 'Cập nhật chức năng thành công!', 'success');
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
        openModalXoaChucNang(chucNang) {
            this.delete_chuc_nang = {
                id: chucNang.ma_chuc_nang || chucNang.id,
                ma_chuc_nang: chucNang.ma_chuc_nang || chucNang.id,
                ten_chuc_nang: chucNang.ten_chuc_nang,
                mo_ta: chucNang.mo_ta
            };
            if (this.modalXoaInstance) {
                this.modalXoaInstance.show();
            }
        },
        xoaChucNang() {
            api.post('/api/admin/chuc-nang/delete', this.delete_chuc_nang)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(res.data.message || 'Xóa chức năng thành công!', 'success');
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
        changeStatus(chucNang) {
            api.post('/api/admin/chuc-nang/change-status', { id: chucNang.ma_chuc_nang || chucNang.id })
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
                const data = this.list_chuc_nang_loc;
                if (!data || data.length === 0) {
                    this.showToast('Không có dữ liệu để xuất file!', 'warning');
                    this.is_exporting = false;
                    return;
                }

                const headers = ['STT', 'Mã Chức Năng', 'Tên Chức Năng', 'Nhóm Module', 'Mô Tả', 'Đường Dẫn', 'Trạng Thái'];
                const rows = data.map((item, idx) => [
                    idx + 1,
                    item.ma_chuc_nang || item.id,
                    `"${(item.ten_chuc_nang || '').replace(/"/g, '""')}"`,
                    `"${(item.nhom_chuc_nang || '').replace(/"/g, '""')}"`,
                    `"${(item.mo_ta || '').replace(/"/g, '""')}"`,
                    `"${(item.duong_dan || '').replace(/"/g, '""')}"`,
                    item.trang_thai == 1 ? 'Hoạt động' : 'Tạm ngưng'
                ]);

                const csvContent = '\uFEFF' + [headers.join(','), ...rows.map(e => e.join(','))].join('\n');
                const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                const url = window.URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.setAttribute('href', url);
                link.setAttribute('download', `danh_sach_chuc_nang_${new Date().toISOString().slice(0, 10)}.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                window.URL.revokeObjectURL(url);

                this.showToast('Xuất danh sách chức năng thành công!', 'success');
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
.chuc-nang-page {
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

.chuc-nang-table th {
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

.px-2-5 { padding-left: 10px !important; padding-right: 10px !important; }
.py-1-5 { padding-top: 6px !important; padding-bottom: 6px !important; }
.tracking-wider { letter-spacing: 0.05em; }

.text-truncate-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
