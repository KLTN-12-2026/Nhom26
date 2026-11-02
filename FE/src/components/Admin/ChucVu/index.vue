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
                    Quản Lý Vai Trò & Chức Vụ Quản Trị
                </h2>
                <p class="text-muted font-13 mb-0" style="max-width: 860px;">
                    Thiết lập danh mục các chức danh, phân cấp bậc hành chính (LVL 01 - LVL 04), theo dõi số lượng nhân sự trực thuộc 
                    và liên kết phân quyền chức năng nghiệp vụ trong cổng điều hành du lịch SmartTrip AI Đà Nẵng.
                </p>
            </div>
            
            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <router-link to="/admin/phan-quyen" class="btn btn-outline-secondary rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" style="background-color: #E7E9EB; color: #242424; border: 1px solid rgba(36, 36, 36, 0.15);">
                    <i class="bx bx-shield-quarter font-16"></i>
                    <span>Sang Trang Phân Quyền</span>
                </router-link>
                <button class="btn btn-outline-secondary rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" style="background-color: #FFFFFF; color: #242424; border: 1px solid rgba(36, 36, 36, 0.15);" @click="xuatDuLieu">
                    <i class="bx bx-export font-16"></i>
                    <span>Xuất Danh Sách (CSV)</span>
                </button>
                <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1" @click="openModalThemChucVu">
                    <i class="bx bx-plus font-16"></i>
                    <span>+ Tạo Chức Vụ Mới</span>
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
                                <span class="font-28 fw-bold text-dark">{{ roles.length }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-1" style="background-color: #E7E9EB; color: #242424;">
                                    100% Hoạt Động
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E7E9EB; width: 44px; height: 44px;">
                            <i class="bx bx-id-card font-22" style="color: #242424;"></i>
                        </div>
                    </div>
                    <div class="font-11 text-muted border-top pt-2">
                        Phân cấp theo thẩm quyền IOC
                    </div>
                </div>
            </div>

            <!-- KPI 2: Nhân Sự Trực Thuộc -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">NHÂN SỰ QUẢN TRỊ</div>
                            <div class="d-flex align-items-baseline gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">{{ totalUsers }}</span>
                                <span class="text-muted font-12 fw-medium">Cán bộ được gán</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #F5F3FF; width: 44px; height: 44px;">
                            <i class="bx bx-user-pin font-22" style="color: #7C3AED;"></i>
                        </div>
                    </div>
                    <div class="font-11 text-muted border-top pt-2">
                        Đang làm việc tại Trung tâm điều hành
                    </div>
                </div>
            </div>

            <!-- KPI 3: Cấp Bậc Cao Nhất -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">CẤP ĐỘ CAO NHẤT</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">LVL 01</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-1" style="background-color: #242424; color: #E7E9EB;">
                                    Executive Root
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #F0FDF4; width: 44px; height: 44px;">
                            <i class="bx bx-crown font-22" style="color: #16A34A;"></i>
                        </div>
                    </div>
                    <div class="font-11 text-muted border-top pt-2">
                        Toàn quyền phê duyệt cấu hình
                    </div>
                </div>
            </div>

            <!-- KPI 4: Chuẩn An Ninh -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">CHUẨN AN NINH RBAC</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">Cấp 3</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-1" style="background-color: #E0F2FE; color: #0284C7;">
                                    Nghị định 85/CP
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #EFF6FF; width: 44px; height: 44px;">
                            <i class="bx bx-shield font-22" style="color: #0284C7;"></i>
                        </div>
                    </div>
                    <div class="font-11 text-muted border-top pt-2">
                        Tích hợp TOTP 2FA & Audit Logs
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="card border-0 rounded-4 shadow-xs bg-white mb-4 p-3">
            <div class="row g-2 align-items-center">
                <!-- Search Input -->
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 rounded-start-pill text-muted font-13 ps-3">
                            <i class="bx bx-search"></i>
                        </span>
                        <input 
                            type="text" 
                            class="form-control bg-light border-start-0 rounded-end-pill font-13" 
                            placeholder="Tìm kiếm mã vai trò, tên chức vụ, mô tả trách nhiệm..."
                            v-model="searchQuery"
                        />
                    </div>
                </div>

                <!-- Level Filter -->
                <div class="col-6 col-md-3">
                    <select class="form-select rounded-pill font-13 bg-light border" v-model="filterLevel">
                        <option value="">Tất cả cấp bậc</option>
                        <option value="LVL 01">LVL 01 (Executive Root)</option>
                        <option value="LVL 02">LVL 02 (Management)</option>
                        <option value="LVL 03">LVL 03 (Specialist)</option>
                        <option value="LVL 04">LVL 04 (Operations)</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="col-6 col-md-2">
                    <select class="form-select rounded-pill font-13 bg-light border" v-model="filterStatus">
                        <option value="">Tất cả trạng thái</option>
                        <option value="active">Đang kích hoạt</option>
                        <option value="inactive">Tạm khóa</option>
                    </select>
                </div>

                <!-- Reset Filter Button -->
                <div class="col-12 col-md-2 text-md-end">
                    <button class="btn btn-light border rounded-pill px-3 py-2 font-12 fw-semibold w-100" @click="resetFilters">
                        <i class="bx bx-reset me-1"></i> Đặt Lại Lọc
                    </button>
                </div>
            </div>
        </div>

        <!-- Roles Table Card -->
        <div class="card border-0 rounded-4 shadow-xs bg-white mb-4 overflow-hidden">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 p-3 px-4 border-bottom bg-white">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill font-12 fw-bold px-3 py-1-5" style="background-color: #242424; color: #E7E9EB;">
                        Danh Sách Chức Vụ Quản Trị ({{ filteredRoles.length }})
                    </span>
                    <span class="text-muted font-12">Bảng định nghĩa thực thể <code>chuc_vu</code></span>
                </div>
                <div class="font-12 text-muted">
                    Bấm biểu tượng <b>Khiên Quyền Hạn</b> để phân quyền trực tiếp cho chức vụ
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table align-middle mb-0 chuc-vu-table">
                    <thead style="background-color: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                        <tr class="font-11 text-muted text-uppercase tracking-wider">
                            <th class="ps-4 py-3" style="width: 15%;">MÃ CHỨC VỤ</th>
                            <th class="py-3" style="width: 25%;">TÊN CHỨC VỤ & NHẬN DIỆN</th>
                            <th class="py-3 text-center" style="width: 12%;">CẤP BẬC</th>
                            <th class="py-3" style="width: 20%;">MÔ TẢ TRÁCH NHIỆM</th>
                            <th class="py-3 text-center" style="width: 10%;">NHÂN SỰ</th>
                            <th class="py-3 text-center" style="width: 10%;">TRẠNG THÁI</th>
                            <th class="py-3 pe-4 text-end" style="width: 12%;">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="role in filteredRoles" :key="role.id" class="table-row-hover">
                            <!-- Code -->
                            <td class="ps-4 py-3">
                                <code class="font-12 fw-bold font-monospace" style="color: #242424; background-color: #E7E9EB; padding: 3px 8px; border-radius: 6px;">
                                    {{ role.code }}
                                </code>
                            </td>

                            <!-- Name & Icon -->
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="role-icon-box rounded-circle d-flex align-items-center justify-content-center shadow-xs flex-shrink-0" :style="{ backgroundColor: role.iconBg, color: role.iconColor }">
                                        <i :class="role.icon" class="font-18"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark font-13">{{ role.name }}</div>
                                        <small class="text-muted font-11">Cập nhật: {{ role.updatedAt || 'Hôm nay' }}</small>
                                    </div>
                                </div>
                            </td>

                            <!-- Level -->
                            <td class="py-3 text-center">
                                <span class="badge rounded-pill font-11 fw-bold px-2.5 py-1" :style="{ backgroundColor: role.levelBg || '#E7E9EB', color: role.levelColor || '#242424' }">
                                    {{ role.level }}
                                </span>
                            </td>

                            <!-- Description -->
                            <td class="py-3">
                                <p class="font-12 text-muted mb-0 text-truncate-2" style="max-width: 320px;">
                                    {{ role.desc }}
                                </p>
                            </td>

                            <!-- User Count -->
                            <td class="py-3 text-center">
                                <span class="badge rounded-pill bg-light text-dark font-12 fw-semibold px-2.5 py-1 border">
                                    <i class="bx bx-user me-1 text-muted"></i>{{ role.userCount }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="py-3 text-center">
                                <span v-if="role.isActive" class="badge rounded-pill font-11 fw-semibold px-2.5 py-1" style="background-color: #DCFCE7; color: #16A34A;">
                                    ● Hoạt động
                                </span>
                                <span v-else class="badge rounded-pill font-11 fw-semibold px-2.5 py-1" style="background-color: #FEE2E2; color: #DC2626;">
                                    ● Tạm khóa
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="py-3 pe-4 text-end">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <!-- Go to Permissions Page for this role -->
                                    <button 
                                        class="btn btn-sm btn-icon rounded-circle shadow-xs" 
                                        style="background-color: #242424; color: #E7E9EB;" 
                                        title="Phân quyền cho chức vụ này"
                                        @click="goToPhanQuyen(role.id)"
                                    >
                                        <i class="bx bx-shield-quarter font-14"></i>
                                    </button>

                                    <!-- Edit Role -->
                                    <button 
                                        class="btn btn-sm btn-icon rounded-circle btn-light border shadow-xs" 
                                        title="Chỉnh sửa thông tin"
                                        @click="openModalSuaChucVu(role)"
                                    >
                                        <i class="bx bx-edit font-14 text-dark"></i>
                                    </button>

                                    <!-- Toggle Status -->
                                    <button 
                                        class="btn btn-sm btn-icon rounded-circle btn-light border shadow-xs" 
                                        :title="role.isActive ? 'Khóa chức vụ' : 'Kích hoạt chức vụ'"
                                        @click="toggleStatus(role)"
                                    >
                                        <i :class="role.isActive ? 'bx bx-lock-alt text-warning' : 'bx bx-check font-14 text-success'"></i>
                                    </button>

                                    <!-- Delete Role -->
                                    <button 
                                        class="btn btn-sm btn-icon rounded-circle btn-light border shadow-xs" 
                                        title="Xóa chức vụ"
                                        :disabled="role.id === 1"
                                        @click="deleteChucVu(role)"
                                    >
                                        <i class="bx bx-trash font-14 text-danger"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Empty State -->
                        <tr v-if="filteredRoles.length === 0">
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bx bx-search-alt font-32 d-block mb-2 text-secondary"></i>
                                Không tìm thấy chức vụ quản trị nào phù hợp với điều kiện tìm kiếm.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer Pagination / Summary -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 px-4 border-top font-12 text-muted" style="background-color: #F8FAFC;">
                <div>
                    Hiển thị <b>{{ filteredRoles.length }}</b> / <b>{{ roles.length }}</b> chức vụ quản trị
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="pulse-dot-pink"></span>
                    <span>Tự động đồng bộ với Middleware Auth & REST API Gateway SmartTrip</span>
                </div>
            </div>
        </div>

        <!-- MODAL THÊM / CHỈNH SỬA CHỨC VỤ -->
        <div class="modal fade" id="modalChucVuCrud" tabindex="-1" aria-hidden="true" ref="modalChucVuCrud">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom p-3 px-4" style="background-color: #F8FAFC;">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round rounded-circle d-flex align-items-center justify-content-center" style="background-color: #E7E9EB; color: #242424; width: 36px; height: 36px;">
                                <i :class="isEdit ? 'bx bx-edit font-18' : 'bx bx-plus font-18'"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark font-15 mb-0">
                                    {{ isEdit ? 'Chỉnh Sửa Chức Vụ Quản Trị' : 'Thêm Mới Chức Vụ Quản Trị' }}
                                </h5>
                                <small class="text-muted font-11">Định nghĩa vai trò người dùng trong hệ sinh thái SmartTrip AI</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close font-12" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4 font-13">
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Mã Chức Vụ (Role Code) <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                class="form-control rounded-3 font-13 font-monospace" 
                                v-model="formChucVu.code" 
                                placeholder="VD: ROLE_MOD_TOUR, ROLE_FINANCE..."
                                :disabled="isEdit && formChucVu.id === 1"
                            />
                            <small class="text-muted font-10">Mã định danh duy nhất dùng trong Middleware kiểm tra quyền.</small>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold mb-1">Tên Chức Vụ <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                class="form-control rounded-3 font-13" 
                                v-model="formChucVu.name" 
                                placeholder="VD: Quản trị viên đối tác & Tour du lịch..." 
                            />
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="fw-bold mb-1">Cấp Bậc (Hierarchy Level) <span class="text-danger">*</span></label>
                                <select class="form-select rounded-3 font-13" v-model="formChucVu.level">
                                    <option value="LVL 01">LVL 01 (Executive Root)</option>
                                    <option value="LVL 02">LVL 02 (Management)</option>
                                    <option value="LVL 03">LVL 03 (Specialist)</option>
                                    <option value="LVL 04">LVL 04 (Operations)</option>
                                </select>
                            </div>

                            <div class="col-6">
                                <label class="fw-bold mb-1">Trạng Thái Kích Hoạt</label>
                                <select class="form-select rounded-3 font-13" v-model="formChucVu.isActive">
                                    <option :value="true">Đang kích hoạt</option>
                                    <option :value="false">Tạm khóa</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold mb-1">Mô Tả Trách Nhiệm & Nhiệm Vụ</label>
                            <textarea 
                                class="form-control rounded-3 font-13" 
                                rows="3" 
                                v-model="formChucVu.desc" 
                                placeholder="Mô tả phạm vi quyền hạn và trách nhiệm của vị trí..."
                            ></textarea>
                        </div>
                    </div>

                    <div class="modal-footer border-top p-3 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 font-13" data-bs-dismiss="modal">Hủy</button>
                        <button type="button" class="btn btn-pink-gradient text-white rounded-pill px-4 font-13 fw-bold" @click="saveChucVu">
                            {{ isEdit ? 'Cập Nhật Chức Vụ' : 'Tạo Chức Vụ' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'QuanLyChucVuComponent',
    data() {
        return {
            // Danh sách chức vụ quản trị
            roles: [
                {
                    id: 1,
                    code: 'ROLE_SUPER_ADMIN',
                    name: 'Super Admin',
                    level: 'LVL 01',
                    levelBg: '#242424',
                    levelColor: '#E7E9EB',
                    icon: 'bx bx-shield-alt-2',
                    iconBg: '#E7E9EB',
                    iconColor: '#242424',
                    desc: 'Toàn quyền kiểm soát hệ thống, quản trị hạ tầng máy chủ và phân bổ quyền cho cán bộ ban điều hành.',
                    userCount: 12,
                    isActive: true,
                    updatedAt: '14:20 Hôm nay'
                },
                {
                    id: 2,
                    code: 'ROLE_MOD_TOUR',
                    name: 'Moderator Tour & Đối Tác',
                    level: 'LVL 02',
                    levelBg: '#E7E9EB',
                    levelColor: '#242424',
                    icon: 'bx bx-check-circle',
                    iconBg: '#242424',
                    iconColor: '#E7E9EB',
                    desc: 'Thẩm định hồ sơ pháp nhân lữ hành (KYC), kiểm duyệt chương trình tour và lịch trình do doanh nghiệp đăng ký.',
                    userCount: 8,
                    isActive: true,
                    updatedAt: 'Hôm qua'
                },
                {
                    id: 3,
                    code: 'ROLE_GIS_DATA',
                    name: 'GIS & Data Moderator',
                    level: 'LVL 03',
                    levelBg: '#E0F2FE',
                    levelColor: '#0284C7',
                    icon: 'bx bx-map-pin',
                    iconBg: '#E0F2FE',
                    iconColor: '#0284C7',
                    desc: 'Biên tập tọa độ điểm đến POI, ranh giới OpenStreetMap và phê duyệt đề xuất điểm du lịch từ cộng đồng.',
                    userCount: 6,
                    isActive: true,
                    updatedAt: '3 ngày trước'
                },
                {
                    id: 4,
                    code: 'ROLE_FINANCE',
                    name: 'Finance & Settlement',
                    level: 'LVL 02',
                    levelBg: '#F5F3FF',
                    levelColor: '#7C3AED',
                    icon: 'bx bx-credit-card',
                    iconBg: '#F5F3FF',
                    iconColor: '#7C3AED',
                    desc: 'Quản trị ngân sách tài trợ sàn, điều phối chiến dịch voucher DIFF và đối soát quyết toán doanh thu với đối tác.',
                    userCount: 4,
                    isActive: true,
                    updatedAt: 'Tuần trước'
                },
                {
                    id: 5,
                    code: 'ROLE_SUPPORT',
                    name: 'Support & Dispute Officer',
                    level: 'LVL 04',
                    levelBg: '#FEF2F2',
                    levelColor: '#DC2626',
                    icon: 'bx bx-support',
                    iconBg: '#FEF2F2',
                    iconColor: '#DC2626',
                    desc: 'Tiếp nhận báo cáo phản ánh vi phạm, xử lý tranh chấp khiếu nại giữa du khách và nhà cung ứng tour.',
                    userCount: 10,
                    isActive: true,
                    updatedAt: '2 giờ trước'
                }
            ],

            // Filter & Search states
            searchQuery: '',
            filterLevel: '',
            filterStatus: '',

            // Modal CRUD form
            isEdit: false,
            formChucVu: {
                id: null,
                code: '',
                name: '',
                level: 'LVL 02',
                desc: '',
                isActive: true
            },
            modalInstance: null
        };
    },
    computed: {
        totalUsers() {
            return this.roles.reduce((acc, r) => acc + (r.userCount || 0), 0);
        },
        filteredRoles() {
            return this.roles.filter(role => {
                const matchSearch = !this.searchQuery || 
                    role.name.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    role.code.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    role.desc.toLowerCase().includes(this.searchQuery.toLowerCase());

                const matchLevel = !this.filterLevel || role.level === this.filterLevel;
                const matchStatus = !this.filterStatus || 
                    (this.filterStatus === 'active' && role.isActive) ||
                    (this.filterStatus === 'inactive' && !role.isActive);

                return matchSearch && matchLevel && matchStatus;
            });
        }
    },
    mounted() {
        if (window.bootstrap) {
            this.modalInstance = new window.bootstrap.Modal(this.$refs.modalChucVuCrud);
        }
    },
    methods: {
        resetFilters() {
            this.searchQuery = '';
            this.filterLevel = '';
            this.filterStatus = '';
        },
        openModalThemChucVu() {
            this.isEdit = false;
            this.formChucVu = {
                id: null,
                code: '',
                name: '',
                level: 'LVL 02',
                desc: '',
                isActive: true
            };
            if (this.modalInstance) this.modalInstance.show();
        },
        openModalSuaChucVu(role) {
            this.isEdit = true;
            this.formChucVu = {
                id: role.id,
                code: role.code,
                name: role.name,
                level: role.level,
                desc: role.desc,
                isActive: role.isActive
            };
            if (this.modalInstance) this.modalInstance.show();
        },
        saveChucVu() {
            if (!this.formChucVu.code.trim()) {
                alert('Vui lòng nhập Mã chức vụ (Role Code)!');
                return;
            }
            if (!this.formChucVu.name.trim()) {
                alert('Vui lòng nhập Tên chức vụ!');
                return;
            }

            if (this.isEdit) {
                const index = this.roles.findIndex(r => r.id === this.formChucVu.id);
                if (index !== -1) {
                    this.roles[index].code = this.formChucVu.code.toUpperCase();
                    this.roles[index].name = this.formChucVu.name;
                    this.roles[index].level = this.formChucVu.level;
                    this.roles[index].desc = this.formChucVu.desc;
                    this.roles[index].isActive = this.formChucVu.isActive;
                    this.roles[index].updatedAt = 'Vừa cập nhật';
                }
                alert('Đã cập nhật thông tin chức vụ thành công!');
            } else {
                const newRole = {
                    id: Date.now(),
                    code: this.formChucVu.code.toUpperCase(),
                    name: this.formChucVu.name,
                    level: this.formChucVu.level,
                    levelBg: '#E7E9EB',
                    levelColor: '#242424',
                    icon: 'bx bx-id-card',
                    iconBg: '#E7E9EB',
                    iconColor: '#242424',
                    desc: this.formChucVu.desc || 'Chức vụ mới được bổ sung.',
                    userCount: 0,
                    isActive: this.formChucVu.isActive,
                    updatedAt: 'Vừa tạo'
                };
                this.roles.push(newRole);
                alert('Đã tạo mới chức vụ quản trị thành công!');
            }

            if (this.modalInstance) this.modalInstance.hide();
        },
        toggleStatus(role) {
            if (role.id === 1) {
                alert('Không thể tạm khóa chức vụ Quản trị viên tối cao (Super Admin)!');
                return;
            }
            role.isActive = !role.isActive;
            const statusText = role.isActive ? 'Kích hoạt' : 'Tạm khóa';
            alert(`Đã chuyển trạng thái chức vụ "${role.name}" thành: ${statusText}!`);
        },
        deleteChucVu(role) {
            if (role.id === 1) {
                alert('Không thể xóa chức vụ gốc Super Admin!');
                return;
            }
            if (confirm(`Bạn có chắc chắn muốn xóa chức vụ "${role.name}"? Thao tác này sẽ thu hồi toàn bộ phân quyền liên quan!`)) {
                this.roles = this.roles.filter(r => r.id !== role.id);
                alert('Đã xóa chức vụ thành công!');
            }
        },
        goToPhanQuyen(roleId) {
            this.$router.push({ path: '/admin/phan-quyen', query: { role_id: roleId } });
        },
        xuatDuLieu() {
            alert('Đang kết xuất danh sách vai trò chức vụ quản trị ra định dạng CSV/Excel...');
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

.role-icon-box {
    width: 36px;
    height: 36px;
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

.btn-icon {
    width: 32px;
    height: 32px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.shadow-xs {
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.font-10 { font-size: 10px; }
.font-11 { font-size: 11px; }
.font-12 { font-size: 12px; }
.font-13 { font-size: 13px; }
.font-14 { font-size: 14px; }
.font-15 { font-size: 15px; }
.font-18 { font-size: 18px; }
.font-22 { font-size: 22px; }
.font-24 { font-size: 24px; }
.font-28 { font-size: 28px; }
.font-32 { font-size: 32px; }

.px-1-5 { padding-left: 6px; padding-right: 6px; }
.py-1-5 { padding-top: 6px; padding-bottom: 6px; }
.tracking-wider { letter-spacing: 0.05em; }

.text-truncate-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

