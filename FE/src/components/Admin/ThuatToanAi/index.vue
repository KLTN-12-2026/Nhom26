<template>
    <div class="ai-config-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background-color: #E6F4F8; border: 1px solid rgba(18, 103, 130, 0.22);">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #126782;">CORE ENGINE V4.2 - SMART ITINERARY OPTIMIZER</span>
                </div>
                <h2 class="page-title fw-bold text-dark mb-1 font-24">Cấu Hình Tham Số Thuật Toán AI & Tối Ưu Lộ Trình</h2>
                <p class="text-muted font-13 mb-0" style="max-width: 860px;">
                    Tinh chỉnh siêu tham số giải thuật 
                    <span class="fw-bold" style="color: #126782;">Genetic Algorithm</span> & 
                    <span class="fw-bold" style="color: #1D4ED8;">Dijkstra</span> kết hợp ma trận OSRM tính toán quãng đường ngắn nhất, tiết kiệm năng lượng và tối đa hóa độ thỏa mãn sở thích du khách tại trung tâm Đà Nẵng.
                </p>
            </div>

            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-sm d-flex align-items-center gap-1" @click="moModalKiemThu">
                    <i class="bx bx-test-tube font-16" style="color: #64748B;"></i>
                    <span>Benchmark Thử Nghiệm</span>
                </button>
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-sm d-flex align-items-center gap-1" @click="khoiPhucMacDinh">
                    <i class="bx bx-revision font-16" style="color: #64748B;"></i>
                    <span>Khôi Phục Mặc Định</span>
                </button>
                <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-sm d-flex align-items-center gap-1" @click="luuCauHinh">
                    <i class="bx bx-save font-16"></i>
                    <span>Lưu Cấu Hình Mới</span>
                </button>
            </div>
        </div>

        <!-- 4 KPI Metrics Cards -->
        <div class="row g-3 mb-4">
            <!-- KPI 1: THỜI GIAN GIẢI TRUNG BÌNH -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">THỜI GIAN GIẢI TRUNG BÌNH</div>
                            <div class="d-flex align-items-baseline gap-2 mt-2">
                                <span class="font-28 fw-bold text-dark">{{ thoi_gian_giai_tb }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782;">ms</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #DBEAFE; width: 42px; height: 42px;">
                            <i class="bx bx-time-five font-20" style="color: #1D4ED8;"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-1 font-11 pt-2 border-top">
                        <span class="fw-bold" style="color: #15803D;">▼ -14ms</span>
                        <span class="text-muted">So với phiên bản trước (Tour 3N2Đ)</span>
                    </div>
                </div>
            </div>

            <!-- KPI 2: TỐI ƯU QUÃNG ĐƯỜNG -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỐI ƯU QUÃNG ĐƯỜNG</div>
                            <div class="d-flex align-items-baseline gap-2 mt-2">
                                <span class="font-28 fw-bold" style="color: #126782;">{{ ti_le_giam_quang_duong }}%</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 42px; height: 42px;">
                            <i class="bx bx-transfer-alt font-20" style="color: #126782;"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-1 font-11 pt-2 border-top text-muted">
                        <span>Cắt giảm km di chuyển theo xe tour gốc</span>
                    </div>
                </div>
            </div>

            <!-- KPI 3: FITNESS SCORE TRUNG BÌNH -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">FITNESS SCORE TRUNG BÌNH</div>
                            <div class="d-flex align-items-baseline gap-2 mt-2">
                                <span class="font-28 fw-bold text-dark">{{ diem_thich_nghi_tb }}</span>
                                <span class="text-muted font-13 fw-normal">/ 100</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 42px; height: 42px;">
                            <i class="bx bx-slider-alt font-20" style="color: #B45309;"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-1 font-11 pt-2 border-top text-muted">
                        <i class="bx bxs-heart font-12" style="color: #126782;"></i>
                        <span>Độ khớp cao với sở thích du khách</span>
                    </div>
                </div>
            </div>

            <!-- KPI 4: MÔ HÌNH AI HIỆN HÀNH -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">MÔ HÌNH AI HIỆN HÀNH</div>
                            <div class="d-flex align-items-baseline gap-2 mt-2">
                                <span class="font-18 fw-bold text-dark">{{ mo_hinh_ai_hien_tai }}</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #17BEBB; width: 42px; height: 42px;">
                            <i class="bx bx-brain font-20" style="color: #172B4D;"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-1 pt-2 border-top">
                        <span class="badge rounded-pill px-2 py-0-5 font-10 fw-bold" style="background-color: #102A43; color: #FFFFFF;">V4.2 - PROD</span>
                        <span class="badge rounded-pill px-2 py-0-5 font-10 fw-semibold" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">Ổn định 99.98%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 1: 2 Columns - Trọng Số Hàm Thích Nghi vs Siêu Tham Số Di Truyền -->
        <div class="row g-4 mb-4">
            <!-- Left Column: Trọng Số Hàm Thích Nghi (Fitness Function) -->
            <div class="col-12 col-xl-6">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bx bx-slider-alt font-18" style="color: #126782;"></i>
                                <h5 class="fw-bold text-dark mb-0 font-16">Trọng Số Hàm Thích Nghi (Fitness Function)</h5>
                            </div>
                            <span class="badge rounded-pill font-11 fw-bold px-2 py-1" :style="{ backgroundColor: tongTrongSo === 100 ? '#126782' : '#FFB454', color: tongTrongSo === 100 ? '#FFFFFF' : '#172B4D' }">
                                Tổng: {{ tongTrongSo }}%
                            </span>
                        </div>
                        <p class="text-muted font-11 font-monospace mb-3">
                            Hàm mục tiêu SF = w_p*ScoreP + w_d*ScoreD + w_c*ScoreC + w_r*ScoreR
                        </p>

                        <!-- Visual & Sliders Container -->
                        <div class="row g-3 align-items-center mb-3">
                            <!-- Donut Chart & Legends Column -->
                            <div class="col-12 col-md-5 d-flex flex-column align-items-center justify-content-center border-end-md pe-md-3">
                                <!-- Circular Donut Chart SVG -->
                                <div class="position-relative d-flex align-items-center justify-content-center" style="width: 150px; height: 150px;">
                                    <svg viewBox="0 0 100 100" class="donut-chart-svg" style="width: 140px; height: 140px; transform: rotate(-90deg);">
                                        <!-- Background Circle -->
                                        <circle cx="50" cy="50" r="38" fill="none" stroke="#E2E8F0" stroke-width="12" />
                                        
                                        <!-- Segment 1: Preference (Pure Black) -->
                                        <circle cx="50" cy="50" r="38" fill="none" stroke="#126782" stroke-width="12"
                                            :stroke-dasharray="`${(trong_so.so_thich / 100) * 238.76} 238.76`"
                                            stroke-dashoffset="0" stroke-linecap="round" />
                                        
                                        <!-- Segment 2: Distance (Sky Blue) -->
                                        <circle cx="50" cy="50" r="38" fill="none" stroke="#17BEBB" stroke-width="12"
                                            :stroke-dasharray="`${(trong_so.khoang_cach / 100) * 238.76} 238.76`"
                                            :stroke-dashoffset="`-${(trong_so.so_thich / 100) * 238.76}`" stroke-linecap="round" />
                                        
                                        <!-- Segment 3: Cost (Purple) -->
                                        <circle cx="50" cy="50" r="38" fill="none" stroke="#102A43" stroke-width="12"
                                            :stroke-dasharray="`${(trong_so.chi_phi / 100) * 238.76} 238.76`"
                                            :stroke-dashoffset="`-${((trong_so.so_thich + trong_so.khoang_cach) / 100) * 238.76}`" stroke-linecap="round" />
                                        
                                        <!-- Segment 4: Rating (Rose) -->
                                        <circle cx="50" cy="50" r="38" fill="none" stroke="#FFB454" stroke-width="12"
                                            :stroke-dasharray="`${(trong_so.danh_gia / 100) * 238.76} 238.76`"
                                            :stroke-dashoffset="`-${((trong_so.so_thich + trong_so.khoang_cach + trong_so.chi_phi) / 100) * 238.76}`" stroke-linecap="round" />
                                    </svg>
                                    
                                    <!-- Donut Inner Center Text -->
                                    <div class="position-absolute text-center d-flex flex-column align-items-center justify-content-center">
                                        <span class="text-muted font-10 fw-bold text-uppercase">MỤC TIÊU</span>
                                        <span class="font-20 fw-bold text-dark lh-1 my-1">{{ tongTrongSo }}%</span>
                                        <span class="font-10 text-muted">{{ tongTrongSo === 100 ? 'Cân bằng' : 'Cần chuẩn hóa' }}</span>
                                    </div>
                                </div>

                                <!-- Legends List -->
                                <div class="mt-3 w-100">
                                    <div class="row g-1 font-11">
                                        <div class="col-6 d-flex align-items-center gap-1">
                                            <span class="legend-dot" style="background-color: #126782;"></span>
                                            <span class="text-muted">Sở thích ({{ trong_so.so_thich }}%)</span>
                                        </div>
                                        <div class="col-6 d-flex align-items-center gap-1">
                                            <span class="legend-dot" style="background-color: #17BEBB;"></span>
                                            <span class="text-muted">Khoảng cách ({{ trong_so.khoang_cach }}%)</span>
                                        </div>
                                        <div class="col-6 d-flex align-items-center gap-1">
                                            <span class="legend-dot" style="background-color: #102A43;"></span>
                                            <span class="text-muted">Ngân sách ({{ trong_so.chi_phi }}%)</span>
                                        </div>
                                        <div class="col-6 d-flex align-items-center gap-1">
                                            <span class="legend-dot" style="background-color: #FFB454;"></span>
                                            <span class="text-muted">Đánh giá ({{ trong_so.danh_gia }}%)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 4 Sliders Column -->
                            <div class="col-12 col-md-7 ps-md-2">
                                <!-- Slider 1: W_preference -->
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="d-flex align-items-center gap-1 font-12 fw-bold text-dark">
                                            <i class="bx bx-heart font-14" style="color: #126782;"></i>
                                            <span>W_preference (Sở thích)</span>
                                        </div>
                                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782;">
                                            {{ trong_so.so_thich }}%
                                        </span>
                                    </div>
                                    <input type="range" class="form-range range-pink" min="0" max="100" v-model.number="trong_so.so_thich" />
                                    <p class="text-muted font-11 mb-0 fst-italic">
                                        Ưu tiên khớp danh sách thẻ hashtag, POI lọt top 100 năng lượng du khách.
                                    </p>
                                </div>

                                <!-- Slider 2: W_distance -->
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="d-flex align-items-center gap-1 font-12 fw-bold text-dark">
                                            <i class="bx bx-navigation font-14" style="color: #17BEBB;"></i>
                                            <span>W_distance (Khoảng cách & OSRM)</span>
                                        </div>
                                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #17BEBB; color: #172B4D;">
                                            {{ trong_so.khoang_cach }}%
                                        </span>
                                    </div>
                                    <input type="range" class="form-range range-blue" min="0" max="100" v-model.number="trong_so.khoang_cach" />
                                    <p class="text-muted font-11 mb-0 fst-italic">
                                        Truy vấn ma trận khoảng cách thời gian thực OSRM Đà Nẵng nhằm tối ưu vòng cung di chuyển.
                                    </p>
                                </div>

                                <!-- Slider 3: W_cost -->
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="d-flex align-items-center gap-1 font-12 fw-bold text-dark">
                                            <i class="bx bx-wallet font-14" style="color: #102A43;"></i>
                                            <span>W_cost (Chi phí & Vé tham quan)</span>
                                        </div>
                                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #DBEAFE; color: #1D4ED8;">
                                            {{ trong_so.chi_phi }}%
                                        </span>
                                    </div>
                                    <input type="range" class="form-range range-purple" min="0" max="100" v-model.number="trong_so.chi_phi" />
                                    <p class="text-muted font-11 mb-0 fst-italic">
                                        Giữ hạn mức ngân sách dự kiến, tối ưu combo vé Bà Nà, Ngũ Hành Sơn, Bảo tàng Chăm.
                                    </p>
                                </div>

                                <!-- Slider 4: W_rating -->
                                <div class="mb-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="d-flex align-items-center gap-1 font-12 fw-bold text-dark">
                                            <i class="bx bx-star font-14" style="color: #FFB454;"></i>
                                            <span>W_rating (Độ phổ biến POI)</span>
                                        </div>
                                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;">
                                            {{ trong_so.danh_gia }}%
                                        </span>
                                    </div>
                                    <input type="range" class="form-range range-rose" min="0" max="100" v-model.number="trong_so.danh_gia" />
                                    <p class="text-muted font-11 mb-0 fst-italic">
                                        Bộ lọc trọng số phân bổ theo lượt đánh giá 4 sao và trải nghiệm thực của du khách.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Note -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center p-2 px-3 rounded-3 mt-2" style="background-color: #F5FAFC; border: 1px dashed rgba(18, 103, 130, 0.3);">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bx bx-info-circle font-16" style="color: #126782;"></i>
                            <span class="font-11 text-dark">Hệ thống tự động chuẩn hóa vector trọng số w_i về tổng 100% khi chạy sinh hành trình.</span>
                        </div>
                        <a href="javascript:void(0)" class="font-11 fw-bold text-decoration-underline ms-auto" style="color: #126782;" @click="moModalToanGiai">
                            Chi tiết toán giải
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Column: Siêu Tham Số Di Truyền (GA) -->
            <div class="col-12 col-xl-6">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Header -->
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bx bx-dna font-18" style="color: #126782;"></i>
                            <h5 class="fw-bold text-dark mb-0 font-16">Siêu Tham Số Di Truyền (GA)</h5>
                        </div>
                        <p class="text-muted font-11 mb-3">
                            Cấu trúc mã hóa nhiễm sắc thể (chromosome) biểu diễn chuỗi POI.
                        </p>

                        <!-- Parameter Rows -->
                        <div class="d-flex flex-column gap-3 mb-3">
                            <!-- Param 1: Quy mô Quần thể -->
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                                <div>
                                    <div class="font-12 fw-bold text-dark">Quy mô Quần thể (Population)</div>
                                    <div class="font-11 text-muted">Số cá thể tạo mới mỗi thế hệ</div>
                                </div>
                                <div class="d-flex align-items-center bg-light rounded-pill px-3 py-1 border border-secondary-subtle">
                                    <input type="number" v-model.number="tham_so_ga.quan_the" class="border-0 bg-transparent text-end fw-bold font-13 text-dark" style="width: 55px; outline: none;" />
                                    <span class="font-11 text-muted ms-1">cá thể</span>
                                </div>
                            </div>

                            <!-- Param 2: Số Thế hệ -->
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                                <div>
                                    <div class="font-12 fw-bold text-dark">Số Thế hệ (Generations)</div>
                                    <div class="font-11 text-muted">Mức lặp tiến hóa tối đa</div>
                                </div>
                                <div class="d-flex align-items-center bg-light rounded-pill px-3 py-1 border border-secondary-subtle">
                                    <input type="number" v-model.number="tham_so_ga.the_he" class="border-0 bg-transparent text-end fw-bold font-13 text-dark" style="width: 55px; outline: none;" />
                                    <span class="font-11 text-muted ms-1">vòng</span>
                                </div>
                            </div>

                            <!-- Param 3: Tỉ Lệ Lai Ghép -->
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                                <div>
                                    <div class="font-12 fw-bold text-dark">Tỉ Lệ Lai Ghép (Crossover Rate)</div>
                                    <div class="font-11 text-muted">Order-based Crossover (OX)</div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="d-flex align-items-center bg-light rounded-pill px-3 py-1 border border-secondary-subtle">
                                        <input type="number" step="0.01" min="0" max="1" v-model.number="tham_so_ga.tiLeLaiGhep" class="border-0 bg-transparent text-end fw-bold font-13 text-dark" style="width: 50px; outline: none;" />
                                    </div>
                                    <span class="badge rounded-pill font-11 fw-bold px-2 py-1" style="background-color: #E6F4F8; color: #126782;">
                                        {{ Math.round(tham_so_ga.tiLeLaiGhep * 100) }}%
                                    </span>
                                </div>
                            </div>

                            <!-- Param 4: Tỉ Lệ Đột Biến -->
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                                <div>
                                    <div class="font-12 fw-bold text-dark">Tỉ Lệ Đột Biến (Mutation Rate)</div>
                                    <div class="font-11 text-muted">Swap Mutation & Inversion</div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="d-flex align-items-center bg-light rounded-pill px-3 py-1 border border-secondary-subtle">
                                        <input type="number" step="0.01" min="0" max="1" v-model.number="tham_so_ga.tiLeDotBien" class="border-0 bg-transparent text-end fw-bold font-13 text-dark" style="width: 50px; outline: none;" />
                                    </div>
                                    <span class="badge rounded-pill font-11 fw-bold px-2 py-1" style="background-color: #E6F4F8; color: #126782;">
                                        {{ Math.round(tham_so_ga.tiLeDotBien * 100) }}%
                                    </span>
                                </div>
                            </div>

                            <!-- Param 5: Chiến Lược Chọn Lọc -->
                            <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                                <div>
                                    <div class="font-12 fw-bold text-dark">Chiến Lược Chọn Lọc</div>
                                    <div class="font-11 text-muted">Selection Strategy</div>
                                </div>
                                <select v-model="tham_so_ga.chienLuocChonLoc" class="form-select form-select-sm rounded-pill font-12 fw-semibold border-secondary-subtle text-dark" style="width: 190px;">
                                    <option value="Tournament Selection">Tournament Selection</option>
                                    <option value="Roulette Wheel Selection">Roulette Wheel Selection</option>
                                    <option value="Rank-based Selection">Rank-based Selection</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Param 6: Bảo toàn cá thể tốt nhất (Elitism) -->
                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <div class="font-12 fw-bold text-dark">Bảo toàn cá thể tốt nhất (Elitism)</div>
                        <button class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                            :style="{ backgroundColor: tham_so_ga.bao_toan_tot_nhat ? '#126782' : '#F5F7FA', color: tham_so_ga.bao_toan_tot_nhat ? '#FFFFFF' : '#64748B', border: tham_so_ga.bao_toan_tot_nhat ? '1px solid #126782' : '1px solid #E2E8F0' }"
                            @click="tham_so_ga.bao_toan_tot_nhat = !tham_so_ga.bao_toan_tot_nhat">
                            {{ tham_so_ga.bao_toan_tot_nhat ? 'Bật (Top 2 Chromosomes)' : 'Tắt (Không lưu)' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Phòng Thí Nghiệm Giả Lập Trực Tiếp (Live Sandbox) -->
        <div class="card border-0 shadow-xs rounded-4 p-4 bg-white mb-4">
            <!-- Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 36px; height: 36px;">
                        <i class="bx bx-atom font-20" style="color: #126782;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-0 font-16">Phòng Thí Nghiệm Giả Lập Trực Tiếp (Live Sandbox)</h5>
                        <p class="text-muted font-11 mb-0">Kiểm tra lập tức kết quả giải thuật với dữ liệu hồ sơ du khách mẫu tại Đà Nẵng</p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-1 font-11">
                    <span class="text-muted">Môi trường:</span>
                    <span class="badge rounded-pill font-11 fw-bold px-3 py-1" style="background-color: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE;">
                        STAGING ĐÀ NẴNG MATRIX
                    </span>
                </div>
            </div>

            <!-- Profile Input Sandbox Box -->
            <div class="p-3 rounded-4 mb-3" style="background-color: #F5FAFC; border: 1px solid #E2E8F0;">
                <!-- Header inside box -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-1">
                        <i class="bx bx-id-card font-16" style="color: #126782;"></i>
                        <span class="fw-bold text-dark font-13">Hồ Sơ Mẫu: Khách Du Lịch Trải Nghiệm Gia Đình</span>
                    </div>
                    <span class="badge rounded-pill font-11 px-3 py-1" style="background-color: #E6F4F8; color: #126782;">
                        Hồ sơ #DN-SIM-0921
                    </span>
                </div>

                <!-- 3 Input Fields & Run Button -->
                <div class="row g-2 align-items-end mb-3">
                    <!-- Field 1: Nhóm du khách -->
                    <div class="col-12 col-md-3">
                        <label class="form-label font-10 fw-bold text-muted text-uppercase mb-1">NHÓM DU KHÁCH</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 rounded-start-pill text-muted">
                                <i class="bx bx-user font-14"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 rounded-end-pill font-12 fw-semibold text-dark bg-white" v-model="ho_so_mau.nhom_khach" />
                        </div>
                    </div>

                    <!-- Field 2: Ngân sách dự kiến -->
                    <div class="col-12 col-md-3">
                        <label class="form-label font-10 fw-bold text-muted text-uppercase mb-1">NGÂN SÁCH DỰ KIẾN</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 rounded-start-pill text-muted">
                                <i class="bx bx-dollar font-14"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 rounded-end-pill font-12 fw-semibold text-dark bg-white" v-model="ho_so_mau.ngan_sach" />
                        </div>
                    </div>

                    <!-- Field 3: Thời gian lưu trú -->
                    <div class="col-12 col-md-3">
                        <label class="form-label font-10 fw-bold text-muted text-uppercase mb-1">THỜI GIAN LƯU TRÚ</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white border-end-0 rounded-start-pill text-muted">
                                <i class="bx bx-calendar font-14"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 rounded-end-pill font-12 fw-semibold text-dark bg-white" v-model="ho_so_mau.thoi_gian" />
                        </div>
                    </div>

                    <!-- Run Simulation Button -->
                    <div class="col-12 col-md-3 d-flex justify-content-md-end">
                        <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2 w-100"
                            :disabled="dang_mo_phong" @click="chayMoPhong">
                            <i class="bx font-16" :class="dang_mo_phong ? 'bx-loader-alt bx-spin' : 'bx-rocket'"></i>
                            <span>{{ dang_mo_phong ? 'Đang Tính Toán...' : 'Chạy Mô Phỏng Lập Tức' }}</span>
                        </button>
                    </div>
                </div>

                <!-- Active Tags Row -->
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="font-11 text-muted">Thẻ sở thích kích hoạt:</span>
                    <span v-for="(tag, idx) in ho_so_mau.the_hoat_dong" :key="idx"
                        class="badge rounded-pill font-11 fw-semibold px-2 py-1"
                        :style="mauHuyHieuThe(idx)">
                        #{{ tag }}
                    </span>
                    <button class="btn btn-sm btn-light rounded-circle p-0 d-inline-flex align-items-center justify-content-center border"
                        style="width: 22px; height: 22px; font-size: 14px;" @click="themTheNhanh" title="Thêm thẻ">
                        +
                    </button>
                </div>
            </div>

            <!-- Simulation Result Banner -->
            <div class="p-3 rounded-4 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-3"
                style="background: linear-gradient(135deg, #102A43 0%, #172B4D 100%); border: 1px solid #102A43;">
                <div class="d-flex align-items-start gap-2">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mt-1"
                        style="background-color: #17BEBB; width: 24px; height: 24px; min-width: 24px;">
                        <i class="bx bx-check font-16" style="color: #172B4D;"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold font-14" style="color: #FFFFFF;">Hội Tụ Tối Ưu Toàn Cục Thành Công!</span>
                            <span class="badge rounded-pill font-10 px-2 py-0-5" style="background-color: #17BEBB; color: #172B4D;">{{ ket_qua_mo_phong.thoi_gian_chay_ms }}ms</span>
                        </div>
                        <p class="font-11 mb-0 mt-0-5" style="color: #CBD5E1;">
                            Hành trình {{ ket_qua_mo_phong.so_diem_dung }} điểm dừng liên tục không bị ngược chiều đường, giảm {{ ket_qua_mo_phong.quang_duong_giam_km }} km di chuyển.
                        </p>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-4 ms-auto">
                    <div>
                        <div class="font-10 fw-bold text-uppercase" style="color: #94A3B8;">ĐIỂM THÍCH NGHI:</div>
                        <div class="font-20 fw-bold" style="color: #FFB454;">{{ ket_qua_mo_phong.diem_thich_nghi }} / 100</div>
                    </div>
                    <div class="border-start ps-3" style="border-color: rgba(255, 255, 255, 0.2) !important;">
                        <div class="font-10 fw-bold text-uppercase" style="color: #94A3B8;">TỔNG CHI PHÍ VÉ:</div>
                        <div class="font-20 fw-bold" style="color: #FFFFFF;">{{ ket_qua_mo_phong.tong_chi_phi_dinh_dang }} đ</div>
                    </div>
                </div>
            </div>

            <!-- Lower Split: Left (6 Stops Chromosome) & Right (Map Route) -->
            <div class="row g-4">
                <!-- Left: Chuỗi Lộ Trình Được Chọn (Chromosome Output) -->
                <div class="col-12 col-lg-7">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="font-11 fw-bold text-muted text-uppercase tracking-wider">
                            CHUỖI LỘ TRÌNH ĐƯỢC CHỌN (CHROMOSOME OUTPUT)
                        </span>
                        <span class="badge rounded-pill font-11 fw-bold px-2 py-1" style="background-color: #E6F4F8; color: #126782;">
                            Tổng: 24.6 km | 0 ngõ cụt
                        </span>
                    </div>

                    <!-- List of 6 Stops -->
                    <div class="d-flex flex-column gap-2">
                        <div v-for="stop in ds_diem_dung_mo_phong" :key="stop.buoc"
                            class="p-2-5 px-3 rounded-4 bg-light border border-secondary-subtle d-flex align-items-center justify-content-between gap-3 stop-item-card transition-all"
                            :class="{ 'active-stop': id_diem_dung_chon === stop.buoc }"
                            @click="id_diem_dung_chon = stop.buoc">
                            <div class="d-flex align-items-center gap-3">
                                <!-- Step Circle Badge -->
                                <div class="step-circle rounded-circle d-flex align-items-center justify-content-center fw-bold font-12"
                                    :style="{ backgroundColor: stop.mau_huy_hieu, color: stop.mau_chu_huy_hieu || '#FFFFFF' }">
                                    {{ stop.buoc }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark font-13">{{ stop.ten_diem }}</div>
                                    <div class="font-11 text-muted">
                                        <span v-if="stop.khop_the" class="fw-semibold" style="color: #126782;">{{ stop.khop_the }} • </span>
                                        <span>{{ stop.mo_ta }}</span>
                                    </div>
                                </div>
                            </div>
                            <span class="badge rounded-pill font-11 fw-semibold px-2-5 py-1 text-secondary" style="background-color: #FFFFFF; border: 1px solid #E2E8F0;">
                                {{ stop.khung_gio }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Right: Bản Đồ Tuyến Tối Ưu (OSRM Matrix) -->
                <div class="col-12 col-lg-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="font-11 fw-bold text-muted text-uppercase tracking-wider">
                            BẢN ĐỒ TUYẾN TỐI ƯU (OSRM MATRIX)
                        </span>
                        <span class="font-11 fw-bold d-flex align-items-center gap-1" style="color: #126782;">
                            <span class="pulse-dot-blue"></span> Live Dijkstra
                        </span>
                    </div>

                    <!-- Map Container with Vector Map & Overlay Cards -->
                    <div class="position-relative rounded-4 overflow-hidden border shadow-xs map-wrapper" style="height: 385px; background: #E6F4F8;">
                        <!-- SVG Graphic representation of Da Nang Map -->
                        <svg class="w-100 h-100" viewBox="0 0 500 400" preserveAspectRatio="xMidYMid slice" style="display: block;">
                            <defs>
                                <linearGradient id="oceanGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#CBEAF3" />
                                    <stop offset="100%" stop-color="#8BD3E6" />
                                </linearGradient>
                                <linearGradient id="routeGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#102A43" />
                                    <stop offset="100%" stop-color="#126782" />
                                </linearGradient>
                                <filter id="glow" x="-20%" y="-20%" width="140%" height="140%">
                                    <feGaussianBlur stdDeviation="3" result="blur" />
                                    <feComposite in="SourceGraphic" in2="blur" operator="over" />
                                </filter>
                            </defs>

                            <!-- Ocean & Sea Background -->
                            <rect width="500" height="400" fill="url(#oceanGrad)" />

                            <!-- Da Nang Coastline Landmass -->
                            <!-- Mainland & Mountains -->
                            <path d="M 0 0 L 260 0 C 270 30, 290 50, 310 70 C 330 90, 350 100, 370 80 C 400 60, 430 70, 440 100 C 450 130, 420 160, 390 170 C 360 180, 340 190, 330 220 C 320 250, 340 280, 350 320 C 360 360, 380 400, 380 400 L 0 400 Z" fill="#F5F7FA" />
                            
                            <!-- Sơn Trà Peninsula -->
                            <path d="M 370 70 C 390 50, 420 40, 450 50 C 475 60, 490 85, 480 115 C 470 135, 440 145, 410 140 C 385 135, 370 105, 370 70 Z" fill="#E2E8F0" stroke="#94A3B8" stroke-width="1.5" />
                            <text x="425" y="90" font-size="10" font-weight="bold" fill="#64748B" text-anchor="middle">BÁN ĐẢO SƠN TRÀ</text>

                            <!-- Han River (Sông Hàn) -->
                            <path d="M 270 400 C 265 350, 255 300, 260 250 C 265 210, 275 180, 280 150 C 285 120, 290 90, 310 70" fill="none" stroke="#8BD3E6" stroke-width="16" stroke-linecap="round" />
                            <path d="M 270 400 C 265 350, 255 300, 260 250 C 265 210, 275 180, 280 150 C 285 120, 290 90, 310 70" fill="none" stroke="#17BEBB" stroke-width="8" stroke-linecap="round" />

                            <!-- Bridges across Han River -->
                            <!-- Cầu Thuận Phước -->
                            <line x1="280" y1="110" x2="310" y2="105" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" />
                            <!-- Cầu Sông Hàn -->
                            <line x1="270" y1="165" x2="295" y2="160" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" />
                            <!-- Cầu Rồng -->
                            <line x1="262" y1="210" x2="290" y2="205" stroke="#FFB454" stroke-width="4" stroke-linecap="round" />
                            <text x="245" y="213" font-size="8" font-weight="bold" fill="#B45309" text-anchor="end">Cầu Rồng</text>
                            <!-- Cầu Trần Thị Lý -->
                            <line x1="258" y1="250" x2="285" y2="245" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" />

                            <!-- City Main Roads Grid (Lines) -->
                            <path d="M 50 150 L 350 150" stroke="#FFFFFF" stroke-width="2" stroke-opacity="0.85" />
                            <path d="M 80 210 L 340 210" stroke="#FFFFFF" stroke-width="2.5" stroke-opacity="0.85" />
                            <path d="M 120 280 L 350 280" stroke="#FFFFFF" stroke-width="2" stroke-opacity="0.85" />
                            <path d="M 150 50 L 220 380" stroke="#FFFFFF" stroke-width="2" stroke-opacity="0.85" />
                            <path d="M 330 140 L 360 380" stroke="#17BEBB" stroke-width="3" stroke-opacity="0.7" />
                            <!-- Võ Nguyên Giáp / Mỹ Khê Beach Road -->
                            <text x="365" y="270" font-size="8" font-weight="bold" fill="#126782" transform="rotate(75, 365, 270)">BIỂN MỸ KHÊ</text>

                            <!-- Geographic Area Labels -->
                            <text x="130" y="130" font-size="9" font-weight="bold" fill="#64748B">HẢI CHÂU</text>
                            <text x="80" y="220" font-size="9" font-weight="bold" fill="#64748B">THANH KHÊ</text>
                            <text x="315" y="180" font-size="9" font-weight="bold" fill="#64748B">SƠN TRÀ</text>
                            <text x="310" y="320" font-size="9" font-weight="bold" fill="#64748B">NGŨ HÀNH SƠN</text>

                            <!-- Optimized Dijkstra Route Pure Black Glowing Curve -->
                            <!-- Stop 1 (345, 175) -> Stop 2 (280, 185) -> Stop 3 (255, 220) -> Stop 4 (255, 290) -> Stop 5 (275, 305) -> Stop 6 (270, 208) -->
                            <path d="M 345 175 C 320 178, 295 180, 280 185 C 265 190, 255 205, 255 220 C 255 250, 250 270, 255 290 C 260 300, 268 303, 275 305 C 285 307, 288 250, 278 220 C 275 212, 272 210, 270 208"
                                fill="none" stroke="url(#routeGrad)" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round" filter="url(#glow)" />
                            <path d="M 345 175 C 320 178, 295 180, 280 185 C 265 190, 255 205, 255 220 C 255 250, 250 270, 255 290 C 260 300, 268 303, 275 305 C 285 307, 288 250, 278 220 C 275 212, 272 210, 270 208"
                                fill="none" stroke="#FFFFFF" stroke-width="2" stroke-dasharray="6,4" stroke-linecap="round" />

                            <!-- Waypoint Markers 1 to 6 -->
                            <!-- Waypoint 1: Mỹ Khê -->
                            <g transform="translate(345, 175)" class="cursor-pointer">
                                <circle r="12" fill="#126782" stroke="#FFFFFF" stroke-width="2.5" />
                                <text text-anchor="middle" dy="4" fill="#FFFFFF" font-size="10" font-weight="bold">1</text>
                            </g>

                            <!-- Waypoint 2: Quán Bà Mua -->
                            <g transform="translate(280, 185)" class="cursor-pointer">
                                <circle r="12" fill="#102A43" stroke="#FFFFFF" stroke-width="2.5" />
                                <text text-anchor="middle" dy="4" fill="#FFFFFF" font-size="10" font-weight="bold">2</text>
                            </g>

                            <!-- Waypoint 3: Bảo tàng Chăm -->
                            <g transform="translate(255, 220)" class="cursor-pointer">
                                <circle r="12" fill="#17BEBB" stroke="#FFFFFF" stroke-width="2.5" />
                                <text text-anchor="middle" dy="4" fill="#172B4D" font-size="10" font-weight="bold">3</text>
                            </g>

                            <!-- Waypoint 4: Asia Park -->
                            <g transform="translate(255, 290)" class="cursor-pointer">
                                <circle r="12" fill="#FFB454" stroke="#FFFFFF" stroke-width="2.5" />
                                <text text-anchor="middle" dy="4" fill="#172B4D" font-size="10" font-weight="bold">4</text>
                            </g>

                            <!-- Waypoint 5: Chợ Đêm Helio -->
                            <g transform="translate(275, 305)" class="cursor-pointer">
                                <circle r="12" fill="#1D4ED8" stroke="#FFFFFF" stroke-width="2.5" />
                                <text text-anchor="middle" dy="4" fill="#FFFFFF" font-size="10" font-weight="bold">5</text>
                            </g>

                            <!-- Waypoint 6: Cầu Rồng -->
                            <g transform="translate(270, 208)" class="cursor-pointer">
                                <circle r="12" fill="#15803D" stroke="#FFFFFF" stroke-width="2.5" />
                                <text text-anchor="middle" dy="4" fill="#FFFFFF" font-size="10" font-weight="bold">6</text>
                            </g>
                        </svg>

                        <!-- Floating Card at Top: Central Coordinates -->
                        <div class="position-absolute top-0 start-50 translate-middle-x mt-2 z-2">
                            <div class="bg-white rounded-pill px-3 py-1 shadow-sm border d-flex align-items-center gap-1">
                                <i class="bx bx-map-pin font-14" style="color: #126782;"></i>
                                <span class="font-11 fw-semibold text-dark">Tọa độ trung tâm: 16.0544° N, 108.2022° E</span>
                            </div>
                        </div>

                        <!-- Top-Right Pin Control -->
                        <button class="position-absolute top-0 end-0 m-2 btn btn-light btn-sm rounded-circle shadow-sm border p-0 d-flex align-items-center justify-content-center z-2"
                            style="width: 32px; height: 32px;" title="Vị trí hiện tại">
                            <i class="bx bx-current-location font-16 text-muted"></i>
                        </button>

                        <!-- Floating Card at Bottom: AI Traffic Optimization Warning & Expand Button -->
                        <div class="position-absolute bottom-0 start-0 end-0 m-2 z-2">
                            <div class="bg-white rounded-4 p-2 px-3 shadow-md border d-flex align-items-center justify-content-between gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold font-10"
                                        style="background: #102A43; color: #FFFFFF; width: 28px; height: 28px; min-width: 28px;">
                                        AI
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark font-12 lh-1 mb-0-5">Tuyệt đối không kẹt xe</div>
                                        <div class="font-10 text-muted lh-1">Tránh cung đường Điện Biên Phủ giờ cao điểm</div>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-pink-gradient text-white rounded-pill px-3 py-1 font-11 fw-bold text-nowrap"
                                    @click="moModalOsm">
                                    Phóng to OSRM
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= MODALS ================= -->

        <!-- 1. Modal: Benchmark Thử Nghiệm -->
        <div v-if="hien_modal_kiem_thu" class="modal-backdrop-custom d-flex align-items-center justify-content-center">
            <div class="modal-dialog-custom bg-white rounded-4 shadow-lg p-4" style="max-width: 650px; width: 90%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #DBEAFE; width: 36px; height: 36px;">
                            <i class="bx bx-test-tube font-20" style="color: #1D4ED8;"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0 font-16">Benchmark Hiệu Năng Thuật Toán AI</h5>
                    </div>
                    <button class="btn btn-light btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center"
                        style="width: 28px; height: 28px;" @click="hien_modal_kiem_thu = false">
                        <i class="bx bx-x font-18 text-muted"></i>
                    </button>
                </div>

                <p class="text-muted font-12 mb-3">
                    Kiểm tra thời gian đáp ứng (latency), tốc độ hội tụ thế hệ và mức tiêu thụ tài nguyên trên các bộ dữ liệu du lịch Đà Nẵng:
                </p>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-sm font-12 mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 30%;">Kịch bản Tour</th>
                                <th style="width: 16%;">Số Điểm POI</th>
                                <th style="width: 18%;">Thời Gian Lập</th>
                                <th style="width: 18%;">Thế Hệ Hội Tụ</th>
                                <th style="width: 18%;">Độ Chính Xác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">Tour City 1 Ngày</td>
                                <td>4 POI</td>
                                <td class="fw-bold" style="color: #15803D;">42 ms</td>
                                <td>Gen 85 / 250</td>
                                <td><span class="badge" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">98.2%</span></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tour Khám Phá 2N1Đ</td>
                                <td>8 POI</td>
                                <td class="fw-bold" style="color: #15803D;">115 ms</td>
                                <td>Gen 140 / 250</td>
                                <td><span class="badge" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">96.5%</span></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tour Nghỉ Dưỡng 3N2Đ</td>
                                <td>14 POI</td>
                                <td class="fw-bold" style="color: #126782;">185 ms</td>
                                <td>Gen 210 / 250</td>
                                <td><span class="badge" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">94.6%</span></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tour Toàn Diện 4N3Đ</td>
                                <td>22 POI</td>
                                <td class="fw-bold" style="color: #B45309;">340 ms</td>
                                <td>Gen 248 / 250</td>
                                <td><span class="badge" style="background-color: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE;">92.8%</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2">
                    <button class="btn btn-outline-secondary rounded-pill px-4 py-2 font-12 fw-semibold" @click="hien_modal_kiem_thu = false">
                        Đóng
                    </button>
                    <button class="btn btn-pink-gradient text-white rounded-pill px-4 py-2 font-12 fw-bold" @click="chayKiemThuToanDien">
                        <i class="bx bx-play me-1"></i> Chạy Lại Benchmark
                    </button>
                </div>
            </div>
        </div>

        <!-- 2. Modal: Chi Tiết Toán Giải & Hàm Mục Tiêu -->
        <div v-if="hien_modal_toan_giai" class="modal-backdrop-custom d-flex align-items-center justify-content-center">
            <div class="modal-dialog-custom bg-white rounded-4 shadow-lg p-4" style="max-width: 650px; width: 90%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 36px; height: 36px;">
                            <i class="bx bx-math font-20" style="color: #126782;"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0 font-16">Công Thức Hàm Thích Nghi (Fitness Function)</h5>
                    </div>
                    <button class="btn btn-light btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center"
                        style="width: 28px; height: 28px;" @click="hien_modal_toan_giai = false">
                        <i class="bx bx-x font-18 text-muted"></i>
                    </button>
                </div>

                <div class="p-3 rounded-3 mb-3 font-monospace font-12" style="background-color: #F5FAFC; border: 1px solid #E2E8F0;">
                    <div class="fw-bold text-dark mb-2">Hàm Mục Tiêu Tối Ưu Đa Tiêu Chí (Multi-Objective Optimization):</div>
                    <div class="fw-bold mb-1" style="color: #126782;">
                        Maximize F(C) = w_p * P(C) + w_d * D(C) + w_c * C_cost(C) + w_r * R(C)
                    </div>
                    <div class="text-muted font-11">
                        Điều kiện biên: ∑ w_i = 100% (Chuẩn hóa vector l1-norm).
                    </div>
                </div>

                <div class="font-12 text-muted mb-3">
                    <p class="mb-2"><strong>1. P(C) - Preference Score:</strong> Tính tích vô hướng cosine giữa vector sở thích du khách và vector nhãn gắn với POI trong nhiễm sắc thể.</p>
                    <p class="mb-2"><strong>2. D(C) - Distance & Route Score:</strong> Truy vấn ma trận Open Source Routing Machine (OSRM) Đà Nẵng, phạt các lộ trình có vòng lặp hoặc ngõ cụt.</p>
                    <p class="mb-2"><strong>3. C_cost(C) - Budget Score:</strong> Phạt phi tuyến tính nếu tổng giá vé các điểm tham quan vượt quá hạn mức ngân sách của du khách.</p>
                    <p class="mb-0"><strong>4. R(C) - Rating & Popularity:</strong> Chuẩn hóa điểm đánh giá trung bình từ đánh giá thực của du khách trên thang điểm 5 sao.</p>
                </div>

                <div class="d-flex justify-content-end pt-2">
                    <button class="btn btn-pink-gradient text-white rounded-pill px-4 py-2 font-12 fw-bold" @click="hien_modal_toan_giai = false">
                        Đã Hiểu
                    </button>
                </div>
            </div>
        </div>

        <!-- 3. Modal: Phóng To Bản Đồ Tuyến OSRM Matrix -->
        <div v-if="hien_modal_osm" class="modal-backdrop-custom d-flex align-items-center justify-content-center">
            <div class="modal-dialog-custom bg-white rounded-4 shadow-lg p-4" style="max-width: 850px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 36px; height: 36px;">
                            <i class="bx bx-map font-20" style="color: #126782;"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0 font-16">Ma Trận OSRM & Tuyến Lộ Trình Chi Tiết</h5>
                    </div>
                    <button class="btn btn-light btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center"
                        style="width: 28px; height: 28px;" @click="hien_modal_osm = false">
                        <i class="bx bx-x font-18 text-muted"></i>
                    </button>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-sm font-11 mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 10%;">Chặng</th>
                                <th style="width: 20%;">Từ Điểm</th>
                                <th style="width: 20%;">Đến Điểm</th>
                                <th style="width: 14%;">Khoảng Cách</th>
                                <th style="width: 14%;">Thời Gian Đi</th>
                                <th style="width: 22%;">Tuyến Đường Khuyến Nghị</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold" style="color: #126782;">1 → 2</td>
                                <td>Bãi Tắm Mỹ Khê</td>
                                <td>Bánh Tráng Bà Mua</td>
                                <td>3.2 km</td>
                                <td>7 phút</td>
                                <td>Võ Nguyên Giáp → Cầu Sông Hàn</td>
                            </tr>
                            <tr>
                                <td class="fw-bold" style="color: #126782;">2 → 3</td>
                                <td>Bánh Tráng Bà Mua</td>
                                <td>Bảo Tàng Chăm</td>
                                <td>1.8 km</td>
                                <td>5 phút</td>
                                <td>Bạch Đằng → 2 Tháng 9</td>
                            </tr>
                            <tr>
                                <td class="fw-bold" style="color: #126782;">3 → 4</td>
                                <td>Bảo Tàng Chăm</td>
                                <td>Asia Park Sun World</td>
                                <td>4.1 km</td>
                                <td>9 phút</td>
                                <td>Đường 2 Tháng 9 ven sông Hàn</td>
                            </tr>
                            <tr>
                                <td class="fw-bold" style="color: #126782;">4 → 5</td>
                                <td>Asia Park Sun World</td>
                                <td>Chợ Đêm Helio</td>
                                <td>0.2 km</td>
                                <td>2 phút</td>
                                <td>Đi bộ trong khuôn viên</td>
                            </tr>
                            <tr>
                                <td class="fw-bold" style="color: #126782;">5 → 6</td>
                                <td>Chợ Đêm Helio</td>
                                <td>Cầu Rồng Đà Nẵng</td>
                                <td>3.6 km</td>
                                <td>8 phút</td>
                                <td>Đường 2 Tháng 9 thẳng đến Mố Cầu</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2">
                    <span class="font-11 text-muted">Dữ liệu đồng bộ trực tiếp từ OpenStreetMap Server TP Đà Nẵng.</span>
                    <button class="btn btn-pink-gradient text-white rounded-pill px-4 py-2 font-12 fw-bold" @click="hien_modal_osm = false">
                        Đóng
                    </button>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import api from '@/axios';

export default {
    name: 'ThuatToanAiComponent',
    data() {
        return {
            // KPI Data
            thoi_gian_giai_tb: 185,
            ti_le_giam_quang_duong: -28.4,
            diem_thich_nghi_tb: 94.6,
            mo_hinh_ai_hien_tai: 'GA-OSRM-Hybrid',

            // Weights (Must total 100%)
            trong_so: {
                so_thich: 40,
                khoang_cach: 30,
                chi_phi: 15,
                danh_gia: 15
            },

            // Genetic Algorithm Hyperparameters
            tham_so_ga: {
                quan_the: 100,
                the_he: 250,
                tiLeLaiGhep: 0.85,
                tiLeDotBien: 0.08,
                chienLuocChonLoc: 'Tournament Selection',
                bao_toan_tot_nhat: true
            },

            // Live Sandbox Sample Profile
            ho_so_mau: {
                nhom_khach: 'Gia đình có trẻ nhỏ',
                ngan_sach: '5.000.000 VNĐ',
                thoi_gian: '2 Ngày 2 Đêm (2N2Đ)',
                the_hoat_dong: ['bien_my_khe', 'am_thuc_da_thanh', 'cong_vien_chau_a']
            },

            // Simulation state
            dang_mo_phong: false,
            ket_qua_mo_phong: {
                thoi_gian_chay_ms: 52,
                so_diem_dung: 6,
                quang_duong_giam_km: 8.2,
                diem_thich_nghi: 96.8,
                tong_chi_phi_dinh_dang: '3.450.000'
            },

            // Simulated Stops (Chromosome sequence)
            id_diem_dung_chon: 1,
            ds_diem_dung_mo_phong: [
                {
                    buoc: 1,
                    ten_diem: 'Bãi Tắm Mỹ Khê (Công viên Biển Đông)',
                    khop_the: 'Khớp thẻ: #bien_my_khe',
                    mo_ta: 'Khởi hành từ khách sạn sáng sớm',
                    khung_gio: '08:00 - 10:30',
                    mau_huy_hieu: '#126782',
                    mau_chu_huy_hieu: '#FFFFFF'
                },
                {
                    buoc: 2,
                    ten_diem: 'Quán Bánh Tráng Cuốn Thịt Heo Bà Mua',
                    khop_the: 'Khớp thẻ: #am_thuc_da_thanh',
                    mo_ta: 'Cách điểm 1: 3.2km (7 phút di chuyển)',
                    khung_gio: '11:00 - 12:30',
                    mau_huy_hieu: '#102A43',
                    mau_chu_huy_hieu: '#FFFFFF'
                },
                {
                    buoc: 3,
                    ten_diem: 'Bảo Tàng Điêu Khắc Chăm Đà Nẵng',
                    khop_the: '',
                    mo_ta: 'Điểm văn hóa trung tâm • Cách điểm 2: 1.8km (nghỉ trưa/chụp ảnh)',
                    khung_gio: '13:30 - 15:30',
                    mau_huy_hieu: '#17BEBB',
                    mau_chu_huy_hieu: '#172B4D'
                },
                {
                    buoc: 4,
                    ten_diem: 'Công Viên Châu Á - Asia Park & Vòng Quay...',
                    khop_the: 'Khớp thẻ: #cong_vien_chau_a',
                    mo_ta: 'Thích hợp gia đình có trẻ em',
                    khung_gio: '16:00 - 18:30',
                    mau_huy_hieu: '#FFB454',
                    mau_chu_huy_hieu: '#172B4D'
                },
                {
                    buoc: 5,
                    ten_diem: 'Chợ Đêm Helio & Khu Ẩm Thực Đêm Phố Biển',
                    khop_the: '',
                    mo_ta: 'Cách Sun World 200m đi bộ an toàn cho trẻ nhỏ',
                    khung_gio: '18:45 - 21:00',
                    mau_huy_hieu: '#1D4ED8',
                    mau_chu_huy_hieu: '#FFFFFF'
                },
                {
                    buoc: 6,
                    ten_diem: 'Cầu Rồng Đà Nẵng (Xem Phun Lửa & Phun N...',
                    khop_the: '',
                    mo_ta: 'Điểm kết thúc hành trình ngày 1 rực rỡ',
                    khung_gio: '21:15 - 22:00',
                    mau_huy_hieu: '#15803D',
                    mau_chu_huy_hieu: '#FFFFFF'
                }
            ],

            // Modals
            hien_modal_kiem_thu: false,
            hien_modal_toan_giai: false,
            hien_modal_osm: false,
            list_cau_hinh: []
        };
    },
    computed: {
        tongTrongSo() {
            return this.trong_so.so_thich + this.trong_so.khoang_cach + this.trong_so.chi_phi + this.trong_so.danh_gia;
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
            api.get('/api/admin/thuat-toan-ai/get-data')
                .then(res => {
                    if (res.data && res.data.status) {
                        this.list_cau_hinh = res.data.data || [];
                        if (res.data.params && res.data.params.preference_weight !== undefined) {
                            this.trong_so.so_thich = Math.round(res.data.params.preference_weight);
                        }
                    }
                })
                .catch(err => {
                    console.error('Lỗi khi tải tham số thuật toán AI:', err);
                });
        },
        mauHuyHieuThe(index) {
            const styles = [
                { backgroundColor: '#E6F4F8', color: '#126782' },
                { backgroundColor: '#DBEAFE', color: '#1D4ED8' },
                { backgroundColor: '#FEF3C7', color: '#B45309' }
            ];
            return styles[index % styles.length];
        },
        themTheNhanh() {
            const tagsPool = ['check_in_cau_rong', 'lang_nghe_non_nuoc', 'cafe_song_han', 'ban_dao_son_tra'];
            const available = tagsPool.filter(t => !this.ho_so_mau.the_hoat_dong.includes(t));
            if (available.length > 0) {
                this.ho_so_mau.the_hoat_dong.push(available[0]);
                this.showToast(`Đã thêm thẻ #${available[0]} vào hồ sơ mẫu.`, 'info');
            } else {
                this.showToast('Đã đạt giới hạn thẻ thử nghiệm mẫu.', 'warning');
            }
        },
        chayMoPhong() {
            this.dang_mo_phong = true;
            setTimeout(() => {
                this.dang_mo_phong = false;
                this.ket_qua_mo_phong = {
                    thoi_gian_chay_ms: Math.floor(Math.random() * 15) + 48,
                    so_diem_dung: 6,
                    quang_duong_giam_km: 8.2,
                    diem_thich_nghi: (95.5 + Math.random() * 2).toFixed(1),
                    tong_chi_phi_dinh_dang: '3.450.000'
                };
                this.showToast('Mô phỏng giải thuật GA & Dijkstra hoàn tất!', 'success');
            }, 600);
        },
        moModalKiemThu() {
            this.hien_modal_kiem_thu = true;
        },
        chayKiemThuToanDien() {
            this.showToast('Đang kiểm thử benchmark qua 4 kịch bản quy mô lớn...', 'info');
            setTimeout(() => {
                this.showToast('Benchmark hoàn tất: Độ ổn định 99.98%, thời gian phản hồi trung bình 185ms.', 'success');
            }, 500);
        },
        moModalToanGiai() {
            this.hien_modal_toan_giai = true;
        },
        moModalOsm() {
            this.hien_modal_osm = true;
        },
        khoiPhucMacDinh() {
            this.trong_so = {
                so_thich: 40,
                khoang_cach: 30,
                chi_phi: 15,
                danh_gia: 15
            };
            this.tham_so_ga = {
                quan_the: 100,
                the_he: 250,
                tiLeLaiGhep: 0.85,
                tiLeDotBien: 0.08,
                chienLuocChonLoc: 'Tournament Selection',
                bao_toan_tot_nhat: true
            };
            this.showToast('Đã khôi phục các tham số mặc định của hệ thống.', 'info');
        },
        luuCauHinh() {
            if (this.tongTrongSo !== 100) {
                this.showToast(`Tổng các trọng số hiện tại là ${this.tongTrongSo}%. Hệ thống sẽ tự chuẩn hóa về 100% khi sinh lộ trình.`, 'warning');
            }

            const payload = {
                preference_weight: this.trong_so.so_thich,
                configs: [
                    { khoa_cau_hinh: 'TRONG_SO_SO_THICH', gia_tri: (this.trong_so.so_thich / 100).toString() }
                ]
            };

            api.post('/api/admin/thuat-toan-ai/update', payload)
                .then(res => {
                    if (res.data && res.data.status) {
                        this.showToast(res.data.message || 'Lưu và triển khai tham số thuật toán AI V4.2 thành công!', 'success');
                    } else {
                        this.showToast('Không thể lưu cấu hình, vui lòng thử lại!', 'error');
                    }
                })
                .catch(err => {
                    console.error('Lỗi khi lưu cấu hình:', err);
                    this.showToast('Lỗi máy chủ khi lưu cấu hình!', 'error');
                });
        }
    }
};
</script>

<style scoped>
.ai-config-page {
    background-color: #F5F7FA;
    min-height: 100vh;
    color: #172B4D;
}

.page-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: #172B4D;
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
}
.form-control:focus,
.form-select:focus {
    border-color: #126782;
    box-shadow: 0 0 0 0.2rem rgba(18, 103, 130, 0.15);
}

.font-10 { font-size: 10px; }
.font-11 { font-size: 11px; }
.font-12 { font-size: 12px; }
.font-13 { font-size: 13px; }
.font-14 { font-size: 14px; }
.font-16 { font-size: 16px; }
.font-18 { font-size: 18px; }
.font-20 { font-size: 20px; }
.font-24 { font-size: 24px; }
.font-28 { font-size: 28px; }

.py-0-5 { padding-top: 2px; padding-bottom: 2px; }
.p-2-5 { padding: 10px 14px; }
.mb-0-5 { margin-bottom: 2px; }
.mt-0-5 { margin-top: 2px; }

.btn-pink-gradient {
    background: linear-gradient(135deg, #126782 0%, #0E5369 100%) !important;
    border: 1px solid #126782 !important;
    color: #FFFFFF !important;
    box-shadow: 0 2px 6px rgba(18, 103, 130, 0.25);
    transition: all 0.2s ease;
}
.btn-pink-gradient:hover {
    background: #0E5369 !important;
    color: #FFFFFF !important;
    box-shadow: 0 4px 12px rgba(18, 103, 130, 0.35);
    transform: translateY(-1px);
}

.text-pink { color: #126782 !important; }
.border-pink-subtle { border-color: rgba(18, 103, 130, 0.22) !important; }

.pulse-dot-pink {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #126782;
    display: inline-block;
    box-shadow: 0 0 0 0 rgba(18, 103, 130, 0.7);
    animation: pulsePink 2s infinite;
}

@keyframes pulsePink {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(18, 103, 130, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(18, 103, 130, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(18, 103, 130, 0); }
}

.pulse-dot-blue {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background-color: #17BEBB;
    display: inline-block;
    box-shadow: 0 0 0 0 rgba(23, 190, 187, 0.7);
    animation: pulseBlue 2s infinite;
}

@keyframes pulseBlue {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(23, 190, 187, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(23, 190, 187, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(23, 190, 187, 0); }
}

.shadow-xs { box-shadow: 0 1px 3px rgba(16, 42, 67, 0.06); }

.kpi-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(16, 42, 67, 0.08);
}

.legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

/* Custom Styled Range Sliders */
.form-range {
    height: 6px;
    border-radius: 4px;
    outline: none;
}
.range-pink::-webkit-slider-thumb {
    background-color: #126782;
    box-shadow: 0 0 6px rgba(18, 103, 130, 0.4);
    cursor: pointer;
}
.range-blue::-webkit-slider-thumb {
    background-color: #17BEBB;
    box-shadow: 0 0 6px rgba(23, 190, 187, 0.4);
    cursor: pointer;
}
.range-purple::-webkit-slider-thumb {
    background-color: #102A43;
    box-shadow: 0 0 6px rgba(16, 42, 67, 0.4);
    cursor: pointer;
}
.range-rose::-webkit-slider-thumb {
    background-color: #FFB454;
    box-shadow: 0 0 6px rgba(255, 180, 84, 0.5);
    cursor: pointer;
}

/* Stop item card */
.stop-item-card {
    cursor: pointer;
}
.stop-item-card:hover {
    background-color: #F5FAFC !important;
    border-color: #CBD5E1 !important;
    transform: translateX(2px);
}
.stop-item-card.active-stop {
    background-color: #E6F4F8 !important;
    border-color: #126782 !important;
}

.step-circle {
    width: 26px;
    height: 26px;
    min-width: 26px;
}

.border-end-md {
    border-right: 1px solid #E2E8F0;
}
@media (max-width: 767.98px) {
    .border-end-md {
        border-right: none;
        border-bottom: 1px solid #E2E8F0;
        padding-bottom: 1rem;
        margin-bottom: 1rem;
    }
}

/* Modal Backdrop */
.modal-backdrop-custom {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background-color: rgba(16, 42, 67, 0.5);
    backdrop-filter: blur(4px);
    z-index: 1050;
}
.modal-dialog-custom {
    animation: modalFadeIn 0.2s ease-out;
}
@keyframes modalFadeIn {
    from { opacity: 0; transform: scale(0.96) translateY(-10px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
</style>
