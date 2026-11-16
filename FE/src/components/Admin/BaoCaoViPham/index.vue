<template>
    <div class="admin-page-container">
        <!-- 1. Top Alert Banner: SLA ALERT CẢNH BÁO KHẨN -->
        <div class="sla-alert-banner p-3 rounded-4 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="red-pulse-dot"></span>
                <strong class="font-13 text-uppercase" style="color: #B91C1C;">SLA ALERT CẢNH BÁO KHẨN:</strong>
                <span class="text-coastal-navy font-13">2 vụ việc mức P1 có nguy cơ quá hạn SLA 4 giờ. Vui lòng can thiệp và kiểm tra quỹ ký quỹ!</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge border font-11 px-2 py-1" style="background-color: #F5F7FA; color: #64748B; border-color: #E2E8F0 !important;">
                    Đà Nẵng SmartTourism Shield
                </span>
                <a href="javascript:;" class="text-coastal-primary fw-bold font-12 text-decoration-none" @click="locKhanCapP1">
                    Mở Vụ Án Cấp Thiết <i class="bx bx-right-arrow-alt align-middle font-16"></i>
                </a>
            </div>
        </div>

        <!-- 2. Header & Action Buttons -->
        <div class="d-flex flex-wrap align-items-start justify-content-between mb-4 gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge-hub-coastal">
                        <i class="bx bx-shield-quarter me-1"></i> DISPUTE & INCIDENT RESOLUTION HUB
                    </span>
                    <span class="text-coastal-muted font-12">• Sở Du Lịch & SmartTrip AI</span>
                </div>
                <h3 class="page-title mb-1">Quản Lý Báo Cáo Vi Phạm & Xử Lý Tranh Chấp</h3>
                <p class="small mb-0 header-desc">
                    Tiếp nhận, điều tra và giải quyết khiếu nại dịch vụ từ du khách và đối tác lữ hành theo chuẩn SLA cam kết, bảo vệ quyền lợi người tiêu dùng và thương hiệu du lịch Đà Nẵng.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 header-actions">
                <button class="btn btn-coastal-outline btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm" @click="moModalSla">
                    <i class="bx bx-check-shield me-1 text-coastal-primary"></i> Quy Trình Xử Lý Tranh Chấp SLA
                </button>
                <button class="btn btn-coastal-outline btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm" @click="xuatBaoCao">
                    <i class="bx bx-download me-1 text-coastal-primary"></i> Xuất Báo Cáo Khiếu Nại Tháng
                </button>
                <button class="btn btn-coastal-primary btn-sm rounded-pill px-3 py-2 fw-bold" @click="moModalBot">
                    <i class="bx bx-bot me-1"></i> Cấu Hình Bot Tự Động Phân Loại
                </button>
            </div>
        </div>

        <!-- 3. 4 KPI Metrics Cards -->
        <div class="row g-3 mb-4">
            <!-- Card 1: Hồ sơ chờ xử lý -->
            <div class="col-xl-3 col-sm-6">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="kpi-label">HỒ SƠ CHỜ XỬ LÝ</span>
                            <div class="d-flex align-items-baseline gap-2 mb-1">
                                <h2 class="kpi-value mb-0">{{ thong_ke.cho_xu_ly || soLuongChoXuLy }}</h2>
                                <span class="badge badge-status-rejected font-11 fw-bold rounded-pill px-2">! Ưu tiên giải quyết</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center font-11 mt-2">
                                <span class="text-coastal-muted">Tổng vụ việc: {{ list_bao_cao.length }}</span>
                                <span class="text-coastal-primary fw-bold cursor-pointer" @click="tab_hien_tai = 'pending'">Xem danh sách</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box kpi-icon-coastal-danger">
                            <i class="bx bx-error-alt font-22"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Thời gian xử lý MTTR -->
            <div class="col-xl-3 col-sm-6">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="kpi-label">THỜI GIAN XỬ LÝ (MTTR)</span>
                            <div class="d-flex align-items-baseline gap-2 mb-1">
                                <h2 class="kpi-value mb-0">1.8h</h2>
                                <span class="text-coastal-processing font-12 fw-semibold">
                                    <i class="bx bx-trending-down"></i> Cam kết SLA
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center font-11 mt-2">
                                <span class="text-coastal-muted">Chuẩn SLA: ≤ 4.0 giờ</span>
                                <span class="badge badge-status-processing rounded-pill font-10">Đạt chuẩn 98%</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box kpi-icon-coastal-processing">
                            <i class="bx bx-time-five font-22"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Hòa giải thỏa đáng -->
            <div class="col-xl-3 col-sm-6">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="kpi-label">HÒA GIẢI THỎA ĐÁNG</span>
                            <div class="d-flex align-items-baseline gap-2 mb-1">
                                <h2 class="kpi-value mb-0">{{ list_bao_cao.length ? Math.round((soLuongDaXuLy / list_bao_cao.length) * 100) : 96 }}%</h2>
                                <small class="text-coastal-approved font-11 fw-semibold"><i class="bx bx-check"></i> {{ soLuongDaXuLy }}/{{ list_bao_cao.length }} vụ</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center font-11 mt-2">
                                <span class="text-coastal-muted">Tỷ lệ hoàn thành</span>
                                <span class="badge badge-status-approved rounded-pill font-10">Đánh giá 4.9★</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box kpi-icon-coastal-approved">
                            <i class="bx bx-donate-heart font-22"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Bồi hoàn ký quỹ sàn -->
            <div class="col-xl-3 col-sm-6">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="kpi-label">BỒI HOÀN KÝ QUỸ SÀN</span>
                            <div class="d-flex align-items-baseline gap-1 mb-1">
                                <h2 class="kpi-value mb-0 font-20">14.850.000</h2>
                                <span class="text-coastal-navy font-14 fw-bold">đ</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center font-11 mt-2">
                                <span class="text-coastal-muted">Từ quỹ ký quỹ vi phạm</span>
                                <span class="badge rounded-pill font-10" style="background-color: #102A43; color: #FFFFFF;">Bảo hộ 100%</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box kpi-icon-coastal-navy">
                            <i class="bx bx-wallet font-22"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Master Layout: Left (Disputes List) & Right (Sidebar Analytics) -->
        <div class="row g-3">
            <!-- LEFT COLUMN: List of Incidents & Disputes (approx 8 cols) -->
            <div class="col-lg-8 col-xl-8">
                <!-- Filter Tabs Bar -->
                <div class="card border shadow-sm rounded-4 p-3 bg-white mb-3" style="border-color: #E2E8F0 !important;">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <!-- Status Tabs -->
                        <div class="d-flex flex-wrap gap-1">
                            <button class="filter-tab-pill" :class="{ active: tab_hien_tai === 'all' }" @click="tab_hien_tai = 'all'">
                                Tất cả khiếu nại ({{ list_bao_cao.length }})
                            </button>
                            <button class="filter-tab-pill" :class="{ active: tab_hien_tai === 'pending' }" @click="tab_hien_tai = 'pending'">
                                Chờ xử lý <span class="badge rounded-pill font-10 ms-1" style="background-color: #B91C1C; color: #FFFFFF;">{{ soLuongChoXuLy }}</span>
                            </button>
                            <button class="filter-tab-pill" :class="{ active: tab_hien_tai === 'investigating' }" @click="tab_hien_tai = 'investigating'">
                                Đang đối chất ({{ soLuongDangXuLy }})
                            </button>
                            <button class="filter-tab-pill" :class="{ active: tab_hien_tai === 'resolved' }" @click="tab_hien_tai = 'resolved'">
                                Đã xử lý xong ({{ soLuongDaXuLy }})
                            </button>
                        </div>

                        <!-- Severity Filter -->
                        <div class="d-flex align-items-center gap-1">
                            <span class="font-11 text-coastal-muted me-1">Mức độ:</span>
                            <button class="badge-priority p1-btn" :class="{ active: loc_muc_do === 'P1' }" @click="batTatMucDo('P1')">
                                P1 Khẩn cấp
                            </button>
                            <button class="badge-priority p2-btn" :class="{ active: loc_muc_do === 'P2' }" @click="batTatMucDo('P2')">
                                P2 Cao
                            </button>
                            <button class="badge-priority p3-btn" :class="{ active: loc_muc_do === 'P3' }" @click="batTatMucDo('P3')">
                                P3 Trung bình
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Incidents Cards List -->
                <div class="d-flex flex-column gap-3 mb-4">
                    <div v-if="dang_tai" class="text-center py-5 bg-white rounded-4 border shadow-sm">
                        <div class="spinner-border" style="color: #126782;" role="status">
                            <span class="visually-hidden">Đang tải...</span>
                        </div>
                        <p class="text-coastal-muted font-12 mt-2 mb-0">Đang tải danh sách khiếu nại...</p>
                    </div>

                    <div v-else-if="list_bao_cao_loc.length === 0" class="text-center py-5 bg-white rounded-4 border shadow-sm">
                        <i class="bx bx-check-shield font-40 text-coastal-approved mb-2"></i>
                        <p class="text-coastal-muted font-13 mb-0">Không có khiếu nại hoặc báo cáo vi phạm nào trong bộ lọc này.</p>
                    </div>

                    <!-- Dynamic Card Loop -->
                    <div v-for="item in list_bao_cao_phan_trang" :key="item.ma_bao_cao"
                        class="incident-card p-4 rounded-4 bg-white shadow-sm position-relative"
                        :class="lopVienThe(item)">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="badge font-11 px-2 py-1 rounded-pill fw-bold" :class="lopHuyHieuMucDo(item)">
                                    <i class="bx me-1" :class="layIconMucDo(item)"></i> {{ layNhanMucDo(item) }}
                                </span>
                                <span class="font-monospace text-coastal-navy fw-bold font-12">#BC-{{ item.ma_bao_cao }}</span>
                                <span class="text-coastal-muted font-11">• {{ dinhDangNgay(item.created_at) }}</span>
                                <span class="badge font-11 rounded-pill px-2" :class="lopHuyHieuTrangThai(item)">
                                    {{ layNhanTrangThai(item) }}
                                </span>
                                <span v-if="item.ten_admin_xu_ly" class="text-coastal-muted font-11">Xử lý bởi: {{ item.ten_admin_xu_ly }}</span>
                            </div>
                            <div class="text-coastal-muted">
                                <button class="btn btn-sm btn-link btn-delete-coastal p-0" title="Xóa biên bản" @click="xoaBaoCao(item)">
                                    <i class="bx bx-trash font-16"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Incident Title -->
                        <h5 class="fw-bold mb-2 incident-title">
                            Báo cáo vi phạm: {{ item.ten_tour || item.ten_dia_diem || dinhDangLyDo(item.loai_ly_do) }}
                        </h5>

                        <!-- Incident Description -->
                        <p class="font-13 mb-3 incident-desc">
                            {{ item.mo_ta || 'Không có mô tả chi tiết từ người báo cáo.' }}
                        </p>

                        <!-- Parties Involved (Du Khách vs Đối Tác) -->
                        <div class="parties-container p-3 rounded-3 mb-3">
                            <div class="row g-2 align-items-center">
                                <!-- Du Khách -->
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-letter bg-coastal-primary">{{ layChuCaiDau(item.ten_khach_hang) }}</div>
                                        <div>
                                            <div class="d-flex align-items-center gap-2">
                                                <strong class="text-coastal-navy font-13">{{ item.ten_khach_hang || 'Du khách ẩn danh' }}</strong>
                                                <span class="badge font-10 rounded-pill" style="background-color: #E6F4F8; color: #126782; border: 1px solid #BAE6FD;">#KH-{{ item.nguoi_bao_cao_id }}</span>
                                            </div>
                                            <small class="text-coastal-muted font-11 d-block">
                                                SĐT: {{ item.so_dien_thoai || '09xx' }} • Email: <strong class="text-coastal-navy">{{ item.email_khach_hang || 'N/A' }}</strong>
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Transfer Arrow -->
                                <div class="col-md-2 text-center text-coastal-muted font-18">
                                    <i class="bx bx-right-arrow-alt"></i>
                                </div>

                                <!-- Đối Tác Vi Phạm -->
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="partner-icon-box badge-status-rejected">
                                            <i class="bx bx-building"></i>
                                        </div>
                                        <div>
                                            <div class="d-flex align-items-center gap-2">
                                                <strong class="text-coastal-navy font-13">{{ item.ten_doi_tac || item.ten_dia_diem || 'Điểm dịch vụ du lịch' }}</strong>
                                                <span class="badge font-10 rounded-pill" style="background-color: #B91C1C; color: #FFFFFF;">{{ dinhDangLyDo(item.loai_ly_do) }}</span>
                                            </div>
                                            <small class="text-coastal-muted font-11 d-block">
                                                Dịch vụ: <strong class="text-coastal-navy">{{ item.ten_tour || item.ten_dia_diem || 'Sản phẩm liên kết' }}</strong>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Attachments & Action Button -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-1">
                            <div class="d-flex flex-wrap align-items-center gap-3 font-12 text-coastal-muted">
                                <span><i class="bx bx-file text-coastal-primary me-1 font-14"></i> Hồ sơ số #BC-{{ item.ma_bao_cao }}</span>
                                <span v-if="item.ket_qua_xu_ly" class="text-coastal-approved fw-semibold"><i class="bx bx-check-circle me-1 font-14"></i> Kết quả: {{ item.ket_qua_xu_ly }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button v-if="item.trang_thai_xu_ly === 'cho_xu_ly' || item.trang_thai_xu_ly === 'pending'" 
                                    class="btn btn-coastal-primary btn-sm rounded-pill px-4 py-2 fw-bold font-13 shadow-sm" 
                                    @click="moModalXuLy(item)">
                                    <i class="bx bx-gavel me-1"></i> Xử Lý Tranh Chấp
                                </button>
                                <button v-else-if="item.trang_thai_xu_ly === 'dang_xu_ly' || item.trang_thai_xu_ly === 'processing'" 
                                    class="btn btn-coastal-amber btn-sm rounded-pill px-4 py-2 fw-bold font-13 shadow-sm" 
                                    @click="moModalXuLy(item)">
                                    <i class="bx bx-check me-1"></i> Hoàn Tất Xử Lý
                                </button>
                                <span v-else class="badge badge-status-approved px-3 py-2 rounded-pill font-12 fw-bold">
                                    <i class="bx bx-check-double me-1"></i> Đã xử lý giải quyết
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="d-flex flex-wrap justify-content-between align-items-center p-3 px-4 bg-white rounded-4 border shadow-sm font-12" style="border-color: #E2E8F0 !important;">
                    <span class="text-coastal-muted font-12">
                        Hiển thị <b>{{ list_bao_cao_loc.length > 0 ? (trang_hien_tai - 1) * so_muc_moi_trang + 1 : 0 }} – {{ Math.min(trang_hien_tai * so_muc_moi_trang, list_bao_cao_loc.length) }}</b> trong tổng số <b>{{ list_bao_cao_loc.length }}</b> biên bản khiếu nại
                    </span>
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

            <!-- RIGHT COLUMN: Sidebar Analytics & Escrow Trust Fund (approx 4 cols) -->
            <div class="col-lg-4 col-xl-4">
                <!-- 1. Bản Đồ Điểm Nóng Tranh Chấp -->
                <div class="card border shadow-sm rounded-4 p-3 bg-white mb-3" style="border-color: #E2E8F0 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="red-dot"></span>
                            <h6 class="fw-bold text-coastal-navy mb-0 font-13">Bản Đồ Điểm Nóng Tranh Chấp</h6>
                        </div>
                        <span class="badge font-10 rounded-pill px-2 py-1 fw-bold" style="background-color: #E6F4F8; color: #126782; border: 1px solid #BAE6FD;">
                            Real-time GPS
                        </span>
                    </div>

                    <!-- Stylized Hotspot Map -->
                    <div class="hotspot-map-container rounded-4 position-relative overflow-hidden mb-2">
                        <svg viewBox="0 0 320 180" class="w-100 h-100" preserveAspectRatio="none">
                            <rect width="320" height="180" fill="#BAE6FD" />
                            <!-- Peninsula land -->
                            <path d="M0,0 L180,0 Q240,30 260,90 Q220,150 140,160 L0,180 Z" fill="#64748B" opacity="0.82" />
                            <text x="50" y="30" font-size="10" fill="#FFFFFF" font-weight="600">Hòn Sơn Chà</text>
                            
                            <!-- Danger spot pulse -->
                            <circle cx="160" cy="110" r="18" fill="#B91C1C" opacity="0.3">
                                <animate attributeName="r" values="12;24;12" dur="2s" repeatCount="indefinite" />
                            </circle>
                            <circle cx="160" cy="110" r="8" fill="#DC2626" />
                        </svg>

                        <!-- Overlaid Hotspot Pill -->
                        <div class="hotspot-badge-overlay d-flex align-items-center justify-content-between p-2 rounded-3 font-11">
                            <span>Bán đảo Sơn Trà & Đỉnh Bàn Cờ</span>
                            <span class="badge rounded-pill font-10" style="background-color: #B91C1C; color: #FFFFFF;">2 vụ đang xử lý</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center font-11">
                        <span class="text-coastal-muted">Khu vực giám sát trọng điểm du lịch</span>
                        <a href="javascript:;" class="text-coastal-primary fw-semibold text-decoration-none" @click="xemTramCuuHo">
                            Xem 12 trạm cứu hộ
                        </a>
                    </div>
                </div>

                <!-- 2. Quỹ Ký Quỹ Bảo Hộ Du Khách (SmartTrip Trust Fund) -->
                <div class="card border shadow-sm rounded-4 p-3 bg-white mb-3" style="border-color: #E2E8F0 !important;">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="trust-fund-icon-circle">
                                <i class="bx bx-shield-alt-2"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-coastal-navy mb-0 font-13">Quỹ Ký Quỹ Bảo Hộ Du Khách</h6>
                                <small class="text-coastal-muted font-11">SmartTrip Trust Fund</small>
                            </div>
                        </div>
                        <span class="badge badge-status-approved font-10 rounded-pill px-2 py-1 fw-bold">
                            An Toàn 100%
                        </span>
                    </div>

                    <div class="my-2">
                        <span class="text-coastal-muted font-11 d-block">Tổng tiền ký quỹ toàn sàn:</span>
                        <h4 class="fw-bold text-coastal-navy mb-2">1.250.000.000 đ</h4>
                        
                        <div class="progress rounded-pill mb-2" style="height: 8px; background-color: #F5F7FA;">
                            <div class="progress-bar bg-coastal-primary" style="width: 98.8%"></div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center font-11">
                            <span class="text-coastal-rejected fw-semibold">Đang khóa trích bồi hoàn: 14.850.000đ</span>
                            <strong class="text-coastal-approved">Khả dụng: 98.8%</strong>
                        </div>
                    </div>
                </div>

                <!-- 3. Quy tắc ủy thác bồi thường tức thì -->
                <div class="rule-box p-3 rounded-4 mb-3">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bx bx-key font-18 flex-shrink-0 mt-1" style="color: #FFB454;"></i>
                        <div>
                            <strong class="text-coastal-navy font-12 d-block mb-1">Quy tắc ủy thác bồi thường tức thì:</strong>
                            <p class="font-11 text-coastal-muted mb-0 line-height-sm">
                                Nếu đối tác lữ hành vi phạm cam kết an toàn hoặc tự ý tăng giá &gt;10%, Admin được quyền trực tiếp trích quỹ ký quỹ hoàn trả 100% cho du khách trong 60 phút.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 4. Phân Phối Vi Phạm Theo Nhóm -->
                <div class="card border shadow-sm rounded-4 p-3 bg-white" style="border-color: #E2E8F0 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-coastal-navy mb-0 font-12 text-uppercase">PHÂN PHỐI VI PHẠM THEO NHÓM</h6>
                        <span class="text-coastal-muted font-11">Tháng 10/2024</span>
                    </div>

                    <!-- Category 1 -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between font-12 mb-1">
                            <span class="text-coastal-muted">Chất lượng phục vụ / HDV</span>
                            <strong class="text-coastal-primary">48% (118 vụ)</strong>
                        </div>
                        <div class="progress rounded-pill" style="height: 6px; background-color: #F5F7FA;">
                            <div class="progress-bar bg-coastal-primary" style="width: 48%"></div>
                        </div>
                    </div>

                    <!-- Category 2 -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between font-12 mb-1">
                            <span class="text-coastal-muted">Sai lệch giá / Chặt chém</span>
                            <strong class="text-coastal-pending">29% (72 vụ)</strong>
                        </div>
                        <div class="progress rounded-pill" style="height: 6px; background-color: #F5F7FA;">
                            <div class="progress-bar" style="width: 29%; background-color: #FFB454;"></div>
                        </div>
                    </div>

                    <!-- Category 3 -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between font-12 mb-1">
                            <span class="text-coastal-muted">Trễ giờ / Hủy dịch vụ đột xuất</span>
                            <strong class="text-coastal-processing">15% (37 vụ)</strong>
                        </div>
                        <div class="progress rounded-pill" style="height: 6px; background-color: #F5F7FA;">
                            <div class="progress-bar" style="width: 15%; background-color: #17BEBB;"></div>
                        </div>
                    </div>

                    <!-- Category 4 -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between font-12 mb-1">
                            <span class="text-coastal-muted">Khác / Tranh chấp review</span>
                            <strong class="text-coastal-muted">8% (20 vụ)</strong>
                        </div>
                        <div class="progress rounded-pill" style="height: 6px; background-color: #F5F7FA;">
                            <div class="progress-bar" style="width: 8%; background-color: #64748B;"></div>
                        </div>
                    </div>

                    <a href="javascript:;" class="d-block text-center text-coastal-primary font-12 fw-bold text-decoration-none pt-2 border-top" style="border-color: #E2E8F0 !important;" @click="xemNhatKy">
                        Xem Toàn Bộ Nhật Ký Kiểm Tra →
                    </a>
                </div>
            </div>
        </div>

        <!-- 5. Modal Xử Lý Sự Cố P1 Khẩn Cấp -->
        <div class="modal fade" id="modalXuLyP1" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header rounded-top-4 border-0" style="background-color: #B91C1C; color: #FFFFFF;">
                        <h5 class="modal-title fw-bold font-16">
                            <i class="bx bx-bolt-circle me-1"></i> Xử Lý Tranh Chấp Cấp Thiết P1 (#BC-88219)
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 bg-white">
                        <div class="alert font-13 mb-3 rounded-3" style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;">
                            <strong>Hồ sơ:</strong> Bỏ rơi du khách tại Sơn Trà • Đơn hàng: <strong>#BK-DN-9941</strong> • Đối tác: <strong>Trekking Rừng Già Sơn Trà</strong> (Vi phạm lần 2).
                        </div>

                        <h6 class="fw-bold font-13 text-coastal-navy mb-2">Biện pháp xử lý & Chế tài cưỡng chế:</h6>
                        <div class="list-group mb-3 font-13">
                            <label class="list-group-item d-flex gap-2 align-items-center" style="border-color: #E2E8F0; color: #172B4D;">
                                <input class="form-check-input flex-shrink-0 check-coastal" type="checkbox" v-model="hanh_dong_p1.hoanTien" checked>
                                <span>Trực tiếp trích <strong>3.400.000 đ</strong> từ Quỹ Ký Quỹ hoàn tiền 100% cho du khách Trần Ngọc Anh (trong 15 phút).</span>
                            </label>
                            <label class="list-group-item d-flex gap-2 align-items-center" style="border-color: #E2E8F0; color: #172B4D;">
                                <input class="form-check-input flex-shrink-0 check-coastal" type="checkbox" v-model="hanh_dong_p1.phatHanhChinh" checked>
                                <span>Phạt hành chính <strong>5.000.000 đ</strong> hành vi vi phạm an toàn cứu hộ theo Điều 8 Quy chế sàn.</span>
                            </label>
                            <label class="list-group-item d-flex gap-2 align-items-center" style="border-color: #E2E8F0; color: #172B4D;">
                                <input class="form-check-input flex-shrink-0 check-coastal" type="checkbox" v-model="hanh_dong_p1.dinhChiHuongDanVien" checked>
                                <span>Đình chỉ thẻ hướng dẫn viên du lịch vi phạm trong 30 ngày trên hệ thống SmartTrip AI.</span>
                            </label>
                            <label class="list-group-item d-flex gap-2 align-items-center" style="border-color: #E2E8F0; color: #172B4D;">
                                <input class="form-check-input flex-shrink-0 check-coastal" type="checkbox" v-model="hanh_dong_p1.canhBaoDoiTac" checked>
                                <span>Gửi công văn cảnh cáo chính thức tới Ban Giám Đốc đối tác lữ hành.</span>
                            </label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-12 fw-bold text-coastal-navy">Nội dung quyết định kỷ luật (Ban hành tới các bên):</label>
                            <textarea class="form-control font-13" style="border-color: #E2E8F0; color: #172B4D;" rows="3" v-model="noi_dung_quyet_dinh"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-3 rounded-bottom-4" style="background-color: #F5F7FA;">
                        <button type="button" class="btn btn-coastal-outline rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-coastal-primary rounded-pill px-4 fw-bold" @click="thucThiKyLuat">
                            <i class="bx bx-check-shield me-1"></i> Thực Thi Kỷ Luật & Hoàn Tiền Ngay
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. Modal Quy Trình Xử Lý Tranh Chấp SLA -->
        <div class="modal fade" id="modalSla" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header rounded-top-4 border-0" style="background-color: #102A43; color: #FFFFFF;">
                        <h5 class="modal-title fw-bold font-16">Khung Tiêu Chuẩn Thời Gian Phản Hồi (SLA Commitments)</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13 bg-white">
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle" style="border-color: #E2E8F0;">
                                <thead class="font-12" style="background-color: #F5F7FA; color: #172B4D;">
                                    <tr>
                                        <th style="width: 20%;" class="text-center align-middle">CẤP ĐỘ (SEVERITY)</th>
                                        <th style="width: 15%;" class="text-center align-middle">THỜI GIAN SLA</th>
                                        <th style="width: 35%;" class="align-middle">ĐỊNH NGHĨA SỰ CỐ</th>
                                        <th style="width: 30%;" class="align-middle">THẨM QUYỀN CAN THIỆP</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><span class="badge rounded-pill" style="background-color: #B91C1C; color: #FFFFFF;">P1 Khẩn Cấp</span></td>
                                        <td><strong>≤ 4 giờ</strong></td>
                                        <td>Đe dọa an toàn tính mạng, bỏ rơi khách, tai nạn, ngộ độc thực phẩm.</td>
                                        <td>Trực tiếp cưỡng chế trích quỹ ký quỹ hoàn trả 100%.</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge badge-p2-coastal rounded-pill">P2 Mức Cao</span></td>
                                        <td><strong>≤ 12 giờ</strong></td>
                                        <td>Chặt chém giá, hủy dịch vụ sát giờ không bồi thường, gian lận tour.</td>
                                        <td>Hòa giải đối chất, yêu cầu giải trình trong 6h.</td>
                                    </tr>
                                    <tr>
                                        <td><span class="badge badge-p3-coastal rounded-pill">P3 Trung Bình</span></td>
                                        <td><strong>≤ 24 giờ</strong></td>
                                        <td>Tranh chấp đánh giá review, trễ giờ đón trả khách dưới 30 phút.</td>
                                        <td>Xác minh dữ liệu camera, đối soát hệ thống.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-3 rounded-bottom-4" style="background-color: #F5F7FA;">
                        <button type="button" class="btn btn-coastal-outline rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Đóng</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 7. Modal Cấu Hình Bot Tự Động Phân Loại -->
        <div class="modal fade" id="modalBot" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header rounded-top-4 border-0" style="background-color: #102A43; color: #FFFFFF;">
                        <h5 class="modal-title fw-bold font-16">Cấu Hình AI Bot Phân Loại Sự Cố & Khiếu Nại</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13 bg-white">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input check-coastal" type="checkbox" id="botNlp" checked>
                            <label class="form-check-label fw-bold text-coastal-navy" for="botNlp">NLP Text Analysis (Quét từ khóa độc hại, nguy hiểm)</label>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input check-coastal" type="checkbox" id="botEscrow" checked>
                            <label class="form-check-label fw-bold text-coastal-navy" for="botEscrow">Auto-Freeze Escrow (Tự động khóa ký quỹ khi có P1)</label>
                        </div>
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input check-coastal" type="checkbox" id="botSms" checked>
                            <label class="form-check-label fw-bold text-coastal-navy" for="botSms">SMS Hotline Dispatcher (Bắn tin khẩn cho Trưởng trạm cứu hộ)</label>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-3 rounded-bottom-4" style="background-color: #F5F7FA;">
                        <button type="button" class="btn btn-coastal-outline rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-coastal-primary rounded-pill px-4 fw-bold" @click="luuCauHinhBot">
                            Lưu Cấu Hình AI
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
    name: 'BaoCaoViPhamAdmin',
    data() {
        return {
            tab_hien_tai: 'all',
            loc_muc_do: '',
            so_muc_moi_trang: 10,
            trang_hien_tai: 1,
            list_bao_cao: [],
            thong_ke: {
                tong_so: 0,
                cho_xu_ly: 0,
                dang_xu_ly: 0,
                da_xu_ly: 0
            },
            dang_tai: false,
            bao_cao_chon: null,
            hanh_dong_p1: {
                hoanTien: true,
                phatHanhChinh: true,
                dinhChiHuongDanVien: true,
                canhBaoDoiTac: true
            },
            noi_dung_quyet_dinh: 'Căn cứ Quy chế vận hành Da Nang Smart Trip Planner, Ban Quản Trị quyết định trích Quỹ ký quỹ hoàn trả du khách và xử lý chế tài vi phạm.'
        };
    },
    watch: {
        tab_hien_tai() {
            this.trang_hien_tai = 1;
        },
        loc_muc_do() {
            this.trang_hien_tai = 1;
        }
    },
    computed: {
        soLuongChoXuLy() {
            return this.list_bao_cao.filter(item => item.trang_thai_xu_ly === 'cho_xu_ly' || item.trang_thai_xu_ly === 'pending').length;
        },
        soLuongDangXuLy() {
            return this.list_bao_cao.filter(item => item.trang_thai_xu_ly === 'dang_xu_ly' || item.trang_thai_xu_ly === 'processing').length;
        },
        soLuongDaXuLy() {
            return this.list_bao_cao.filter(item => item.trang_thai_xu_ly === 'da_xu_ly' || item.trang_thai_xu_ly === 'resolved').length;
        },
        list_bao_cao_loc() {
            return this.list_bao_cao.filter(item => {
                // Tab filter
                if (this.tab_hien_tai === 'pending') {
                    if (item.trang_thai_xu_ly !== 'cho_xu_ly' && item.trang_thai_xu_ly !== 'pending') return false;
                } else if (this.tab_hien_tai === 'investigating') {
                    if (item.trang_thai_xu_ly !== 'dang_xu_ly' && item.trang_thai_xu_ly !== 'processing') return false;
                } else if (this.tab_hien_tai === 'resolved') {
                    if (item.trang_thai_xu_ly !== 'da_xu_ly' && item.trang_thai_xu_ly !== 'resolved') return false;
                }

                // Priority filter
                if (this.loc_muc_do) {
                    const priority = this.layMaMucDo(item);
                    if (priority !== this.loc_muc_do) return false;
                }

                return true;
            });
        },
        list_bao_cao_phan_trang() {
            const start = (this.trang_hien_tai - 1) * this.so_muc_moi_trang;
            return this.list_bao_cao_loc.slice(start, start + this.so_muc_moi_trang);
        },
        tongSoTrang() {
            return Math.ceil(this.list_bao_cao_loc.length / this.so_muc_moi_trang) || 1;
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
    },
    methods: {
        showToast(message, type = 'success') {
            if (this.$toast) {
                if (type === 'error') this.$toast.error(message);
                else if (type === 'warning') this.$toast.warning(message);
                else if (type === 'info') this.$toast.info(message);
                else this.$toast.success(message);
            }
        },
        async loadData() {
            this.dang_tai = true;
            try {
                const res = await api.get('/api/admin/bao-cao-vi-pham/get-data');
                if (res.data && res.data.status) {
                    this.list_bao_cao = res.data.data || [];
                    if (res.data.stats) {
                        this.thong_ke = {
                            tong_so: res.data.stats.total || this.list_bao_cao.length,
                            cho_xu_ly: res.data.stats.pending || 0,
                            dang_xu_ly: res.data.stats.investigating || 0,
                            da_xu_ly: res.data.stats.resolved || 0
                        };
                    }
                } else {
                    this.showToast(res.data?.message || 'Không thể tải danh sách khiếu nại', 'error');
                }
            } catch (err) {
                console.error('Lỗi tải báo cáo vi phạm:', err);
                this.showToast('Lỗi kết nối khi tải danh sách báo cáo vi phạm', 'error');
            } finally {
                this.dang_tai = false;
            }
        },
        locKhanCapP1() {
            this.loc_muc_do = 'P1';
            this.tab_hien_tai = 'all';
        },
        batTatMucDo(p) {
            this.loc_muc_do = this.loc_muc_do === p ? '' : p;
        },
        layMaMucDo(item) {
            if (item.loai_ly_do === 'lua_dao' || item.loai_ly_do === 'spam' || item.ma_bao_cao === 1) return 'P1';
            if (item.loai_ly_do === 'sai_thong_tin') return 'P2';
            return 'P3';
        },
        layNhanMucDo(item) {
            const p = this.layMaMucDo(item);
            if (p === 'P1') return 'P1 KHẨN CẤP';
            if (p === 'P2') return 'P2 MỨC CAO';
            return 'P3 TRUNG BÌNH';
        },
        layIconMucDo(item) {
            const p = this.layMaMucDo(item);
            if (p === 'P1') return 'bx-bolt-circle';
            if (p === 'P2') return 'bx-error-alt';
            return 'bx-info-circle';
        },
        lopHuyHieuMucDo(item) {
            const p = this.layMaMucDo(item);
            if (p === 'P1') return 'badge-p1-coastal';
            if (p === 'P2') return 'badge-p2-coastal';
            return 'badge-p3-coastal';
        },
        lopVienThe(item) {
            const p = this.layMaMucDo(item);
            if (item.trang_thai_xu_ly === 'cho_xu_ly' && p === 'P1') return 'border border-danger';
            if (item.trang_thai_xu_ly === 'cho_xu_ly') return 'border border-warning';
            return 'border';
        },
        lopHuyHieuTrangThai(item) {
            if (item.trang_thai_xu_ly === 'da_xu_ly' || item.trang_thai_xu_ly === 'resolved') {
                return 'badge-status-approved';
            }
            if (item.trang_thai_xu_ly === 'dang_xu_ly' || item.trang_thai_xu_ly === 'processing') {
                return 'badge-status-processing';
            }
            return 'badge-status-pending';
        },
        layNhanTrangThai(item) {
            if (item.trang_thai_xu_ly === 'da_xu_ly' || item.trang_thai_xu_ly === 'resolved') {
                return 'Đã xử lý giải quyết';
            }
            if (item.trang_thai_xu_ly === 'dang_xu_ly' || item.trang_thai_xu_ly === 'processing') {
                return 'Đang đối chất giải trình';
            }
            return 'Chờ ban quản trị xử lý';
        },
        dinhDangLyDo(reason) {
            const map = {
                'sai_thong_tin': 'Sai lệch thông tin niêm yết',
                'spam': 'Hành vi spam / lừa dối khách hàng',
                'lua_dao': 'Nghi vấn lừa đảo / vi phạm SLA',
                'khong_phu_hop': 'Dịch vụ không đúng cam kết'
            };
            return map[reason] || reason || 'Vi phạm tiêu chuẩn du lịch';
        },
        moModalXuLy(item) {
            this.bao_cao_chon = item;
            this.noi_dung_quyet_dinh = `Xử lý biên bản vi phạm #BC-${item.ma_bao_cao}: Đã đối soát cùng đối tác ${item.ten_doi_tac || item.ten_dia_diem || 'dịch vụ'} và hoàn tất giải quyết thỏa đáng cho du khách ${item.ten_khach_hang || ''}.`;
            const modalEl = document.getElementById('modalXuLyP1');
            if (modalEl && window.bootstrap) {
                const modal = new window.bootstrap.Modal(modalEl);
                modal.show();
            }
        },
        async thucThiKyLuat() {
            if (!this.bao_cao_chon) return;
            try {
                const res = await api.post('/api/admin/bao-cao-vi-pham/update', {
                    ma_bao_cao: this.bao_cao_chon.ma_bao_cao,
                    trang_thai_xu_ly: 'da_xu_ly',
                    ket_qua_xu_ly: this.noi_dung_quyet_dinh
                });
                if (res.data && res.data.status) {
                    this.showToast('✅ Đã thực thi xử lý vi phạm & cập nhật hồ sơ thành công!');
                    const modalEl = document.getElementById('modalXuLyP1');
                    if (modalEl && window.bootstrap) {
                        const modal = window.bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                    }
                    this.loadData();
                } else {
                    this.showToast(res.data?.message || 'Không thể cập nhật hồ sơ', 'error');
                }
            } catch (err) {
                console.error('Lỗi cập nhật xử lý:', err);
                this.showToast('Lỗi máy chủ khi cập nhật xử lý hồ sơ', 'error');
            }
        },
        async xoaBaoCao(item) {
            try {
                const res = await api.post('/api/admin/bao-cao-vi-pham/delete', {
                    ma_bao_cao: item.ma_bao_cao
                });
                if (res.data && res.data.status) {
                    this.showToast('Đã xóa biên bản vi phạm thành công!');
                    this.loadData();
                } else {
                    this.showToast(res.data?.message || 'Không thể xóa biên bản', 'error');
                }
            } catch (err) {
                console.error('Lỗi xóa biên bản:', err);
                this.showToast('Lỗi kết nối khi xóa biên bản', 'error');
            }
        },
        kiemTraGiaiTrinh() {
            this.showToast('Đã gửi yêu cầu đối tác xuất trình hồ sơ hóa đơn và biên bản niêm yết giá.', 'info');
        },
        xacMinhCamera() {
            this.showToast('Đã trích xuất dữ liệu camera CCTV và nhật ký đối soát.', 'info');
        },
        moModalSla() {
            const modalEl = document.getElementById('modalSla');
            if (modalEl && window.bootstrap) {
                const modal = new window.bootstrap.Modal(modalEl);
                modal.show();
            }
        },
        moModalBot() {
            const modalEl = document.getElementById('modalBot');
            if (modalEl && window.bootstrap) {
                const modal = new window.bootstrap.Modal(modalEl);
                modal.show();
            }
        },
        luuCauHinhBot() {
            this.showToast('Đã cập nhật các tham số phân loại tự động của AI Bot!');
            const modalEl = document.getElementById('modalBot');
            if (modalEl && window.bootstrap) {
                const modal = window.bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
            }
        },
        xuatBaoCao() {
            this.showToast('Đang trích xuất toàn bộ báo cáo vi phạm và đối soát quỹ bồi hoàn...', 'info');
            setTimeout(() => {
                this.showToast('Đã xuất file báo cáo khieu_nai_thang.xlsx thành công!');
            }, 600);
        },
        xemTramCuuHo() {
            this.showToast('Hiển thị 12 trạm cứu hộ & cứu nạn bờ biển Đà Nẵng - Sơn Trà trên bản đồ số.', 'info');
        },
        xemNhatKy() {
            this.showToast('Mở nhật ký thanh tra và lịch sử xử lý vi phạm đối tác.', 'info');
        },
        layChuCaiDau(name) {
            if (!name) return 'KH';
            const parts = name.trim().split(' ');
            if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
            return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
        },
        dinhDangNgay(d) {
            if (!d) return 'Hôm nay';
            try {
                const date = new Date(d);
                return date.toLocaleDateString('vi-VN', { hour: '2-digit', minute: '2-digit', day: '2-digit', month: '2-digit', year: 'numeric' });
            } catch (e) {
                return d;
            }
        }
    }
};
</script>

<style scoped>
.admin-page-container {
    padding: 6px 2px 24px;
    font-family: inherit;
    background-color: #F5F7FA;
    color: #172B4D;
}

/* 1. Top Alert Banner */
.sla-alert-banner {
    background-color: #FFFFFF;
    border: 1px solid #FECACA;
}
.red-pulse-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #B91C1C;
    box-shadow: 0 0 0 3px rgba(185, 28, 28, 0.2);
    display: inline-block;
}

/* 2. Header */
.badge-hub-coastal {
    background: #E6F4F8;
    color: #126782;
    border: 1px solid #BAE6FD;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
}
.page-title {
    font-size: 1.45rem;
    font-weight: 800;
    color: #172B4D;
    letter-spacing: -0.3px;
}
.header-desc {
    max-width: 900px;
    line-height: 1.5;
    color: #64748B !important;
}

/* Buttons */
.btn-coastal-outline {
    background-color: #FFFFFF;
    color: #172B4D;
    border: 1px solid #E2E8F0;
    transition: all 0.2s;
}
.btn-coastal-outline:hover {
    background-color: #E6F4F8;
    color: #126782;
    border-color: #BAE6FD;
}
.btn-coastal-primary {
    background-color: #126782;
    color: #FFFFFF !important;
    border: 1px solid #126782;
    box-shadow: 0 3px 10px rgba(18, 103, 130, 0.22);
    transition: transform 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
}
.btn-coastal-primary:hover {
    transform: translateY(-1px);
    background-color: #0E5369;
    border-color: #0E5369;
    color: #FFFFFF !important;
    box-shadow: 0 5px 14px rgba(18, 103, 130, 0.3);
}
.btn-coastal-amber {
    background-color: #FFB454;
    color: #172B4D !important;
    border: 1px solid #F59E0B;
    transition: all 0.2s;
}
.btn-coastal-amber:hover {
    background-color: #F59E0B;
    color: #172B4D !important;
}

.text-coastal-primary { color: #126782 !important; }
.text-coastal-navy { color: #172B4D !important; }
.text-coastal-muted { color: #64748B !important; }
.text-coastal-approved { color: #15803D !important; }
.text-coastal-pending { color: #B45309 !important; }
.text-coastal-rejected { color: #B91C1C !important; }
.text-coastal-processing { color: #1D4ED8 !important; }
.bg-coastal-primary { background-color: #126782 !important; color: #FFFFFF !important; }
.bg-coastal-teal { background-color: #17BEBB !important; color: #172B4D !important; }
.bg-coastal-amber { background-color: #FFB454 !important; color: #172B4D !important; }

/* Mandatory Workflow & Severity Badges */
.badge-status-approved {
    background-color: #DCFCE7 !important;
    color: #15803D !important;
    border: 1px solid #BBF7D0 !important;
}
.badge-status-pending {
    background-color: #FEF3C7 !important;
    color: #B45309 !important;
    border: 1px solid #FDE68A !important;
}
.badge-status-rejected {
    background-color: #FEE2E2 !important;
    color: #B91C1C !important;
    border: 1px solid #FECACA !important;
}
.badge-status-processing {
    background-color: #DBEAFE !important;
    color: #1D4ED8 !important;
    border: 1px solid #BFDBFE !important;
}
.badge-p1-coastal {
    background-color: #FEE2E2 !important;
    color: #B91C1C !important;
    border: 1px solid #FECACA !important;
}
.badge-p2-coastal {
    background-color: #FFB454 !important;
    color: #172B4D !important;
    border: 1px solid #F59E0B !important;
}
.badge-p3-coastal {
    background-color: #F5F7FA !important;
    color: #64748B !important;
    border: 1px solid #E2E8F0 !important;
}

/* 3. KPI Cards */
.kpi-card {
    border-color: #E2E8F0 !important;
    transition: transform 0.2s;
}
.kpi-card:hover {
    transform: translateY(-2px);
}
.kpi-label {
    font-size: 0.72rem;
    font-weight: 700;
    color: #64748B;
    letter-spacing: 0.5px;
    display: block;
    margin-bottom: 2px;
}
.kpi-value {
    font-size: 1.85rem;
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.5px;
    color: #172B4D;
}
.kpi-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.kpi-icon-coastal-danger { background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA; }
.kpi-icon-coastal-processing { background-color: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE; }
.kpi-icon-coastal-approved { background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0; }
.kpi-icon-coastal-navy { background-color: #102A43; color: #FFFFFF; }

/* 4. Filter Tabs */
.filter-tab-pill {
    border: 1px solid #E2E8F0;
    background-color: #FFFFFF;
    color: #64748B;
    font-size: 0.78rem;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 999px;
    transition: all 0.15s ease;
}
.filter-tab-pill:hover {
    background-color: #F5FAFC;
    color: #126782;
    border-color: #BAE6FD;
}
.filter-tab-pill.active {
    background-color: #126782;
    color: #FFFFFF;
    border-color: #126782;
}

.badge-priority {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 999px;
    border: 1px solid transparent;
    cursor: pointer;
    transition: all 0.15s;
}
.p1-btn {
    background-color: #FEE2E2;
    color: #B91C1C;
    border-color: #FECACA;
}
.p1-btn.active {
    background-color: #B91C1C;
    color: #FFFFFF;
    border-color: #B91C1C;
}
.p2-btn {
    background-color: #FEF3C7;
    color: #B45309;
    border-color: #FDE68A;
}
.p2-btn.active {
    background-color: #FFB454;
    color: #172B4D;
    border-color: #F59E0B;
}
.p3-btn {
    background-color: #F5F7FA;
    color: #64748B;
    border-color: #E2E8F0;
}
.p3-btn.active {
    background-color: #102A43;
    color: #FFFFFF;
    border-color: #102A43;
}

/* 5. Incident Cards */
.incident-card {
    border-color: #E2E8F0 !important;
    transition: transform 0.2s, box-shadow 0.2s;
}
.incident-card:hover {
    box-shadow: 0 4px 16px rgba(16, 42, 67, 0.06) !important;
}
.incident-title {
    font-size: 1.05rem;
    line-height: 1.35;
    letter-spacing: -0.2px;
    color: #172B4D !important;
}
.incident-desc {
    line-height: 1.5;
    color: #64748B !important;
}

/* Parties box */
.parties-container {
    background-color: #F5FAFC;
    border: 1px solid #E2E8F0;
}
.avatar-letter {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.82rem;
    font-weight: 700;
    flex-shrink: 0;
}
.partner-icon-box {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    flex-shrink: 0;
}

.btn-delete-coastal {
    color: #B91C1C;
    transition: color 0.15s;
}
.btn-delete-coastal:hover {
    color: #DC2626;
}

/* Pagination */
.custom-pagination .page-link {
    color: #64748B;
    border: none;
    font-size: 0.8rem;
    font-weight: 600;
    border-radius: 6px;
    margin: 0 2px;
}
.custom-pagination .page-item.active .page-link {
    background-color: #126782;
    color: #FFFFFF;
}

/* Right Column Cards */
.red-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background-color: #B91C1C;
    display: inline-block;
}
.hotspot-map-container {
    height: 140px;
    background-color: #E6F4F8;
    border: 1px solid #E2E8F0;
}
.hotspot-badge-overlay {
    position: absolute;
    bottom: 8px;
    left: 8px;
    right: 8px;
    background: rgba(16, 42, 67, 0.9);
    backdrop-filter: blur(2px);
    color: #FFFFFF;
}
.trust-fund-icon-circle {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    flex-shrink: 0;
    background-color: #E6F4F8;
    color: #126782;
    border: 1px solid #BAE6FD;
}
.rule-box {
    background-color: #F5FAFC;
    border: 1px solid #BAE6FD;
}
.line-height-sm {
    line-height: 1.45;
}

.check-coastal:checked {
    background-color: #126782;
    border-color: #126782;
}

.cursor-pointer { cursor: pointer; }
.font-10 { font-size: 0.68rem; }
.font-11 { font-size: 0.72rem; }
.font-12 { font-size: 0.78rem; }
.font-13 { font-size: 0.82rem; }
.font-14 { font-size: 0.88rem; }
.font-16 { font-size: 1rem; }
.font-18 { font-size: 1.15rem; }
.font-20 { font-size: 1.25rem; }
.font-22 { font-size: 1.35rem; }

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
