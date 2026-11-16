<template>
    <div class="chuc-nang-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border border-pink-subtle" style="background-color: #E6F4F8;">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #126782;">FUNCTION & PERMISSION CATALOG</span>
                </div>
                <h2 class="page-title fw-bold text-dark mb-1 font-24">
                    Quản Lý Danh Mục Chức Năng Hệ Thống
                </h2>
                <p class="text-muted font-13 mb-0" style="max-width: 860px;">
                    Khai báo, giám sát thực thể chức năng hệ thống, quản lý danh mục phân quyền và trạng thái khả dụng của các tính năng trong hệ sinh thái Da Nang Smart Trip Planner.
                </p>
            </div>
            
            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" :disabled="dang_xuat_file" @click="xuatDanhSach">
                    <span v-if="dang_xuat_file" class="spinner-border spinner-border-sm" style="color: #126782;" role="status" aria-hidden="true"></span>
                    <i v-else class="bx bx-download font-16" style="color: #126782;"></i>
                    <span>{{ dang_xuat_file ? 'Đang Xuất File...' : 'Xuất Danh Sách Chức Năng' }}</span>
                </button>
                <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1" @click="moModalThemChucNang">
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
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #E6F4F8; color: #126782;">
                                    Định nghĩa RBAC
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 44px; height: 44px;">
                            <i class="bx bx-grid-alt font-22" style="color: #126782;"></i>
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
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                    Khả dụng
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #DCFCE7; border: 1px solid #BBF7D0; width: 44px; height: 44px;">
                            <i class="bx bx-check-shield font-22" style="color: #15803D;"></i>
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
                                <span class="font-28 fw-bold" style="color: #B91C1C;">{{ list_chuc_nang.filter(c => c.trang_thai == 0).length }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;">
                                    Tạm khóa
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEE2E2; border: 1px solid #FECACA; width: 44px; height: 44px;">
                            <i class="bx bx-lock-alt font-22" style="color: #B91C1C;"></i>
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
                                <span class="font-28 fw-bold" style="color: #0E7D82;">{{ tongNhomChucNang }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #E3F7F6; color: #0E7D82;">
                                    Phân nhóm
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E3F7F6; width: 44px; height: 44px;">
                            <i class="bx bx-folder font-22" style="color: #0E7D82;"></i>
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
                    <select class="form-select form-select-sm rounded-3 font-12 bg-light border-light-subtle" v-model="loc_nhom">
                        <option value="">-- Tất cả nhóm module --</option>
                        <option v-for="mod in list_nhom_chuc_nang" :key="mod" :value="mod">{{ dinhDangTenNhom(mod) }}</option>
                    </select>
                </div>

                <div class="col-6 col-md-2">
                    <select class="form-select form-select-sm rounded-3 font-12 bg-light border-light-subtle" v-model="loc_trang_thai">
                        <option value="">-- Tất cả trạng thái --</option>
                        <option value="1">Đang hoạt động</option>
                        <option value="0">Tạm ngưng</option>
                    </select>
                </div>

                <div class="col-12 col-md-2 text-end d-flex align-items-center justify-content-end gap-2">
                    <span class="font-12 text-muted">Hiển thị: <b>{{ list_chuc_nang_loc.length }} / {{ list_chuc_nang.length }}</b></span>
                    <button class="btn btn-sm btn-icon-round text-muted" @click="datLaiBoLoc" title="Làm mới bộ lọc">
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
                        <thead style="background-color: #F5F7FA; border-bottom: 1px solid #E2E8F0;">
                            <tr class="font-11 text-muted text-uppercase tracking-wider">
                                <th class="ps-4 py-3 text-center" style="width: 5%;">#</th>
                                <th class="py-3" style="width: 22%;">TÊN CHỨC NĂNG</th>
                                <th class="py-3" style="width: 18%;">NHÓM MODULE</th>
                                <th class="py-3" style="width: 37%;">MÔ TẢ CHỨC NĂNG</th>
                                <th class="py-3 text-center" style="width: 9%;">TRẠNG THÁI</th>
                                <th class="py-3 pe-4 text-center" style="width: 9%;">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(chucNang, index) in list_chuc_nang_phan_trang" :key="chucNang.ma_chuc_nang || chucNang.id" class="table-row-hover">
                                <!-- Col 1: # (STT) -->
                                <td class="ps-4 py-3 align-middle text-center fw-bold text-muted font-12">
                                    {{ (trang_hien_tai - 1) * so_muc_moi_trang + index + 1 }}
                                </td>

                                <!-- Col 2: TÊN CHỨC NĂNG -->
                                <td class="py-3 align-middle">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge rounded-pill font-11 fw-bold px-3 py-1-5 d-inline-flex align-items-center gap-1 shadow-xs"
                                            :style="mauHuyHieuChucNang(chucNang.nhom_chuc_nang)">
                                             {{ chucNang.ten_chuc_nang }}
                                        </span>
                                    </div>
                                </td>

                                <!-- Col 3: NHÓM MODULE -->
                                <td class="py-3 align-middle">
                                    <span class="badge rounded-pill font-11 fw-semibold px-2-5 py-1"
                                        :style="mauHuyHieuNhom(chucNang.nhom_chuc_nang)">
                                        <i class="bx bx-folder-open me-1"></i>{{ dinhDangTenNhom(chucNang.nhom_chuc_nang) }}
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
                                    <button @click="doiTrangThai(chucNang)" v-if="chucNang.trang_thai == 1"
                                        class="btn btn-sm btn-status-active rounded-pill px-3 font-11 fw-semibold shadow-2xs"
                                        title="Nhấp để tạm ngưng">
                                        Hoạt động
                                    </button>
                                    <button @click="doiTrangThai(chucNang)" v-else
                                        class="btn btn-sm btn-status-inactive rounded-pill px-3 font-11 fw-semibold shadow-2xs"
                                        title="Nhấp để kích hoạt lại">
                                        Tạm ngưng
                                    </button>
                                </td>

                                <!-- Col 6: ACTION (Chỉ icon theo chuẩn yêu cầu) -->
                                <td class="py-3 pe-4 text-center align-middle text-nowrap">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-2">
                                        <!-- Sửa -->
                                        <button class="btn btn-sm btn-outline-primary rounded-circle btn-action-pill shadow-2xs"
                                            @click="moModalSuaChucNang(chucNang)" title="Chỉnh sửa chức năng">
                                            <i class="bx bx-edit font-14"></i>
                                        </button>

                                        <!-- Xóa -->
                                        <button class="btn btn-sm btn-outline-danger rounded-circle btn-action-pill shadow-2xs"
                                            @click="moModalXoaChucNang(chucNang)" title="Xóa chức năng">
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
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 p-3 px-4 border-top font-12 bg-white">
                <div class="text-muted">
                    Hiển thị <b>{{ list_chuc_nang_loc.length > 0 ? (trang_hien_tai - 1) * so_muc_moi_trang + 1 : 0 }} – {{ Math.min(trang_hien_tai * so_muc_moi_trang, list_chuc_nang_loc.length) }}</b> trên tổng số <b>{{ list_chuc_nang_loc.length }}</b> chức năng
                </div>

                <!-- Pagination Controls -->
                <div class="d-flex align-items-center gap-1">
                    <button class="btn btn-sm btn-icon-round text-muted" :disabled="trang_hien_tai === 1" @click="trang_hien_tai--">
                        <i class="bx bx-chevron-left font-18"></i>
                    </button>
                    <button 
                        v-for="page in dsTrangHienThi" 
                        :key="page" 
                        class="btn btn-sm pagination-circle-btn" 
                        :class="{ 'active': trang_hien_tai === page }"
                        @click="trang_hien_tai = page"
                    >
                        {{ page }}
                    </button>
                    <button class="btn btn-sm btn-icon-round text-muted" :disabled="trang_hien_tai >= tongSoTrang" @click="trang_hien_tai++">
                        <i class="bx bx-chevron-right font-18"></i>
                    </button>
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
                            <div class="icon-round" style="background-color: #E6F4F8; color: #126782;">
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
                            <div class="icon-round" style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;">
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
                        <div class="alert font-12 mb-0 d-flex align-items-center gap-2" style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;">
                            <i class="bx bx-error font-18 flex-shrink-0" style="color: #B45309;"></i>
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
            dang_xuat_file: false,
            key_search: '',
            loc_nhom: '',
            loc_trang_thai: '',
            so_muc_moi_trang: 10,
            trang_hien_tai: 1,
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
    watch: {
        key_search() {
            this.trang_hien_tai = 1;
        },
        loc_nhom() {
            this.trang_hien_tai = 1;
        },
        loc_trang_thai() {
            this.trang_hien_tai = 1;
        }
    },
    computed: {
        list_nhom_chuc_nang() {
            const modules = new Set();
            this.list_chuc_nang.forEach(item => {
                if (item.nhom_chuc_nang) modules.add(item.nhom_chuc_nang);
            });
            return Array.from(modules);
        },
        tongNhomChucNang() {
            return this.list_nhom_chuc_nang.length;
        },
        list_chuc_nang_loc() {
            let result = this.list_chuc_nang || [];

            if (this.loc_nhom !== '') {
                result = result.filter(item => String(item.nhom_chuc_nang) === String(this.loc_nhom));
            }

            if (this.loc_trang_thai !== '') {
                result = result.filter(item => String(item.trang_thai) === String(this.loc_trang_thai));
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
        },
        list_chuc_nang_phan_trang() {
            const start = (this.trang_hien_tai - 1) * this.so_muc_moi_trang;
            return this.list_chuc_nang_loc.slice(start, start + this.so_muc_moi_trang);
        },
        tongSoTrang() {
            return Math.ceil(this.list_chuc_nang_loc.length / this.so_muc_moi_trang) || 1;
        },
        dsTrangHienThi() {
            const total = this.tongSoTrang;
            const current = this.trang_hien_tai;
            const delta = 2;
            const range = [];
            for (let i = Math.max(1, current - delta); i <= Math.min(total, current + delta); i++) {
                range.push(i);
            }
            return range;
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
        dinhDangTenNhom(mod) {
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
        mauHuyHieuNhom(mod) {
            const modKey = String(mod || '').toLowerCase().trim();
            const styles = {
                'nguoi_dung': { backgroundColor: '#E6EEF5', color: '#102A43', border: '1px solid #C5D4E3' },
                'tour':       { backgroundColor: '#E6F4F8', color: '#126782', border: '1px solid #BCE2EC' },
                'dia_diem':   { backgroundColor: '#E3F7F6', color: '#0E7D82', border: '1px solid #B2EAE7' },
                'voucher':    { backgroundColor: '#FEF3C7', color: '#172B4D', border: '1px solid #FFB454' },
                'danh_gia':   { backgroundColor: '#FFF7E6', color: '#172B4D', border: '1px solid #FFB454' },
                'bao_cao':    { backgroundColor: '#DBEAFE', color: '#1D4ED8', border: '1px solid #BFDBFE' },
                'he_thong':   { backgroundColor: '#F5F7FA', color: '#172B4D', border: '1px solid #E2E8F0' }
            };
            return styles[modKey] || { backgroundColor: '#F5F7FA', color: '#64748B', border: '1px solid #E2E8F0' };
        },
        mauHuyHieuChucNang(mod) {
            const modKey = String(mod || '').toLowerCase().trim();
            const solidColors = {
                'nguoi_dung': { backgroundColor: '#102A43', color: '#FFFFFF' }, // Deep Navy - Người dùng & Phân quyền
                'tour':       { backgroundColor: '#126782', color: '#FFFFFF' }, // Ocean Teal - Quản lý Tour
                'dia_diem':   { backgroundColor: '#0E7D82', color: '#FFFFFF' }, // Turquoise - Địa điểm & POI
                'voucher':    { backgroundColor: '#17BEBB', color: '#172B4D' }, // Bright Turquoise - Voucher khuyến mãi
                'danh_gia':   { backgroundColor: '#FFB454', color: '#172B4D' }, // Sunset Gold - Đánh giá review
                'bao_cao':    { backgroundColor: '#1D4ED8', color: '#FFFFFF' }, // Coastal Blue - Báo cáo & Thống kê
                'he_thong':   { backgroundColor: '#172B4D', color: '#FFFFFF' }  // Heading Navy - Cấu hình hệ thống
            };
            if (solidColors[modKey]) {
                return solidColors[modKey];
            }
            // Fallback theo tên nhóm (cùng nhóm sẽ luôn cùng 1 màu)
            const fallbackStyles = [
                { backgroundColor: '#102A43', color: '#FFFFFF' },
                { backgroundColor: '#126782', color: '#FFFFFF' },
                { backgroundColor: '#0E7D82', color: '#FFFFFF' },
                { backgroundColor: '#17BEBB', color: '#172B4D' },
                { backgroundColor: '#FFB454', color: '#172B4D' },
                { backgroundColor: '#1D4ED8', color: '#FFFFFF' },
                { backgroundColor: '#172B4D', color: '#FFFFFF' }
            ];
            let hash = 0;
            for (let i = 0; i < modKey.length; i++) {
                hash = modKey.charCodeAt(i) + ((hash << 5) - hash);
            }
            return fallbackStyles[Math.abs(hash) % fallbackStyles.length];
        },
        datLaiBoLoc() {
            this.key_search = '';
            this.loc_nhom = '';
            this.loc_trang_thai = '';
        },
        moModalThemChucNang() {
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
        moModalSuaChucNang(chucNang) {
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
        moModalXoaChucNang(chucNang) {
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
        doiTrangThai(chucNang) {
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
            this.dang_xuat_file = true;
            try {
                const data = this.list_chuc_nang_loc;
                if (!data || data.length === 0) {
                    this.showToast('Không có dữ liệu để xuất file!', 'warning');
                    this.dang_xuat_file = false;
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
                this.dang_xuat_file = false;
            }
        }
    }
};
</script>

<style scoped>
.chuc-nang-page {
    background-color: #F5F7FA;
    color: #172B4D;
    min-height: 100vh;
}

.chuc-nang-page code {
    color: #126782;
    background-color: #E6F4F8;
    padding: 1px 5px;
    border-radius: 4px;
}

.text-dark {
    color: #172B4D !important;
}

.text-muted,
.text-secondary {
    color: #64748B !important;
}

.bg-light {
    background-color: #F5F7FA !important;
    color: #172B4D !important;
}

/* Colors & Buttons in Admin Coastal Ocean Teal (#126782) & Turquoise (#17BEBB) */
.border-pink-subtle {
    border-color: rgba(18, 103, 130, 0.22) !important;
}

.text-pink {
    color: #126782 !important;
}

.bg-pink-subtle {
    background-color: #E6F4F8 !important;
}

.btn-pink-gradient {
    background: #126782;
    color: #FFFFFF !important;
    border: 1px solid #126782;
    transition: all 0.2s ease;
}
.btn-pink-gradient:hover {
    background: #0E5369;
    border-color: #0E5369;
    color: #FFFFFF !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(18, 103, 130, 0.25);
}

.btn-outline-secondary {
    color: #172B4D;
    border-color: #E2E8F0;
}
.btn-outline-secondary:hover {
    background-color: #E6F4F8 !important;
    color: #126782 !important;
    border-color: #17BEBB !important;
}

.btn-outline-primary {
    color: #126782;
    border-color: #126782;
}
.btn-outline-primary:hover {
    background-color: #126782;
    border-color: #126782;
    color: #FFFFFF;
}

.btn-outline-danger {
    color: #DC2626;
    border-color: #FECACA;
}
.btn-outline-danger:hover:not(:disabled) {
    background-color: #DC2626;
    border-color: #DC2626;
    color: #FFFFFF;
}

.btn-danger {
    background-color: #DC2626;
    border-color: #DC2626;
    color: #FFFFFF;
}
.btn-danger:hover {
    background-color: #EF4444;
    border-color: #EF4444;
}

.btn-status-active {
    background-color: #DCFCE7;
    color: #15803D;
    border: 1px solid #BBF7D0;
}
.btn-status-active:hover {
    background-color: #BBF7D0;
    color: #15803D;
}

.btn-status-inactive {
    background-color: #FEE2E2;
    color: #B91C1C;
    border: 1px solid #FECACA;
}
.btn-status-inactive:hover {
    background-color: #FECACA;
    color: #B91C1C;
}

.pulse-dot-pink {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background-color: #17BEBB;
    display: inline-block;
    box-shadow: 0 0 0 2px rgba(23, 190, 187, 0.25);
}

.kpi-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border-color: #E2E8F0 !important;
}
.kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(16, 42, 67, 0.08);
}

.chuc-nang-table th {
    font-weight: 600;
}
.table-row-hover:hover {
    background-color: #F5FAFC;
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
    background-color: #E6F4F8;
    color: #126782 !important;
}

.pagination-circle-btn {
    width: 32px;
    height: 32px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    border: 1px solid #E2E8F0;
    color: #64748B;
    font-weight: 600;
    font-size: 12px;
    background-color: #FFFFFF;
    transition: all 0.15s ease-in-out;
}
.pagination-circle-btn:hover {
    border-color: #126782;
    color: #126782;
}
.pagination-circle-btn.active {
    background-color: #126782 !important;
    border-color: #126782 !important;
    color: #FFFFFF !important;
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
