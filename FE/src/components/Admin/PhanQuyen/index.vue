<template>
    <div class="phan-quyen-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border border-pink-subtle" style="background-color: #E7E9EB;">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #242424;">DYNAMIC RBAC TRANSFER WORKFLOW</span>
                </div>
                <h2 class="page-title fw-bold text-dark mb-1 font-24">
                    Phân Quyền Chức Năng Theo Chức Vụ
                </h2>
                <p class="text-muted font-13 mb-0" style="max-width: 860px;">
                    Lựa chọn vai trò chức vụ tại thanh điều khiển, trực tiếp cấp phát hoặc thu hồi chức năng thông qua cơ chế 
                    <span class="fw-bold" style="color: #242424;">Chuyển giao 2 Bảng (Dual-Table Transfer)</span>. 
                    Mọi quyền hạn sẽ tự động đồng bộ tức thì với API Gateway và Token Guard.
                </p>
            </div>
            
            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <router-link to="/admin/chuc-vu" class="btn btn-outline-secondary rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" style="background-color: #FFFFFF; color: #242424; border: 1px solid rgba(36, 36, 36, 0.15);">
                    <i class="bx bx-id-card font-16"></i>
                    <span>Quản Lý Danh Mục Chức Vụ</span>
                </router-link>
                <button class="btn btn-outline-secondary rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" style="background-color: #E7E9EB; color: #242424; border: 1px solid rgba(36, 36, 36, 0.15);" @click="saoChepQuyen">
                    <i class="bx bx-copy font-16"></i>
                    <span>Sao Chép Quyền...</span>
                </button>
                <button class="btn btn-outline-secondary rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" style="background-color: #FFFFFF; color: #242424; border: 1px solid rgba(36, 36, 36, 0.15);" @click="khoiPhucMacDinh">
                    <i class="bx bx-history font-16"></i>
                    <span>Khôi Phục Mặc Định</span>
                </button>
                <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1.5" @click="luuCauHinhPhanQuyen">
                    <i class="bx bx-save font-16"></i>
                    <span>Lưu Cấu Hình Phân Quyền</span>
                </button>
            </div>
        </div>

        <!-- 1. Thanh Chọn Chức Vụ (Role Selector Bar) -->
        <div class="card border-0 rounded-4 shadow-xs bg-white mb-4 p-3 p-lg-4">
            <div class="row g-3 align-items-center">
                <!-- Dropdown Select Role -->
                <div class="col-12 col-md-5 col-lg-4">
                    <label class="font-11 text-muted fw-bold text-uppercase tracking-wider mb-1.5 d-flex align-items-center gap-1">
                        <i class="bx bx-id-card font-14" style="color: #242424;"></i>
                        CHỌN CHỨC VỤ CẦN PHÂN QUYỀN
                    </label>
                    <div class="position-relative">
                        <select 
                            class="form-select font-14 fw-bold rounded-3 py-2 ps-3 pe-4 border shadow-xs" 
                            style="background-color: #F8FAFC; color: #242424; border-color: rgba(36, 36, 36, 0.2) !important;"
                            v-model="selectedRoleId"
                            @change="onRoleChange"
                        >
                            <option v-for="role in roles" :key="role.id" :value="role.id">
                                {{ role.name }} ({{ role.level }})
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Role Info Details & Meta -->
                <div class="col-12 col-md-7 col-lg-5">
                    <div class="d-flex align-items-center gap-3 p-2.5 rounded-3 border" style="background-color: #FAFAFA;">
                        <div class="role-icon-box rounded-circle d-flex align-items-center justify-content-center shadow-xs flex-shrink-0" :style="{ backgroundColor: currentRole.iconBg, color: currentRole.iconColor }">
                            <i :class="currentRole.icon" class="font-20"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="d-flex align-items-center gap-2 mb-0.5">
                                <span class="fw-bold font-13 text-dark text-truncate">{{ currentRole.name }}</span>
                                <span class="badge rounded-pill font-10 fw-bold px-2 py-0.5" :style="{ backgroundColor: currentRole.levelBg, color: currentRole.levelColor }">
                                    {{ currentRole.level }}
                                </span>
                            </div>
                            <small class="text-muted font-11 d-block text-truncate">
                                {{ currentRole.desc }}
                            </small>
                        </div>
                        <div class="text-end flex-shrink-0 d-none d-sm-block">
                            <span class="badge rounded-pill bg-light text-dark border font-11">
                                <i class="bx bx-user me-1 text-muted"></i>{{ currentRole.userCount }} nhân sự
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Stats summary badge -->
                <div class="col-12 col-lg-3 text-lg-end">
                    <div class="d-inline-flex flex-column align-items-lg-end">
                        <div class="font-11 text-muted fw-semibold mb-1">
                            Quyền hạn hiện tại: <b style="color: #242424;">{{ assignedList.length }} / {{ allFunctions.length }} Chức năng</b>
                        </div>
                        <div class="progress rounded-pill" style="height: 8px; width: 180px; background-color: #E2E8F0;">
                            <div 
                                class="progress-bar rounded-pill" 
                                role="progressbar" 
                                :style="{ width: percentAssigned + '%', backgroundColor: '#242424' }"
                            ></div>
                        </div>
                        <small class="font-10 text-muted mt-1">Đạt {{ percentAssigned }}% độ phủ nghiệp vụ</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Dual-Table Transfer Interface (2 Bảng Chuyển Giao Quyền Hạn) -->
        <div class="row g-3 g-lg-4 mb-4 align-items-stretch">
            
            <!-- BẢNG 1 (BÊN TRÁI): DANH SÁCH CHỨC NĂNG KHẢ DỤNG (CHƯA CẤP) -->
            <div class="col-12 col-xl-6">
                <div class="card border-0 rounded-4 shadow-xs bg-white h-100 d-flex flex-column overflow-hidden">
                    <!-- Table 1 Header -->
                    <div class="p-3 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="table-header-icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #E7E9EB; color: #242424; width: 32px; height: 32px;">
                                <i class="bx bx-layer font-16"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark font-14 mb-0">Danh Sách Chức Năng Hệ Thống</h6>
                                <small class="text-muted font-11">Các quyền khả dụng chưa được cấp cho vai trò này</small>
                            </div>
                        </div>
                        <span class="badge rounded-pill font-11 fw-bold px-2.5 py-1" style="background-color: #E7E9EB; color: #242424;">
                            {{ availableListFiltered.length }} khả dụng
                        </span>
                    </div>

                    <!-- Search & Filter Controls for Table 1 -->
                    <div class="p-3 border-bottom" style="background-color: #FAFAFA;">
                        <div class="row g-2">
                            <!-- Search -->
                            <div class="col-12 col-sm-6">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white border-end-0 rounded-start-pill text-muted ps-2.5">
                                        <i class="bx bx-search"></i>
                                    </span>
                                    <input 
                                        type="text" 
                                        class="form-control border-start-0 rounded-end-pill font-12 bg-white" 
                                        placeholder="Tìm tên hoặc mã chức năng..."
                                        v-model="searchAvailable"
                                    />
                                </div>
                            </div>

                            <!-- Module Group Filter -->
                            <div class="col-12 col-sm-6">
                                <select class="form-select form-select-sm rounded-pill font-12 bg-white border" v-model="filterGroupAvailable">
                                    <option value="">Tất cả nhóm nghiệp vụ</option>
                                    <option v-for="g in moduleGroups" :key="g" :value="g">{{ g }}</option>
                                </select>
                            </div>
                        </div>

                        <!-- Multi-select Toolbar for Table 1 -->
                        <div class="d-flex justify-content-between align-items-center mt-2.5 pt-2 border-top font-11 text-muted">
                            <div class="form-check form-check-inline m-0 d-flex align-items-center gap-1.5 cursor-pointer">
                                <input 
                                    class="form-check-input mt-0" 
                                    type="checkbox" 
                                    id="selectAllAvailable"
                                    :checked="isAllAvailableSelected"
                                    @change="toggleSelectAllAvailable"
                                />
                                <label class="form-check-label cursor-pointer fw-semibold" for="selectAllAvailable">
                                    Chọn tất cả ({{ selectedAvailableCodes.length }} đã chọn)
                                </label>
                            </div>

                            <div class="d-flex align-items-center gap-1.5">
                                <button 
                                    class="btn btn-sm btn-outline-dark rounded-pill px-2.5 py-1 font-11 fw-bold d-flex align-items-center gap-1"
                                    :disabled="selectedAvailableCodes.length === 0"
                                    @click="capQuyenDaChon"
                                    title="Cấp các quyền đang tích chọn sang bảng bên phải"
                                >
                                    <span>Cấp đã chọn</span>
                                    <i class="bx bx-right-arrow-alt font-14"></i>
                                </button>
                                <button 
                                    class="btn btn-sm rounded-pill px-2.5 py-1 font-11 fw-bold text-white d-flex align-items-center gap-1"
                                    style="background-color: #242424;"
                                    :disabled="availableListFiltered.length === 0"
                                    @click="capTatCa"
                                    title="Cấp toàn bộ chức năng khả dụng sang bảng bên phải"
                                >
                                    <span>Cấp tất cả</span>
                                    <i class="bx bx-chevrons-right font-14"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Table 1 Body -->
                    <div class="table-responsive flex-grow-1" style="max-height: 480px; overflow-y: auto;">
                        <table class="table align-middle mb-0 transfer-table">
                            <thead class="sticky-top bg-light" style="border-bottom: 1px solid #E2E8F0; z-index: 2;">
                                <tr class="font-11 text-muted text-uppercase tracking-wider">
                                    <th style="width: 40px;" class="ps-3 text-center"></th>
                                    <th>CHỨC NĂNG & MÃ QUYỀN</th>
                                    <th style="width: 130px;">NHÓM MODULE</th>
                                    <th style="width: 100px;" class="pe-3 text-end">CẤP QUYỀN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr 
                                    v-for="item in availableListFiltered" 
                                    :key="item.code" 
                                    class="transfer-row cursor-pointer"
                                    :class="{ 'row-selected': selectedAvailableCodes.includes(item.code) }"
                                    @click="toggleSelectAvailable(item.code)"
                                >
                                    <!-- Checkbox -->
                                    <td class="ps-3 text-center" @click.stop>
                                        <input 
                                            class="form-check-input mt-0" 
                                            type="checkbox" 
                                            :value="item.code" 
                                            v-model="selectedAvailableCodes" 
                                        />
                                    </td>

                                    <!-- Name & Code -->
                                    <td>
                                        <div class="fw-bold text-dark font-12 mb-0.5">{{ item.name }}</div>
                                        <code class="font-10 text-muted font-monospace">{{ item.code }}</code>
                                    </td>

                                    <!-- Module Tag -->
                                    <td>
                                        <span class="badge rounded-pill font-10 fw-semibold px-2 py-0.5" :style="{ backgroundColor: getModuleBadgeBg(item.group), color: getModuleBadgeColor(item.group) }">
                                            {{ item.group }}
                                        </span>
                                    </td>

                                    <!-- Quick Grant Button -->
                                    <td class="pe-3 text-end" @click.stop>
                                        <button 
                                            class="btn btn-sm btn-pink-gradient text-white rounded-pill px-2.5 py-1 font-11 fw-bold shadow-xs d-inline-flex align-items-center gap-1"
                                            @click="capQuyenMotMuc(item)"
                                            title="Cấp quyền này ngay lập tức"
                                        >
                                            <span>+ Cấp</span>
                                            <i class="bx bx-right-arrow-alt font-14"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Empty State for Table 1 -->
                                <tr v-if="availableListFiltered.length === 0">
                                    <td colspan="4" class="text-center py-5 text-muted font-12">
                                        <i class="bx bx-check-double font-32 d-block mb-2 text-success"></i>
                                        <span v-if="availableList.length === 0">
                                            Tuyệt vời! Chức vụ này đã được cấp toàn bộ 100% chức năng hệ thống.
                                        </span>
                                        <span v-else>
                                            Không có chức năng nào phù hợp với bộ lọc tìm kiếm.
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Table 1 Footer -->
                    <div class="p-2.5 px-3 border-top bg-light font-11 text-muted d-flex justify-content-between align-items-center">
                        <span>Click dòng để chọn nhiều • Click <b>+ Cấp</b> để chuyển nhanh sang bảng đã cấp</span>
                        <span class="fw-semibold">{{ availableList.length }} mục chưa cấp</span>
                    </div>
                </div>
            </div>

            <!-- BẢNG 2 (BÊN PHẢI): DANH SÁCH CHỨC NĂNG ĐÃ ĐƯỢC CẤP CHO CHỨC VỤ HIỆN TẠI -->
            <div class="col-12 col-xl-6">
                <div class="card border-0 rounded-4 shadow-xs bg-white h-100 d-flex flex-column overflow-hidden">
                    <!-- Table 2 Header -->
                    <div class="p-3 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="table-header-icon rounded-circle d-flex align-items-center justify-content-center" style="background-color: #242424; color: #E7E9EB; width: 32px; height: 32px;">
                                <i class="bx bx-shield-quarter font-16"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark font-14 mb-0">
                                    Chức Năng Đã Cấp Cho: <span style="color: #242424;">{{ currentRole.name }}</span>
                                </h6>
                                <small class="text-muted font-11">Danh mục quyền hạn người dùng này được phép thao tác</small>
                            </div>
                        </div>
                        <span class="badge rounded-pill font-11 fw-bold px-2.5 py-1 text-white" style="background-color: #242424;">
                            {{ assignedListFiltered.length }} đã cấp
                        </span>
                    </div>

                    <!-- Search & Filter Controls for Table 2 -->
                    <div class="p-3 border-bottom" style="background-color: #FAFAFA;">
                        <div class="row g-2">
                            <!-- Search in Assigned -->
                            <div class="col-12 col-sm-6">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white border-end-0 rounded-start-pill text-muted ps-2.5">
                                        <i class="bx bx-search"></i>
                                    </span>
                                    <input 
                                        type="text" 
                                        class="form-control border-start-0 rounded-end-pill font-12 bg-white" 
                                        placeholder="Tìm trong các quyền đã cấp..."
                                        v-model="searchAssigned"
                                    />
                                </div>
                            </div>

                            <!-- Module Group Filter -->
                            <div class="col-12 col-sm-6">
                                <select class="form-select form-select-sm rounded-pill font-12 bg-white border" v-model="filterGroupAssigned">
                                    <option value="">Tất cả nhóm nghiệp vụ</option>
                                    <option v-for="g in moduleGroups" :key="g" :value="g">{{ g }}</option>
                                </select>
                            </div>
                        </div>

                        <!-- Multi-select Toolbar for Table 2 -->
                        <div class="d-flex justify-content-between align-items-center mt-2.5 pt-2 border-top font-11 text-muted">
                            <div class="form-check form-check-inline m-0 d-flex align-items-center gap-1.5 cursor-pointer">
                                <input 
                                    class="form-check-input mt-0" 
                                    type="checkbox" 
                                    id="selectAllAssigned"
                                    :checked="isAllAssignedSelected"
                                    @change="toggleSelectAllAssigned"
                                />
                                <label class="form-check-label cursor-pointer fw-semibold" for="selectAllAssigned">
                                    Chọn tất cả ({{ selectedAssignedCodes.length }} đã chọn)
                                </label>
                            </div>

                            <div class="d-flex align-items-center gap-1.5">
                                <button 
                                    class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1 font-11 fw-bold d-flex align-items-center gap-1"
                                    :disabled="selectedAssignedCodes.length === 0"
                                    @click="thuHoiQuyenDaChon"
                                    title="Thu hồi các quyền đang tích chọn về bảng bên trái"
                                >
                                    <i class="bx bx-left-arrow-alt font-14"></i>
                                    <span>Thu hồi đã chọn</span>
                                </button>
                                <button 
                                    class="btn btn-sm btn-light border text-danger rounded-pill px-2.5 py-1 font-11 fw-bold d-flex align-items-center gap-1"
                                    :disabled="assignedListFiltered.length === 0"
                                    @click="thuHoiTatCa"
                                    title="Thu hồi toàn bộ chức năng về bảng bên trái"
                                >
                                    <i class="bx bx-chevrons-left font-14"></i>
                                    <span>Thu hồi tất cả</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Table 2 Body -->
                    <div class="table-responsive flex-grow-1" style="max-height: 480px; overflow-y: auto;">
                        <table class="table align-middle mb-0 transfer-table">
                            <thead class="sticky-top bg-light" style="border-bottom: 1px solid #E2E8F0; z-index: 2;">
                                <tr class="font-11 text-muted text-uppercase tracking-wider">
                                    <th style="width: 40px;" class="ps-3 text-center"></th>
                                    <th>CHỨC NĂNG ĐÃ CẤP</th>
                                    <th style="width: 130px;">NHÓM MODULE</th>
                                    <th style="width: 100px;" class="pe-3 text-end">THU HỒI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr 
                                    v-for="item in assignedListFiltered" 
                                    :key="item.code" 
                                    class="transfer-row cursor-pointer"
                                    :class="{ 'row-selected-danger': selectedAssignedCodes.includes(item.code) }"
                                    @click="toggleSelectAssigned(item.code)"
                                >
                                    <!-- Checkbox -->
                                    <td class="ps-3 text-center" @click.stop>
                                        <input 
                                            class="form-check-input mt-0" 
                                            type="checkbox" 
                                            :value="item.code" 
                                            v-model="selectedAssignedCodes" 
                                        />
                                    </td>

                                    <!-- Name & Code -->
                                    <td>
                                        <div class="fw-bold text-dark font-12 mb-0.5">
                                            <i class="bx bx-check-circle text-success me-1"></i>
                                            {{ item.name }}
                                        </div>
                                        <code class="font-10 text-muted font-monospace">{{ item.code }}</code>
                                    </td>

                                    <!-- Module Tag -->
                                    <td>
                                        <span class="badge rounded-pill font-10 fw-semibold px-2 py-0.5" :style="{ backgroundColor: getModuleBadgeBg(item.group), color: getModuleBadgeColor(item.group) }">
                                            {{ item.group }}
                                        </span>
                                    </td>

                                    <!-- Quick Revoke Button -->
                                    <td class="pe-3 text-end" @click.stop>
                                        <button 
                                            class="btn btn-sm btn-light border text-danger rounded-pill px-2.5 py-1 font-11 fw-bold shadow-xs d-inline-flex align-items-center gap-1"
                                            @click="thuHoiQuyenMotMuc(item)"
                                            title="Thu hồi quyền này khỏi chức vụ"
                                        >
                                            <i class="bx bx-left-arrow-alt font-14"></i>
                                            <span>Thu hồi</span>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Empty State for Table 2 -->
                                <tr v-if="assignedListFiltered.length === 0">
                                    <td colspan="4" class="text-center py-5 text-muted font-12">
                                        <i class="bx bx-shield-x font-32 d-block mb-2 text-warning"></i>
                                        <span v-if="assignedList.length === 0">
                                            Chức vụ này chưa được cấp bất kỳ quyền hạn nào! Hãy chọn chức năng ở bảng bên trái và bấm <b>+ Cấp</b>.
                                        </span>
                                        <span v-else>
                                            Không có chức năng đã cấp nào khớp với bộ lọc tìm kiếm.
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Table 2 Footer -->
                    <div class="p-2.5 px-3 border-top bg-light font-11 text-muted d-flex justify-content-between align-items-center">
                        <span>Click <b>Thu hồi</b> để hủy quyền và trả về bảng chức năng hệ thống</span>
                        <span class="fw-semibold text-dark">{{ assignedList.length }} mục đang hoạt động</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- 3. Bottom Security & Audit Notice Bar -->
        <div class="card border-0 rounded-4 shadow-xs bg-white p-3 p-lg-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="background-color: #242424; width: 40px; height: 40px;">
                        <i class="bx bx-shield-check font-22"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark font-13 mb-0.5">Cơ chế Kiểm soát Truy cập Dựa trên Vai trò (RBAC Đà Nẵng IOC)</h6>
                        <small class="text-muted font-11">
                            Mọi thay đổi chuyển giao quyền sẽ được tự động đồng bộ vào bảng mapping thực thể <code>chuc_vu_chuc_nang</code> 
                            và có hiệu lực tại phiên đăng nhập tiếp theo của quản trị viên.
                        </small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-light border rounded-pill px-3 py-1.5 font-12 fw-semibold" @click="xemNhatKyAudit">
                        <i class="bx bx-time-five me-1"></i> Tra Cứu Audit Logs
                    </button>
                    <button class="btn btn-pink-gradient text-white rounded-pill px-4 py-1.5 font-12 fw-bold shadow-xs" @click="luuCauHinhPhanQuyen">
                        <i class="bx bx-check me-1"></i> Áp Dụng Ngay
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'PhanQuyenRbacComponent',
    data() {
        return {
            // Danh sách chức vụ trong hệ thống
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
                    desc: 'Toàn quyền kiểm soát hệ thống, quản trị hạ tầng số và phê duyệt cấu hình cổng IOC.',
                    userCount: 12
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
                    desc: 'Thẩm định giấy phép lữ hành quốc tế (KYC), kiểm duyệt chương trình tour và lịch trình.',
                    userCount: 8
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
                    desc: 'Biên tập tọa độ điểm đến POI, ranh giới OpenStreetMap và kiểm duyệt đề xuất địa điểm.',
                    userCount: 6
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
                    desc: 'Đối soát ngân sách sàn, điều phối chiến dịch voucher kích cầu DIFF và quyết toán doanh thu.',
                    userCount: 4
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
                    desc: 'Tiếp nhận báo cáo phản ánh vi phạm, xử lý tranh chấp khiếu nại giữa du khách và nhà cung ứng.',
                    userCount: 10
                }
            ],

            // ID chức vụ đang chọn
            selectedRoleId: 2, // Mặc định Moderator Tour & Đối Tác

            // Toàn bộ danh mục 31 chức năng hệ thống
            allFunctions: [
                // AI Engine
                { code: 'FUNC_AI_ROUTING', name: 'Thuật toán Tối ưu hóa lộ trình Genetic Algorithm', group: 'AI Engine' },
                { code: 'FUNC_AI_GUARDIAN', name: 'Hệ thống Cảnh báo rủi ro an toàn du khách AI Guardian', group: 'AI Engine' },
                { code: 'FUNC_AI_TAG_PREDICTION', name: 'Dự đoán xu hướng du lịch & Đề xuất sở thích AI', group: 'AI Engine' },
                { code: 'FUNC_AI_CHATBOT', name: 'Trợ lý tư vấn du lịch thông minh SmartTrip Assistant', group: 'AI Engine' },

                // Quản lý Tour
                { code: 'FUNC_TOUR_VIEW', name: 'Tra cứu & Xem danh mục gói tour du lịch lữ hành', group: 'Quản lý Tour' },
                { code: 'FUNC_TOUR_CREATE', name: 'Thêm mới & Soạn thảo chương trình tour du lịch', group: 'Quản lý Tour' },
                { code: 'FUNC_TOUR_APPROVE', name: 'Thẩm định & Phê duyệt nội dung tour lữ hành', group: 'Quản lý Tour' },
                { code: 'FUNC_TOUR_PRICE', name: 'Kiểm duyệt bảng giá & Lịch khởi hành tour', group: 'Quản lý Tour' },
                { code: 'FUNC_TOUR_LOCK', name: 'Tạm dừng kinh doanh & Đình chỉ mở bán tour vi phạm', group: 'Quản lý Tour' },

                // Đối tác Lữ hành
                { code: 'FUNC_PARTNER_KYC', name: 'Xét duyệt hồ sơ pháp nhân đối tác du lịch mới (KYC)', group: 'Đối tác' },
                { code: 'FUNC_PARTNER_LICENCE', name: 'Thẩm định giấy phép kinh doanh lữ hành quốc tế', group: 'Đối tác' },
                { code: 'FUNC_PARTNER_LOCK', name: 'Tạm khóa tài khoản doanh nghiệp vi phạm quy chế', group: 'Đối tác' },
                { code: 'FUNC_PARTNER_RATING', name: 'Đánh giá & Phân hạng mức độ uy tín đối tác B2B', group: 'Đối tác' },

                // Dữ liệu Địa điểm & GIS
                { code: 'FUNC_POI_CREATE', name: 'Khai báo & Thêm mới địa điểm du lịch POI chính thống', group: 'POI & GIS' },
                { code: 'FUNC_POI_APPROVE', name: 'Kiểm duyệt địa điểm đề xuất từ cộng đồng du khách', group: 'POI & GIS' },
                { code: 'FUNC_POI_OSM', name: 'Hiệu chỉnh tọa độ định vị & Boundary OpenStreetMap', group: 'POI & GIS' },
                { code: 'FUNC_CATEGORY_MANAGE', name: 'Quản lý danh mục loại hình điểm đến du lịch', group: 'POI & GIS' },
                { code: 'FUNC_TAG_MANAGE', name: 'Quản lý hệ thống Thẻ sở thích & Phân loại AI Tags', group: 'POI & GIS' },

                // Tài chính & Voucher
                { code: 'FUNC_VOUCHER_CREATE', name: 'Tạo mới & Cấu hình chiến dịch voucher kích cầu DIFF', group: 'Tài chính' },
                { code: 'FUNC_VOUCHER_APPROVE', name: 'Phê duyệt giải ngân hạn mức ngân sách voucher sàn', group: 'Tài chính' },
                { code: 'FUNC_SETTLEMENT', name: 'Đối soát & Quyết toán doanh thu bán tour với đối tác', group: 'Tài chính' },
                { code: 'FUNC_ESCROW_FUND', name: 'Quản lý quỹ ký quỹ bồi thường rủi ro lữ hành', group: 'Tài chính' },

                // Tài khoản & Quản trị hệ thống
                { code: 'FUNC_USER_MANAGE', name: 'Quản lý hồ sơ tài khoản du khách toàn hệ thống', group: 'Tài khoản' },
                { code: 'FUNC_ADMIN_MANAGE', name: 'Quản lý danh sách cán bộ quản trị viên Đà Nẵng IOC', group: 'Tài khoản' },
                { code: 'FUNC_ROLE_MANAGE', name: 'Quản lý danh mục chức vụ & Vai trò quản trị', group: 'Tài khoản' },
                { code: 'FUNC_PERMISSION_CONFIG', name: 'Cấu hình phân quyền động RBAC', group: 'Tài khoản' },
                { code: 'FUNC_MODULE_CONFIG', name: 'Khai báo & Quản lý danh mục chức năng nghiệp vụ', group: 'Tài khoản' },

                // Giám sát & Báo cáo
                { code: 'FUNC_REVIEW_MODERATION', name: 'Kiểm duyệt đánh giá UGC & Xử lý bình luận spam', group: 'Giám sát' },
                { code: 'FUNC_DISPUTE_SOLVE', name: 'Tiếp nhận & Điều phối giải quyết báo cáo vi phạm', group: 'Giám sát' },
                { code: 'FUNC_STATISTICS_VIEW', name: 'Tra cứu & Xuất báo cáo thống kê doanh thu toàn sàn', group: 'Giám sát' },
                { code: 'FUNC_LOG_AUDIT', name: 'Tra cứu lịch sử truy cập & Nhật ký bảo mật Audit Logs', group: 'Giám sát' }
            ],

            // Mapping danh sách quyền đã cấp cho từng Role (Role ID -> Array of function codes)
            rolePermissionsMap: {
                // 1: Super Admin -> Có tất cả
                1: [
                    'FUNC_AI_ROUTING', 'FUNC_AI_GUARDIAN', 'FUNC_AI_TAG_PREDICTION', 'FUNC_AI_CHATBOT',
                    'FUNC_TOUR_VIEW', 'FUNC_TOUR_CREATE', 'FUNC_TOUR_APPROVE', 'FUNC_TOUR_PRICE', 'FUNC_TOUR_LOCK',
                    'FUNC_PARTNER_KYC', 'FUNC_PARTNER_LICENCE', 'FUNC_PARTNER_LOCK', 'FUNC_PARTNER_RATING',
                    'FUNC_POI_CREATE', 'FUNC_POI_APPROVE', 'FUNC_POI_OSM', 'FUNC_CATEGORY_MANAGE', 'FUNC_TAG_MANAGE',
                    'FUNC_VOUCHER_CREATE', 'FUNC_VOUCHER_APPROVE', 'FUNC_SETTLEMENT', 'FUNC_ESCROW_FUND',
                    'FUNC_USER_MANAGE', 'FUNC_ADMIN_MANAGE', 'FUNC_ROLE_MANAGE', 'FUNC_PERMISSION_CONFIG', 'FUNC_MODULE_CONFIG',
                    'FUNC_REVIEW_MODERATION', 'FUNC_DISPUTE_SOLVE', 'FUNC_STATISTICS_VIEW', 'FUNC_LOG_AUDIT'
                ],
                // 2: Moderator Tour & Đối Tác
                2: [
                    'FUNC_TOUR_VIEW', 'FUNC_TOUR_CREATE', 'FUNC_TOUR_APPROVE', 'FUNC_TOUR_PRICE', 'FUNC_TOUR_LOCK',
                    'FUNC_PARTNER_KYC', 'FUNC_PARTNER_LICENCE', 'FUNC_PARTNER_LOCK', 'FUNC_PARTNER_RATING',
                    'FUNC_POI_CREATE', 'FUNC_POI_APPROVE',
                    'FUNC_REVIEW_MODERATION', 'FUNC_DISPUTE_SOLVE', 'FUNC_STATISTICS_VIEW'
                ],
                // 3: GIS & Data Moderator
                3: [
                    'FUNC_POI_CREATE', 'FUNC_POI_APPROVE', 'FUNC_POI_OSM', 
                    'FUNC_CATEGORY_MANAGE', 'FUNC_TAG_MANAGE',
                    'FUNC_AI_ROUTING', 'FUNC_AI_TAG_PREDICTION', 'FUNC_TOUR_VIEW'
                ],
                // 4: Finance & Settlement
                4: [
                    'FUNC_VOUCHER_CREATE', 'FUNC_VOUCHER_APPROVE', 'FUNC_SETTLEMENT', 'FUNC_ESCROW_FUND',
                    'FUNC_STATISTICS_VIEW', 'FUNC_TOUR_VIEW'
                ],
                // 5: Support & Dispute Officer
                5: [
                    'FUNC_DISPUTE_SOLVE', 'FUNC_REVIEW_MODERATION', 'FUNC_AI_GUARDIAN',
                    'FUNC_USER_MANAGE', 'FUNC_TOUR_VIEW'
                ]
            },

            // Filter & Search states cho Bảng 1 (Khả dụng)
            searchAvailable: '',
            filterGroupAvailable: '',
            selectedAvailableCodes: [],

            // Filter & Search states cho Bảng 2 (Đã cấp)
            searchAssigned: '',
            filterGroupAssigned: '',
            selectedAssignedCodes: []
        };
    },
    computed: {
        currentRole() {
            return this.roles.find(r => r.id === Number(this.selectedRoleId)) || this.roles[0];
        },
        moduleGroups() {
            return ['AI Engine', 'Quản lý Tour', 'Đối tác', 'POI & GIS', 'Tài chính', 'Tài khoản', 'Giám sát'];
        },
        assignedCodes() {
            return this.rolePermissionsMap[this.selectedRoleId] || [];
        },
        // Danh sách các chức năng đã cấp cho role hiện tại
        assignedList() {
            return this.allFunctions.filter(fn => this.assignedCodes.includes(fn.code));
        },
        // Danh sách các chức năng chưa cấp (khả dụng) cho role hiện tại
        availableList() {
            return this.allFunctions.filter(fn => !this.assignedCodes.includes(fn.code));
        },
        // Lọc cho Bảng 1 (Khả dụng)
        availableListFiltered() {
            return this.availableList.filter(fn => {
                const matchSearch = !this.searchAvailable || 
                    fn.name.toLowerCase().includes(this.searchAvailable.toLowerCase()) ||
                    fn.code.toLowerCase().includes(this.searchAvailable.toLowerCase());
                const matchGroup = !this.filterGroupAvailable || fn.group === this.filterGroupAvailable;
                return matchSearch && matchGroup;
            });
        },
        // Lọc cho Bảng 2 (Đã cấp)
        assignedListFiltered() {
            return this.assignedList.filter(fn => {
                const matchSearch = !this.searchAssigned || 
                    fn.name.toLowerCase().includes(this.searchAssigned.toLowerCase()) ||
                    fn.code.toLowerCase().includes(this.searchAssigned.toLowerCase());
                const matchGroup = !this.filterGroupAssigned || fn.group === this.filterGroupAssigned;
                return matchSearch && matchGroup;
            });
        },
        percentAssigned() {
            if (this.allFunctions.length === 0) return 0;
            return Math.round((this.assignedList.length / this.allFunctions.length) * 100);
        },
        isAllAvailableSelected() {
            if (this.availableListFiltered.length === 0) return false;
            return this.availableListFiltered.every(fn => this.selectedAvailableCodes.includes(fn.code));
        },
        isAllAssignedSelected() {
            if (this.assignedListFiltered.length === 0) return false;
            return this.assignedListFiltered.every(fn => this.selectedAssignedCodes.includes(fn.code));
        }
    },
    created() {
        // Nhận param query từ URL nếu người dùng đến từ trang Quản lý chức vụ (?role_id=...)
        if (this.$route.query.role_id) {
            const roleId = Number(this.$route.query.role_id);
            if (this.roles.some(r => r.id === roleId)) {
                this.selectedRoleId = roleId;
            }
        }
    },
    methods: {
        onRoleChange() {
            // Xóa các lựa chọn checkbox tạm thời khi đổi chức vụ
            this.selectedAvailableCodes = [];
            this.selectedAssignedCodes = [];
        },
        getModuleBadgeBg(group) {
            switch (group) {
                case 'AI Engine': return '#F5F3FF';
                case 'Quản lý Tour': return '#E7E9EB';
                case 'Đối tác': return '#E0F2FE';
                case 'POI & GIS': return '#FEF3C7';
                case 'Tài chính': return '#DCFCE7';
                case 'Tài khoản': return '#F1F5F9';
                case 'Giám sát': return '#FEE2E2';
                default: return '#F1F5F9';
            }
        },
        getModuleBadgeColor(group) {
            switch (group) {
                case 'AI Engine': return '#7C3AED';
                case 'Quản lý Tour': return '#242424';
                case 'Đối tác': return '#0284C7';
                case 'POI & GIS': return '#D97706';
                case 'Tài chính': return '#16A34A';
                case 'Tài khoản': return '#475569';
                case 'Giám sát': return '#DC2626';
                default: return '#475569';
            }
        },

        // --- TƯƠNG TÁC BẢNG 1: CHỨC NĂNG KHẢ DỤNG ---
        toggleSelectAvailable(code) {
            const idx = this.selectedAvailableCodes.indexOf(code);
            if (idx === -1) {
                this.selectedAvailableCodes.push(code);
            } else {
                this.selectedAvailableCodes.splice(idx, 1);
            }
        },
        toggleSelectAllAvailable(e) {
            if (e.target.checked) {
                this.selectedAvailableCodes = this.availableListFiltered.map(fn => fn.code);
            } else {
                this.selectedAvailableCodes = [];
            }
        },
        capQuyenMotMuc(item) {
            // Chuyển chức năng từ Khả dụng sang Đã cấp ngay lập tức
            if (!this.rolePermissionsMap[this.selectedRoleId]) {
                this.rolePermissionsMap[this.selectedRoleId] = [];
            }
            if (!this.rolePermissionsMap[this.selectedRoleId].includes(item.code)) {
                this.rolePermissionsMap[this.selectedRoleId].push(item.code);
            }
            // Loại bỏ khỏi danh sách tích chọn nếu có
            this.selectedAvailableCodes = this.selectedAvailableCodes.filter(c => c !== item.code);
        },
        capQuyenDaChon() {
            if (this.selectedAvailableCodes.length === 0) return;
            if (!this.rolePermissionsMap[this.selectedRoleId]) {
                this.rolePermissionsMap[this.selectedRoleId] = [];
            }
            this.selectedAvailableCodes.forEach(code => {
                if (!this.rolePermissionsMap[this.selectedRoleId].includes(code)) {
                    this.rolePermissionsMap[this.selectedRoleId].push(code);
                }
            });
            this.selectedAvailableCodes = [];
        },
        capTatCa() {
            if (this.availableListFiltered.length === 0) return;
            if (!this.rolePermissionsMap[this.selectedRoleId]) {
                this.rolePermissionsMap[this.selectedRoleId] = [];
            }
            this.availableListFiltered.forEach(fn => {
                if (!this.rolePermissionsMap[this.selectedRoleId].includes(fn.code)) {
                    this.rolePermissionsMap[this.selectedRoleId].push(fn.code);
                }
            });
            this.selectedAvailableCodes = [];
        },

        // --- TƯƠNG TÁC BẢNG 2: CHỨC NĂNG ĐÃ ĐƯỢC CẤP ---
        toggleSelectAssigned(code) {
            const idx = this.selectedAssignedCodes.indexOf(code);
            if (idx === -1) {
                this.selectedAssignedCodes.push(code);
            } else {
                this.selectedAssignedCodes.splice(idx, 1);
            }
        },
        toggleSelectAllAssigned(e) {
            if (e.target.checked) {
                this.selectedAssignedCodes = this.assignedListFiltered.map(fn => fn.code);
            } else {
                this.selectedAssignedCodes = [];
            }
        },
        thuHoiQuyenMotMuc(item) {
            // Chuyển chức năng từ Đã cấp quay trở lại Khả dụng ngay lập tức
            if (this.rolePermissionsMap[this.selectedRoleId]) {
                this.rolePermissionsMap[this.selectedRoleId] = this.rolePermissionsMap[this.selectedRoleId].filter(c => c !== item.code);
            }
            // Loại bỏ khỏi danh sách tích chọn nếu có
            this.selectedAssignedCodes = this.selectedAssignedCodes.filter(c => c !== item.code);
        },
        thuHoiQuyenDaChon() {
            if (this.selectedAssignedCodes.length === 0) return;
            if (this.rolePermissionsMap[this.selectedRoleId]) {
                this.rolePermissionsMap[this.selectedRoleId] = this.rolePermissionsMap[this.selectedRoleId].filter(c => !this.selectedAssignedCodes.includes(c));
            }
            this.selectedAssignedCodes = [];
        },
        thuHoiTatCa() {
            if (this.assignedListFiltered.length === 0) return;
            const codesToRemove = this.assignedListFiltered.map(fn => fn.code);
            if (this.rolePermissionsMap[this.selectedRoleId]) {
                this.rolePermissionsMap[this.selectedRoleId] = this.rolePermissionsMap[this.selectedRoleId].filter(c => !codesToRemove.includes(c));
            }
            this.selectedAssignedCodes = [];
        },

        // --- CÁC THAO TÁC CẤU HÌNH & HỆ THỐNG ---
        luuCauHinhPhanQuyen() {
            alert(`Lưu thành công cấu hình phân quyền cho chức vụ "${this.currentRole.name}"!\nĐã gán ${this.assignedList.length} chức năng nghiệp vụ vào thực thể chuc_vu_chuc_nang.`);
        },
        khoiPhucMacDinh() {
            if (confirm(`Bạn có muốn khôi phục phân quyền mặc định ban đầu cho chức vụ "${this.currentRole.name}"?`)) {
                if (this.currentRole.id === 1) {
                    this.rolePermissionsMap[1] = this.allFunctions.map(f => f.code);
                } else if (this.currentRole.id === 2) {
                    this.rolePermissionsMap[2] = [
                        'FUNC_TOUR_VIEW', 'FUNC_TOUR_CREATE', 'FUNC_TOUR_APPROVE', 'FUNC_TOUR_PRICE', 'FUNC_TOUR_LOCK',
                        'FUNC_PARTNER_KYC', 'FUNC_PARTNER_LICENCE', 'FUNC_PARTNER_LOCK', 'FUNC_PARTNER_RATING',
                        'FUNC_POI_CREATE', 'FUNC_POI_APPROVE',
                        'FUNC_REVIEW_MODERATION', 'FUNC_DISPUTE_SOLVE', 'FUNC_STATISTICS_VIEW'
                    ];
                } else {
                    this.rolePermissionsMap[this.selectedRoleId] = ['FUNC_TOUR_VIEW', 'FUNC_POI_CREATE'];
                }
                this.selectedAvailableCodes = [];
                this.selectedAssignedCodes = [];
                alert('Đã khôi phục phân quyền mặc định thành công!');
            }
        },
        saoChepQuyen() {
            const sourceRoleName = prompt('Nhập tên vai trò mẫu bạn muốn sao chép phân quyền (VD: Super Admin):', 'Super Admin');
            if (sourceRoleName) {
                const src = this.roles.find(r => r.name.toLowerCase().includes(sourceRoleName.toLowerCase()));
                if (src) {
                    this.rolePermissionsMap[this.selectedRoleId] = [...(this.rolePermissionsMap[src.id] || [])];
                    this.selectedAvailableCodes = [];
                    this.selectedAssignedCodes = [];
                    alert(`Đã sao chép toàn bộ ${this.rolePermissionsMap[this.selectedRoleId].length} quyền từ "${src.name}" sang "${this.currentRole.name}"!`);
                } else {
                    alert('Không tìm thấy chức vụ nguồn phù hợp!');
                }
            }
        },
        xemNhatKyAudit() {
            alert('Đang tải nhật ký kiểm soát truy cập và phân quyền (RBAC Audit Logs) của Trung tâm IOC Đà Nẵng...');
        }
    }
};
</script>

<style scoped>
.phan-quyen-page {
    background-color: #F8FAFC;
    min-height: 100vh;
}

/* Colors in Pure Black (#242424) & Pure White (#E7E9EB) */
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
    width: 40px;
    height: 40px;
}

/* Dual-Table Transfer Styles */
.transfer-table th {
    font-weight: 600;
    font-size: 11px;
    padding-top: 10px;
    padding-bottom: 10px;
}
.transfer-row {
    transition: background-color 0.15s ease;
    border-bottom: 1px solid #F1F5F9;
}
.transfer-row:hover {
    background-color: #F8FAFC;
}
.row-selected {
    background-color: #F1F5F9 !important;
}
.row-selected-danger {
    background-color: #FEF2F2 !important;
}

.cursor-pointer {
    cursor: pointer;
}

.shadow-xs {
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.font-10 { font-size: 10px; }
.font-11 { font-size: 11px; }
.font-12 { font-size: 12px; }
.font-13 { font-size: 13px; }
.font-14 { font-size: 14px; }
.font-16 { font-size: 16px; }
.font-20 { font-size: 20px; }
.font-22 { font-size: 22px; }
.font-24 { font-size: 24px; }
.font-32 { font-size: 32px; }

.tracking-wider { letter-spacing: 0.05em; }

.text-truncate {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
</style>
