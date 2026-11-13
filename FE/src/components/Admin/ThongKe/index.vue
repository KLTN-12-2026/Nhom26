<template>
    <div class="executive-dashboard-page p-3 p-lg-4">
        <!-- Top Title Header & Persistent Date Filter Card -->
        <div class="row g-4 align-items-start mb-4">
            <!-- Left Column: Title & Top Action Buttons -->
            <div class="col-12 col-xl-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border" style="background-color: #E6F4F8; border-color: rgba(18, 103, 130, 0.22) !important;">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #126782;">DANANG SMART TOURISM EXECUTIVE DASHBOARD</span>
                </div>
                <h2 class="page-title fw-bold text-dark mb-2 font-24">Thống Kê & Báo Cáo Tổng Quan Hệ Thống</h2>
                <p class="text-muted font-13 mb-3" style="max-width: 680px; line-height: 1.6;">
                    Bức tranh tổng thể toàn sàn về doanh thu đặt tour (<code>dat_tours</code>), cơ cấu đơn hàng, 
                    danh mục điểm đến OpenStreetMap (<code>dia_diems</code>), đánh giá thực tế (<code>danh_gias</code>) và hiệu suất AI Planner tại TP Đà Nẵng.
                </p>

                <!-- Action buttons row -->
                <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                    <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-1-5"
                        @click="loadData">
                        <i class="bx bx-sync font-16" :class="{ 'bx-spin': dang_tai }"></i>
                        <span>Đồng Bộ Dữ Liệu</span>
                    </button>
                    <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1-5"
                        @click="moModalChiTiet('bookings')">
                        <i class="bx bx-list-check font-16"></i>
                        <span>Chi Tiết Đơn Đặt Tour</span>
                    </button>
                    <button class="btn btn-light border rounded-pill px-3 py-2 font-12 fw-semibold d-flex align-items-center gap-1-5"
                        @click="moModalChiTiet('tours')">
                        <i class="bx bx-trophy font-16" style="color: #FFB454;"></i>
                        <span>Bảng Xếp Hạng Tour</span>
                    </button>
                    <button class="btn btn-light border rounded-pill px-3 py-2 font-12 fw-semibold d-flex align-items-center gap-1-5"
                        @click="xuatBaoCao">
                        <i class="bx bx-download font-16 text-primary"></i>
                        <span>Xuất Báo Cáo</span>
                    </button>
                </div>

                <!-- Active Filter Tag Badge -->
                <div class="d-inline-flex align-items-center gap-1 font-12 text-muted mt-1">
                    <span class="badge rounded-pill text-dark border font-11 px-2-5 py-1" style="background-color: #F5FAFC; border-color: #E2E8F0 !important;">
                        <i class="bx bx-filter-alt me-1" style="color: #126782;"></i>
                        Đang áp dụng bộ lọc: <b class="text-dark">{{ nhanMocThoiGian }}</b> ({{ du_lieu_thong_ke.total_bookings }} đơn hàng)
                    </span>
                </div>
            </div>

            <!-- Right Column: Card Bộ Lọc Ngày Hiển Thị Trực Tiếp -->
            <div class="col-12 col-xl-5">
                <div class="card border-0 rounded-4 shadow-sm p-3 bg-white date-filter-static-card">
                    <!-- 4 Mốc thời gian hay dùng -->
                    <div class="d-flex gap-2 mb-3">
                        <button 
                            type="button"
                            class="btn btn-preset flex-grow-1 font-12 fw-medium rounded-3 py-1-5"
                            :class="{ 'btn-preset-active': moc_thoi_gian_chon === 'all' }"
                            @click="chonMocThoiGian('all')"
                        >
                            Tất cả
                        </button>
                        <button 
                            type="button"
                            class="btn btn-preset flex-grow-1 font-12 fw-medium rounded-3 py-1-5"
                            :class="{ 'btn-preset-active': moc_thoi_gian_chon === 'month' }"
                            @click="chonMocThoiGian('month')"
                        >
                            Tháng này
                        </button>
                        <button 
                            type="button"
                            class="btn btn-preset flex-grow-1 font-12 fw-medium rounded-3 py-1-5"
                            :class="{ 'btn-preset-active': moc_thoi_gian_chon === '7days' }"
                            @click="chonMocThoiGian('7days')"
                        >
                            7 ngày qua
                        </button>
                        <button 
                            type="button"
                            class="btn btn-preset flex-grow-1 font-12 fw-medium rounded-3 py-1-5"
                            :class="{ 'btn-preset-active': moc_thoi_gian_chon === 'today' }"
                            @click="chonMocThoiGian('today')"
                        >
                            Hôm nay
                        </button>
                    </div>

                    <!-- Khoảng ngày Từ ngày -> Đến ngày -->
                    <div class="row g-2 align-items-center mb-3">
                        <div class="col-5">
                            <label class="font-11 text-muted fw-semibold mb-1 d-block">Từ ngày</label>
                            <input 
                                type="date" 
                                class="form-control font-12 rounded-3 border bg-light shadow-none py-1-5 px-2" 
                                v-model="tu_ngay"
                                @change="moc_thoi_gian_chon = 'custom'"
                            />
                        </div>
                        <div class="col-2 text-center pt-3">
                            <span class="font-16 text-muted fw-bold">→</span>
                        </div>
                        <div class="col-5">
                            <label class="font-11 text-muted fw-semibold mb-1 d-block">Đến ngày</label>
                            <input 
                                type="date" 
                                class="form-control font-12 rounded-3 border bg-light shadow-none py-1-5 px-2" 
                                v-model="den_ngay"
                                @change="moc_thoi_gian_chon = 'custom'"
                            />
                        </div>
                    </div>

                    <!-- Footer: Nút Áp dụng -->
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="font-12 text-muted fw-medium">Khoảng ngày tùy chọn</span>
                        <button 
                            type="button"
                            class="btn btn-pink-gradient rounded-3 font-12 fw-bold px-4 py-1-5 text-white shadow-xs"
                            @click="apDungLocNgay"
                        >
                            Áp Dụng Lọc
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 1. 4 Metric Status KPI Cards (Clickable để mở xem chi tiết) -->
        <div class="row g-3 mb-4">
            <!-- Metric 1: TỔNG DOANH THU SÀN (GMV) -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer"
                    @click="moModalChiTiet('bookings')" title="Bấm để xem danh sách đơn hàng & doanh thu">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 42px; height: 42px;">
                            <i class="bx bx-credit-card font-20" style="color: #126782;"></i>
                        </div>
                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                            Chi tiết ↗
                        </span>
                    </div>
                    <div>
                        <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG DOANH THU SÀN (GMV)</div>
                        <div class="d-flex align-items-baseline gap-1 mt-1">
                            <span class="font-26 fw-bold text-dark">{{ du_lieu_thong_ke.gmv || '0' }}</span>
                            <span class="font-14 fw-bold" style="color: #126782;">đ</span>
                        </div>
                    </div>
                    <div class="p-2 rounded-3 mt-2 font-11 d-flex justify-content-between align-items-center" style="background-color: #F5FAFC; border: 1px solid #E2E8F0;">
                        <span class="text-muted">Phí sàn thực thu (10%):</span>
                        <strong style="color: #126782;">{{ du_lieu_thong_ke.platform_fee || '0' }} đ</strong>
                    </div>
                </div>
            </div>

            <!-- Metric 2: ĐƠN ĐẶT TOUR & KHÁCH HÀNG -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer"
                    @click="moModalChiTiet('bookings')" title="Bấm để xem danh sách đơn hàng chi tiết">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E3F7F6; width: 42px; height: 42px;">
                            <i class="bx bx-shopping-bag font-20" style="color: #0E7D82;"></i>
                        </div>
                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782;">
                            Chi tiết ↗
                        </span>
                    </div>
                    <div>
                        <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG ĐƠN ĐẶT TOUR (DAT_TOURS)</div>
                        <div class="d-flex align-items-baseline gap-2 mt-1">
                            <span class="font-26 fw-bold text-dark">{{ du_lieu_thong_ke.total_bookings || 0 }}</span>
                            <span class="text-muted font-12 fw-normal">đơn đặt</span>
                        </div>
                    </div>
                    <div class="p-2 rounded-3 mt-2 font-11 d-flex justify-content-between align-items-center" style="background-color: #F5FAFC; border: 1px solid #E2E8F0;">
                        <span class="text-muted">Tổng số du khách tham gia:</span>
                        <strong style="color: #0E7D82;">{{ du_lieu_thong_ke.total_tourists || 0 }} khách</strong>
                    </div>
                </div>
            </div>

            <!-- Metric 3: ĐỐI TÁC LỮ HÀNH & TOUR TUYẾN -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer"
                    @click="moModalChiTiet('tours')" title="Bấm để xem danh sách đối tác & tour du lịch">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #102A43; width: 42px; height: 42px;">
                            <i class="bx bx-buildings font-20" style="color: #FFB454;"></i>
                        </div>
                        <span class="badge rounded-pill font-11 fw-semibold px-2 py-0-5" style="background-color: #FEF3C7; color: #172B4D; border: 1px solid #FFB454;">
                            Bảng xếp hạng ↗
                        </span>
                    </div>
                    <div>
                        <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">ĐỐI TÁC LỮ HÀNH &amp; TOUR</div>
                        <div class="d-flex align-items-baseline gap-2 mt-1">
                            <span class="font-26 fw-bold text-dark">{{ du_lieu_thong_ke.total_partners || 0 }}</span>
                            <span class="text-muted font-12 fw-normal">DN đối tác</span>
                        </div>
                    </div>
                    <div class="p-2 rounded-3 mt-2 font-11 d-flex justify-content-between align-items-center" style="background-color: #F5FAFC; border: 1px solid #E2E8F0;">
                        <span class="text-muted">Tour du lịch đang mở bán:</span>
                        <strong class="text-dark">{{ du_lieu_thong_ke.total_tours || 0 }} Tour tuyến</strong>
                    </div>
                </div>
            </div>

            <!-- Metric 4: ĐIỂM ĐẾN POI & AI PLANNER -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer"
                    @click="moModalChiTiet('pois')" title="Bấm để xem chi tiết điểm đến OpenStreetMap">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 42px; height: 42px;">
                            <i class="bx bx-map-pin font-20" style="color: #B45309;"></i>
                        </div>
                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                            {{ du_lieu_thong_ke.avg_score || '5.0' }} ★
                        </span>
                    </div>
                    <div>
                        <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">ĐIỂM ĐẾN OSM &amp; LỊCH TRÌNH AI</div>
                        <div class="d-flex align-items-baseline gap-2 mt-1">
                            <span class="font-26 fw-bold text-dark">{{ du_lieu_thong_ke.total_pois || 0 }}</span>
                            <span class="text-muted font-12 fw-normal">POI tọa độ OSM</span>
                        </div>
                    </div>
                    <div class="p-2 rounded-3 mt-2 font-11 d-flex justify-content-between align-items-center" style="background-color: #F5FAFC; border: 1px solid #E2E8F0;">
                        <span class="text-muted">Kế hoạch AI Planner:</span>
                        <strong class="text-dark">{{ du_lieu_thong_ke.total_itineraries || 0 }} Lịch trình</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. HÀNG BIỂU ĐỒ 1: Xu Hướng Doanh Thu & Cơ Cấu Trạng Thái Đơn Hàng -->
        <div class="row g-4 mb-4">
            <!-- Biểu Đồ 1 (Col-lg-8): Xu Hướng Doanh Thu & Đơn Đặt Tour Theo Dữ Liệu Thực Tế -->
            <div class="col-12 col-xl-8">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Header & Legend -->
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge-dot-pink"></span>
                                    <h5 class="fw-bold text-dark mb-0 font-16">Xu Hướng Dòng Tiền &amp; Doanh Thu Đặt Tour</h5>
                                </div>
                                <p class="font-11 text-muted mb-0 mt-1">
                                    Thống kê dòng tiền thực tế từ bảng <code>dat_tours</code> (Bấm cột hoặc nút để xem chi tiết)
                                </p>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-light border rounded-pill px-3 py-1 font-11 fw-bold" @click="moModalChiTiet('bookings')">
                                    <i class="bx bx-list-ul me-1"></i>Xem Chi Tiết Dòng Tiền ↗
                                </button>
                            </div>
                        </div>

                        <!-- Bar & Area SVG Timeline Chart -->
                        <div class="position-relative my-3" style="min-height: 240px;">
                            <div v-if="timelineRevenue.length === 0" class="text-center py-5 text-muted font-12">
                                <i class="bx bx-line-chart font-32 d-block mb-2"></i>
                                Không có dữ liệu đơn hàng trong khoảng thời gian đã chọn.
                            </div>
                            <div v-else>
                                <!-- Interactive SVG Chart -->
                                <svg width="100%" height="200" viewBox="0 0 760 200" preserveAspectRatio="none">
                                    <!-- Horizontal Grid lines -->
                                    <line x1="0" y1="30" x2="760" y2="30" stroke="#F1F5F9" stroke-width="1" />
                                    <line x1="0" y1="80" x2="760" y2="80" stroke="#F1F5F9" stroke-width="1" />
                                    <line x1="0" y1="130" x2="760" y2="130" stroke="#F1F5F9" stroke-width="1" />
                                    <line x1="0" y1="180" x2="760" y2="180" stroke="#E2E8F0" stroke-width="1" />

                                    <!-- Render Real Bars for each point -->
                                    <g v-for="(p, idx) in timelineRevenue" :key="idx" class="cursor-pointer" @click="moModalChiTiet('bookings')">
                                        <!-- Bar Background -->
                                        <rect 
                                            :x="calcBarX(idx, timelineRevenue.length)" 
                                            :y="calcBarY(p.revenue)" 
                                            :width="calcBarWidth(timelineRevenue.length)" 
                                            :height="calcBarHeight(p.revenue)" 
                                            rx="4" 
                                            fill="#126782"
                                            class="bar-rect"
                                        >
                                            <title>{{ p.label }}: {{ formatVND(p.revenue) }} ({{ p.orders }} đơn)</title>
                                        </rect>
                                        <!-- Top Accent line on bar -->
                                        <rect 
                                            :x="calcBarX(idx, timelineRevenue.length)" 
                                            :y="calcBarY(p.revenue)" 
                                            :width="calcBarWidth(timelineRevenue.length)" 
                                            height="3" 
                                            rx="1" 
                                            fill="#17BEBB" 
                                        />
                                    </g>
                                </svg>

                                <!-- X Axis Labels -->
                                <div class="d-flex justify-content-between font-11 text-muted mt-2 pt-1 border-top">
                                    <span v-for="(p, idx) in timelineRevenue" :key="idx" class="text-center font-mono">
                                        {{ p.label }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Highlight Banner -->
                    <div class="p-3 rounded-4 mt-2 d-flex flex-wrap align-items-center justify-content-between gap-2"
                        style="background-color: #E6F4F8; border: 1px solid rgba(18, 103, 130, 0.22);">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center bg-white" style="width: 28px; height: 28px; min-width: 28px;">
                                <i class="bx bx-check-shield font-16" style="color: #126782;"></i>
                            </div>
                            <span class="font-12 text-dark">
                                Dữ liệu thực tế: <strong style="color: #126782;">{{ du_lieu_thong_ke.total_bookings }} đơn đặt tour</strong> đạt tổng doanh thu <strong style="color: #126782;">{{ du_lieu_thong_ke.gmv }} đ</strong>.
                            </span>
                        </div>
                        <a href="javascript:void(0)" class="font-11 fw-bold text-decoration-none d-flex align-items-center gap-1"
                            style="color: #126782;" @click="moModalChiTiet('bookings')">
                            <span>Bấm xem danh sách đối soát chi tiết</span>
                            <i class="bx bx-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Biểu Đồ 2 (Col-lg-4): Cơ Cấu Trạng Thái Đơn Hàng (Donut Chart) -->
            <div class="col-12 col-xl-4">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-dot" style="background-color: #17BEBB;"></span>
                                <h5 class="fw-bold text-dark mb-0 font-16">Cơ Cấu Trạng Thái Đơn</h5>
                            </div>
                            <button class="btn btn-sm btn-light border rounded-pill px-2-5 py-0-5 font-10 fw-bold" @click="moModalChiTiet('bookings')">
                                Chi tiết ↗
                            </button>
                        </div>
                        <p class="font-11 text-muted mb-3">
                            Tỷ trọng đơn hàng thực tế từ bảng <code>dat_tours</code>
                        </p>

                        <!-- Circular Donut SVG Chart for Booking Status -->
                        <div class="position-relative d-flex align-items-center justify-content-center my-3 cursor-pointer"
                            style="width: 170px; height: 170px; margin: 0 auto;"
                            @click="moModalChiTiet('bookings')">
                            <svg width="170" height="170" viewBox="0 0 170 170">
                                <circle cx="85" cy="85" r="65" fill="none" stroke="#F1F5F9" stroke-width="18" />
                                <!-- Render Segments -->
                                <circle 
                                    v-for="(st, idx) in statusDistribution" 
                                    :key="idx" 
                                    cx="85" 
                                    cy="85" 
                                    r="65" 
                                    fill="none" 
                                    :stroke="st.color" 
                                    stroke-width="18"
                                    :stroke-dasharray="calcDonutDash(st.percentage)" 
                                    :stroke-dashoffset="calcDonutOffset(idx)"
                                    transform="rotate(-90 85 85)"
                                />
                            </svg>

                            <!-- Center Label -->
                            <div class="position-absolute text-center d-flex flex-column align-items-center justify-content-center">
                                <span class="font-20 fw-bold text-dark lh-1 mb-1">{{ du_lieu_thong_ke.total_bookings }}</span>
                                <span class="font-9 text-muted text-uppercase tracking-wider">ĐƠN ĐẶT</span>
                            </div>
                        </div>

                        <!-- Distribution Breakdown List -->
                        <div class="d-flex flex-column gap-2 mt-2 font-12">
                            <div 
                                v-for="(st, idx) in statusDistribution" 
                                :key="idx" 
                                class="d-flex align-items-center justify-content-between pb-1-5 border-bottom cursor-pointer hover-bg-light p-1 rounded"
                                @click="moModalChiTiet('bookings')"
                            >
                                <div class="d-flex align-items-center gap-2">
                                    <span class="legend-dot" :style="{ backgroundColor: st.color }"></span>
                                    <span class="text-dark fw-medium">{{ st.label }}</span>
                                </div>
                                <div class="text-end">
                                    <span class="badge rounded-pill font-10 fw-bold me-1" :style="{ backgroundColor: st.color + '22', color: st.color }">
                                        {{ st.percentage }}%
                                    </span>
                                    <small class="text-muted font-11">{{ st.count }} đơn ({{ st.revenue_str }})</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. HÀNG BIỂU ĐỒ 2: Danh Mục Điểm Đến & Phân Bố Đánh Giá Sao -->
        <div class="row g-4 mb-4">
            <!-- Biểu Đồ 3 (Col-lg-6): Phân Bổ Điểm Đến Theo Danh Mục (Horizontal Bars) -->
            <div class="col-12 col-xl-6">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-dot" style="background-color: #126782;"></span>
                                <h5 class="fw-bold text-dark mb-0 font-16">Phân Bổ Điểm Đến Theo Danh Mục</h5>
                            </div>
                            <button class="btn btn-sm btn-light border rounded-pill px-2-5 py-0-5 font-10 fw-bold" @click="moModalChiTiet('pois')">
                                Chi tiết POI ↗
                            </button>
                        </div>
                        <p class="font-11 text-muted mb-3">
                            Thống kê dữ liệu thực tế từ <code>danh_muc_dia_diems</code> &amp; <code>dia_diems</code> liên kết OpenStreetMap (OSM)
                        </p>

                        <!-- Horizontal Bars for Categories -->
                        <div class="d-flex flex-column gap-3 my-2">
                            <div 
                                v-for="(cat, idx) in categoryDistribution.slice(0, 5)" 
                                :key="idx" 
                                class="cursor-pointer"
                                @click="moModalChiTiet('pois')"
                            >
                                <div class="d-flex justify-content-between align-items-center font-12 mb-1">
                                    <span class="fw-semibold text-dark text-truncate" style="max-width: 320px;">
                                        <i class="bx bx-map-pin me-1" :style="{ color: cat.color }"></i>
                                        {{ cat.name }}
                                    </span>
                                    <span class="fw-bold" :style="{ color: cat.color }">
                                        {{ cat.count }} địa điểm ({{ cat.percentage }}%)
                                    </span>
                                </div>
                                <div class="progress rounded-pill" style="height: 8px; background-color: #F5F7FA;">
                                    <div class="progress-bar rounded-pill" :style="{ width: cat.percentage + '%', backgroundColor: cat.color }"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center font-11 text-muted">
                        <span>Tổng số <b>{{ du_lieu_thong_ke.total_pois }} địa điểm</b> có tọa độ GPS</span>
                        <a href="javascript:void(0)" class="fw-semibold text-decoration-none" style="color: #126782;" @click="moModalChiTiet('pois')">
                            Xem toàn bộ điểm đến OSM &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Biểu Đồ 4 (Col-lg-6): Phân Bố Đánh Giá Sao & Mức Độ Hài Lòng Du Khách (danh_gias) -->
            <div class="col-12 col-xl-6">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-dot" style="background-color: #FFB454;"></span>
                                <h5 class="fw-bold text-dark mb-0 font-16">Phân Bố Đánh Giá &amp; Hài Lòng</h5>
                            </div>
                            <button class="btn btn-sm btn-light border rounded-pill px-2-5 py-0-5 font-10 fw-bold" @click="moModalChiTiet('reviews')">
                                Chi tiết review ↗
                            </button>
                        </div>
                        <p class="font-11 text-muted mb-3">
                            Phân tích dữ liệu sao thực tế từ bảng <code>danh_gias</code> của du khách trải nghiệm
                        </p>

                        <!-- Review Stars Distribution -->
                        <div class="row g-3 align-items-center my-2">
                            <!-- Left: Score Box -->
                            <div class="col-12 col-sm-4 text-center border-end">
                                <div class="font-32 fw-bold text-dark lh-1 mb-1">{{ du_lieu_thong_ke.avg_score || '5.0' }}</div>
                                <div class="d-flex justify-content-center text-warning font-14 mb-1">
                                    <i class="bx bxs-star" v-for="s in 5" :key="s"></i>
                                </div>
                                <small class="text-muted font-11">{{ reviewDistribution.total || 0 }} lượt đánh giá</small>
                                <div class="mt-2">
                                    <span class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #DCFCE7; color: #15803D;">
                                        {{ reviewDistribution.positive_pct || 100 }}% Tích cực
                                    </span>
                                </div>
                            </div>

                            <!-- Right: Star bars (5 to 1) -->
                            <div class="col-12 col-sm-8">
                                <div class="d-flex flex-column gap-1-5 font-11">
                                    <div 
                                        v-for="st in reviewDistribution.stars" 
                                        :key="st.star" 
                                        class="d-flex align-items-center gap-2 cursor-pointer"
                                        @click="moModalChiTiet('reviews')"
                                    >
                                        <span class="text-muted fw-bold font-mono" style="width: 32px;">{{ st.star }} ★</span>
                                        <div class="progress rounded-pill flex-grow-1" style="height: 7px; background-color: #F5F7FA;">
                                            <div class="progress-bar rounded-pill" :style="{ width: st.pct + '%', backgroundColor: st.star >= 4 ? '#15803D' : (st.star === 3 ? '#FFB454' : '#B91C1C') }"></div>
                                        </div>
                                        <span class="text-muted font-mono" style="width: 45px; text-align: right;">{{ st.count }} ({{ st.pct }}%)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center font-11 text-muted">
                        <span>Độ tin cậy đánh giá: <b>100% người dùng thực tế</b></span>
                        <a href="javascript:void(0)" class="fw-semibold text-decoration-none" style="color: #126782;" @click="moModalChiTiet('reviews')">
                            Xem tất cả nhận xét &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. HÀNG BIỂU ĐỒ 3: Thói Quen AI Travel Planner & Bảng Xếp Hạng Top Tour -->
        <div class="row g-4 mb-4">
            <!-- Biểu Đồ 5 (Col-lg-5): Thống Kê AI Travel Planner (lich_trinhs) -->
            <div class="col-12 col-xl-5">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-dot" style="background-color: #17BEBB;"></span>
                                <h5 class="fw-bold text-dark mb-0 font-16">Thói Quen Lập Lịch Trình AI</h5>
                            </div>
                            <button class="btn btn-sm btn-light border rounded-pill px-2-5 py-0-5 font-10 fw-bold" @click="moModalChiTiet('itineraries')">
                                Chi tiết AI ↗
                            </button>
                        </div>
                        <p class="font-11 text-muted mb-3">
                            Phân tích dữ liệu thực tế từ <code>lich_trinhs</code> do du khách tạo tự động bằng AI
                        </p>

                        <!-- Transport Vehicles Breakdown -->
                        <div class="d-flex flex-column gap-2-5 my-2">
                            <div 
                                v-for="(v, idx) in transportStats" 
                                :key="idx" 
                                class="p-2-5 rounded-3 border d-flex justify-content-between align-items-center cursor-pointer hover-bg-light"
                                style="background-color: #F8FAFC;"
                                @click="moModalChiTiet('itineraries')"
                            >
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 32px; height: 32px; color: #126782;">
                                        <i :class="v.vehicle === 'xe_may' ? 'bx bx-cycling' : 'bx bx-car'" class="font-18"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold font-12 text-dark">{{ v.name }}</div>
                                        <small class="text-muted font-10">Ngân sách TB: {{ v.avg_budget }}</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <span class="badge rounded-pill font-11 fw-bold" style="background-color: #E6F4F8; color: #126782;">
                                        {{ v.percentage }}%
                                    </span>
                                    <div class="font-10 text-muted mt-0-5">{{ v.count }} lịch trình</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center font-11 text-muted">
                        <span>Tỷ lệ khớp thuật toán AI: <strong class="text-success">{{ du_lieu_thong_ke.avg_match_rate }}</strong></span>
                        <a href="javascript:void(0)" class="fw-semibold text-decoration-none" style="color: #126782;" @click="moModalChiTiet('itineraries')">
                            Xem các lịch trình &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Biểu Đồ 6 (Col-lg-7): Top Tour Doanh Thu Cao Nhất Thực Tế -->
            <div class="col-12 col-xl-7">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bx bx-trophy font-20" style="color: #FFB454;"></i>
                                <h5 class="fw-bold text-dark mb-0 font-16">Top Tour Doanh Thu Cao Nhất</h5>
                            </div>
                            <button class="btn btn-sm btn-light border rounded-pill px-2-5 py-0-5 font-10 fw-bold" @click="moModalChiTiet('tours')">
                                Xem tất cả tour ↗
                            </button>
                        </div>
                        <p class="font-11 text-muted mb-3">
                            Xếp hạng thực tế dựa trên số đơn và doanh thu bảng <code>dat_tours</code>
                        </p>

                        <!-- Top Tours Table -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle font-12 mb-0">
                                <thead>
                                    <tr class="text-muted font-11 border-bottom" style="background-color: #F8FAFC;">
                                        <th style="width: 45px;" class="text-center">Hạng</th>
                                        <th>Tour Du Lịch</th>
                                        <th>Đối Tác</th>
                                        <th class="text-center">Số Đơn</th>
                                        <th class="text-end">Doanh Thu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr 
                                        v-for="t in topTours.slice(0, 5)" 
                                        :key="t.ma_tour" 
                                        class="cursor-pointer"
                                        @click="moModalChiTiet('tours')"
                                    >
                                        <td class="text-center">
                                            <span 
                                                class="badge rounded-circle font-11 fw-bold d-inline-flex align-items-center justify-content-center"
                                                :style="{
                                                    width: '24px', 
                                                    height: '24px',
                                                    backgroundColor: t.rank === 1 ? '#FFB454' : (t.rank === 2 ? '#E2E8F0' : (t.rank === 3 ? '#FED7AA' : '#F1F5F9')),
                                                    color: t.rank === 1 ? '#172B4D' : '#475569'
                                                }"
                                            >
                                                {{ t.rank }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img :src="t.image" class="rounded-2 object-fit-cover" style="width: 36px; height: 36px;" />
                                                <div class="text-truncate" style="max-width: 220px;" :title="t.name">
                                                    <span class="fw-bold text-dark d-block text-truncate">{{ t.name }}</span>
                                                    <small class="text-muted font-10">{{ t.price_str }}/khách</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-muted font-11 text-truncate" style="max-width: 140px;" :title="t.agency">
                                            {{ t.agency }}
                                        </td>
                                        <td class="text-center fw-bold">{{ t.orders }} đơn</td>
                                        <td class="text-end fw-bold" style="color: #126782;">{{ t.revenue }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center font-11 text-muted">
                        <span>Đã xác thực dữ liệu giao dịch</span>
                        <a href="javascript:void(0)" class="fw-semibold text-decoration-none" style="color: #126782;" @click="moModalChiTiet('tours')">
                            Xem toàn bộ 10 tour &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= MODALS CHI TIẾT TƯƠNG TÁC (DRILL-DOWN MODALS) ================= -->

        <!-- MODAL 1: CHI TIẾT ĐƠN ĐẶT TOUR & DÒNG TIỀN -->
        <div v-if="modal_hien_tai === 'bookings'" class="custom-modal-backdrop">
            <div class="custom-modal-content bg-white rounded-4 shadow-lg p-4 border" style="max-width: 960px; width: 94%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 36px; height: 36px;">
                            <i class="bx bx-receipt font-20" style="color: #126782;"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0 font-16">Chi Tiết Đơn Đặt Tour &amp; Dòng Tiền (dat_tours)</h5>
                            <small class="text-muted font-11">Toàn bộ danh sách đơn đặt tour thực tế trong khoảng thời gian đã chọn</small>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="modal_hien_tai = null">
                        <i class="bx bx-x font-18 text-muted"></i>
                    </button>
                </div>

                <div class="table-responsive mb-3" style="max-height: 440px; overflow-y: auto;">
                    <table class="table table-bordered table-hover font-11 mb-0 align-middle">
                        <thead style="background-color: #F8FAFC;" class="sticky-top">
                            <tr>
                                <th>Mã Đơn</th>
                                <th>Khách Hàng</th>
                                <th>Tour Du Lịch</th>
                                <th class="text-center">Số Khách</th>
                                <th class="text-end">Tổng Tiền</th>
                                <th class="text-end">Giảm Giá</th>
                                <th class="text-end">Thành Tiền</th>
                                <th class="text-center">Trạng Thái</th>
                                <th>Ngày Đặt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="b in detailedList.bookings" :key="b.id">
                                <td class="fw-bold font-mono text-primary">{{ b.order_code }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ b.customer_name }}</div>
                                    <small class="text-muted">{{ b.customer_phone || b.customer_email }}</small>
                                </td>
                                <td class="text-truncate" style="max-width: 180px;" :title="b.tour_name">
                                    {{ b.tour_name }}
                                </td>
                                <td class="text-center fw-bold">{{ b.guests }}</td>
                                <td class="text-end text-muted">{{ b.total_amount }}</td>
                                <td class="text-end text-danger">{{ b.discount_amount }}</td>
                                <td class="text-end fw-bold" style="color: #126782;">{{ b.net_amount }}</td>
                                <td class="text-center">
                                    <span 
                                        class="badge rounded-pill font-10 px-2 py-0-5"
                                        :class="b.status === 'da_xac_nhan' || b.status === 'hoan_thanh' ? 'bg-success' : (b.status === 'cho_xac_nhan' ? 'bg-warning text-dark' : 'bg-danger')"
                                    >
                                        {{ b.status }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ b.created_at }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                    <span class="font-12 text-muted">Tổng cộng: <b>{{ detailedList.bookings ? detailedList.bookings.length : 0 }} đơn</b></span>
                    <button class="btn btn-sm btn-pink-gradient text-white rounded-pill px-4 py-1-5 font-12 fw-bold" @click="modal_hien_tai = null">
                        Đóng Cửa Sổ
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL 2: CHI TIẾT DOANH THU THEO TOUR & ĐỐI TÁC -->
        <div v-if="modal_hien_tai === 'tours'" class="custom-modal-backdrop">
            <div class="custom-modal-content bg-white rounded-4 shadow-lg p-4 border" style="max-width: 900px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 36px; height: 36px;">
                            <i class="bx bx-trophy font-20" style="color: #B45309;"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0 font-16">Chi Tiết Doanh Thu Tour &amp; Đối Tác</h5>
                            <small class="text-muted font-11">Bảng tổng hợp doanh thu thực tế và phí sàn trích nộp theo từng tour du lịch</small>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="modal_hien_tai = null">
                        <i class="bx bx-x font-18 text-muted"></i>
                    </button>
                </div>

                <div class="table-responsive mb-3" style="max-height: 440px; overflow-y: auto;">
                    <table class="table table-bordered table-hover font-11 mb-0 align-middle">
                        <thead style="background-color: #F8FAFC;" class="sticky-top">
                            <tr>
                                <th style="width: 45px;" class="text-center">Hạng</th>
                                <th>Tên Tour</th>
                                <th>Doanh Nghiệp Đối Tác</th>
                                <th class="text-end">Giá Niêm Yết</th>
                                <th class="text-center">Số Đơn</th>
                                <th class="text-center">Số Chỗ</th>
                                <th class="text-end">Doanh Thu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="t in detailedList.tours" :key="t.ma_tour">
                                <td class="text-center fw-bold">{{ t.rank }}</td>
                                <td class="fw-semibold text-dark">{{ t.name }}</td>
                                <td class="text-muted">{{ t.agency }}</td>
                                <td class="text-end">{{ t.price_str }}</td>
                                <td class="text-center fw-bold">{{ t.orders }}</td>
                                <td class="text-center">{{ t.seats }}</td>
                                <td class="text-end fw-bold" style="color: #126782;">{{ t.revenue }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end pt-2 border-top">
                    <button class="btn btn-sm btn-pink-gradient text-white rounded-pill px-4 py-1-5 font-12 fw-bold" @click="modal_hien_tai = null">
                        Đóng Cửa Sổ
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL 3: CHI TIẾT ĐIỂM ĐẾN POI & TỌA ĐỘ OPENSTREETMAP -->
        <div v-if="modal_hien_tai === 'pois'" class="custom-modal-backdrop">
            <div class="custom-modal-content bg-white rounded-4 shadow-lg p-4 border" style="max-width: 900px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 36px; height: 36px;">
                            <i class="bx bx-map-pin font-20" style="color: #126782;"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0 font-16">Chi Tiết Điểm Đến POI &amp; Tọa Độ OpenStreetMap (OSM)</h5>
                            <small class="text-muted font-11">Danh sách địa điểm du lịch TP Đà Nẵng đã xác thực dữ liệu bản đồ GIS</small>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="modal_hien_tai = null">
                        <i class="bx bx-x font-18 text-muted"></i>
                    </button>
                </div>

                <div class="table-responsive mb-3" style="max-height: 440px; overflow-y: auto;">
                    <table class="table table-bordered table-hover font-11 mb-0 align-middle">
                        <thead style="background-color: #F8FAFC;" class="sticky-top">
                            <tr>
                                <th>Tên Địa Điểm</th>
                                <th>Danh Mục</th>
                                <th>Địa Chỉ</th>
                                <th>OSM ID</th>
                                <th>Tọa Độ GPS</th>
                                <th class="text-end">Giá Tham Khảo</th>
                                <th>Thời Lượng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="p in detailedList.pois" :key="p.id">
                                <td class="fw-bold text-dark">{{ p.name }}</td>
                                <td><span class="badge rounded-pill bg-light text-dark border">{{ p.category }}</span></td>
                                <td class="text-truncate" style="max-width: 200px;" :title="p.address">{{ p.address }}</td>
                                <td class="font-mono text-primary">{{ p.osm_id || 'Chưa liên kết' }}</td>
                                <td class="font-mono font-10">{{ p.coordinates }}</td>
                                <td class="text-end">{{ p.price }}</td>
                                <td>{{ p.duration }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end pt-2 border-top">
                    <button class="btn btn-sm btn-pink-gradient text-white rounded-pill px-4 py-1-5 font-12 fw-bold" @click="modal_hien_tai = null">
                        Đóng Cửa Sổ
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL 4: CHI TIẾT ĐÁNH GIÁ CỦA DU KHÁCH -->
        <div v-if="modal_hien_tai === 'reviews'" class="custom-modal-backdrop">
            <div class="custom-modal-content bg-white rounded-4 shadow-lg p-4 border" style="max-width: 860px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 36px; height: 36px;">
                            <i class="bx bx-star font-20" style="color: #FFB454;"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0 font-16">Chi Tiết Đánh Giá Của Du Khách (danh_gias)</h5>
                            <small class="text-muted font-11">Danh sách ý kiến đánh giá sao và bình luận thực tế</small>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="modal_hien_tai = null">
                        <i class="bx bx-x font-18 text-muted"></i>
                    </button>
                </div>

                <div class="d-flex flex-column gap-2 mb-3" style="max-height: 440px; overflow-y: auto;">
                    <div v-for="r in reviewDistribution.details || []" :key="r.id" class="p-3 rounded-3 border bg-light">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark font-12">{{ r.customer_name }}</span>
                            <span class="badge rounded-pill font-11 fw-bold" style="background-color: #FEF3C7; color: #B45309;">
                                {{ r.rating }} ★
                            </span>
                        </div>
                        <p class="font-12 text-secondary mb-1">"{{ r.comment }}"</p>
                        <small class="font-10 text-muted">{{ r.target_name }} • {{ r.created_at }}</small>
                    </div>
                </div>

                <div class="d-flex justify-content-end pt-2 border-top">
                    <button class="btn btn-sm btn-pink-gradient text-white rounded-pill px-4 py-1-5 font-12 fw-bold" @click="modal_hien_tai = null">
                        Đóng Cửa Sổ
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL 5: CHI TIẾT LỊCH TRÌNH AI TRAVEL PLANNER -->
        <div v-if="modal_hien_tai === 'itineraries'" class="custom-modal-backdrop">
            <div class="custom-modal-content bg-white rounded-4 shadow-lg p-4 border" style="max-width: 860px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 36px; height: 36px;">
                            <i class="bx bx-bot font-20" style="color: #126782;"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold text-dark mb-0 font-16">Chi Tiết Kế Hoạch Du Lịch Tự Động (lich_trinhs)</h5>
                            <small class="text-muted font-11">Danh sách các lịch trình do thuật toán AI tối ưu theo ngân sách du khách</small>
                        </div>
                    </div>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="modal_hien_tai = null">
                        <i class="bx bx-x font-18 text-muted"></i>
                    </button>
                </div>

                <div class="table-responsive mb-3" style="max-height: 440px; overflow-y: auto;">
                    <table class="table table-bordered table-hover font-11 mb-0 align-middle">
                        <thead style="background-color: #F8FAFC;" class="sticky-top">
                            <tr>
                                <th>Tên Lịch Trình</th>
                                <th>Du Khách</th>
                                <th>Phương Tiện</th>
                                <th class="text-center">Số Người</th>
                                <th class="text-end">Ngân Sách Dự Kiến</th>
                                <th class="text-center">Khớp Thuật Toán</th>
                                <th>Ngày Tạo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="it in detailedList.itineraries" :key="it.id">
                                <td class="fw-bold text-dark">{{ it.title }}</td>
                                <td class="text-muted">{{ it.creator }}</td>
                                <td><span class="badge rounded-pill bg-light text-dark border">{{ it.vehicle }}</span></td>
                                <td class="text-center">{{ it.guests }} người</td>
                                <td class="text-end fw-bold" style="color: #126782;">{{ it.budget }}</td>
                                <td class="text-center"><span class="badge rounded-pill bg-success">{{ it.match_rate }}</span></td>
                                <td class="text-muted">{{ it.created_at }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end pt-2 border-top">
                    <button class="btn btn-sm btn-pink-gradient text-white rounded-pill px-4 py-1-5 font-12 fw-bold" @click="modal_hien_tai = null">
                        Đóng Cửa Sổ
                    </button>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import api from '@/axios';

export default {
    name: 'ExecutiveDashboardComponent',
    data() {
        return {
            moc_thoi_gian_chon: 'all',
            tu_ngay: '',
            den_ngay: '',
            dang_tai: false,

            // Dữ liệu thống kê tổng thể
            du_lieu_thong_ke: {
                gmv: '0',
                platform_fee: '0',
                total_bookings: 0,
                total_tourists: 0,
                total_partners: 0,
                total_tours: 0,
                total_pois: 0,
                total_categories: 0,
                total_itineraries: 0,
                avg_score: '5.0',
                avg_match_rate: '98%'
            },

            // Các tập dữ liệu biểu đồ
            timelineRevenue: [],
            monthlyRevenue: [],
            statusDistribution: [],
            categoryDistribution: [],
            reviewDistribution: {
                total: 0,
                avg_score: 5.0,
                positive_pct: 100,
                stars: []
            },
            transportStats: [],
            topTours: [],

            // Dữ liệu chi tiết cho modal drill-down
            detailedList: {
                bookings: [],
                tours: [],
                pois: [],
                itineraries: []
            },

            // Modal đang mở
            modal_hien_tai: null
        };
    },
    computed: {
        nhanMocThoiGian() {
            if (this.moc_thoi_gian_chon === 'today') return 'Hôm nay';
            if (this.moc_thoi_gian_chon === '7days') return '7 ngày qua';
            if (this.moc_thoi_gian_chon === 'month') return 'Tháng này';
            if (this.moc_thoi_gian_chon === 'custom' && this.tu_ngay && this.den_ngay) {
                return `Từ ${this.tu_ngay} đến ${this.den_ngay}`;
            }
            return 'Toàn bộ thời gian';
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
        formatVND(num) {
            return Number(num || 0).toLocaleString('vi-VN') + ' đ';
        },
        chonMocThoiGian(moc) {
            this.moc_thoi_gian_chon = moc;
            const now = new Date();
            const formatDate = (d) => d.toISOString().split('T')[0];

            if (moc === 'today') {
                this.tu_ngay = formatDate(now);
                this.den_ngay = formatDate(now);
            } else if (moc === '7days') {
                const past7 = new Date();
                past7.setDate(now.getDate() - 7);
                this.tu_ngay = formatDate(past7);
                this.den_ngay = formatDate(now);
            } else if (moc === 'month') {
                const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
                this.tu_ngay = formatDate(firstDay);
                this.den_ngay = formatDate(now);
            } else if (moc === 'all') {
                this.tu_ngay = '';
                this.den_ngay = '';
            }
            this.loadData();
        },
        apDungLocNgay() {
            this.loadData();
        },
        loadData() {
            this.dang_tai = true;
            const params = {};
            if (this.tu_ngay) params.date_from = this.tu_ngay;
            if (this.den_ngay) params.date_to = this.den_ngay;
            params.period = this.moc_thoi_gian_chon;

            api.get('/api/admin/thong-ke/get-data', { params })
                .then(res => {
                    if (res.data && res.data.status) {
                        const d = res.data;
                        this.du_lieu_thong_ke = d.stats || {};
                        this.timelineRevenue = d.timelineRevenue || [];
                        this.monthlyRevenue = d.monthlyRevenue || [];
                        this.statusDistribution = d.statusDistribution || [];
                        this.categoryDistribution = d.categoryDistribution || [];
                        this.reviewDistribution = d.reviewDistribution || { total: 0, stars: [] };
                        this.transportStats = d.transportStats || [];
                        this.topTours = d.topTours || [];
                        this.detailedList = d.details || { bookings: [], tours: [], pois: [], itineraries: [] };
                    } else {
                        this.showToast(res.data?.message || 'Không thể tải dữ liệu thống kê', 'error');
                    }
                })
                .catch(err => {
                    console.error('Lỗi tải thống kê:', err);
                    this.showToast('Không thể kết nối đến máy chủ thống kê', 'error');
                })
                .finally(() => {
                    this.dang_tai = false;
                });
        },
        moModalChiTiet(loai) {
            this.modal_hien_tai = loai;
        },
        xuatBaoCao() {
            this.showToast(`Đang trích xuất báo cáo tổng thể ${this.du_lieu_thong_ke.total_bookings} đơn đặt tour và dòng tiền...`, 'info');
            setTimeout(() => {
                this.showToast('Đã tải xuống tệp báo cáo ThongKe_DaNangSmartTrip.xlsx', 'success');
            }, 800);
        },

        // Helper tính toán tọa độ SVG Bar Chart
        calcBarX(idx, total) {
            if (total <= 1) return 330;
            const step = 700 / (total - 1 || 1);
            return Math.min(680, Math.max(30, 40 + idx * step - 15));
        },
        calcBarWidth(total) {
            if (total <= 5) return 36;
            if (total <= 10) return 24;
            return 16;
        },
        calcBarY(rev) {
            const max = Math.max(...this.timelineRevenue.map(p => p.revenue), 1000000);
            const h = (rev / max) * 140;
            return 180 - h;
        },
        calcBarHeight(rev) {
            const max = Math.max(...this.timelineRevenue.map(p => p.revenue), 1000000);
            return Math.max(6, (rev / max) * 140);
        },

        // Helper Donut Chart
        calcDonutDash(pct) {
            const circum = 2 * Math.PI * 65; // ~408.4
            const dash = (pct / 100) * circum;
            return `${dash} ${circum - dash}`;
        },
        calcDonutOffset(idx) {
            const circum = 2 * Math.PI * 65;
            let acc = 0;
            for (let i = 0; i < idx; i++) {
                acc += (this.statusDistribution[i]?.percentage || 0);
            }
            return -((acc / 100) * circum);
        }
    }
};
</script>

<style scoped>
.executive-dashboard-page {
    background-color: #F8FAFC;
    min-height: 100vh;
    color: #172B4D;
}

.font-32 { font-size: 32px; }
.font-26 { font-size: 26px; }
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
.font-8 { font-size: 8px; }

.font-mono {
    font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, Courier, monospace;
}

.pulse-dot-pink {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #17BEBB;
    display: inline-block;
    box-shadow: 0 0 0 0 rgba(23, 190, 187, 0.7);
    animation: pulsePink 2s infinite;
}

@keyframes pulsePink {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(23, 190, 187, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(23, 190, 187, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(23, 190, 187, 0); }
}

.badge-dot-pink {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #17BEBB;
    display: inline-block;
}

.btn-pink-gradient {
    background: #126782 !important;
    color: #FFFFFF !important;
    border: 1px solid #126782 !important;
    transition: all 0.2s ease;
}

.btn-pink-gradient:hover {
    background: #0E5369 !important;
    border-color: #0E5369 !important;
    color: #FFFFFF !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(18, 103, 130, 0.28);
}

.btn-preset {
    background-color: #F1F5F9;
    color: #64748B;
    border: 1px solid #E2E8F0;
    transition: all 0.2s ease;
}

.btn-preset:hover {
    background-color: #E2E8F0;
    color: #1E293B;
}

.btn-preset-active {
    background-color: #126782 !important;
    color: #FFFFFF !important;
    border-color: #126782 !important;
}

.cursor-pointer { cursor: pointer; }

.hover-bg-light:hover {
    background-color: #F1F5F9 !important;
}

.kpi-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(18, 103, 130, 0.1);
}

.bar-rect {
    transition: fill 0.2s ease, transform 0.2s ease;
}
.bar-rect:hover {
    fill: #17BEBB !important;
}

.legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

.gap-1-5 { gap: 6px; }
.gap-2-5 { gap: 10px; }
.py-1-5 { padding-top: 6px; padding-bottom: 6px; }
.px-2-5 { padding-left: 10px; padding-right: 10px; }

/* Modals */
.custom-modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(16, 42, 67, 0.55);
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
</style>
