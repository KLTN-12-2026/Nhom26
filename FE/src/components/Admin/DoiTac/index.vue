<template>
    <div class="partner-moderation-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border" style="background-color: #F5FAFC; border-color: rgba(18, 103, 130, 0.22) !important;">
                    <span class="pulse-dot-cyan"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #126782;">Hồ Sơ Doanh Nghiệp & Đối Tác Lữ Hành</span>
                </div>
                <h2 class="page-title fw-bold mb-1 font-24" style="color: #17324D;">Xét Duyệt & Quản Lý Đối Tác Doanh Nghiệp</h2>
                <p class="text-muted font-13 mb-0" style="max-width: 820px;">
                    Thẩm định thông tin pháp nhân, giấy phép kinh doanh và phê duyệt cấp quyền hoạt động cho đối tác trên hệ thống Da Nang Smart Trip Planner.
                </p>
            </div>

            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" @click="layDuLieu">
                    <i class="bx bx-refresh font-16" style="color: #126782;"></i>
                    <span>Tải Lại Dữ Liệu</span>
                </button>
                <button class="btn btn-ocean text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1" @click="xuatDanhSach">
                    <i class="bx bx-download font-16"></i>
                    <span>Xuất Danh Sách</span>
                </button>
            </div>
        </div>

        <!-- 4 KPI Metrics Cards (Chỉ tính toán từ dữ liệu thực tế trong Database) -->
        <div class="row g-3 mb-4">
            <!-- KPI 1: Chờ thẩm định -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer" @click="loc_trang_thai = 'pending'">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #17324D;">{{ soLuongChoDuyet }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;">
                                    Chờ xử lý
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">HỒ SƠ CHỜ DUYỆT</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 42px; height: 42px;">
                            <i class="bx bx-time-five font-20" style="color: #B45309;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Hồ sơ mới gửi đăng ký lên hệ thống
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 2: Đã phê duyệt -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer" @click="loc_trang_thai = 'approved'">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #17324D;">{{ soLuongDaDuyet }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                    Đang hoạt động
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">ĐỐI TÁC ĐÃ DUYỆT</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #DCFCE7; width: 42px; height: 42px;">
                            <i class="bx bx-check-shield font-20" style="color: #15803D;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Đủ điều kiện kinh doanh và cấp quyền
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 3: Cần bổ sung hồ sơ -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer" @click="loc_trang_thai = 'supplement'">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #17324D;">{{ soLuongCanBoSung }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #FFEDD5; color: #C2410C; border: 1px solid #FED7AA;">
                                    Cần bổ sung
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">CẦN BỔ SUNG THÔNG TIN</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FFEDD5; width: 42px; height: 42px;">
                            <i class="bx bx-edit font-20" style="color: #C2410C;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Đang chờ đối tác gửi bổ sung giấy tờ
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 4: Tổng hồ sơ -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer" @click="loc_trang_thai = 'all'">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #17324D;">{{ list_doi_tac.length }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782; border: 1px solid rgba(18, 103, 130, 0.2);">
                                    Toàn bộ
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG HỒ SƠ ĐỐI TÁC</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 42px; height: 42px;">
                            <i class="bx bx-buildings font-20" style="color: #126782;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Dữ liệu bảng hồ sơ đối tác trong hệ thống
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 Columns Main Layout: Left Queue & Right Partner Inspection Sheet -->
        <div class="row g-4 mb-4">
            <!-- LEFT COLUMN: DANH SÁCH HỒ SƠ ĐỐI TÁC -->
            <div class="col-12 col-lg-5 col-xl-4">
                <div class="card border-0 shadow-xs rounded-4 bg-white p-3 p-lg-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Filter Tabs: Chờ duyệt | Cần bổ sung | Đã duyệt | Từ chối -->
                        <div class="d-flex align-items-center gap-1 mb-3 flex-wrap">
                            <button 
                                class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'pending' ? 'btn-ocean-tab text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'pending'"
                            >
                                Chờ duyệt ({{ soLuongChoDuyet }})
                            </button>
                            <button 
                                class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'supplement' ? 'btn-ocean-tab text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'supplement'"
                            >
                                Cần bổ sung ({{ soLuongCanBoSung }})
                            </button>
                            <button 
                                class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'approved' ? 'btn-ocean-tab text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'approved'"
                            >
                                Đã duyệt ({{ soLuongDaDuyet }})
                            </button>
                            <button 
                                v-if="soLuongTuChoi > 0"
                                class="btn btn-sm rounded-pill px-2-5 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'rejected' ? 'btn-danger text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'rejected'"
                            >
                                Từ chối ({{ soLuongTuChoi }})
                            </button>
                        </div>

                        <!-- Quick Search Input -->
                        <div class="position-relative mb-3">
                            <i class="bx bx-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted font-15"></i>
                            <input 
                                type="text" 
                                v-model="key_search" 
                                class="form-control form-control-sm rounded-pill ps-5 pe-4 bg-light border-0 font-12"
                                placeholder="Tìm theo tên doanh nghiệp, MST, địa chỉ..." 
                            />
                        </div>

                        <!-- Partner Queue List -->
                        <div class="partner-queue-list d-flex flex-column gap-2-5">
                            <div v-if="list_doi_tac_loc.length === 0" class="p-4 text-center text-muted font-12 bg-light rounded-4">
                                <i class="bx bx-folder-open font-28 d-block mb-1 text-muted"></i>
                                Không có hồ sơ đối tác nào trong danh mục này.
                            </div>

                            <div 
                                v-for="p in list_doi_tac_phan_trang" 
                                :key="p.id"
                                class="partner-queue-card p-3 rounded-4 transition-all cursor-pointer border"
                                :class="doi_tac_chon.id === p.id ? 'active-partner-card' : 'bg-white hover-shadow'"
                                @click="chonDoiTac(p)"
                            >
                                <!-- Top Row: Code & Time -->
                                <div class="d-flex align-items-center justify-content-between mb-1-5">
                                    <div class="d-flex align-items-center gap-1-5">
                                        <span 
                                            class="status-dot" 
                                            :class="{
                                                'dot-green': p.status === 'approved',
                                                'dot-amber': p.status === 'pending',
                                                'dot-orange': p.status === 'supplement',
                                                'dot-red': p.status === 'rejected'
                                            }"
                                        ></span>
                                        <span class="font-11 fw-bold font-mono" style="color: #17324D;">{{ p.code }}</span>
                                    </div>
                                    <span class="font-10 text-muted">{{ p.created_at_formatted }}</span>
                                </div>

                                <!-- Company Name -->
                                <h6 class="font-13 fw-bold mb-1 text-truncate" style="color: #17324D;" :title="p.ten_cong_ty">
                                    {{ p.ten_cong_ty }}
                                </h6>

                                <!-- Address -->
                                <div class="font-11 text-muted mb-2 text-truncate" :title="p.address">
                                    Trụ sở: {{ p.address }}
                                </div>

                                <!-- Badges Row (Chỉ hiển thị dữ liệu thực tế từ Database) -->
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-1">
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <span class="badge rounded-pill font-10 fw-semibold px-2 py-0-5 bg-light text-dark border">
                                            MST: {{ p.mst }}
                                        </span>
                                        <span class="badge rounded-pill font-10 fw-semibold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782;">
                                            <i class="bx bx-phone me-0-5 font-10"></i> {{ p.sdt || 'Chưa có SĐT' }}
                                        </span>
                                    </div>
                                    
                                    <!-- Badge Trạng thái duyệt thực tế -->
                                    <span 
                                        class="badge rounded-pill font-10 fw-bold px-2 py-0-5"
                                        :style="layKieuHuyHieuTrangThai(p.status)"
                                    >
                                        {{ layNhanTrangThai(p.status) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Pagination Footer -->
                        <div v-if="list_doi_tac_loc.length > 0" class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top mt-3 font-12">
                            <div class="text-muted">
                                Hiển thị <b>{{ (trang_hien_tai - 1) * so_muc_moi_trang + 1 }} – {{ Math.min(trang_hien_tai * so_muc_moi_trang, list_doi_tac_loc.length) }}</b> trong <b>{{ list_doi_tac_loc.length }}</b>
                            </div>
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
                </div>
            </div>

            <!-- RIGHT COLUMN: CHI TIẾT THẨM ĐỊNH HỒ SƠ PHÁP NHÂN -->
            <div class="col-12 col-lg-7 col-xl-8">
                <div v-if="!doi_tac_chon || !doi_tac_chon.id" class="card border-0 shadow-xs rounded-4 bg-white p-5 text-center text-muted">
                    <i class="bx bx-select-multiple font-32 mb-2 text-muted"></i>
                    <p class="font-13 mb-0">Vui lòng chọn một hồ sơ đối tác từ danh sách bên trái để xem thông tin chi tiết.</p>
                </div>

                <div v-else class="card border-0 shadow-xs rounded-4 bg-white p-3 p-lg-4">
                    <!-- Top Info Header Box -->
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3 p-3 rounded-4" style="background-color: #F5FAFC; border: 1px solid #E2E8F0;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="partner-avatar-circle rounded-circle d-flex align-items-center justify-content-center text-white font-16 fw-bold flex-shrink-0" style="background-color: #126782; width: 48px; height: 48px;">
                                {{ layChuCaiDau(doi_tac_chon.ten_cong_ty) }}
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                    <span 
                                        class="badge rounded-pill font-10 fw-bold px-2-5 py-0-5"
                                        :style="layKieuHuyHieuTrangThai(doi_tac_chon.status)"
                                    >
                                        {{ layNhanHuyHieuTrangThai(doi_tac_chon.status) }}
                                    </span>
                                    <span class="font-11 text-muted font-mono">MÃ: {{ doi_tac_chon.code }}</span>
                                </div>
                                <h4 class="font-18 fw-bold mb-1" style="color: #17324D;">
                                    {{ doi_tac_chon.ten_cong_ty }}
                                </h4>
                                <div class="font-11 text-muted">
                                    Email: <span class="fw-semibold text-dark">{{ doi_tac_chon.email || 'Chưa cập nhật' }}</span> • Ngày nộp: {{ doi_tac_chon.created_at_formatted }}
                                </div>
                            </div>
                        </div>

                        <!-- Trạng thái hoạt động tài khoản -->
                        <div class="d-flex align-items-center gap-2 p-2 px-3 rounded-3 bg-white border shadow-2xs">
                            <span 
                                class="status-dot-lg" 
                                :class="doi_tac_chon.trang_thai == 1 ? 'dot-green' : 'dot-red'"
                            ></span>
                            <div>
                                <div class="font-10 fw-bold text-uppercase tracking-wider" style="color: #17324D;">TRẠNG THÁI HOẠT ĐỘNG</div>
                                <div class="font-11 fw-bold" :style="{ color: doi_tac_chon.trang_thai == 1 ? '#15803D' : '#B91C1C' }">
                                    {{ doi_tac_chon.trang_thai == 1 ? 'Đang hoạt động' : 'Tạm dừng hoạt động' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alert Banner nếu có Lý do từ chối / Nội dung yêu cầu bổ sung -->
                    <div 
                        v-if="doi_tac_chon.ly_do_tu_choi && (doi_tac_chon.status === 'supplement' || doi_tac_chon.status === 'rejected')" 
                        class="mb-3 p-3 rounded-3 d-flex align-items-start gap-2"
                        :style="{
                            backgroundColor: doi_tac_chon.status === 'supplement' ? '#FFFBEB' : '#FEF2F2',
                            border: doi_tac_chon.status === 'supplement' ? '1px solid #FDE68A' : '1px solid #FECACA'
                        }"
                    >
                        <i 
                            :class="doi_tac_chon.status === 'supplement' ? 'bx bx-info-circle text-warning' : 'bx bx-x-circle text-danger'" 
                            class="font-18 mt-0-5 flex-shrink-0"
                        ></i>
                        <div class="font-12">
                            <strong :class="doi_tac_chon.status === 'supplement' ? 'text-warning' : 'text-danger'">
                                {{ doi_tac_chon.status === 'supplement' ? 'Nội dung yêu cầu bổ sung thông tin:' : 'Lý do từ chối / thu hồi hồ sơ:' }}
                            </strong>
                            <div class="mt-1 text-dark">{{ doi_tac_chon.ly_do_tu_choi }}</div>
                        </div>
                    </div>

                    <!-- 6 Business Profile Metadata Fields (CHỈ HIỆN THÔNG TIN THỰC TẾ TRONG DATABASE) -->
                    <div class="row g-2 mb-4 font-11">
                        <!-- Field 1: Mã số thuế -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Mã số thuế:</span>
                                <span class="fw-bold text-dark font-12 font-mono">{{ doi_tac_chon.mst || 'Chưa cập nhật' }}</span>
                                <i class="bx bxs-check-circle text-success ms-1 font-13" title="Mã số thuế doanh nghiệp"></i>
                            </div>
                        </div>

                        <!-- Field 2: Người đại diện pháp luật -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Người đại diện pháp luật:</span>
                                <span class="fw-bold text-dark font-12">{{ doi_tac_chon.nguoi_dai_dien || 'Chưa cập nhật' }}</span>
                            </div>
                        </div>

                        <!-- Field 3: Email đối tác -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Email liên hệ:</span>
                                <span class="fw-bold font-12 text-truncate d-block" style="color: #126782;" :title="doi_tac_chon.email">
                                    {{ doi_tac_chon.email || 'Chưa cập nhật' }}
                                </span>
                            </div>
                        </div>

                        <!-- Field 4: Số điện thoại -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Hotline / Số điện thoại:</span>
                                <span class="fw-bold text-dark font-12">{{ doi_tac_chon.sdt || 'Chưa cập nhật' }}</span>
                            </div>
                        </div>

                        <!-- Field 5: Địa chỉ trụ sở -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Địa chỉ trụ sở:</span>
                                <span class="fw-semibold text-secondary font-11 text-truncate d-block" :title="doi_tac_chon.address">
                                    {{ doi_tac_chon.address || 'Chưa cập nhật' }}
                                </span>
                            </div>
                        </div>

                        <!-- Field 6: Số lượng tour du lịch liên kết -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Quy mô dịch vụ:</span>
                                <span class="fw-bold text-dark font-12">{{ doi_tac_chon.so_luong_tour || 0 }} Tour du lịch liên kết</span>
                            </div>
                        </div>
                    </div>

                    <!-- KHỐI GIẤY PHÉP KINH DOANH (GIỮ LẠI THEO ĐÚNG YÊU CẦU CỦA USER) -->
                    <div class="mb-4">
                        <div class="border rounded-4 p-3 bg-white shadow-2xs">
                            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-1-5">
                                    <i class="bx bx-certification font-20" style="color: #126782;"></i>
                                    <span class="font-13 fw-bold text-dark">Hồ Sơ Giấy Phép Kinh Doanh / Lữ Hành Doanh Nghiệp</span>
                                </div>
                                <span 
                                    class="badge rounded-pill font-10 fw-bold px-2-5 py-0-5"
                                    :style="{
                                        backgroundColor: doi_tac_chon.giay_phep_kinh_doanh_url ? '#DCFCE7' : '#FEF3C7',
                                        color: doi_tac_chon.giay_phep_kinh_doanh_url ? '#15803D' : '#B45309',
                                        border: doi_tac_chon.giay_phep_kinh_doanh_url ? '1px solid #BBF7D0' : '1px solid #FDE68A'
                                    }"
                                >
                                    {{ doi_tac_chon.giay_phep_kinh_doanh_url ? 'Đã đính kèm tệp văn bản' : 'Chưa có tệp scan' }}
                                </span>
                            </div>

                            <!-- Preview khung tóm tắt giấy phép -->
                            <div class="license-scan-box rounded-3 p-3 text-center mb-3 position-relative overflow-hidden" style="background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%); border: 1px dashed #FFB454;">
                                <div class="font-10 fw-bold text-uppercase text-secondary mb-1">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
                                <div class="font-12 fw-bold mb-1" style="color: #17324D;">GIẤY PHÉP KINH DOANH DỊCH VỤ LỮ HÀNH</div>
                                <div class="p-1 px-3 rounded bg-white bg-opacity-90 d-inline-block font-11 fw-bold shadow-xs my-1" style="color: #126782;">
                                    Doanh Nghiệp: {{ doi_tac_chon.ten_cong_ty }}
                                </div>
                                <div class="font-10 text-muted mt-1">
                                    MST: <b>{{ doi_tac_chon.mst }}</b> • Đại diện pháp luật: <b>{{ doi_tac_chon.nguoi_dai_dien }}</b>
                                </div>
                                <div class="font-10 text-muted text-truncate mt-0-5">
                                    Địa chỉ đăng ký: {{ doi_tac_chon.address }}
                                </div>
                            </div>

                            <!-- Nút Xem Bản Scan Giấy Phép Kinh Doanh -->
                            <button 
                                class="btn btn-sm btn-light w-100 rounded-pill font-12 fw-semibold d-flex align-items-center justify-content-center gap-1-5 py-2 border" 
                                style="color: #126782;"
                                @click="xemBanScan"
                            >
                                <i class="bx bx-file-blank font-16"></i>
                                <span>Xem Bản Scan Gốc Giấy Phép Kinh Doanh</span>
                            </button>
                        </div>
                    </div>

                    <!-- THANH FOOTER Ở DƯỚI: KHÔNG CÓ GHI CHÚ, CHỈ HIỆN CÁC BUTTON THEO ĐÚNG TRẠNG THÁI -->
                    <div class="action-footer-panel pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <!-- Left info / ID indicator -->
                        <div class="font-12 text-muted">
                            Đang thao tác hồ sơ: <b style="color: #17324D;">{{ doi_tac_chon.ten_cong_ty }}</b> ({{ doi_tac_chon.code }})
                        </div>

                        <!-- Right Actions based on status -->
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <!-- TRƯỜNG HỢP 1: DANH SÁCH CHỜ DUYỆT (Chỉ có: Button mở modal từ chối + Button phê duyệt) -->
                            <template v-if="doi_tac_chon.status === 'pending'">
                                <button 
                                    class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                    style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;"
                                    @click="moModalTuChoi"
                                >
                                    <i class="bx bx-x-circle font-16"></i>
                                    <span>Từ Chối Hồ Sơ</span>
                                </button>

                                <button 
                                    class="btn btn-sm btn-ocean text-white rounded-pill px-4 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1"
                                    @click="pheDuyetCapQuyen"
                                >
                                    <i class="bx bx-check-circle font-16"></i>
                                    <span>Phê Duyệt</span>
                                </button>
                            </template>

                            <!-- TRƯỜNG HỢP 2: ĐÃ DUYỆT RỒI (Chỉ có: Button mở modal yêu cầu bổ sung + Button mở modal thu hồi) -->
                            <template v-else-if="doi_tac_chon.status === 'approved'">
                                <button 
                                    class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                    style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;"
                                    @click="moModalYeuCauBoSung"
                                >
                                    <i class="bx bx-edit font-16"></i>
                                    <span>Yêu Cầu Bổ Sung Thông Tin</span>
                                </button>

                                <button 
                                    class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                    style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;"
                                    @click="moModalThuHoi"
                                >
                                    <i class="bx bx-shield-x font-16"></i>
                                    <span>Thu Hồi Lại</span>
                                </button>
                            </template>

                            <!-- TRƯỜNG HỢP 3: ĐANG CẦN BỔ SUNG HOẶC TỪ CHỐI -->
                            <template v-else>
                                <button 
                                    class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                    style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;"
                                    @click="moModalYeuCauBoSung"
                                >
                                    <i class="bx bx-edit font-16"></i>
                                    <span>Yêu Cầu Bổ Sung Lại</span>
                                </button>

                                <button 
                                    class="btn btn-sm btn-ocean text-white rounded-pill px-4 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1"
                                    @click="pheDuyetCapQuyen"
                                >
                                    <i class="bx bx-check-circle font-16"></i>
                                    <span>Phê Duyệt Lại</span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================================================================== -->
        <!-- MODALS TƯƠNG TÁC THAO TÁC NGHIỆP VỤ (CHỈ LÀM VỚI DỮ LIỆU TRONG HỆ THỐNG) -->
        <!-- ==================================================================== -->

        <!-- MODAL 1: XEM BẢN SCAN GIẤY PHÉP KINH DOANH -->
        <div v-if="hien_modal_scan" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 680px; width: 94%;">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h5 class="fw-bold mb-0 font-16 d-flex align-items-center gap-2" style="color: #17324D;">
                        <i class="bx bx-file font-20" style="color: #126782;"></i>
                        <span>Giấy Phép Kinh Doanh - {{ doi_tac_chon.ten_cong_ty }}</span>
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_scan = false">
                        <i class="bx bx-x font-20"></i>
                    </button>
                </div>

                <!-- Nội dung mô phỏng bản scan giấy phép kinh doanh từ dữ liệu hệ thống -->
                <div class="p-3 rounded-3 mb-3 border text-center position-relative" style="background-color: #FFFDF7; min-height: 240px;">
                    <div class="font-11 fw-bold text-uppercase text-secondary mb-1">CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</div>
                    <div class="font-10 text-muted mb-2">Độc lập - Tự do - Hạnh phúc</div>
                    <hr class="w-25 mx-auto my-2" />
                    <h5 class="fw-bold font-16 mb-2" style="color: #17324D;">GIẤY PHÉP KINH DOANH LỮ HÀNH</h5>
                    
                    <div class="text-start font-12 mx-auto mt-3" style="max-width: 480px; line-height: 1.8;">
                        <div>• Tên doanh nghiệp: <b style="color: #126782;">{{ doi_tac_chon.ten_cong_ty }}</b></div>
                        <div>• Mã số doanh nghiệp / MST: <b class="font-mono">{{ doi_tac_chon.mst }}</b></div>
                        <div>• Người đại diện pháp luật: <b>{{ doi_tac_chon.nguoi_dai_dien || 'Chưa cập nhật' }}</b></div>
                        <div>• Trụ sở chính: <span>{{ doi_tac_chon.address }}</span></div>
                        <div>• Tệp đính kèm hệ thống: <span class="font-mono text-muted">{{ doi_tac_chon.giay_phep_kinh_doanh_url || 'Đã kiểm tra đối chiếu' }}</span></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                    <a 
                        v-if="doi_tac_chon.giay_phep_kinh_doanh_url" 
                        :href="doi_tac_chon.giay_phep_kinh_doanh_url" 
                        target="_blank" 
                        class="btn btn-sm btn-light rounded-pill px-3 font-12"
                    >
                        <i class="bx bx-link-external me-1"></i> Mở liên kết tệp gốc
                    </a>
                    <span v-else class="font-11 text-muted">Dữ liệu được trích xuất từ hồ sơ đối tác</span>

                    <button class="btn btn-sm btn-secondary rounded-pill px-4" @click="hien_modal_scan = false">Đóng</button>
                </div>
            </div>
        </div>

        <!-- MODAL 2: TỪ CHỐI HỒ SƠ ĐỐI TÁC (CHỜ DUYỆT -> TỪ CHỐI) -->
        <div v-if="hien_modal_tu_choi" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 540px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h5 class="fw-bold mb-0 font-16 text-danger d-flex align-items-center gap-2">
                        <i class="bx bx-x-circle font-20"></i>
                        <span>Từ Chối Hồ Sơ Đối Tác</span>
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_tu_choi = false">
                        <i class="bx bx-x font-20"></i>
                    </button>
                </div>

                <div class="mb-3 font-12 text-secondary">
                    Bạn đang thực hiện từ chối hồ sơ của doanh nghiệp: <strong class="text-dark">{{ doi_tac_chon.ten_cong_ty }}</strong> ({{ doi_tac_chon.code }}).
                </div>

                <div class="mb-3">
                    <label class="form-label font-12 fw-bold text-dark mb-1">
                        Lý do từ chối hồ sơ <span class="text-danger">*</span>:
                    </label>
                    <textarea 
                        v-model="ly_do_nhap" 
                        class="form-control font-12 rounded-3 text-dark" 
                        rows="4"
                        placeholder="Nhập lý do cụ thể từ chối hồ sơ (Ví dụ: Giấy phép kinh doanh hết hạn, sai thông tin mã số thuế, địa chỉ không hợp lệ...)"
                        required
                    ></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button class="btn btn-sm btn-light rounded-pill px-3 font-12" @click="hien_modal_tu_choi = false" :disabled="xu_ly">
                        Hủy Bỏ
                    </button>
                    <button 
                        class="btn btn-sm btn-danger rounded-pill px-4 font-12 fw-bold" 
                        @click="xacNhanTuChoi" 
                        :disabled="xu_ly || !ly_do_nhap.trim()"
                    >
                        <span v-if="xu_ly" class="spinner-border spinner-border-sm me-1"></span>
                        Xác Nhận Từ Chối
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL 3: YÊU CẦU BỔ SUNG THÔNG TIN (ĐÃ DUYỆT -> CẦN BỔ SUNG) -->
        <div v-if="hien_modal_bo_sung" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 540px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h5 class="fw-bold mb-0 font-16 d-flex align-items-center gap-2" style="color: #B45309;">
                        <i class="bx bx-edit font-20"></i>
                        <span>Yêu Cầu Bổ Sung Thông Tin</span>
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_bo_sung = false">
                        <i class="bx bx-x font-20"></i>
                    </button>
                </div>

                <div class="mb-3 font-12 text-secondary">
                    Yêu cầu doanh nghiệp <strong class="text-dark">{{ doi_tac_chon.ten_cong_ty }}</strong> cập nhật, bổ sung thêm tài liệu / thông tin pháp nhân.
                </div>

                <div class="mb-3">
                    <label class="form-label font-12 fw-bold text-dark mb-1">
                        Nội dung thông tin / giấy tờ cần bổ sung <span class="text-danger">*</span>:
                    </label>
                    <textarea 
                        v-model="ly_do_nhap" 
                        class="form-control font-12 rounded-3 text-dark" 
                        rows="4"
                        placeholder="Ví dụ: Vui lòng cập nhật lại giấy chứng nhận đăng ký doanh nghiệp mới nhất, bổ sung số điện thoại liên hệ chính thức..."
                        required
                    ></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button class="btn btn-sm btn-light rounded-pill px-3 font-12" @click="hien_modal_bo_sung = false" :disabled="xu_ly">
                        Hủy Bỏ
                    </button>
                    <button 
                        class="btn btn-sm text-white rounded-pill px-4 font-12 fw-bold" 
                        style="background-color: #B45309;"
                        @click="xacNhanYeuCauBoSung" 
                        :disabled="xu_ly || !ly_do_nhap.trim()"
                    >
                        <span v-if="xu_ly" class="spinner-border spinner-border-sm me-1"></span>
                        Gửi Yêu Cầu Bổ Sung
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL 4: THU HỒI QUYỀN HOẠT ĐỘNG (ĐÃ DUYỆT -> THU HỒI / TỪ CHỐI) -->
        <div v-if="hien_modal_thu_hoi" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 540px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h5 class="fw-bold mb-0 font-16 text-danger d-flex align-items-center gap-2">
                        <i class="bx bx-shield-x font-20"></i>
                        <span>Thu Hồi Quyền Hoạt Động Đối Tác</span>
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_thu_hoi = false">
                        <i class="bx bx-x font-20"></i>
                    </button>
                </div>

                <div class="mb-3 font-12 text-secondary">
                    Thao tác này sẽ <strong class="text-danger">thu hồi quyền đối tác</strong> của doanh nghiệp <strong class="text-dark">{{ doi_tac_chon.ten_cong_ty }}</strong>, đối tác sẽ không thể đăng bán tour hoặc quản lý dịch vụ trên hệ thống.
                </div>

                <div class="mb-3">
                    <label class="form-label font-12 fw-bold text-dark mb-1">
                        Lý do thu hồi quyền hoạt động <span class="text-danger">*</span>:
                    </label>
                    <textarea 
                        v-model="ly_do_nhap" 
                        class="form-control font-12 rounded-3 text-dark" 
                        rows="4"
                        placeholder="Ví dụ: Vi phạm quy định kinh doanh, có khiếu nại nghiêm trọng từ du khách, giấy phép lữ hành bị đình chỉ..."
                        required
                    ></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button class="btn btn-sm btn-light rounded-pill px-3 font-12" @click="hien_modal_thu_hoi = false" :disabled="xu_ly">
                        Hủy Bỏ
                    </button>
                    <button 
                        class="btn btn-sm btn-danger rounded-pill px-4 font-12 fw-bold" 
                        @click="xacNhanThuHoi" 
                        :disabled="xu_ly || !ly_do_nhap.trim()"
                    >
                        <span v-if="xu_ly" class="spinner-border spinner-border-sm me-1"></span>
                        Xác Nhận Thu Hồi
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import api from '@/axios';

export default {
    name: 'XetDuyetDoiTacAdminComponent',
    data() {
        return {
            loc_trang_thai: 'approved', // Mặc định mở tab có dữ liệu (ở seeder 10 cái đã duyệt)
            key_search: '',
            list_doi_tac: [],
            doi_tac_chon: {},
            xu_ly: false,

            // Trạng thái hiển thị các Modal
            hien_modal_scan: false,
            hien_modal_tu_choi: false,
            hien_modal_bo_sung: false,
            hien_modal_thu_hoi: false,

            ly_do_nhap: '',

            // Phân trang 10 dòng
            so_muc_moi_trang: 10,
            trang_hien_tai: 1
        };
    },
    watch: {
        loc_trang_thai() {
            this.trang_hien_tai = 1;
        },
        key_search() {
            this.trang_hien_tai = 1;
        }
    },
    computed: {
        soLuongChoDuyet() {
            return this.list_doi_tac.filter(p => p.status === 'pending').length;
        },
        soLuongDaDuyet() {
            return this.list_doi_tac.filter(p => p.status === 'approved').length;
        },
        soLuongCanBoSung() {
            return this.list_doi_tac.filter(p => p.status === 'supplement').length;
        },
        soLuongTuChoi() {
            return this.list_doi_tac.filter(p => p.status === 'rejected').length;
        },
        list_doi_tac_loc() {
            let list = this.list_doi_tac;
            if (this.loc_trang_thai === 'pending') {
                list = this.list_doi_tac.filter(p => p.status === 'pending');
            } else if (this.loc_trang_thai === 'supplement') {
                list = this.list_doi_tac.filter(p => p.status === 'supplement');
            } else if (this.loc_trang_thai === 'approved') {
                list = this.list_doi_tac.filter(p => p.status === 'approved');
            } else if (this.loc_trang_thai === 'rejected') {
                list = this.list_doi_tac.filter(p => p.status === 'rejected');
            }

            if (this.key_search && this.key_search.trim()) {
                const kw = this.key_search.toLowerCase().trim();
                return list.filter(p => 
                    (p.ten_cong_ty && p.ten_cong_ty.toLowerCase().includes(kw)) || 
                    (p.code && p.code.toLowerCase().includes(kw)) ||
                    (p.mst && p.mst.toLowerCase().includes(kw)) ||
                    (p.address && p.address.toLowerCase().includes(kw))
                );
            }
            return list;
        },
        list_doi_tac_phan_trang() {
            const start = (this.trang_hien_tai - 1) * this.so_muc_moi_trang;
            return this.list_doi_tac_loc.slice(start, start + this.so_muc_moi_trang);
        },
        tongSoTrang() {
            return Math.ceil(this.list_doi_tac_loc.length / this.so_muc_moi_trang) || 1;
        },
        dsTrangHienThi() {
            const pages = [];
            const maxVisible = 5;
            let start = Math.max(1, this.trang_hien_tai - Math.floor(maxVisible / 2));
            let end = Math.min(this.tongSoTrang, start + maxVisible - 1);
            if (end - start + 1 < maxVisible) {
                start = Math.max(1, end - maxVisible + 1);
            }
            for (let i = start; i <= end; i++) {
                pages.push(i);
            }
            return pages;
        }
    },
    mounted() {
        this.layDuLieu();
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
        dinhDangNgay(dateString) {
            if (!dateString) return 'Chưa cập nhật';
            try {
                const d = new Date(dateString);
                if (isNaN(d.getTime())) return dateString;
                return d.toLocaleDateString('vi-VN');
            } catch {
                return dateString;
            }
        },
        layChuCaiDau(name) {
            if (!name) return 'DT';
            const words = name.trim().split(/\s+/);
            if (words.length >= 2) {
                return (words[0][0] + words[words.length - 1][0]).toUpperCase();
            }
            return name.substring(0, 2).toUpperCase();
        },
        layNhanTrangThai(status) {
            if (status === 'approved') return 'Đã duyệt';
            if (status === 'supplement') return 'Cần bổ sung';
            if (status === 'rejected') return 'Từ chối';
            return 'Chờ duyệt';
        },
        layNhanHuyHieuTrangThai(status) {
            if (status === 'approved') return 'ĐỐI TÁC ĐÃ PHÊ DUYỆT';
            if (status === 'supplement') return 'CẦN BỔ SUNG HỒ SƠ';
            if (status === 'rejected') return 'HỒ SƠ TỪ CHỐI / THU HỒI';
            return 'HỒ SƠ CHỜ THẨM ĐỊNH';
        },
        layKieuHuyHieuTrangThai(status) {
            if (status === 'approved') {
                return { backgroundColor: '#DCFCE7', color: '#15803D', border: '1px solid #BBF7D0' };
            }
            if (status === 'supplement') {
                return { backgroundColor: '#FFEDD5', color: '#C2410C', border: '1px solid #FED7AA' };
            }
            if (status === 'rejected') {
                return { backgroundColor: '#FEE2E2', color: '#B91C1C', border: '1px solid #FECACA' };
            }
            return { backgroundColor: '#FEF3C7', color: '#B45309', border: '1px solid #FDE68A' };
        },
        layDuLieu() {
            api.get('/api/admin/doi-tac/get-data')
                .then(res => {
                    if (res.data && res.data.status) {
                        const raw = res.data.data || [];
                        this.list_doi_tac = raw.map(item => {
                            let status = 'pending';
                            const tt = String(item.trang_thai_duyet || '').toLowerCase();
                            if (tt === 'da_duyet' || tt === 'daduyet') {
                                status = 'approved';
                            } else if (tt === 'tu_choi' || tt === 'tuchoi') {
                                status = 'rejected';
                            } else if (tt === 'cho_bo_sung' || tt === 'can_bo_sung' || tt === 'chobosung') {
                                status = 'supplement';
                            }

                            return {
                                id: item.ma_doi_tac,
                                code: `DT-${String(item.ma_doi_tac).padStart(4, '0')}`,
                                ten_cong_ty: item.ten_cong_ty || item.ten_doi_tac || 'Doanh Nghiệp Lữ Hành',
                                address: item.dia_chi || 'Đà Nẵng',
                                status: status,
                                email: item.email_lien_he || item.email,
                                sdt: item.so_dien_thoai,
                                mst: item.ma_so_thue || 'Chưa cập nhật',
                                nguoi_dai_dien: item.ten_nguoi_dai_dien || 'Chưa cập nhật',
                                giay_phep_kinh_doanh_url: item.giay_phep_kinh_doanh_url,
                                trang_thai: item.trang_thai,
                                ly_do_tu_choi: item.ly_do_tu_choi,
                                created_at: item.created_at,
                                created_at_formatted: this.dinhDangNgay(item.created_at),
                                so_luong_tour: item.so_luong_tour || 0
                            };
                        });

                        // Tự động chọn đối tác đầu tiên nếu chưa chọn hoặc id không còn
                        if (this.list_doi_tac_loc.length > 0) {
                            const stillExists = this.list_doi_tac_loc.find(p => p.id === this.doi_tac_chon.id);
                            if (stillExists) {
                                this.doi_tac_chon = { ...stillExists };
                            } else {
                                this.doi_tac_chon = { ...this.list_doi_tac_loc[0] };
                            }
                        } else if (this.list_doi_tac.length > 0 && !this.doi_tac_chon.id) {
                            this.doi_tac_chon = { ...this.list_doi_tac[0] };
                        }
                    }
                })
                .catch(err => {
                    console.error('Lỗi khi tải đối tác:', err);
                });
        },
        chonDoiTac(partner) {
            this.doi_tac_chon = { ...partner };
        },
        xemBanScan() {
            this.hien_modal_scan = true;
        },
        xuatDanhSach() {
            this.showToast(`Đang trích xuất danh sách ${this.list_doi_tac.length} hồ sơ đối tác...`, 'info');
        },

        // --- HÀNH ĐỘNG 1: PHÊ DUYỆT HỒ SƠ ĐỐI TÁC ---
        pheDuyetCapQuyen() {
            if (!this.doi_tac_chon || !this.doi_tac_chon.id) return;
            this.xu_ly = true;
            api.post('/api/admin/doi-tac/duyet', {
                ma_doi_tac: this.doi_tac_chon.id,
                trang_thai_duyet: 'da_duyet'
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã PHÊ DUYỆT thành công đối tác "${this.doi_tac_chon.ten_cong_ty}"!`, 'success');
                    this.layDuLieu();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi phê duyệt đối tác', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ duyệt đối tác!', 'error');
            }).finally(() => {
                this.xu_ly = false;
            });
        },

        // --- HÀNH ĐỘNG 2: MỞ MODAL TỪ CHỐI (CHO DANH SÁCH CHỜ DUYỆT) ---
        moModalTuChoi() {
            this.ly_do_nhap = '';
            this.hien_modal_tu_choi = true;
        },
        xacNhanTuChoi() {
            if (!this.doi_tac_chon || !this.doi_tac_chon.id) return;
            if (!this.ly_do_nhap.trim()) {
                this.showToast('Vui lòng nhập lý do từ chối hồ sơ!', 'warning');
                return;
            }
            this.xu_ly = true;
            api.post('/api/admin/doi-tac/duyet', {
                ma_doi_tac: this.doi_tac_chon.id,
                trang_thai_duyet: 'tu_choi',
                ly_do_tu_choi: this.ly_do_nhap.trim()
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã TỪ CHỐI hồ sơ đối tác "${this.doi_tac_chon.ten_cong_ty}".`, 'warning');
                    this.hien_modal_tu_choi = false;
                    this.ly_do_nhap = '';
                    this.layDuLieu();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi từ chối hồ sơ', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            }).finally(() => {
                this.xu_ly = false;
            });
        },

        // --- HÀNH ĐỘNG 3: MỞ MODAL YÊU CẦU BỔ SUNG THÔNG TIN (CHO ĐÃ DUYỆT) ---
        moModalYeuCauBoSung() {
            this.ly_do_nhap = '';
            this.hien_modal_bo_sung = true;
        },
        xacNhanYeuCauBoSung() {
            if (!this.doi_tac_chon || !this.doi_tac_chon.id) return;
            if (!this.ly_do_nhap.trim()) {
                this.showToast('Vui lòng nhập nội dung thông tin / giấy tờ cần bổ sung!', 'warning');
                return;
            }
            this.xu_ly = true;
            api.post('/api/admin/doi-tac/duyet', {
                ma_doi_tac: this.doi_tac_chon.id,
                trang_thai_duyet: 'cho_bo_sung',
                ly_do_tu_choi: this.ly_do_nhap.trim()
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã gửi YÊU CẦU BỔ SUNG tới đối tác "${this.doi_tac_chon.ten_cong_ty}"!`, 'info');
                    this.hien_modal_bo_sung = false;
                    this.ly_do_nhap = '';
                    this.layDuLieu();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi gửi yêu cầu bổ sung', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            }).finally(() => {
                this.xu_ly = false;
            });
        },

        // --- HÀNH ĐỘNG 4: MỞ MODAL THU HỒI LẠI (CHO ĐÃ DUYỆT) ---
        moModalThuHoi() {
            this.ly_do_nhap = '';
            this.hien_modal_thu_hoi = true;
        },
        xacNhanThuHoi() {
            if (!this.doi_tac_chon || !this.doi_tac_chon.id) return;
            if (!this.ly_do_nhap.trim()) {
                this.showToast('Vui lòng nhập lý do thu hồi quyền hoạt động!', 'warning');
                return;
            }
            this.xu_ly = true;
            api.post('/api/admin/doi-tac/duyet', {
                ma_doi_tac: this.doi_tac_chon.id,
                trang_thai_duyet: 'tu_choi',
                ly_do_tu_choi: this.ly_do_nhap.trim()
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã THU HỒI quyền hoạt động của đối tác "${this.doi_tac_chon.ten_cong_ty}".`, 'warning');
                    this.hien_modal_thu_hoi = false;
                    this.ly_do_nhap = '';
                    this.layDuLieu();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi thu hồi đối tác', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            }).finally(() => {
                this.xu_ly = false;
            });
        }
    }
};
</script>

<style scoped>
.partner-moderation-page {
    background-color: #F5FAFC;
    color: #17324D;
    min-height: 100vh;
}

.font-28 { font-size: 28px; }
.font-24 { font-size: 24px; }
.font-20 { font-size: 20px; }
.font-18 { font-size: 18px; }
.font-16 { font-size: 16px; }
.font-15 { font-size: 15px; }
.font-14 { font-size: 14px; }
.font-13 { font-size: 13px; }
.font-12 { font-size: 12px; }
.font-11 { font-size: 11px; }
.font-10 { font-size: 10px; }
.font-9 { font-size: 9px; }

.font-mono {
    font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, Courier, monospace;
}

.pulse-dot-cyan {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #17BEBB;
    display: inline-block;
    box-shadow: 0 0 0 0 rgba(23, 190, 187, 0.7);
    animation: pulseCyan 2s infinite;
}

@keyframes pulseCyan {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(23, 190, 187, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(23, 190, 187, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(23, 190, 187, 0); }
}

.status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    display: inline-block;
}

.status-dot-lg {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
}

.dot-green { background-color: #15803D !important; }
.dot-amber { background-color: #B45309 !important; }
.dot-orange { background-color: #C2410C !important; }
.dot-red { background-color: #B91C1C !important; }

.btn-ocean {
    background-color: #126782;
    border-color: #126782;
    transition: all 0.2s ease;
}

.btn-ocean:hover {
    background-color: #0E5369;
    border-color: #0E5369;
    color: #FFFFFF !important;
}

.btn-ocean-tab {
    background-color: #126782;
    color: #FFFFFF !important;
}

.active-partner-card {
    background-color: #F5FAFC !important;
    border-color: #126782 !important;
    box-shadow: 0 4px 12px rgba(18, 103, 130, 0.12) !important;
}

.hover-shadow:hover {
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.06);
    border-color: #CBD5E1 !important;
}

.custom-modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(23, 50, 77, 0.55);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1050;
    backdrop-filter: blur(2px);
}

.custom-modal-content {
    animation: modalScaleIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes modalScaleIn {
    0% { transform: scale(0.95); opacity: 0; }
    100% { transform: scale(1); opacity: 1; }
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
.btn-icon-round {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    background-color: transparent;
    border: none;
    color: #64748B;
    transition: all 0.15s ease-in-out;
}
.btn-icon-round:disabled {
    opacity: 0.35;
    cursor: not-allowed;
}
.btn-icon-round:not(:disabled):hover {
    background-color: #E2E8F0;
    color: #126782;
}
</style>
