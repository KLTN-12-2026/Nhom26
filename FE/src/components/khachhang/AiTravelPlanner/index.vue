<template>
    <div class="ai-planner-wrapper">
        <!-- 1. TOP BANNER GRADIENT (HỆ THỐNG TỐI ƯU HÓA TUYẾN ĐIỂM ĐA MỤC TIÊU) -->
        <div class="ai-hero-banner">
            <div class="row align-items-center">
                <div class="col-lg-8 pe-lg-4">
                    <div class="d-inline-flex align-items-center gap-2 hero-tag-pill mb-3">
                        <i class="bx bx-cog font-14"></i>
                        <span>HỆ THỐNG TỐI ƯU HÓA TUYẾN TUYẾN ĐA MỤC TIÊU (OSRM + GA)</span>
                    </div>
                    <h1 class="hero-title mb-3">
                        Khởi Tạo Lịch Trình Đà Nẵng Cá Nhân Hóa Bằng Thuật Toán AI
                    </h1>
                    <p class="hero-desc mb-0">
                        Ứng dụng mô hình tối ưu hóa không gian & thời gian thực: Giảm thiểu quãng đường di chuyển (qua bảng <u>ma_tran_khoang_cach</u>), cực đại hóa chỉ số thỏa mãn sở thích và cân đối chặt chẽ <strong>ngân sách dự kiến</strong> của du khách.
                    </p>
                </div>
                <div class="col-lg-4 mt-3 mt-lg-0">
                    <div class="d-flex flex-column gap-3 align-items-lg-end">
                        <div class="hero-stat-card">
                            <div class="stat-icon-circle pink-glow">
                                <i class="bx bx-atom"></i>
                            </div>
                            <div class="stat-text">
                                <div class="stat-label">MA TRẬN ĐIỂM ĐẾN</div>
                                <div class="stat-value">150+ POI Đà Nẵng</div>
                            </div>
                        </div>
                        <div class="hero-stat-card">
                            <div class="stat-icon-circle cyan-glow">
                                <i class="bx bx-trending-up"></i>
                            </div>
                            <div class="stat-text">
                                <div class="stat-label">ĐỘ CHÍNH XÁC THUẬT TOÁN</div>
                                <div class="stat-value cyan-text">> 96.8% Fit Score</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. MAIN 2-COLUMN WORKSPACE -->
        <div class="row g-4 mt-1">
            <!-- LEFT COLUMN: 4 STEPS CONFIGURATION -->
            <div class="col-xl-8 col-lg-7">
                <!-- ================= BƯỚC 1: THỜI GIAN & ĐỐI TƯỢNG ================= -->
                <div class="step-card mb-4">
                    <div class="step-header d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="step-num">1</div>
                            <h5 class="step-title mb-0">Thời Gian & Đối Tượng Chuyến Đi</h5>
                        </div>
                        <span class="step-badge-code">Bảng 'lich_trinh'</span>
                    </div>

                    <!-- Row 1: Dates & Duration -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="field-label mb-1">
                                <i class="bx bx-calendar text-danger me-1"></i>NGÀY KHỞI HÀNH
                            </label>
                            <div class="input-date-wrap">
                                <input type="date" class="form-control date-input" v-model="form.ngay_khoi_hanh">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="field-label mb-1">
                                <i class="bx bx-calendar text-danger me-1"></i>NGÀY KẾT THÚC
                            </label>
                            <div class="input-date-wrap">
                                <input type="date" class="form-control date-input" v-model="form.ngay_ket_thuc">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="field-label mb-1">
                                <i class="bx bx-time text-danger me-1"></i>TỔNG THỜI GIAN
                            </label>
                            <div class="duration-pill">
                                <i class="bx bx-check-circle me-1"></i>3 Ngày 2 Đêm
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Members / Group Type -->
                    <div class="mb-4">
                        <label class="field-label mb-2">
                            <i class="bx bx-group text-danger me-1"></i>SỐ LƯỢNG & THÀNH VIÊN ĐI CÙNG
                        </label>
                        <div class="row g-2">
                            <div class="col-6 col-md-3" v-for="item in group_types" :key="item.id">
                                <div 
                                    class="selection-box group-box text-center" 
                                    :class="{ 'active': form.thanh_vien === item.id }"
                                    @click="form.thanh_vien = item.id"
                                >
                                    <div class="selection-icon mb-1">
                                        <i :class="item.icon"></i>
                                    </div>
                                    <div class="selection-text">{{ item.label }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Main Transport -->
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <label class="field-label mb-0">
                                <i class="bx bx-navigation text-danger me-1"></i>PHƯƠNG TIỆN DI CHUYỂN CHÍNH (ẢNH HƯỞNG VẬN TỐC MA TRẬN OSRM)
                            </label>
                            <span class="speed-hint">Hệ số vận tốc: 35 km/h</span>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-4" v-for="t in transport_types" :key="t.id">
                                <div 
                                    class="selection-box transport-box d-flex align-items-center gap-3"
                                    :class="{ 'active': form.phuong_tien === t.id }"
                                    @click="form.phuong_tien = t.id"
                                >
                                    <div class="radio-indicator">
                                        <div class="radio-dot" v-if="form.phuong_tien === t.id"></div>
                                    </div>
                                    <div class="transport-icon-box">
                                        <i :class="t.icon"></i>
                                    </div>
                                    <div class="transport-info">
                                        <div class="transport-title">{{ t.title }}</div>
                                        <div class="transport-sub">{{ t.desc }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= BƯỚC 2: NGÂN SÁCH & NHỊP ĐỘ ================= -->
                <div class="step-card mb-4">
                    <div class="step-header d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="step-num">2</div>
                            <h5 class="step-title mb-0">Ngân Sách & Nhịp Độ Lịch Trình</h5>
                        </div>
                        <span class="step-badge-code">Tham số ràng buộc hàm mục tiêu</span>
                    </div>

                    <!-- Budget slider có nấc (notches) -->
                    <div class="budget-section mb-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <div class="field-label mb-0">NGÂN SÁCH DỰ KIẾN / NGƯỜI</div>
                                <div class="field-sub">Vé tham quan, ăn uống đặc sản, dịch vụ vui chơi</div>
                            </div>
                            <div class="text-end">
                                <div class="budget-big-number">{{ formatVND(form.ngan_sach) }}</div>
                                <div class="budget-tier-tag">{{ budgetTierLabel }}</div>
                            </div>
                        </div>
                        
                        <div class="stepped-slider-container my-3">
                            <div class="slider-track-wrap">
                                <input 
                                    type="range" 
                                    class="custom-stepped-slider" 
                                    min="1000000" 
                                    max="15000000" 
                                    step="500000" 
                                    v-model.number="form.ngan_sach"
                                    list="budget-notches"
                                >
                                <datalist id="budget-notches">
                                    <option v-for="n in budget_notches" :key="n.val" :value="n.val"></option>
                                </datalist>

                                <!-- Các vạch nấc tròn (notch marks) có thể click trực tiếp -->
                                <div class="slider-notch-marks">
                                    <div 
                                        v-for="n in budget_notches" 
                                        :key="n.val" 
                                        class="notch-item"
                                        :class="{ 
                                            'active': Number(form.ngan_sach) >= n.val, 
                                            'current': Number(form.ngan_sach) === n.val 
                                        }"
                                        :style="{ left: ((n.val - 1000000) / 14000000 * 100) + '%' }"
                                        @click="form.ngan_sach = n.val"
                                        :title="n.label + ' (' + n.tier + ')'"
                                    >
                                        <div class="notch-pin"></div>
                                        <span class="notch-label">{{ n.label }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between slider-labels mt-4 pt-2">
                            <span>Tiết kiệm (1.000.000đ)</span>
                            <span class="fw-bold text-dark">Tiêu chuẩn (5.000.000đ)</span>
                            <span>Sang trọng (15.000.000đ)</span>
                        </div>
                    </div>

                    <!-- Pace selection -->
                    <div>
                        <label class="field-label mb-2">
                            <i class="bx bx-pulse text-danger me-1"></i>NHỊP ĐỘ THAM QUAN (MẬT ĐỘ POI PHÂN BỔ TRONG NGÀY)
                        </label>
                        <div class="row g-2">
                            <div class="col-md-4" v-for="p in pace_types" :key="p.id">
                                <div 
                                    class="selection-box pace-box"
                                    :class="{ 'active': form.nhip_do === p.id }"
                                    @click="form.nhip_do = p.id"
                                >
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="pace-name">{{ p.name }}</span>
                                        <span class="pace-density-pill" :class="{ 'active-pill': form.nhip_do === p.id }">{{ p.density }}</span>
                                    </div>
                                    <p class="pace-desc mb-0">{{ p.desc }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= BƯỚC 3: TRỌNG SỐ SỞ THÍCH ================= -->
                <div class="step-card mb-4">
                    <div class="step-header d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <div class="step-num">3</div>
                            <h5 class="step-title mb-0">Trọng Số Sở Thích Du Khách ('the_so_thich')</h5>
                        </div>
                        <span class="badge-rec-pink">
                            <i class="bx bx-sparkles me-1"></i>Mẫu Giới Trẻ Đề Xuất
                        </span>
                    </div>
                    <p class="field-sub mb-3">
                        Chọn các danh mục ưu tiên để thuật toán tăng hệ số điểm thỏa mãn (Utility Function) cho các địa điểm tương ứng:
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <button 
                            v-for="tag in preference_tags" 
                            :key="tag.id"
                            type="button" 
                            class="pref-chip"
                            :class="[tag.colorClass, { 'selected': isTagSelected(tag.id) }]"
                            @click="toggleTag(tag.id)"
                        >
                            <span class="chip-text">{{ tag.label }}</span>
                            <i :class="isTagSelected(tag.id) ? 'bx bx-check-circle chip-icon' : 'bx bx-plus chip-icon'"></i>
                        </button>
                    </div>
                </div>

                <!-- ================= BƯỚC 4: ĐIỂM KHỞI HÀNH & NƠI LƯU TRÚ ================= -->
                <div class="step-card mb-4">
                    <div class="step-header d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <div class="step-num">4</div>
                            <h5 class="step-title mb-0">Điểm Khởi Hành & Nơi Lưu Trú</h5>
                        </div>
                        <span class="step-badge-code">Tọa độ gốc (Node 0)</span>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="field-label mb-1">
                                <i class="bx bx-trip text-danger me-1"></i>ĐIỂM ĐÓN / KHỞI HÀNH NGÀY ĐẦU
                            </label>
                            <select class="form-select custom-select-origin" v-model="form.diem_don">
                                <option value="dad">Sân bay Quốc tế Đà Nẵng (DAD - Qu...</option>
                                <option value="ga">Ga Đà Nẵng</option>
                                <option value="ks">Tại khách sạn</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="field-label mb-1">
                                <i class="bx bx-hotel text-danger me-1"></i>ĐỊA CHỈ KHÁCH SẠN / HOMESTAY DỰ KIẾN
                            </label>
                            <div class="position-relative">
                                <input type="text" class="form-control pe-5" v-model="form.dia_chi_ks">
                                <i class="bx bx-map-pin position-absolute top-50 end-0 translate-middle-y me-3 text-primary font-18"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Interactive Map Card Preview -->
                    <div class="osm-map-preview-card">
                        <div class="map-visual-box">
                            <!-- Vector / Stylized Da Nang Coastal Map -->
                            <svg viewBox="0 0 700 240" fill="none" class="map-svg-art">
                                <!-- Background Water -->
                                <rect width="700" height="240" fill="#D2E5EE" />
                                <!-- Land mass Da Nang -->
                                <path d="M0,40 Q180,60 260,20 Q340,-20 420,50 Q480,110 490,170 Q430,240 380,240 L0,240 Z" fill="#F5FAFC" stroke="#5F7A91" stroke-opacity="0.35" stroke-width="2" />
                                <!-- Son Tra peninsula -->
                                <path d="M420,50 Q490,10 540,60 Q560,110 500,120 Z" fill="#FFFFFF" stroke="#17BEBB" stroke-opacity="0.6" stroke-width="1.5" />
                                <!-- Coastline road Vo Nguyen Giap -->
                                <path d="M430,120 Q440,160 420,240" stroke="#FFB454" stroke-width="3" stroke-dasharray="4 2" />
                                <!-- Han River -->
                                <path d="M300,40 Q315,100 280,160 Q270,200 260,240" stroke="#17BEBB" stroke-opacity="0.45" stroke-width="8" stroke-linecap="round" />
                                <!-- Location Pins -->
                                <g transform="translate(290, 80)">
                                    <circle cx="0" cy="0" r="14" fill="#126782" fill-opacity="0.25" />
                                    <circle cx="0" cy="0" r="7" fill="#126782" />
                                    <text x="12" y="4" font-size="11" font-weight="bold" fill="#17324D">DAD Airport (Node 0)</text>
                                </g>
                                <g transform="translate(435, 140)">
                                    <circle cx="0" cy="0" r="14" fill="#17BEBB" fill-opacity="0.3" />
                                    <circle cx="0" cy="0" r="7" fill="#17BEBB" />
                                    <text x="12" y="4" font-size="11" font-weight="bold" fill="#17324D">Bãi biển Mỹ Khê</text>
                                </g>
                                <g transform="translate(480, 70)">
                                    <circle cx="0" cy="0" r="6" fill="#FFB454" stroke="#17324D" stroke-width="1.5" />
                                    <text x="10" y="4" font-size="10" fill="#3C5972">Sơn Trà &amp; Linh Ứng</text>
                                </g>
                            </svg>
                            <!-- Bottom Map Anchor Bar -->
                            <div class="map-anchor-bar">
                                <i class="bx bx-navigation font-16 text-gold"></i>
                                <span>Tọa độ neo thuật toán: <strong>16.0592° N, 108.2435° E</strong> (Khu vực Bãi biển Mỹ Khê)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= BOTTOM ACTION BAR ================= -->
                <div class="d-flex align-items-center gap-3 mt-4 mb-5">
                    <button type="button" class="btn-run-algorithm" @click="runOptimizer">
                        <i class="bx bx-rocket font-20"></i>
                        <span>CHẠY THUẬT TOÁN TỐI ƯU LỊCH TRÌNH</span>
                    </button>
                    <button type="button" class="btn-save-preset" @click="applySavedPreset">
                        <i class="bx bx-bookmark font-18 me-1"></i>
                        <span>Áp Dụng Cấu Hình Đã Lưu</span>
                    </button>
                </div>
            </div>

            <!-- RIGHT COLUMN: SIMULATION, SAMPLES, WEATHER -->
            <div class="col-xl-4 col-lg-5">
                <!-- ================= CARD 1: MÔ PHỎNG TỐI ƯU HÓA TUYẾN TUYẾN ================= -->
                <div class="side-card mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="dot-status-green"></span>
                            <span class="engine-ready-text">ĐÀ NẴNG AI ENGINE READY</span>
                        </div>
                        <span class="badge-version">v3.5 Optimizer</span>
                    </div>

                    <h5 class="side-card-title mb-4">Mô Phỏng Tối Ưu Hóa Tuyến Tuyến</h5>

                    <!-- Big Doughnut Gauge 96.4% -->
                    <div class="gauge-center-wrapper">
                        <div class="radial-gauge-container">
                            <div class="gauge-inner-circle">
                                <div class="gauge-number">96.4%</div>
                                <div class="gauge-label">ĐỘ PHÙ HỢP</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-4 my-3 gauge-sub-metrics">
                        <div class="d-flex align-items-center gap-1 font-12">
                            <span class="dot-stat pink-bg"></span>
                            <span class="text-muted">Tiết kiệm đường</span>
                            <strong class="text-dark">~36%</strong>
                        </div>
                        <div class="d-flex align-items-center gap-1 font-12">
                            <span class="dot-stat cyan-bg"></span>
                            <span class="text-muted">Thỏa mãn gu</span>
                            <strong class="text-dark">98%</strong>
                        </div>
                    </div>

                    <hr class="divider-subtle my-3">

                    <!-- Checklist Pipeline -->
                    <div class="pipeline-checklist">
                        <div class="pipeline-title mb-2">TIẾN TRÌNH XỬ LÝ DỮ LIỆU:</div>
                        <div class="pipeline-item done">
                            <i class="bx bx-check-circle"></i>
                            <span>Lọc 150+ POI qua thẻ <u>the_so_thich</u></span>
                        </div>
                        <div class="pipeline-item done">
                            <i class="bx bx-check-circle"></i>
                            <span>Truy vấn ma trận khoảng cách <u>OSRM Table API</u></span>
                        </div>
                        <div class="pipeline-item done">
                            <i class="bx bx-check-circle"></i>
                            <span>Phân bổ khung giờ mở cửa & nhịp sinh học</span>
                        </div>
                        <div class="pipeline-item pending">
                            <i class="bx bx-radio-circle"></i>
                            <span>Xuất bản ghi <u>lich_trinh</u> & <u>chi_tiet_lich_trinh</u></span>
                        </div>
                    </div>
                </div>

                <!-- ================= CARD 2: LỊCH TRÌNH MẪU THAM KHẢO ================= -->
                <div class="side-card mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bx bx-time-five text-purple font-16"></i>
                            <span class="sample-label">LỊCH TRÌNH MẪU THAM KHẢO</span>
                        </div>
                        <span class="badge-hot-pink">Phổ biến</span>
                    </div>

                    <h6 class="sample-tour-title mb-1">
                        Đà Nẵng Rực Rỡ: Biển Xanh - Bà Nà - Phố Sông Hàn (3N2Đ)
                    </h6>
                    <p class="sample-tour-desc mb-3">
                        Mô hình đã được 1.240+ du khách sử dụng thành công với chi phí bình quân 4.800.000đ.
                    </p>

                    <div class="day-segments-list mb-3">
                        <div class="day-segment-row">
                            <span class="segment-text">Ngày 1: Bán Đảo Sơn Trà - Biển Mỹ Khê - Chợ Đêm</span>
                            <span class="poi-counter-badge">4 POI</span>
                        </div>
                        <div class="day-segment-row">
                            <span class="segment-text">Ngày 2: Trọn ngày Sun World Bà Nà Hills & Cầu Vàng</span>
                            <span class="poi-counter-badge highlight">1 Siêu POI</span>
                        </div>
                        <div class="day-segment-row">
                            <span class="segment-text">Ngày 3: Ngũ Hành Sơn - Mua sắm Chợ Cồn - Cà phê Phố</span>
                            <span class="poi-counter-badge">3 POI</span>
                        </div>
                    </div>

                    <button type="button" class="btn-load-sample-wizard" @click="loadSampleTour">
                        <i class="bx bx-log-in-circle me-1 font-16"></i>
                        <span>Nạp Mẫu Lịch Trình Này Vào Wizard</span>
                    </button>
                </div>

                <!-- ================= CARD 3: THỜI TIẾT ĐÀ NẴNG ================= -->
                <div class="weather-widget-card">
                    <div class="d-flex align-items-center gap-3">
                        <div class="weather-sun-icon">
                            <i class="bx bx-sun"></i>
                        </div>
                        <div>
                            <div class="weather-headline">Thời Tiết Đà Nẵng Tuần Này: 29°C - Nắng Nhẹ</div>
                            <div class="weather-sub">Rất lý tưởng cho các hoạt động tắm biển và cáp treo Bà Nà.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'AiTravelPlannerComponent',
    data() {
        return {
            form: {
                ngay_khoi_hanh: '06/16/2026',
                ngay_ket_thuc: '06/17/2026',
                thanh_vien: 'couple', // 'solo', 'couple', 'friends', 'family'
                phuong_tien: 'bike',  // 'bike', 'car', 'walk'
                ngan_sach: 5000000,
                nhip_do: 'vua_phai',  // 'thong_tha', 'vua_phai', 'day_dac'
                diem_don: 'dad',
                dia_chi_ks: 'Khách sạn ven biển đường Võ Nguyên Giáp'
            },
            group_types: [
                { id: 'solo', label: 'Đi 1 mình', icon: 'bx bx-user' },
                { id: 'couple', label: 'Cặp đôi (2 người)', icon: 'bx bxs-heart' },
                { id: 'friends', label: 'Nhóm bạn (3-5)', icon: 'bx bxs-group' },
                { id: 'family', label: 'Gia đình có trẻ nhỏ', icon: 'bx bxs-home-heart' }
            ],
            transport_types: [
                { id: 'bike', title: 'Xe máy tự lái', desc: 'Linh hoạt, tối ưu hẻm phố', icon: 'bx bx-cycling' },
                { id: 'car', title: 'Ô tô / Taxi Grab', desc: 'Thoải mái, tránh nắng mưa', icon: 'bx bx-car' },
                { id: 'walk', title: 'Đi bộ & Xe đạp', desc: 'Chậm rãi khu phố cổ / biển', icon: 'bx bx-walk' }
            ],
            pace_types: [
                { id: 'thong_tha', name: 'Thong Thả', density: '3-3 điểm/ngày', desc: 'Nghỉ ngơi nhiều, thích hợp nghỉ dưỡng, cafe ngắm biển.' },
                { id: 'vua_phai', name: 'Vừa Phải (Đề Xuất)', density: '4-5 điểm/ngày', desc: 'Cân bằng hoàn hảo giữa check-in, ẩm thực và thư giãn.' },
                { id: 'day_dac', name: 'Dày Đặc', density: '6-7 điểm/ngày', desc: 'Khám phá tối đa, dành cho du khách trẻ thích trải nghiệm nhanh.' }
            ],
            selected_tag_ids: [1, 2, 3, 4],
            preference_tags: [
                { id: 1, label: 'Bãi Biển Mỹ Khê & Bán Đảo', colorClass: 'chip-rose' },
                { id: 2, label: 'Ẩm Thực Miền Trung (Mì Quảng, Bánh Xèo)', colorClass: 'chip-indigo' },
                { id: 3, label: 'Khu Du Lịch Bà Nà Hills & Cầu Vàng', colorClass: 'chip-teal' },
                { id: 4, label: 'Chợ Đêm Sơn Trà & Phố Đi Bộ', colorClass: 'chip-magenta' },
                { id: 5, label: 'Bán Đảo Sơn Trà & Chùa Linh Ứng', colorClass: 'chip-outline-purple' },
                { id: 6, label: 'Bảo Tàng Điêu Khắc Chăm Pa', colorClass: 'chip-outline-blue' },
                { id: 7, label: 'Cafe Check-in View Sông Hàn / Hoàng Hôn', colorClass: 'chip-outline-pink' },
                { id: 8, label: 'Danh Thắng Ngũ Hành Sơn', colorClass: 'chip-outline-violet' },
                { id: 9, label: 'Du Thuyền Ngắm Cầu Rồng Phun Lửa', colorClass: 'chip-outline-cyan' }
            ],
            budget_notches: [
                { val: 1000000, label: '1.000.000đ', tier: 'Tiết kiệm' },
                { val: 3000000, label: '3.000.000đ', tier: 'Kinh tế' },
                { val: 5000000, label: '5.000.000đ', tier: 'Tiêu chuẩn' },
                { val: 7500000, label: '7.500.000đ', tier: 'Phổ biến' },
                { val: 10000000, label: '10.000.000đ', tier: 'Cao cấp' },
                { val: 12500000, label: '12.500.000đ', tier: 'Thượng hạng' },
                { val: 15000000, label: '15.000.000đ', tier: 'Sang trọng' }
            ]
        };
    },
    computed: {
        budgetTierLabel() {
            const val = Number(this.form.ngan_sach);
            if (val <= 2000000) return 'MỨC TIẾT KIỆM';
            if (val <= 4000000) return 'MỨC KINH TẾ';
            if (val <= 7000000) return 'MỨC TRUNG BÌNH KHÁ';
            if (val <= 11000000) return 'MỨC TIÊU CHUẨN CAO';
            return 'MỨC SANG TRỌNG / VIP';
        }
    },
    methods: {
        formatVND(value) {
            if (!value) return '0 đ';
            return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(value);
        },
        isTagSelected(id) {
            return this.selected_tag_ids.includes(id);
        },
        toggleTag(id) {
            const idx = this.selected_tag_ids.indexOf(id);
            if (idx > -1) {
                this.selected_tag_ids.splice(idx, 1);
            } else {
                this.selected_tag_ids.push(id);
            }
        },
        runOptimizer() {
            if (this.$toast) {
                this.$toast.success('Đang khởi chạy thuật toán OSRM Table API & Genetic Algorithm...');
            }
            setTimeout(() => {
                this.$router.push('/client/lich-trinh-toi-uu');
            }, 600);
        },
        applySavedPreset() {
            if (this.$toast) {
                this.$toast.info('Đã tải cấu hình mẫu 3N2Đ thành công!');
            }
        },
        loadSampleTour() {
            this.form.ngan_sach = 4800000;
            this.form.thanh_vien = 'couple';
            this.form.nhip_do = 'vua_phai';
            this.selected_tag_ids = [1, 2, 3, 4, 5];
            if (this.$toast) {
                this.$toast.success('Đã nạp thông số tour mẫu vào Wizard thành công!');
            }
        }
    }
};
</script>

<style scoped>
.ai-planner-wrapper {
    font-family: inherit;
    color: #17324D;
}

.ai-planner-wrapper .text-danger,
.ai-planner-wrapper .text-primary {
    color: #126782 !important;
}

.ai-planner-wrapper .text-dark,
.ai-planner-wrapper .text-purple {
    color: #17324D !important;
}

.ai-planner-wrapper .text-muted {
    color: #5F7A91 !important;
}

.ai-planner-wrapper .text-gold {
    color: #FFB454 !important;
}

.ai-planner-wrapper .form-control,
.ai-planner-wrapper .form-select {
    border: 1.5px solid #D2E5EE;
    color: #17324D;
    border-radius: 10px;
}

.ai-planner-wrapper .form-control:focus,
.ai-planner-wrapper .form-select:focus {
    border-color: #126782;
    box-shadow: 0 0 0 0.2rem rgba(18, 103, 130, 0.2);
}

/* ================= 1. HERO BANNER ================= */
.ai-hero-banner {
    background: linear-gradient(135deg, #17324D 0%, #126782 55%, #17BEBB 100%);
    border-radius: 20px;
    padding: 28px 32px;
    box-shadow: 0 10px 30px rgba(18, 103, 130, 0.25);
}

.hero-tag-pill {
    background: rgba(245, 250, 252, 0.16);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(245, 250, 252, 0.32);
    color: #F5FAFC;
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 14px;
    border-radius: 999px;
    letter-spacing: 0.5px;
}

.hero-title {
    font-size: 1.65rem;
    font-weight: 800;
    line-height: 1.25;
    color: #FFFFFF;
    letter-spacing: -0.3px;
}

.hero-desc {
    font-size: 0.82rem;
    line-height: 1.6;
    color: rgba(245, 250, 252, 0.92);
}

.hero-stat-card {
    background: rgba(23, 50, 77, 0.45);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(245, 250, 252, 0.28);
    border-radius: 14px;
    padding: 10px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 230px;
}

.stat-icon-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.stat-icon-circle.pink-glow {
    background: #F5FAFC;
    color: #126782;
}

.stat-icon-circle.cyan-glow {
    background: #17BEBB;
    color: #17324D;
}

.stat-label {
    font-size: 0.62rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    color: rgba(245, 250, 252, 0.82);
}

.stat-value {
    font-size: 0.95rem;
    font-weight: 800;
    color: #FFFFFF;
}

.stat-value.cyan-text {
    color: #FFB454;
}

/* ================= 2. STEP CARD CONTAINER ================= */
.step-card {
    background: #FFFFFF;
    border-radius: 18px;
    padding: 24px 26px;
    box-shadow: 0 2px 12px rgba(23, 50, 77, 0.05);
    border: 1px solid #D2E5EE;
}

.step-num {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #F5FAFC;
    color: #126782;
    border: 1.5px solid #D2E5EE;
    font-weight: 800;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

.step-title {
    font-size: 1rem;
    font-weight: 700;
    color: #17324D;
}

.step-badge-code {
    background: #F5FAFC;
    border: 1px solid #D2E5EE;
    color: #3C5972;
    font-size: 0.72rem;
    font-weight: 600;
    padding: 2px 10px;
    border-radius: 999px;
    font-family: monospace;
}

.field-label {
    font-size: 0.72rem;
    font-weight: 700;
    color: #3C5972;
    letter-spacing: 0.3px;
    display: flex;
    align-items: center;
}

.field-sub {
    font-size: 0.75rem;
    color: #5F7A91;
}

/* Date Input & Duration */
.input-date-wrap {
    position: relative;
}

.date-input {
    background: #FFFFFF;
    border: 1.5px solid #D2E5EE;
    border-radius: 10px;
    padding: 8px 12px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #17324D;
}

.date-icon {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #5F7A91;
    pointer-events: none;
}

.duration-pill {
    background: #F5FAFC;
    color: #17324D;
    border: 1.5px solid #17BEBB;
    border-radius: 10px;
    padding: 8px 12px;
    font-size: 0.85rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Group Selection */
.selection-box {
    border: 1.5px solid #D2E5EE;
    background: #FFFFFF;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    user-select: none;
}

.group-box {
    padding: 14px 10px;
    background: #F5FAFC;
    border-color: #D2E5EE;
}

.group-box:hover {
    border-color: #17BEBB;
}

.group-box.active {
    background: #126782 !important;
    border-color: #126782 !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 14px rgba(18, 103, 130, 0.32);
}

.group-box.active .selection-icon,
.group-box.active .selection-text {
    color: #FFFFFF !important;
}

.selection-icon {
    font-size: 1.35rem;
    color: #126782;
}

.selection-text {
    font-size: 0.78rem;
    font-weight: 700;
    color: #17324D;
}

/* Transport Selection */
.speed-hint {
    font-size: 0.72rem;
    font-weight: 700;
    color: #126782;
}

.transport-box {
    padding: 10px 12px;
    background: #F5FAFC;
    border-color: #D2E5EE;
}

.transport-box:hover {
    border-color: #17BEBB;
}

.transport-box.active {
    background: rgba(23, 190, 187, 0.12) !important;
    border-color: #126782 !important;
}

.radio-indicator {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 2px solid #D2E5EE;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.transport-box.active .radio-indicator {
    border-color: #126782;
}

.radio-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #126782;
}

.transport-icon-box {
    font-size: 1.4rem;
    color: #126782;
}

.transport-title {
    font-size: 0.82rem;
    font-weight: 700;
    color: #17324D;
}

.transport-sub {
    font-size: 0.68rem;
    color: #5F7A91;
}

/* Budget Slider */
.budget-big-number {
    font-size: 1.25rem;
    font-weight: 800;
    color: #126782;
    line-height: 1.2;
}

.budget-tier-tag {
    font-size: 0.65rem;
    font-weight: 700;
    color: #5F7A91;
}

/* Stepped Budget Slider with Notches */
.stepped-slider-container {
    position: relative;
    padding: 10px 0 20px;
}

.slider-track-wrap {
    position: relative;
    width: 100%;
}

.custom-stepped-slider {
    -webkit-appearance: none;
    appearance: none;
    width: 100%;
    height: 8px;
    border-radius: 999px;
    background: linear-gradient(to right, #126782 0%, #17BEBB 50%, #D2E5EE 50%, #D2E5EE 100%);
    outline: none;
    cursor: pointer;
    position: relative;
    z-index: 2;
    margin: 0;
}

.custom-stepped-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #126782;
    border: 3px solid #FFFFFF;
    box-shadow: 0 2px 8px rgba(18, 103, 130, 0.45);
    cursor: grab;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.custom-stepped-slider::-webkit-slider-thumb:hover {
    transform: scale(1.18);
    box-shadow: 0 4px 14px rgba(18, 103, 130, 0.65);
}

.custom-stepped-slider::-moz-range-thumb {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: #126782;
    border: 3px solid #FFFFFF;
    box-shadow: 0 2px 8px rgba(18, 103, 130, 0.45);
    cursor: grab;
}

/* Notch marks container */
.slider-notch-marks {
    position: absolute;
    top: 4px;
    left: 0;
    right: 0;
    height: 0;
    pointer-events: none;
    z-index: 1;
}

.notch-item {
    position: absolute;
    transform: translateX(-50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    pointer-events: auto;
    cursor: pointer;
}

.notch-pin {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: #D2E5EE;
    border: 2.5px solid #FFFFFF;
    box-shadow: 0 1px 3px rgba(23, 50, 77, 0.14);
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}

.notch-item:hover .notch-pin {
    transform: scale(1.3);
    background: #17BEBB;
}

.notch-item.active .notch-pin {
    background: #126782;
}

.notch-item.current .notch-pin {
    transform: scale(1.4);
    background: #17324D;
    box-shadow: 0 0 0 3px rgba(23, 190, 187, 0.35);
}

.notch-label {
    font-size: 0.65rem;
    font-weight: 600;
    color: #5F7A91;
    margin-top: 10px;
    white-space: nowrap;
    transition: all 0.2s;
    user-select: none;
}

.notch-item.active .notch-label {
    color: #3C5972;
}

.notch-item.current .notch-label {
    color: #126782;
    font-weight: 800;
}

.slider-labels {
    font-size: 0.72rem;
    color: #5F7A91;
}

/* Pace Selection */
.pace-box {
    padding: 12px 14px;
    background: #FFFFFF;
    border: 1.5px solid #D2E5EE;
}

.pace-box:hover {
    border-color: #17BEBB;
}

.pace-box.active {
    background: #F5FAFC !important;
    border-color: #126782 !important;
    box-shadow: 0 3px 10px rgba(18, 103, 130, 0.1);
}

.pace-name {
    font-size: 0.82rem;
    font-weight: 700;
    color: #17324D;
}

.pace-density-pill {
    background: #F5FAFC;
    color: #3C5972;
    border: 1px solid #D2E5EE;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 6px;
}

.pace-density-pill.active-pill {
    background: #126782;
    border-color: #126782;
    color: #FFFFFF;
}

.pace-desc {
    font-size: 0.7rem;
    color: #5F7A91;
    line-height: 1.35;
}

/* Preference Chips (Tag Sở Thích) */
.badge-rec-pink {
    background: #FFB454;
    color: #17324D;
    border: 1px solid #FFB454;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 2px 10px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
}

.pref-chip {
    padding: 7px 14px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 600;
    border: 1.5px solid transparent;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.15s ease;
}

/* Coastal chip variants */
.chip-rose {
    background: #126782;
    color: #FFFFFF;
}

.chip-indigo {
    background: #17324D;
    color: #F5FAFC;
}

.chip-teal {
    background: #17BEBB;
    color: #17324D;
    font-weight: 700;
}

.chip-magenta {
    background: #FFB454;
    color: #17324D;
    font-weight: 700;
}

.chip-outline-purple {
    background: #F5FAFC;
    border-color: #D2E5EE;
    color: #17324D;
}

.chip-outline-blue {
    background: #F5FAFC;
    border-color: #126782;
    color: #126782;
}

.chip-outline-pink {
    background: #F5FAFC;
    border-color: #FFB454;
    color: #17324D;
}

.chip-outline-violet {
    background: #F5FAFC;
    border-color: #17324D;
    color: #17324D;
}

.chip-outline-cyan {
    background: #F5FAFC;
    border-color: #17BEBB;
    color: #126782;
}

.pref-chip[class*="chip-outline"].selected {
    background: #126782;
    border-color: #126782;
    color: #FFFFFF;
}

.pref-chip:not(.selected):not([class*="chip-outline"]) {
    background: #F5FAFC;
    border-color: #D2E5EE;
    color: #3C5972;
}

.chip-icon {
    font-size: 1rem;
}

/* Step 4 Map Preview */
.osm-map-preview-card {
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #D2E5EE;
    position: relative;
    background: #D2E5EE;
}

.map-visual-box {
    position: relative;
    height: 180px;
    width: 100%;
}

.map-svg-art {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.map-anchor-bar {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(23, 50, 77, 0.88);
    backdrop-filter: blur(4px);
    color: #F5FAFC;
    padding: 6px 14px;
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Bottom Actions */
.btn-run-algorithm {
    flex: 1 1 auto;
    background: linear-gradient(135deg, #126782 0%, #17BEBB 100%);
    color: #FFFFFF;
    border: none;
    border-radius: 999px;
    padding: 14px 28px;
    font-size: 0.95rem;
    font-weight: 800;
    letter-spacing: 0.4px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    box-shadow: 0 8px 24px rgba(18, 103, 130, 0.35);
    cursor: pointer;
    transition: transform 0.15s, box-shadow 0.15s;
}

.btn-run-algorithm:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 28px rgba(18, 103, 130, 0.48);
}

.btn-save-preset {
    background: #F5FAFC;
    color: #17324D;
    border: 1.5px solid #17324D;
    border-radius: 999px;
    padding: 14px 24px;
    font-size: 0.85rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s;
    white-space: nowrap;
}

.btn-save-preset:hover {
    background: #17324D;
    color: #F5FAFC;
}

/* ================= 3. RIGHT SIDEBAR CARDS ================= */
.side-card {
    background: #FFFFFF;
    border-radius: 18px;
    padding: 22px;
    border: 1px solid #D2E5EE;
    box-shadow: 0 2px 12px rgba(23, 50, 77, 0.05);
}

.dot-status-green {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #17BEBB;
    box-shadow: 0 0 0 3px rgba(23, 190, 187, 0.28);
}

.engine-ready-text {
    font-size: 0.68rem;
    font-weight: 800;
    color: #126782;
    letter-spacing: 0.5px;
}

.badge-version {
    background: #F5FAFC;
    color: #17324D;
    border: 1px solid #D2E5EE;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
}

.side-card-title {
    font-size: 0.95rem;
    font-weight: 800;
    color: #17324D;
}

/* Doughnut Circle Gauge */
.gauge-center-wrapper {
    display: flex;
    justify-content: center;
    margin: 10px 0;
}

.radial-gauge-container {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    background: conic-gradient(#126782 0% 60%, #17BEBB 60% 96.4%, #D2E5EE 96.4% 100%);
    padding: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.gauge-inner-circle {
    width: 100%;
    height: 100%;
    background: #FFFFFF;
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(23, 50, 77, 0.06);
}

.gauge-number {
    font-size: 1.35rem;
    font-weight: 800;
    color: #17324D;
    line-height: 1;
}

.gauge-label {
    font-size: 0.62rem;
    font-weight: 700;
    color: #5F7A91;
    margin-top: 3px;
}

.dot-stat {
    width: 7px;
    height: 7px;
    border-radius: 50%;
}

.dot-stat.pink-bg {
    background: #126782;
}

.dot-stat.cyan-bg {
    background: #17BEBB;
}

.divider-subtle {
    border-color: #D2E5EE;
}

/* Pipeline Checklist */
.pipeline-title {
    font-size: 0.68rem;
    font-weight: 800;
    color: #5F7A91;
    letter-spacing: 0.5px;
}

.pipeline-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.75rem;
    margin-bottom: 6px;
    color: #3C5972;
}

.pipeline-item.done i {
    color: #17BEBB;
    font-size: 0.95rem;
}

.pipeline-item.pending i {
    color: #5F7A91;
    font-size: 0.95rem;
}

.pipeline-item u {
    font-family: monospace;
    color: #126782;
    font-weight: 600;
}

/* Sample Tour Card */
.sample-label {
    font-size: 0.68rem;
    font-weight: 800;
    color: #17324D;
    letter-spacing: 0.4px;
}

.badge-hot-pink {
    background: #FFB454;
    color: #17324D;
    font-size: 0.62rem;
    font-weight: 800;
    padding: 2px 8px;
    border-radius: 999px;
}

.sample-tour-title {
    font-size: 0.88rem;
    font-weight: 800;
    color: #17324D;
    line-height: 1.35;
}

.sample-tour-desc {
    font-size: 0.72rem;
    color: #5F7A91;
    line-height: 1.45;
}

.day-segments-list {
    background: #F5FAFC;
    border: 1px solid #D2E5EE;
    border-radius: 12px;
    padding: 8px 12px;
}

.day-segment-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 6px 0;
    border-bottom: 1px solid #D2E5EE;
    font-size: 0.72rem;
}

.day-segment-row:last-child {
    border-bottom: none;
}

.segment-text {
    font-weight: 600;
    color: #3C5972;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    padding-right: 8px;
}

.poi-counter-badge {
    background: #FFFFFF;
    border: 1px solid #D2E5EE;
    color: #126782;
    font-size: 0.65rem;
    font-weight: 800;
    padding: 2px 6px;
    border-radius: 6px;
    flex-shrink: 0;
}

.poi-counter-badge.highlight {
    background: #FFB454;
    border-color: #FFB454;
    color: #17324D;
}

.btn-load-sample-wizard {
    width: 100%;
    background: #FFFFFF;
    border: 1.5px solid #D2E5EE;
    border-radius: 999px;
    padding: 8px 14px;
    font-size: 0.78rem;
    font-weight: 700;
    color: #17324D;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s;
}

.btn-load-sample-wizard:hover {
    background: #F5FAFC;
    border-color: #126782;
    color: #126782;
}

/* Weather Widget Card */
.weather-widget-card {
    background: linear-gradient(135deg, #F5FAFC 0%, rgba(23, 190, 187, 0.14) 100%);
    border-radius: 16px;
    padding: 16px 18px;
    border: 1px solid #D2E5EE;
}

.weather-sun-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #FFB454;
    color: #17324D;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    flex-shrink: 0;
}

.weather-headline {
    font-size: 0.8rem;
    font-weight: 800;
    color: #17324D;
}

.weather-sub {
    font-size: 0.7rem;
    color: #3C5972;
    margin-top: 2px;
}

.font-12 {
    font-size: 12px;
}

.font-14 {
    font-size: 14px;
}

.font-16 {
    font-size: 16px;
}

.font-18 {
    font-size: 18px;
}

.font-20 {
    font-size: 20px;
}
</style>
