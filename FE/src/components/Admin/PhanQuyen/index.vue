<template>
    <div class="phan-quyen-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border border-pink-subtle" style="background-color: #E7E9EB;">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #242424;">DYNAMIC RBAC TRANSFER WORKFLOW</span>
                    <span class="text-muted font-11 ms-1">Đồng bộ RBAC</span>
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
                <button class="btn btn-outline-secondary rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" style="background-color: #E7E9EB; color: #242424; border: 1px solid rgba(36, 36, 36, 0.15);" @click="openModalSaoChep">
                    <i class="bx bx-copy font-16"></i>
                    <span>Sao Chép Quyền...</span>
                </button>
                <button class="btn btn-outline-secondary rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" style="background-color: #FFFFFF; color: #242424; border: 1px solid rgba(36, 36, 36, 0.15);" @click="khoiPhucMacDinh">
                    <i class="bx bx-history font-16"></i>
                    <span>Khôi Phục Mặc Định</span>
                </button>
                <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1.5" @click="loadData">
                    <i class="bx bx-refresh font-16" :class="{ 'bx-spin': is_loading }"></i>
                    <span>Làm Mới Dữ Liệu</span>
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
                            <option v-for="role in list_chuc_vu" :key="role.ma_chuc_vu || role.id" :value="role.ma_chuc_vu || role.id">
                                {{ role.ten_chuc_vu }}
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Role Info Details & Meta -->
                <div class="col-12 col-md-7 col-lg-5">
                    <div class="d-flex align-items-center gap-3 p-2.5 rounded-3 border" style="background-color: #FAFAFA;">
                        <div class="role-icon-box rounded-circle d-flex align-items-center justify-content-center shadow-xs flex-shrink-0"
                            :style="getRoleBadgeStyle(currentRole.ten_chuc_vu)">
                            <i class="bx bx-shield-quarter font-20"></i>
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="d-flex align-items-center gap-2 mb-0.5">
                                <span class="fw-bold font-13 text-dark text-truncate">{{ currentRole.ten_chuc_vu || 'Chưa chọn chức vụ' }}</span>
                                <span class="badge rounded-pill font-10 fw-bold px-2 py-0.5" 
                                    :style="currentRole.trang_thai == 1 ? { backgroundColor: '#DCFCE7', color: '#16A34A' } : { backgroundColor: '#FEE2E2', color: '#DC2626' }">
                                    {{ currentRole.trang_thai == 1 ? 'Đang hoạt động' : 'Tạm ngưng' }}
                                </span>
                            </div>
                            <small class="text-muted font-11 d-block text-truncate">
                                {{ currentRole.mo_ta || 'Không có mô tả cho chức vụ này' }}
                            </small>
                        </div>
                        <div class="text-end flex-shrink-0 d-none d-sm-block">
                            <span class="badge rounded-pill bg-light text-dark border font-11">
                                <i class="bx bx-user me-1 text-muted"></i>{{ currentRole.so_nhan_su || 0 }} nhân sự
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Stats summary badge -->
                <div class="col-12 col-lg-3 text-lg-end">
                    <div class="d-inline-flex flex-column align-items-lg-end">
                        <div class="font-11 text-muted fw-semibold mb-1">
                            Quyền hạn hiện tại: <b style="color: #242424;">{{ list_quyen_da_cap.length }} / {{ list_chuc_nang.length }} Chức năng</b>
                        </div>
                        <div class="progress rounded-pill" style="height: 8px; width: 180px; background-color: #E2E8F0;">
                            <div 
                                class="progress-bar rounded-pill" 
                                role="progressbar" 
                                :style="{ width: percentAssigned + '%', backgroundColor: '#242424' }"
                            ></div>
                        </div>
                        <small class="font-10 text-muted mt-1">Đạt {{ percentAssigned }}% độ phủ chức năng</small>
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
                                        placeholder="Tìm tên hoặc mô tả chức năng..."
                                        v-model="searchAvailable"
                                    />
                                </div>
                            </div>

                            <!-- Module Group Filter -->
                            <div class="col-12 col-sm-6">
                                <select class="form-select form-select-sm rounded-pill font-12 bg-white border" v-model="filterGroupAvailable">
                                    <option value="">Tất cả nhóm module</option>
                                    <option v-for="g in moduleGroups" :key="g" :value="g">{{ formatModuleName(g) }}</option>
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
                                    Chọn tất cả ({{ selectedAvailableIds.length }} đã chọn)
                                </label>
                            </div>

                            <div class="d-flex align-items-center gap-1.5">
                                <button 
                                    class="btn btn-sm btn-outline-dark rounded-pill px-2.5 py-1 font-11 fw-bold d-flex align-items-center gap-1"
                                    :disabled="selectedAvailableIds.length === 0"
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
                                    <th>CHỨC NĂNG HỆ THỐNG</th>
                                    <th style="width: 140px;">NHÓM MODULE</th>
                                    <th style="width: 90px;" class="pe-3 text-end">CẤP</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr 
                                    v-for="item in availableListFiltered" 
                                    :key="item.ma_chuc_nang || item.id" 
                                    class="transfer-row cursor-pointer"
                                    :class="{ 'row-selected': selectedAvailableIds.includes(item.ma_chuc_nang || item.id) }"
                                    @click="toggleSelectAvailable(item.ma_chuc_nang || item.id)"
                                >
                                    <!-- Checkbox -->
                                    <td class="ps-3 text-center" @click.stop>
                                        <input 
                                            class="form-check-input mt-0" 
                                            type="checkbox" 
                                            :value="item.ma_chuc_nang || item.id" 
                                            v-model="selectedAvailableIds" 
                                        />
                                    </td>

                                    <!-- Name & Description -->
                                    <td>
                                        <div class="fw-bold text-dark font-12 mb-0.5">
                                            <i class="bx bx-code-curly me-1 text-primary"></i>{{ item.ten_chuc_nang }}
                                        </div>
                                        <div class="font-11 text-muted text-truncate" style="max-width: 260px;" :title="item.mo_ta">
                                            {{ item.mo_ta || 'Chưa có mô tả' }}
                                        </div>
                                    </td>

                                    <!-- Module Tag -->
                                    <td>
                                        <span class="badge rounded-pill font-10 fw-semibold px-2 py-0.5" 
                                            :style="getModuleBadgeStyle(item.nhom_chuc_nang)">
                                            {{ formatModuleName(item.nhom_chuc_nang) }}
                                        </span>
                                    </td>

                                    <!-- Quick Grant Button (Icon Only) -->
                                    <td class="pe-3 text-end" @click.stop>
                                        <button 
                                            class="btn btn-sm btn-outline-primary rounded-circle btn-action-pill shadow-2xs"
                                            @click="capQuyenMotMuc(item)"
                                            title="Cấp quyền này cho chức vụ"
                                        >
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
                        <span>Click dòng để chọn nhiều • Click <b>[→]</b> để chuyển sang bảng đã cấp</span>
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
                                    Chức Năng Đã Cấp: <span style="color: #242424;">{{ currentRole.ten_chuc_vu }}</span>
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
                                    <option value="">Tất cả nhóm module</option>
                                    <option v-for="g in moduleGroups" :key="g" :value="g">{{ formatModuleName(g) }}</option>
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
                                    Chọn tất cả ({{ selectedAssignedIds.length }} đã chọn)
                                </label>
                            </div>

                            <div class="d-flex align-items-center gap-1.5">
                                <button 
                                    class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1 font-11 fw-bold d-flex align-items-center gap-1"
                                    :disabled="selectedAssignedIds.length === 0"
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
                                    <th style="width: 140px;">NHÓM MODULE</th>
                                    <th style="width: 90px;" class="pe-3 text-end">THU HỒI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr 
                                    v-for="item in assignedListFiltered" 
                                    :key="item.ma_chuc_nang || item.id" 
                                    class="transfer-row cursor-pointer"
                                    :class="{ 'row-selected-danger': selectedAssignedIds.includes(item.ma_chuc_nang || item.id) }"
                                    @click="toggleSelectAssigned(item.ma_chuc_nang || item.id)"
                                >
                                    <!-- Checkbox -->
                                    <td class="ps-3 text-center" @click.stop>
                                        <input 
                                            class="form-check-input mt-0" 
                                            type="checkbox" 
                                            :value="item.ma_chuc_nang || item.id" 
                                            v-model="selectedAssignedIds" 
                                        />
                                    </td>

                                    <!-- Name & Description -->
                                    <td>
                                        <div class="fw-bold text-dark font-12 mb-0.5">
                                            <i class="bx bx-check-circle text-success me-1"></i>
                                            {{ item.ten_chuc_nang }}
                                        </div>
                                        <div class="font-11 text-muted text-truncate" style="max-width: 260px;" :title="item.mo_ta || item.mo_ta_chuc_nang">
                                            {{ item.mo_ta || item.mo_ta_chuc_nang || 'Chưa có mô tả' }}
                                        </div>
                                    </td>

                                    <!-- Module Tag -->
                                    <td>
                                        <span class="badge rounded-pill font-10 fw-semibold px-2 py-0.5" 
                                            :style="getModuleBadgeStyle(item.nhom_chuc_nang)">
                                            {{ formatModuleName(item.nhom_chuc_nang) }}
                                        </span>
                                    </td>

                                    <!-- Quick Revoke Button (Icon Only) -->
                                    <td class="pe-3 text-end" @click.stop>
                                        <button 
                                            class="btn btn-sm btn-outline-danger rounded-circle btn-action-pill shadow-2xs"
                                            @click="thuHoiQuyenMotMuc(item)"
                                            title="Thu hồi quyền này khỏi chức vụ"
                                        >
                                            <i class="bx bx-trash font-14"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Empty State for Table 2 -->
                                <tr v-if="assignedListFiltered.length === 0">
                                    <td colspan="4" class="text-center py-5 text-muted font-12">
                                        <i class="bx bx-shield-x font-32 d-block mb-2 text-warning"></i>
                                        <span v-if="list_quyen_da_cap.length === 0">
                                            Chức vụ này chưa được cấp bất kỳ quyền hạn nào! Hãy chọn chức năng ở bảng bên trái và bấm <b>[→]</b>.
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
                        <span>Click <b>[🗑️]</b> để hủy quyền và trả về bảng chức năng hệ thống</span>
                        <span class="fw-semibold text-dark">{{ list_quyen_da_cap.length }} mục đang hoạt động</span>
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
                            Mọi thay đổi chuyển giao quyền được đồng bộ trực tiếp vào cơ sở dữ liệu <code>phan_quyens</code> và <code>chuc_vu_chuc_nangs</code> trong thời gian thực.
                        </small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <router-link to="/admin/tai-khoan-admin" class="btn btn-light border rounded-pill px-3 py-1.5 font-12 fw-semibold">
                        <i class="bx bx-user-check me-1"></i> Xem Cán Bộ Trực Thuộc
                    </router-link>
                    <button class="btn btn-pink-gradient text-white rounded-pill px-4 py-1.5 font-12 fw-bold shadow-xs" @click="loadData">
                        <i class="bx bx-check me-1"></i> Đã Đồng Bộ Tức Thì
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL: SAO CHÉP QUYỀN TỪ CHỨC VỤ KHÁC -->
        <div class="modal fade" id="modalSaoChepQuyen" tabindex="-1" aria-hidden="true" ref="modalSaoChepQuyen">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom p-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round bg-pink-subtle text-pink">
                                <i class="bx bx-copy font-20"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark font-16 mb-0">Sao Chép Phân Quyền</h5>
                                <small class="text-muted font-11">Sao chép nhanh quyền từ vai trò nguồn sang vai trò hiện tại</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13">
                        <div class="mb-3">
                            <label class="fw-bold mb-1">Chức Vụ Nguồn (Cần sao chép)</label>
                            <select class="form-select rounded-3 font-13" v-model="sao_chep.id_chuc_vu_nguon">
                                <option value="">-- Chọn vai trò nguồn --</option>
                                <option 
                                    v-for="r in list_chuc_vu.filter(c => (c.ma_chuc_vu || c.id) !== selectedRoleId)" 
                                    :key="r.ma_chuc_vu || r.id" 
                                    :value="r.ma_chuc_vu || r.id"
                                >
                                    {{ r.ten_chuc_vu }}
                                </option>
                            </select>
                        </div>
                        <div class="p-3 bg-light rounded-3 border mb-3">
                            <div class="font-12 text-muted mb-1">Chức vụ đích tiếp nhận quyền:</div>
                            <div class="fw-bold text-dark font-14">{{ currentRole.ten_chuc_vu }}</div>
                        </div>
                        <div class="alert alert-info font-12 mb-0 d-flex align-items-center gap-2">
                            <i class="bx bx-info-circle font-18 text-primary flex-shrink-0"></i>
                            <span>Tất cả các quyền của vai trò nguồn sẽ được gán thêm cho chức vụ hiện tại. Các quyền đã có từ trước sẽ được giữ nguyên.</span>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 font-13" data-bs-dismiss="modal">Hủy bỏ</button>
                        <button type="button" class="btn btn-pink-gradient text-white rounded-pill px-4 font-13 fw-bold shadow-sm" @click="thucHienSaoChep">
                            Xác Nhận Sao Chép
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
    name: 'PhanQuyenRbacComponent',
    data() {
        return {
            is_loading: false,
            list_chuc_vu: [],
            list_chuc_nang: [],
            list_quyen_da_cap: [],

            selectedRoleId: null,

            // Filter & Search states cho Bảng 1 (Khả dụng)
            searchAvailable: '',
            filterGroupAvailable: '',
            selectedAvailableIds: [],

            // Filter & Search states cho Bảng 2 (Đã cấp)
            searchAssigned: '',
            filterGroupAssigned: '',
            selectedAssignedIds: [],

            sao_chep: {
                id_chuc_vu_nguon: ''
            },
            modalSaoChepInstance: null
        };
    },
    computed: {
        currentRole() {
            if (!this.selectedRoleId) return {};
            return this.list_chuc_vu.find(r => (r.ma_chuc_vu || r.id) == this.selectedRoleId) || {};
        },
        moduleGroups() {
            const groups = new Set();
            this.list_chuc_nang.forEach(fn => {
                if (fn.nhom_chuc_nang) groups.add(fn.nhom_chuc_nang);
            });
            return Array.from(groups);
        },
        // Danh sách ID các chức năng đã cấp
        assignedIds() {
            return this.list_quyen_da_cap.map(item => Number(item.ma_chuc_nang || item.id_chuc_nang || item.id));
        },
        // Danh sách chức năng đã cấp
        assignedList() {
            return this.list_quyen_da_cap.map(item => {
                const targetId = Number(item.ma_chuc_nang || item.id_chuc_nang || item.id);
                const fullInfo = this.list_chuc_nang.find(cn => Number(cn.ma_chuc_nang || cn.id) === targetId);
                return {
                    ...item,
                    ma_chuc_nang: targetId,
                    ten_chuc_nang: item.ten_chuc_nang || (fullInfo ? fullInfo.ten_chuc_nang : ''),
                    nhom_chuc_nang: item.nhom_chuc_nang || (fullInfo ? fullInfo.nhom_chuc_nang : ''),
                    mo_ta: item.mo_ta_chuc_nang || item.mo_ta || (fullInfo ? fullInfo.mo_ta : '')
                };
            });
        },
        // Danh sách chức năng chưa cấp (Khả dụng)
        availableList() {
            return this.list_chuc_nang.filter(fn => !this.assignedIds.includes(Number(fn.ma_chuc_nang || fn.id)));
        },
        // Lọc cho Bảng 1 (Khả dụng)
        availableListFiltered() {
            return this.availableList.filter(fn => {
                const matchSearch = !this.searchAvailable || 
                    (fn.ten_chuc_nang && fn.ten_chuc_nang.toLowerCase().includes(this.searchAvailable.toLowerCase())) ||
                    (fn.mo_ta && fn.mo_ta.toLowerCase().includes(this.searchAvailable.toLowerCase()));
                const matchGroup = !this.filterGroupAvailable || fn.nhom_chuc_nang === this.filterGroupAvailable;
                return matchSearch && matchGroup;
            });
        },
        // Lọc cho Bảng 2 (Đã cấp)
        assignedListFiltered() {
            return this.assignedList.filter(fn => {
                const matchSearch = !this.searchAssigned || 
                    (fn.ten_chuc_nang && fn.ten_chuc_nang.toLowerCase().includes(this.searchAssigned.toLowerCase())) ||
                    (fn.mo_ta && fn.mo_ta.toLowerCase().includes(this.searchAssigned.toLowerCase()));
                const matchGroup = !this.filterGroupAssigned || fn.nhom_chuc_nang === this.filterGroupAssigned;
                return matchSearch && matchGroup;
            });
        },
        percentAssigned() {
            if (this.list_chuc_nang.length === 0) return 0;
            return Math.round((this.list_quyen_da_cap.length / this.list_chuc_nang.length) * 100);
        },
        isAllAvailableSelected() {
            if (this.availableListFiltered.length === 0) return false;
            return this.availableListFiltered.every(fn => this.selectedAvailableIds.includes(fn.ma_chuc_nang || fn.id));
        },
        isAllAssignedSelected() {
            if (this.assignedListFiltered.length === 0) return false;
            return this.assignedListFiltered.every(fn => this.selectedAssignedIds.includes(fn.ma_chuc_nang || fn.id));
        }
    },
    mounted() {
        this.loadData();

        if (window.bootstrap && this.$refs.modalSaoChepQuyen) {
            this.modalSaoChepInstance = new window.bootstrap.Modal(this.$refs.modalSaoChepQuyen);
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
            const styles = {
                'nguoi_dung': { backgroundColor: '#EDE9FE', color: '#6D28D9' },
                'tour': { backgroundColor: '#F5F3FF', color: '#7C3AED' },
                'dia_diem': { backgroundColor: '#E0F2FE', color: '#0284C7' },
                'voucher': { backgroundColor: '#FEF3C7', color: '#B45309' },
                'danh_gia': { backgroundColor: '#FCE7F3', color: '#BE185D' },
                'bao_cao': { backgroundColor: '#EEF2FF', color: '#4338CA' },
                'he_thong': { backgroundColor: '#DCFCE7', color: '#15803D' }
            };
            return styles[mod] || { backgroundColor: '#F1F5F9', color: '#475569' };
        },
        getRoleBadgeStyle(roleName) {
            if (!roleName) return { backgroundColor: '#64748B', color: '#FFFFFF' };
            const colors = [
                '#242424', '#7C3AED', '#0284C7', '#059669',
                '#D97706', '#DC2626', '#DB2777', '#4F46E5',
                '#0891B2', '#475569', '#16A34A', '#EA580C'
            ];
            let hash = 0;
            for (let i = 0; i < roleName.length; i++) {
                hash = roleName.charCodeAt(i) + ((hash << 5) - hash);
            }
            const color = colors[Math.abs(hash) % colors.length];
            return { backgroundColor: color, color: '#FFFFFF' };
        },
        loadData() {
            this.is_loading = true;

            // 1. Tải danh sách Chức Vụ
            const pRoles = api.get('/api/admin/chuc-vu/get-data');
            // 2. Tải danh sách Chức Năng
            const pFuncs = api.get('/api/admin/chuc-nang/get-data');

            Promise.all([pRoles, pFuncs])
                .then(([resRoles, resFuncs]) => {
                    if (resRoles.data && resRoles.data.status) {
                        this.list_chuc_vu = resRoles.data.data || [];
                    }
                    if (resFuncs.data && resFuncs.data.status) {
                        this.list_chuc_nang = resFuncs.data.data || [];
                    }

                    // Xác định vai trò được chọn từ URL param hoặc mặc định là role đầu tiên
                    const queryRoleId = this.$route.query.id_quyen || this.$route.query.role_id || this.$route.query.id_chuc_vu;
                    if (queryRoleId && this.list_chuc_vu.some(r => (r.ma_chuc_vu || r.id) == queryRoleId)) {
                        this.selectedRoleId = Number(queryRoleId);
                    } else if (this.list_chuc_vu.length > 0 && !this.selectedRoleId) {
                        this.selectedRoleId = Number(this.list_chuc_vu[0].ma_chuc_vu || this.list_chuc_vu[0].id);
                    }

                    if (this.selectedRoleId) {
                        this.loadQuyenDaCap(this.selectedRoleId);
                    }
                })
                .catch(err => {
                    console.error('Lỗi khi tải dữ liệu phân quyền:', err);
                    this.showToast('Không thể kết nối đến máy chủ để tải dữ liệu!', 'error');
                })
                .finally(() => {
                    this.is_loading = false;
                });
        },
        loadQuyenDaCap(roleId) {
            if (!roleId) return;
            api.get(`/api/admin/phan-quyen/danh-sach-da-cap?id_chuc_vu=${roleId}`)
                .then(res => {
                    if (res.data && res.data.status) {
                        this.list_quyen_da_cap = res.data.data || [];
                    } else {
                        this.list_quyen_da_cap = [];
                    }
                    this.selectedAvailableIds = [];
                    this.selectedAssignedIds = [];
                })
                .catch(err => {
                    console.error('Lỗi khi tải quyền đã cấp:', err);
                    this.list_quyen_da_cap = [];
                });
        },
        onRoleChange() {
            this.selectedAvailableIds = [];
            this.selectedAssignedIds = [];
            this.loadQuyenDaCap(this.selectedRoleId);
        },

        // --- TƯƠNG TÁC BẢNG 1: CHỨC NĂNG KHẢ DỤNG ---
        toggleSelectAvailable(id) {
            const idx = this.selectedAvailableIds.indexOf(id);
            if (idx === -1) {
                this.selectedAvailableIds.push(id);
            } else {
                this.selectedAvailableIds.splice(idx, 1);
            }
        },
        toggleSelectAllAvailable(e) {
            if (e.target.checked) {
                this.selectedAvailableIds = this.availableListFiltered.map(fn => fn.ma_chuc_nang || fn.id);
            } else {
                this.selectedAvailableIds = [];
            }
        },
        capQuyenMotMuc(item) {
            const payload = {
                id_chuc_vu: this.selectedRoleId,
                id_chuc_nang: item.ma_chuc_nang || item.id
            };
            api.post('/api/admin/phan-quyen/cap-quyen', payload)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(`Đã cấp quyền "${item.ten_chuc_nang}"!`, 'success');
                        this.loadQuyenDaCap(this.selectedRoleId);
                    } else {
                        this.showToast(res.data.message || 'Cấp quyền thất bại!', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    this.showToast('Lỗi máy chủ khi cấp quyền!', 'error');
                });
        },
        capQuyenDaChon() {
            if (this.selectedAvailableIds.length === 0) return;
            const payload = {
                id_chuc_vu: this.selectedRoleId,
                list_chuc_nang: this.selectedAvailableIds
            };
            api.post('/api/admin/phan-quyen/cap-quyen', payload)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(res.data.message || 'Cấp quyền thành công!', 'success');
                        this.loadQuyenDaCap(this.selectedRoleId);
                    } else {
                        this.showToast(res.data.message || 'Cấp quyền thất bại!', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    this.showToast('Lỗi khi cấp các quyền đã chọn!', 'error');
                });
        },
        capTatCa() {
            if (this.availableListFiltered.length === 0) return;
            const allIds = this.availableListFiltered.map(fn => fn.ma_chuc_nang || fn.id);
            const payload = {
                id_chuc_vu: this.selectedRoleId,
                list_chuc_nang: allIds
            };
            api.post('/api/admin/phan-quyen/cap-quyen', payload)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(`Đã cấp tất cả ${allIds.length} chức năng!`, 'success');
                        this.loadQuyenDaCap(this.selectedRoleId);
                    } else {
                        this.showToast(res.data.message || 'Cấp tất cả thất bại!', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    this.showToast('Lỗi khi cấp tất cả quyền!', 'error');
                });
        },

        // --- TƯƠNG TÁC BẢNG 2: CHỨC NĂNG ĐÃ ĐƯỢC CẤP ---
        toggleSelectAssigned(id) {
            const idx = this.selectedAssignedIds.indexOf(id);
            if (idx === -1) {
                this.selectedAssignedIds.push(id);
            } else {
                this.selectedAssignedIds.splice(idx, 1);
            }
        },
        toggleSelectAllAssigned(e) {
            if (e.target.checked) {
                this.selectedAssignedIds = this.assignedListFiltered.map(fn => fn.ma_chuc_nang || fn.id);
            } else {
                this.selectedAssignedIds = [];
            }
        },
        thuHoiQuyenMotMuc(item) {
            const payload = {
                id_chuc_vu: this.selectedRoleId,
                id_chuc_nang: item.ma_chuc_nang || item.id_chuc_nang || item.id
            };
            api.post('/api/admin/phan-quyen/xoa-quyen', payload)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(`Đã thu hồi quyền "${item.ten_chuc_nang}"!`, 'success');
                        this.loadQuyenDaCap(this.selectedRoleId);
                    } else {
                        this.showToast(res.data.message || 'Thu hồi quyền thất bại!', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    this.showToast('Lỗi máy chủ khi thu hồi quyền!', 'error');
                });
        },
        thuHoiQuyenDaChon() {
            if (this.selectedAssignedIds.length === 0) return;
            const payload = {
                id_chuc_vu: this.selectedRoleId,
                list_chuc_nang: this.selectedAssignedIds
            };
            api.post('/api/admin/phan-quyen/xoa-quyen', payload)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(res.data.message || 'Thu hồi quyền thành công!', 'success');
                        this.loadQuyenDaCap(this.selectedRoleId);
                    } else {
                        this.showToast(res.data.message || 'Thu hồi quyền thất bại!', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    this.showToast('Lỗi khi thu hồi các quyền đã chọn!', 'error');
                });
        },
        thuHoiTatCa() {
            if (this.assignedListFiltered.length === 0) return;
            const allIds = this.assignedListFiltered.map(fn => fn.ma_chuc_nang || fn.id);
            const payload = {
                id_chuc_vu: this.selectedRoleId,
                list_chuc_nang: allIds
            };
            api.post('/api/admin/phan-quyen/xoa-quyen', payload)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(`Đã thu hồi tất cả ${allIds.length} chức năng!`, 'success');
                        this.loadQuyenDaCap(this.selectedRoleId);
                    } else {
                        this.showToast(res.data.message || 'Thu hồi tất cả thất bại!', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    this.showToast('Lỗi khi thu hồi toàn bộ quyền!', 'error');
                });
        },

        // --- CÁC THAO TÁC CẤU HÌNH & HỆ THỐNG ---
        openModalSaoChep() {
            this.sao_chep = {
                id_chuc_vu_nguon: ''
            };
            if (this.modalSaoChepInstance) {
                this.modalSaoChepInstance.show();
            }
        },
        thucHienSaoChep() {
            if (!this.sao_chep.id_chuc_vu_nguon) {
                this.showToast('Vui lòng chọn chức vụ nguồn cần sao chép!', 'warning');
                return;
            }

            const payload = {
                id_chuc_vu_nguon: this.sao_chep.id_chuc_vu_nguon,
                id_chuc_vu_dich: this.selectedRoleId
            };

            api.post('/api/admin/phan-quyen/sao-chep', payload)
                .then(res => {
                    if (res.data.status) {
                        this.showToast(res.data.message || 'Sao chép quyền thành công!', 'success');
                        this.loadQuyenDaCap(this.selectedRoleId);
                        if (this.modalSaoChepInstance) this.modalSaoChepInstance.hide();
                    } else {
                        this.showToast(res.data.message || 'Sao chép quyền thất bại!', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    this.showToast('Lỗi máy chủ khi sao chép quyền!', 'error');
                });
        },
        khoiPhucMacDinh() {
            if (confirm(`Bạn có chắc muốn khôi phục phân quyền mặc định từ Seeder cho vai trò "${this.currentRole.ten_chuc_vu}"?`)) {
                const payload = {
                    id_chuc_vu: this.selectedRoleId
                };
                api.post('/api/admin/phan-quyen/khoi-phuc-mac-dinh', payload)
                    .then(res => {
                        if (res.data.status) {
                            this.showToast(res.data.message || 'Đã khôi phục phân quyền mặc định thành công!', 'success');
                            this.loadQuyenDaCap(this.selectedRoleId);
                        } else {
                            this.showToast(res.data.message || 'Khôi phục thất bại!', 'error');
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        this.showToast('Lỗi khi khôi phục quyền mặc định!', 'error');
                    });
            }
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

.text-pink {
    color: #242424 !important;
}

.bg-pink-subtle {
    background-color: #E7E9EB !important;
    color: #242424 !important;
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

.icon-round {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.cursor-pointer {
    cursor: pointer;
}

.shadow-xs {
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}
.shadow-2xs {
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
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
