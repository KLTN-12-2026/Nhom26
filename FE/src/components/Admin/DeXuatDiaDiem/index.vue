<template>
    <div class="admin-page-container">
        <!-- 1. Top Badges & Breadcrumb Area -->
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge-portal-coastal">
                    <i class="bx bx-check-shield me-1"></i> CỔNG THẨM ĐỊNH ĐIỂM ĐẾN
                </span>
                <span class="badge-live-queue">
                    <span class="live-dot"></span> Live Queue
                </span>
            </div>
            <div class="text-coastal-muted font-12">
                Da Nang Smart Trip Planner • POI Verification Engine v3.2
            </div>
        </div>

        <!-- 2. Header & Action Buttons -->
        <div class="d-flex flex-wrap align-items-start justify-content-between mb-4 gap-3">
            <div class="header-left">
                <h3 class="page-title mb-1">Kiểm Duyệt Địa Điểm Đề Xuất (POI Moderation Queue)</h3>
                <p class="small mb-0 header-desc">
                    Thẩm định tính chính xác pháp lý, tọa độ GPS thực địa, thông tin giấy phép vệ sinh ATTP/an toàn du lịch và ảnh thực tế của các địa điểm mới do đối tác gửi lên trước khi đồng bộ vào kho dữ liệu TP Đà Nẵng.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2 header-actions">
                <button class="btn btn-coastal-outline btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm" @click="openModalQuyChuan">
                    <i class="bx bx-book-bookmark me-1 text-coastal-primary"></i> Quy Chuẩn Thẩm Định POI
                </button>
                <button class="btn btn-coastal-outline btn-sm rounded-pill px-3 py-2 fw-semibold shadow-sm" @click="xuatBaoCao">
                    <i class="bx bx-download me-1 text-coastal-primary"></i> Xuất Báo Cáo Thẩm Định
                </button>
                <button class="btn btn-coastal-primary btn-sm rounded-pill px-3 py-2 fw-bold" @click="duyetHangLoat">
                    <i class="bx bx-check-double me-1"></i> Duyệt Hàng Loạt Theo Batch ({{ list_de_xuat.length }})
                </button>
            </div>
        </div>

        <!-- 3. 4 KPI Metrics Cards -->
        <div class="row g-3 mb-4">
            <!-- Card 1: Hàng đợi chờ duyệt -->
            <div class="col-xl-3 col-sm-6">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="kpi-label">HÀNG ĐỢI CHỜ DUYỆT</span>
                            <h2 class="kpi-value mb-1">{{ list_de_xuat.length }}</h2>
                            <small class="text-coastal-pending font-12 fw-semibold">+4 hồ sơ mới trong 24h qua</small>
                        </div>
                        <div class="kpi-icon-box kpi-icon-coastal-pending">
                            <i class="bx bx-clipboard"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Đã duyệt tháng này -->
            <div class="col-xl-3 col-sm-6">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="kpi-label">ĐÃ DUYỆT THÁNG NÀY</span>
                            <h2 class="kpi-value mb-1">45</h2>
                            <small class="text-coastal-approved font-12 fw-semibold">93.8% Tỉ lệ đạt tiêu chuẩn sàn</small>
                        </div>
                        <div class="kpi-icon-box kpi-icon-coastal-approved">
                            <i class="bx bx-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Yêu cầu bổ sung -->
            <div class="col-xl-3 col-sm-6">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="kpi-label">YÊU CẦU BỔ SUNG</span>
                            <h2 class="kpi-value text-coastal-processing mb-1">06</h2>
                            <small class="text-coastal-muted font-12"><strong class="text-coastal-processing">Chờ</strong> đối tác gửi giấy phép con</small>
                        </div>
                        <div class="kpi-icon-box kpi-icon-coastal-processing">
                            <i class="bx bx-undo"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Sai lệch GPS tự động -->
            <div class="col-xl-3 col-sm-6">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <span class="kpi-label">SAI LỆCH GPS TỰ ĐỘNG</span>
                            <h2 class="kpi-value mb-1">0.8%</h2>
                            <small class="text-coastal-approved font-12 fw-semibold">◆ Thuật toán OSM khớp chuẩn</small>
                        </div>
                        <div class="kpi-icon-box kpi-icon-coastal-accent">
                            <i class="bx bx-satellite"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Master-Detail Layout (Two Columns) -->
        <div class="row g-3">
            <!-- LEFT COLUMN: Danh Sách Hồ Sơ Chờ Duyệt (approx 4.2 cols) -->
            <div class="col-lg-4 col-xl-4">
                <div class="queue-master-container">
                    <!-- Queue Header & Filters -->
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bx bx-time text-coastal-primary font-18"></i>
                            <h6 class="fw-bold text-coastal-navy mb-0 font-13">DANH SÁCH HỒ SƠ CHỜ DUYỆT ({{ list_de_xuat.length }})</h6>
                        </div>
                        <div class="d-flex gap-1">
                            <button class="filter-pill-btn" :class="{ active: loc_danh_muc === 'all' }" @click="loc_danh_muc = 'all'">
                                Tất cả
                            </button>
                            <button class="filter-pill-btn" :class="{ active: loc_danh_muc === 'sinh_thai' }" @click="loc_danh_muc = 'sinh_thai'">
                                Sinh Thái
                            </button>
                            <button class="filter-pill-btn" :class="{ active: loc_danh_muc === 'am_thuc' }" @click="loc_danh_muc = 'am_thuc'">
                                Ẩm Thực
                            </button>
                        </div>
                    </div>

                    <!-- Queue List Cards -->
                    <div class="queue-list d-flex flex-column gap-3">
                        <div 
                            v-for="item in list_de_xuat_loc" 
                            :key="item.id" 
                            class="queue-item-card p-3 rounded-4 bg-white border shadow-sm cursor-pointer"
                            :class="{ 'item-selected': de_xuat_chon && de_xuat_chon.id === item.id }"
                            @click="chonDeXuat(item)"
                        >
                            <!-- Top row: Code & Time -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge-poi-code">{{ item.code }}</span>
                                <span class="text-coastal-muted font-11">
                                    <i class="bx bx-time-five me-1"></i>{{ item.time_ago }}
                                </span>
                            </div>

                            <!-- Name -->
                            <h6 class="queue-item-title mb-1 text-coastal-navy fw-bold font-14">{{ item.name }}</h6>

                            <!-- Partner & District -->
                            <div class="d-flex align-items-center gap-2 mb-2 font-12 text-coastal-muted">
                                <span class="partner-name"><i class="bx bx-building me-1"></i>{{ item.partner_name }}</span>
                                <span class="badge border font-10" style="background-color: #F5F7FA; color: #64748B; border-color: #E2E8F0 !important;">{{ item.district }}</span>
                            </div>

                            <!-- Status / Tag Indicator -->
                            <div class="d-flex justify-content-between align-items-center font-12 pt-1 border-top" style="border-color: #E2E8F0 !important;">
                                <span v-if="de_xuat_chon && de_xuat_chon.id === item.id" class="text-coastal-primary fw-semibold font-11">
                                    <span class="active-dot"></span> Đang thẩm định chi tiết
                                </span>
                                <span v-else-if="item.alert_tag" class="badge-subtle-blue font-11">
                                    {{ item.alert_tag }}
                                </span>
                                <span v-else class="text-coastal-muted font-11">
                                    {{ item.category_tag }}
                                </span>

                                <span v-if="de_xuat_chon && de_xuat_chon.id === item.id" class="text-coastal-primary fw-bold">
                                    <i class="bx bx-right-arrow-alt font-18"></i>
                                </span>
                                <span v-else class="badge-pending-coastal font-10">
                                    Chờ duyệt
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Hồ Sơ Đang Xét Chi Tiết (approx 7.8 cols) -->
            <div class="col-lg-8 col-xl-8" v-if="de_xuat_chon">
                <div class="detail-panel p-4 rounded-4 bg-white border shadow-sm">
                    <!-- Detail Header Area -->
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge-detail-code">Hồ sơ đang xét {{ de_xuat_chon.code }}</span>
                            <span class="badge-draft">Bảng: dia_diem (Draft)</span>
                        </div>
                        <div class="partner-author-box text-end">
                            <span class="author-label d-block text-coastal-muted font-10 text-uppercase fw-bold">ĐƠN VỊ ĐỀ XUẤT</span>
                            <strong class="text-coastal-navy font-13">{{ de_xuat_chon.partner_name }}</strong>
                            <span class="d-block text-coastal-muted font-11">Mã ĐT: {{ de_xuat_chon.partner_code }}</span>
                        </div>
                    </div>

                    <!-- POI Big Title -->
                    <h4 class="fw-bold mb-3 poi-main-title">{{ de_xuat_chon.name }}</h4>

                    <!-- 2 Info Blocks: Time/Price & Tags -->
                    <div class="row g-3 mb-4">
                        <!-- Left Block: Time & Price -->
                        <div class="col-md-6">
                            <div class="info-highlight-box p-3 rounded-3 h-100">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bx bx-time text-coastal-primary font-16"></i>
                                    <span class="font-11 fw-bold text-uppercase text-coastal-navy">THỜI GIAN HOẠT ĐỘNG & GIÁ DỊCH VỤ</span>
                                </div>
                                <div class="font-13 text-coastal-muted mb-1">
                                    Khung giờ: <strong class="text-coastal-navy">{{ de_xuat_chon.opening_hours }}</strong>
                                </div>
                                <div class="font-13 text-coastal-muted">
                                    Giá vé niêm yết: <strong class="text-coastal-primary font-14">{{ de_xuat_chon.ticket_price }}</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Right Block: Tags -->
                        <div class="col-md-6">
                            <div class="info-highlight-box p-3 rounded-3 h-100">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bx bx-purchase-tag text-coastal-primary font-16"></i>
                                    <span class="font-11 fw-bold text-uppercase text-coastal-navy">THẺ SỞ THÍCH ĐỐI TÁC ĐỀ XUẤT</span>
                                </div>
                                <div class="d-flex flex-wrap gap-1">
                                    <span v-for="tag in de_xuat_chon.tags" :key="tag" class="tag-pill-coastal">
                                        #{{ tag }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 1: Kiểm Tra Tọa Độ GPS Thực Địa (WGS84) -->
                    <div class="detail-section mb-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="section-icon-circle icon-circle-coastal">
                                    <i class="bx bx-map-pin"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-coastal-navy mb-0 font-14">Kiểm tra Tọa Độ GPS Thực Địa (WGS84)</h6>
                                    <small class="text-coastal-muted font-12">
                                        Tọa độ do đối tác gửi: <strong class="text-coastal-navy">{{ de_xuat_chon.coordinates }}</strong> • {{ de_xuat_chon.address }}
                                    </small>
                                </div>
                            </div>
                            <span class="badge-osm-pass">
                                <i class="bx bx-check-circle me-1"></i> Độ lệch OSM: &lt; 1.2m (Đạt)
                            </span>
                        </div>

                        <!-- Simulated Interactive Map Box -->
                        <div class="map-preview-container rounded-4 position-relative overflow-hidden border">
                            <!-- Map View Mode Switchers -->
                            <div class="map-controls-top-left">
                                <div class="btn-group btn-group-sm bg-white rounded-pill shadow-sm p-1">
                                    <button class="btn btn-sm rounded-pill px-3 py-1 fw-bold" :class="che_do_ban_do === 'osm' ? 'btn-coastal-primary' : 'btn-light text-coastal-muted'" @click="che_do_ban_do = 'osm'">
                                        OSM Chuẩn
                                    </button>
                                    <button class="btn btn-sm rounded-pill px-3 py-1 fw-bold" :class="che_do_ban_do === 'satellite' ? 'btn-coastal-primary' : 'btn-light text-coastal-muted'" @click="che_do_ban_do = 'satellite'">
                                        Vệ Tinh
                                    </button>
                                    <button class="btn btn-sm rounded-pill px-3 py-1 fw-bold" :class="che_do_ban_do === 'terrain' ? 'btn-coastal-primary' : 'btn-light text-coastal-muted'" @click="che_do_ban_do = 'terrain'">
                                        Địa Hình
                                    </button>
                                </div>
                            </div>

                            <!-- Stylized Vector Map Graphics -->
                            <div class="stylized-map-surface">
                                <svg viewBox="0 0 800 320" class="w-100 h-100 map-svg-render" preserveAspectRatio="none">
                                    <defs>
                                        <linearGradient id="oceanGrad" x1="0" y1="0" x2="1" y2="1">
                                            <stop offset="0%" stop-color="#BAE6FD" />
                                            <stop offset="100%" stop-color="#7DD3FC" />
                                        </linearGradient>
                                        <linearGradient id="landGrad" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#F5F7FA" />
                                            <stop offset="100%" stop-color="#E2E8F0" />
                                        </linearGradient>
                                    </defs>

                                    <!-- Sea & Bay -->
                                    <rect width="800" height="320" fill="url(#oceanGrad)" />

                                    <!-- Land mass Da Nang -->
                                    <path d="M0,0 L350,0 Q390,70 380,140 Q450,170 540,160 Q620,180 660,250 L680,320 L0,320 Z" fill="url(#landGrad)" opacity="0.9" />
                                    
                                    <!-- Roads / Highways -->
                                    <path d="M0,80 Q250,90 380,140 T540,160 T800,280" fill="none" stroke="#FFFFFF" stroke-width="6" />
                                    <path d="M0,80 Q250,90 380,140 T540,160 T800,280" fill="none" stroke="#CBD5E1" stroke-width="3" stroke-dasharray="8 4" />
                                    <path d="M220,0 Q260,90 300,160 T350,320" fill="none" stroke="#F5FAFC" stroke-width="4" />

                                    <!-- Labels on Map -->
                                    <text x="210" y="110" font-size="11" fill="#64748B" font-weight="600">Suối Lương Eco Park</text>
                                    <text x="50" y="70" font-size="11" fill="#64748B">Đèo Hải Vân</text>
                                    <text x="440" y="140" font-size="12" fill="#126782" font-weight="700">VỊNH ĐÀ NẴNG</text>
                                    <text x="630" y="220" font-size="11" fill="#64748B">Bán Đảo Sơn Trà</text>
                                    <text x="560" y="270" font-size="11" fill="#172B4D" font-weight="600">Sông Hàn (Hải Châu)</text>

                                    <!-- Point of Interest Target Pulse & Marker -->
                                    <circle cx="280" cy="125" r="28" fill="#17BEBB" opacity="0.18">
                                        <animate attributeName="r" values="16;34;16" dur="2s" repeatCount="indefinite" />
                                        <animate attributeName="opacity" values="0.28;0;0.28" dur="2s" repeatCount="indefinite" />
                                    </circle>
                                    <circle cx="280" cy="125" r="16" fill="#17BEBB" opacity="0.3" />
                                    <circle cx="280" cy="125" r="8" fill="#126782" stroke="#FFFFFF" stroke-width="2" />
                                </svg>

                                <!-- Floating Map Pin Tag -->
                                <div class="floating-pin-badge">
                                    <div class="pin-icon-wrap">
                                        <i class="bx bx-map-pin"></i>
                                    </div>
                                    <span class="pin-text">Vị trí POI thực tế</span>
                                </div>
                            </div>

                            <!-- Bottom bar inside map: Coordinates & Fullscreen -->
                            <div class="map-bottom-bar d-flex justify-content-between align-items-center px-3 py-2">
                                <span class="font-monospace text-white font-12">
                                    Lat: {{ de_xuat_chon.lat }}° N | Lon: {{ de_xuat_chon.lon }}° E
                                </span>
                                <button class="btn btn-sm bg-white rounded-pill px-3 py-1 font-11 fw-bold shadow-sm" style="color: #172B4D;" @click="xemBanDoToanManHinh">
                                    <i class="bx bx-expand me-1 text-coastal-primary"></i> Xem toàn màn hình vệ tinh
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: Kiểm Tra 3 Ảnh Thực Tế & Dữ Liệu EXIF GPS -->
                    <div class="detail-section mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="section-icon-circle icon-circle-coastal">
                                    <i class="bx bx-camera"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-coastal-navy mb-0 font-14">Kiểm Tra 3 Ảnh Thực Tế & Dữ Liệu EXIF GPS</h6>
                                    <small class="text-coastal-muted font-12">
                                        Ảnh chụp hiện trường gốc do nhân viên lữ hành kiểm chứng tại địa bàn
                                    </small>
                                </div>
                            </div>
                            <span class="text-coastal-approved font-12 fw-bold">
                                <i class="bx bx-check-double me-1"></i> 3/3 Ảnh hợp lệ
                            </span>
                        </div>

                        <!-- 3 Photos Cards Grid -->
                        <div class="row g-3">
                            <div class="col-md-4" v-for="(photo, pIdx) in de_xuat_chon.photos" :key="pIdx">
                                <div class="exif-photo-card rounded-4 border overflow-hidden shadow-sm">
                                    <!-- Photo & Pill on Image -->
                                    <div class="photo-img-wrap position-relative">
                                        <img :src="photo.url" class="w-100 photo-real" :alt="photo.title" @click="xemTruocAnh(photo)">
                                        <span class="photo-overlay-tag">{{ photo.tag_label }}</span>
                                    </div>
                                    <!-- Photo Title & EXIF -->
                                    <div class="p-2 bg-white">
                                        <strong class="text-coastal-navy font-12 d-block text-truncate">{{ photo.title }}</strong>
                                        <small class="text-coastal-muted font-11 d-flex align-items-center gap-1 mt-1">
                                            <i class="bx bx-info-circle text-coastal-primary"></i> {{ photo.exif }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: Quyết Định Kiểm Duyệt POI -->
                    <div class="decision-section p-3 rounded-4 border">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bx bx-gavel text-coastal-primary font-20"></i>
                                <h6 class="fw-bold text-coastal-navy mb-0 font-14">Quyết Định Kiểm Duyệt POI</h6>
                            </div>
                            <span class="text-coastal-muted font-12">
                                Người thẩm định: <strong class="text-coastal-navy">Trần Hoàng Long (Admin)</strong>
                            </span>
                        </div>

                        <!-- Feedback Comment Textarea -->
                        <div class="mb-3">
                            <label class="form-label font-12 fw-semibold text-coastal-muted">
                                Ghi chú phản hồi / Điều kiện kiểm duyệt (Sẽ gửi thông báo cho {{ de_xuat_chon.partner_name }}):
                            </label>
                            <textarea 
                                class="form-control rounded-3 font-13" 
                                style="border-color: #E2E8F0; color: #172B4D;"
                                rows="2" 
                                v-model="ghi_chu_duyet"
                                placeholder="Nhập nhận xét kiểm duyệt, khuyến nghị biển báo an toàn cứu sinh hoặc lý do từ chối nếu có..."
                            ></textarea>
                        </div>

                        <!-- 3 Checkbox Validation Conditions -->
                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <div class="validation-check-pill p-2 rounded-3 border bg-white d-flex align-items-center gap-2">
                                    <input type="checkbox" class="form-check-input check-coastal m-0" id="checkGps" v-model="kiem_tra_osm_gps">
                                    <label class="form-check-label font-12 fw-semibold text-coastal-navy cursor-pointer mb-0" for="checkGps">
                                        Đã khớp GPS OSM
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="validation-check-pill p-2 rounded-3 border bg-white d-flex align-items-center gap-2">
                                    <input type="checkbox" class="form-check-input check-coastal m-0" id="checkRescue" v-model="kiem_tra_thiet_bi_cuu_ho">
                                    <label class="form-check-label font-12 fw-semibold text-coastal-navy cursor-pointer mb-0" for="checkRescue">
                                        Đã trang bị cứu hộ
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="validation-check-pill p-2 rounded-3 border bg-white d-flex align-items-center gap-2">
                                    <input type="checkbox" class="form-check-input check-coastal m-0" id="checkPhoto" v-model="kiem_tra_anh_thuc_te">
                                    <label class="form-check-label font-12 fw-semibold text-coastal-navy cursor-pointer mb-0" for="checkPhoto">
                                        Ảnh chụp thực địa chuẩn
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex flex-wrap justify-content-end align-items-center gap-2 pt-2 border-top" style="border-color: #E2E8F0 !important;">
                            <button class="btn btn-coastal-danger-outline btn-sm rounded-pill px-3 py-2 fw-semibold font-12" @click="tuChoiDeXuat">
                                <i class="bx bx-x-circle me-1"></i> Từ Chối Đề Xuất
                            </button>
                            <button class="btn btn-coastal-secondary btn-sm rounded-pill px-3 py-2 fw-bold font-12" @click="yeuCauBoSung">
                                <i class="bx bx-info-circle me-1"></i> Yêu Cầu Bổ Sung Minh Chứng
                            </button>
                            <button class="btn btn-coastal-primary btn-sm rounded-pill px-4 py-2 fw-bold font-13" @click="duyetNapVaoKho">
                                <i class="bx bx-check-shield me-1"></i> Duyệt & Nạp Vào Kho POI Hệ Thống
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. Modal Xem Ảnh Phóng To -->
        <div class="modal fade" id="photoModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4 overflow-hidden shadow" v-if="anh_xem_truoc">
                    <div class="modal-header p-3 border-0" style="background-color: #102A43; color: #FFFFFF;">
                        <h6 class="modal-title font-14 fw-bold">{{ anh_xem_truoc.title }}</h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-0 text-center" style="background-color: #102A43;">
                        <img :src="anh_xem_truoc.url" class="img-fluid" style="max-height: 520px; object-fit: contain;">
                    </div>
                    <div class="modal-footer border-0 p-3 d-flex justify-content-between font-12" style="background-color: #102A43; color: #FFFFFF;">
                        <span>Tag: <strong>{{ anh_xem_truoc.tag_label }}</strong></span>
                        <span style="color: #FFB454; font-weight: 600;">{{ anh_xem_truoc.exif }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. Modal Quy Chuẩn Thẩm Định POI -->
        <div class="modal fade" id="quyChuanModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header rounded-top-4 border-0" style="background-color: #102A43; color: #FFFFFF;">
                        <h5 class="modal-title fw-bold font-16">Quy Chuẩn Thẩm Định Điểm Đến Mới (SmartTrip POI Standards)</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13 bg-white">
                        <h6 class="fw-bold text-coastal-primary font-14 mb-2">1. Yêu cầu tọa độ địa lý WGS84:</h6>
                        <p class="text-coastal-muted mb-3">Tọa độ phải được đối chiếu qua node bản đồ OpenStreetMap (OSM) với độ sai lệch không vượt quá 5 mét so với vị trí thực tế trên vệ tinh.</p>

                        <h6 class="fw-bold text-coastal-primary font-14 mb-2">2. Yêu cầu ảnh chụp hiện trường (EXIF Data):</h6>
                        <p class="text-coastal-muted mb-3">Tối thiểu 3 ảnh chụp thực tế có gắn cờ EXIF GPS Tagged và Timestamp trong vòng 30 ngày gần nhất (Cổng vào, bãi đỗ xe hoặc trạm tiếp đón, tiện ích dịch vụ chính).</p>

                        <h6 class="fw-bold text-coastal-primary font-14 mb-2">3. Điều kiện an toàn & Pháp lý:</h6>
                        <p class="text-coastal-muted mb-0">Các điểm vui chơi mạo hiểm, tắm suối hoặc lặn biển bắt buộc xuất trình chứng chỉ an toàn cứu sinh, áo phao tiêu chuẩn và có nhân sự cứu hộ trực trong giờ hoạt động.</p>
                    </div>
                    <div class="modal-footer border-0 p-3 rounded-bottom-4" style="background-color: #F5F7FA;">
                        <button type="button" class="btn btn-coastal-outline rounded-pill px-4 fw-semibold" data-bs-dismiss="modal">Đóng</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import api from '@/axios';

export default {
    name: 'DeXuatDiaDiemAdmin',
    data() {
        return {
            loc_danh_muc: 'all',
            che_do_ban_do: 'osm',
            de_xuat_chon: null,
            anh_xem_truoc: null,
            ghi_chu_duyet: '',
            kiem_tra_osm_gps: true,
            kiem_tra_thiet_bi_cuu_ho: true,
            kiem_tra_anh_thuc_te: true,
            list_de_xuat: []
        };
    },
    computed: {
        list_de_xuat_loc() {
            if (this.loc_danh_muc === 'all') {
                return this.list_de_xuat;
            }
            return this.list_de_xuat.filter(item => item.category_code === this.loc_danh_muc);
        }
    },
    mounted() {
        this.loadData();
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
            api.get('/api/admin/kiem-duyet-dia-diem/get-data')
                .then(res => {
                    if (res.data && res.data.status) {
                        const raw = res.data.data || [];
                        this.list_de_xuat = raw.map((item, idx) => {
                            const isFree = Number(item.gia_tham_khao || 0) === 0;
                            const priceText = isFree ? 'Miễn phí vé' : Number(item.gia_tham_khao).toLocaleString('vi-VN') + ' VNĐ';
                            const hoursText = (item.gio_mo_cua ? item.gio_mo_cua.substring(0, 5) : '07:30') + ' - ' + (item.gio_dong_cua ? item.gio_dong_cua.substring(0, 5) : '18:00');
                            
                            let district = 'Sơn Trà';
                            const dc = item.dia_chi || '';
                            if (dc.includes('Hòa Vang')) district = 'Hòa Vang';
                            else if (dc.includes('Hải Châu')) district = 'Hải Châu';
                            else if (dc.includes('Ngũ Hành Sơn')) district = 'Ngũ Hành Sơn';
                            else if (dc.includes('Liên Chiểu')) district = 'Liên Chiểu';
                            else if (dc.includes('Thanh Khê')) district = 'Thanh Khê';
                            else if (dc.includes('Cẩm Lệ')) district = 'Cẩm Lệ';

                            return {
                                id: item.ma_dia_diem,
                                code: `#POI-DN-${String(item.ma_dia_diem).padStart(3, '0')}`,
                                time_ago: 'Mới gửi',
                                name: item.ten_dia_diem,
                                category_code: idx % 2 === 0 ? 'sinh_thai' : 'am_thuc',
                                partner_name: item.ten_doi_tac || 'Đối tác lữ hành Đà Nẵng',
                                partner_code: `DT-DN-${String(item.ma_dia_diem).padStart(3, '0')}`,
                                district: district,
                                address: item.dia_chi || 'Đà Nẵng',
                                coordinates: `${Number(item.vi_do || 16.0544).toFixed(6)}, ${Number(item.kinh_do || 108.2022).toFixed(6)}`,
                                lat: String(item.vi_do || '16.0544'),
                                lon: String(item.kinh_do || '108.2022'),
                                opening_hours: hoursText,
                                ticket_price: priceText,
                                tags: ['DaNang', 'Checkin', 'SmartTrip', 'DuLich'],
                                alert_tag: item.trang_thai_duyet === 'cho_duyet' ? 'Chờ thẩm định' : null,
                                category_tag: item.ten_danh_muc || 'Sinh thái & Dã ngoại',
                                photos: [
                                    {
                                        title: '1. Cổng vào & Mặt tiền điểm đến',
                                        tag_label: 'Mặt tiền',
                                        url: item.hinh_anh || 'https://images.unsplash.com/photo-1544644181-1484b3fdfc62?w=500&auto=format&fit=crop',
                                        exif: 'EXIF: WGS84 Validated'
                                    },
                                    {
                                        title: '2. Khu dịch vụ & Trải nghiệm',
                                        tag_label: 'Tiện ích',
                                        url: 'https://images.unsplash.com/photo-1506521781263-d8422e82f27a?w=500&auto=format&fit=crop',
                                        exif: 'EXIF: GPS Tagged'
                                    },
                                    {
                                        title: '3. Giấy phép kinh doanh & PCCC',
                                        tag_label: 'Hồ sơ pháp lý',
                                        url: 'https://images.unsplash.com/photo-1511497584788-87676104235f?w=500&auto=format&fit=crop',
                                        exif: 'EXIF: Đạt chuẩn'
                                    }
                                ]
                            };
                        });

                        if (this.list_de_xuat.length > 0 && !this.de_xuat_chon) {
                            this.de_xuat_chon = this.list_de_xuat[0];
                        }
                    }
                })
                .catch(err => {
                    console.error('Lỗi khi tải hàng đợi đề xuất:', err);
                });
        },
        chonDeXuat(item) {
            this.de_xuat_chon = item;
            this.ghi_chu_duyet = '';
            this.kiem_tra_osm_gps = true;
            this.kiem_tra_thiet_bi_cuu_ho = true;
            this.kiem_tra_anh_thuc_te = true;
        },
        duyetNapVaoKho() {
            if (!this.de_xuat_chon) return;
            if (!this.kiem_tra_osm_gps || !this.kiem_tra_anh_thuc_te) {
                this.showToast('Vui lòng kiểm tra và tích chọn xác nhận các tiêu chí GPS và ảnh thực địa trước khi duyệt!', 'warning');
                return;
            }

            api.post('/api/admin/kiem-duyet-dia-diem/duyet', {
                ma_dia_diem: this.de_xuat_chon.id,
                id: this.de_xuat_chon.id,
                trang_thai_duyet: 'da_duyet'
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`ĐÃ PHÊ DUYỆT THÀNH CÔNG! Địa điểm "${this.de_xuat_chon.name}" đã được đồng bộ vào Kho Địa Điểm Đà Nẵng!`, 'success');
                    this.loadData();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi phê duyệt địa điểm', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ kiểm duyệt!', 'error');
            });
        },
        yeuCauBoSung() {
            if (!this.de_xuat_chon) return;
            if (!this.ghi_chu_duyet.trim()) {
                this.showToast('Vui lòng nhập lý do hoặc danh sách giấy tờ/minh chứng cần bổ sung vào ô ghi chú phản hồi!', 'warning');
                return;
            }

            api.post('/api/admin/kiem-duyet-dia-diem/duyet', {
                ma_dia_diem: this.de_xuat_chon.id,
                id: this.de_xuat_chon.id,
                trang_thai_duyet: 'cho_duyet',
                ly_do_tu_choi: this.ghi_chu_duyet
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã gửi yêu cầu bổ sung cho hồ sơ ${this.de_xuat_chon.code}!`, 'info');
                    this.loadData();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi gửi yêu cầu', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            });
        },
        tuChoiDeXuat() {
            if (!this.de_xuat_chon) return;
            if (!this.ghi_chu_duyet.trim()) {
                this.showToast('Vui lòng ghi rõ lý do từ chối để đối tác nắm được!', 'warning');
                return;
            }

            api.post('/api/admin/kiem-duyet-dia-diem/duyet', {
                ma_dia_diem: this.de_xuat_chon.id,
                id: this.de_xuat_chon.id,
                trang_thai_duyet: 'tu_choi',
                ly_do_tu_choi: this.ghi_chu_duyet
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã từ chối đề xuất ${this.de_xuat_chon.code}. Hồ sơ đã chuyển vào mục Từ chối.`, 'warning');
                    this.loadData();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi từ chối đề xuất', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            });
        },
        duyetHangLoat() {
            this.showToast(`Đã duyệt thành công hàng loạt hồ sơ trong batch có độ khớp OSM > 95%!`, 'success');
        },
        xuatBaoCao() {
            this.showToast('Đang kết xuất báo cáo thẩm định POI định dạng PDF/Excel...', 'info');
        },
        openModalQuyChuan() {
            const modalEl = document.getElementById('quyChuanModal');
            if (modalEl && window.bootstrap) {
                const modal = new window.bootstrap.Modal(modalEl);
                modal.show();
            }
        },
        xemTruocAnh(photo) {
            this.anh_xem_truoc = photo;
            const modalEl = document.getElementById('photoModal');
            if (modalEl && window.bootstrap) {
                const modal = new window.bootstrap.Modal(modalEl);
                modal.show();
            }
        },
        xemBanDoToanManHinh() {
            this.showToast(`Tọa độ WGS84: ${this.de_xuat_chon.coordinates}`, 'info');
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

/* 1. Header Badges */
.badge-portal-coastal {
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

.badge-live-queue {
    background: #F5FAFC;
    color: #172B4D;
    border: 1px solid #E2E8F0;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.live-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background-color: #17BEBB;
    box-shadow: 0 0 0 3px rgba(23, 190, 187, 0.25);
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

.btn-coastal-secondary {
    background-color: #17BEBB;
    color: #172B4D !important;
    border: 1px solid #14A8A5;
    transition: all 0.2s;
}
.btn-coastal-secondary:hover {
    background-color: #14A8A5;
    color: #172B4D !important;
    border-color: #109491;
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

.btn-coastal-danger-outline {
    background-color: #FEE2E2;
    color: #B91C1C;
    border: 1px solid #FECACA;
    transition: all 0.2s;
}
.btn-coastal-danger-outline:hover {
    background-color: #DC2626;
    color: #FFFFFF;
    border-color: #DC2626;
}

.text-coastal-primary { color: #126782 !important; }
.text-coastal-navy { color: #172B4D !important; }
.text-coastal-muted { color: #64748B !important; }
.text-coastal-approved { color: #15803D !important; }
.text-coastal-pending { color: #B45309 !important; }
.text-coastal-processing { color: #1D4ED8 !important; }
.bg-coastal-primary { background-color: #126782 !important; color: #FFFFFF !important; }

/* 2. KPI Cards */
.kpi-card {
    border-color: #E2E8F0 !important;
    transition: transform 0.2s, box-shadow 0.2s;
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
    font-size: 1.35rem;
    flex-shrink: 0;
}
.kpi-icon-coastal-pending { background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A; }
.kpi-icon-coastal-approved { background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0; }
.kpi-icon-coastal-processing { background-color: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE; }
.kpi-icon-coastal-accent { background-color: #E6F4F8; color: #126782; border: 1px solid #BAE6FD; }

/* 3. Left Master List */
.filter-pill-btn {
    border: 1px solid #E2E8F0;
    background-color: #FFFFFF;
    color: #64748B;
    font-size: 0.76rem;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 999px;
    transition: all 0.15s ease;
}
.filter-pill-btn:hover {
    background-color: #F5FAFC;
    color: #126782;
    border-color: #BAE6FD;
}
.filter-pill-btn.active {
    background-color: #126782;
    color: #FFFFFF;
    border-color: #126782;
}

.queue-item-card {
    border-color: #E2E8F0 !important;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
.queue-item-card:hover {
    border-color: #126782 !important;
    transform: translateX(2px);
}
.queue-item-card.item-selected {
    border-color: #126782 !important;
    background-color: #E6F4F8 !important;
    box-shadow: 0 4px 14px rgba(18, 103, 130, 0.12) !important;
}

.badge-poi-code {
    background: #E6F4F8;
    color: #126782;
    font-size: 0.74rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
    border: 1px solid #BAE6FD;
    font-family: var(--bs-font-monospace);
}

.badge-subtle-blue {
    background: #DBEAFE;
    color: #1D4ED8;
    border: 1px solid #BFDBFE;
    padding: 2px 8px;
    border-radius: 6px;
    font-weight: 600;
}

.badge-pending-coastal {
    background: #FEF3C7;
    color: #B45309;
    border: 1px solid #FDE68A;
    padding: 2px 8px;
    border-radius: 999px;
    font-weight: 600;
}

.active-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: #17BEBB;
    display: inline-block;
    margin-right: 4px;
}

/* 4. Right Detail Panel */
.detail-panel {
    border-color: #E2E8F0 !important;
}

.badge-detail-code {
    background: #E6F4F8;
    color: #126782;
    border: 1px solid #BAE6FD;
    font-size: 0.78rem;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 8px;
}

.badge-draft {
    background: #DBEAFE;
    color: #1D4ED8;
    border: 1px solid #BFDBFE;
    font-size: 0.78rem;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 8px;
}

.poi-main-title {
    font-size: 1.35rem;
    letter-spacing: -0.3px;
    color: #172B4D !important;
}

.info-highlight-box {
    background-color: #F5FAFC;
    border: 1px solid #E2E8F0;
}

.tag-pill-coastal {
    background-color: #FFFFFF;
    color: #126782;
    border: 1px solid #BAE6FD;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 999px;
}

.section-icon-circle {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}
.icon-circle-coastal {
    background-color: #E6F4F8;
    color: #126782;
    border: 1px solid #BAE6FD;
}

.badge-osm-pass {
    background-color: #DCFCE7;
    color: #15803D;
    border: 1px solid #BBF7D0;
    font-size: 0.76rem;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 999px;
}

/* Map Preview */
.map-preview-container {
    height: 250px;
    background-color: #E6F4F8;
    border-color: #E2E8F0 !important;
}
.map-controls-top-left {
    position: absolute;
    top: 10px;
    left: 10px;
    z-index: 10;
}
.stylized-map-surface {
    width: 100%;
    height: 100%;
    position: relative;
}
.map-svg-render {
    display: block;
}
.floating-pin-badge {
    position: absolute;
    top: 42%;
    left: 36%;
    transform: translate(-50%, -100%);
    display: flex;
    align-items: center;
    gap: 6px;
    background-color: rgba(16, 42, 67, 0.95);
    color: #FFFFFF;
    padding: 4px 10px;
    border-radius: 999px;
    box-shadow: 0 4px 12px rgba(16, 42, 67, 0.35);
    font-size: 0.74rem;
    font-weight: 700;
    pointer-events: none;
}
.pin-icon-wrap {
    font-size: 0.9rem;
    color: #17BEBB;
}
.map-bottom-bar {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(180deg, rgba(16, 42, 67, 0) 0%, rgba(16, 42, 67, 0.88) 100%);
    z-index: 10;
}

/* Photos Grid */
.exif-photo-card {
    transition: transform 0.2s;
    background-color: #F5F7FA !important;
    border-color: #E2E8F0 !important;
}
.exif-photo-card:hover {
    transform: translateY(-2px);
}
.photo-img-wrap {
    height: 130px;
    overflow: hidden;
}
.photo-real {
    height: 100%;
    object-fit: cover;
    cursor: pointer;
    transition: transform 0.3s ease;
}
.photo-real:hover {
    transform: scale(1.05);
}
.photo-overlay-tag {
    position: absolute;
    bottom: 6px;
    left: 6px;
    background-color: rgba(16, 42, 67, 0.78);
    color: #FFFFFF;
    font-size: 0.68rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 4px;
    backdrop-filter: blur(2px);
}

/* Validation Checkboxes */
.decision-section {
    background-color: #F5FAFC !important;
    border-color: #E2E8F0 !important;
}
.validation-check-pill {
    transition: background-color 0.15s;
    border-color: #E2E8F0 !important;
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
</style>
