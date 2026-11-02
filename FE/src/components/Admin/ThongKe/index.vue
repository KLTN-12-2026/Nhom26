<template>
    <div class="executive-dashboard-page p-3 p-lg-4">
        <!-- Top Title Header & Persistent Date Filter Card (Hiển thị trực tiếp ra ngoài) -->
        <div class="row g-4 align-items-start mb-4">
            <!-- Left Column: Title & Top Action Buttons -->
            <div class="col-12 col-xl-7">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background-color: #E7E9EB; border: 1px solid rgba(36, 36, 36, 0.15);">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #242424;">DANANG SMART TOURISM EXECUTIVE DASHBOARD</span>
                </div>
                <h2 class="page-title fw-bold text-dark mb-2 font-24">Thống Kê & Báo Cáo Tổng Quan Hệ Thống</h2>
                <p class="text-muted font-13 mb-3" style="max-width: 680px; line-height: 1.6;">
                    Bức tranh tổng thể toàn sàn về doanh thu đặt tour (<code>dat_tour</code>), đối soát hóa đơn (<code>hoa_don</code>), 
                    giao dịch thanh toán (<code>lich_su_giao_dich</code>), danh mục địa điểm (<code>danh_muc_dia_diem</code>) và hiệu suất AI Planner tại TP Đà Nẵng.
                </p>

                <!-- Action buttons row -->
                <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                    <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-1.5"
                        @click="dongBoDuLieu">
                        <i class="bx bx-sync font-16" :class="{ 'bx-spin': isSyncing }"></i>
                        <span>Đồng Bộ Dữ Liệu</span>
                    </button>
                    <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1.5"
                        @click="openModalXuatBaoCao">
                        <i class="bx bx-download font-16"></i>
                        <span>Xuất Báo Cáo PDF/Excel</span>
                    </button>
                    <button class="btn btn-light border rounded-pill px-3 py-2 font-12 fw-semibold d-flex align-items-center gap-1.5"
                        @click="openModalLuongTien">
                        <i class="bx bx-line-chart font-16"></i>
                        <span>Nhật Ký Luồng Tiền</span>
                    </button>
                </div>

                <!-- Active Filter Tag Badge -->
                <div class="d-inline-flex align-items-center gap-1 font-12 text-muted mt-1">
                    <span class="badge rounded-pill bg-light text-dark border font-11 px-2.5 py-1">
                        <i class="bx bx-filter-alt me-1 text-primary"></i>
                        Đang áp dụng bộ lọc: <b class="text-dark">{{ formattedDateRangeLabel }}</b> ({{ selectedPresetLabel }})
                    </span>
                </div>
            </div>

            <!-- Right Column: Card Bộ Lọc Ngày Hiển Thị Trực Tiếp (Khớp 100% hình ảnh) -->
            <div class="col-12 col-xl-5">
                <div class="card border-0 rounded-4 shadow-sm p-3 bg-white date-filter-static-card">
                    <!-- Header: • Đơn hàng • Lọc theo ngày -->

                    <!-- 3 Mốc thời gian hay dùng: [ Hôm nay ] [ 7 ngày qua ] [ Tháng này ] -->
                    <div class="d-flex gap-2 mb-3">
                        <button 
                            type="button"
                            class="btn btn-preset flex-grow-1 font-12 fw-medium rounded-3 py-1.5"
                            :class="{ 'btn-preset-active': selectedPreset === 'today' }"
                            @click="selectPreset('today')"
                        >
                            Hôm nay
                        </button>
                        <button 
                            type="button"
                            class="btn btn-preset flex-grow-1 font-12 fw-medium rounded-3 py-1.5"
                            :class="{ 'btn-preset-active': selectedPreset === '7days' }"
                            @click="selectPreset('7days')"
                        >
                            7 ngày qua
                        </button>
                        <button 
                            type="button"
                            class="btn btn-preset flex-grow-1 font-12 fw-medium rounded-3 py-1.5"
                            :class="{ 'btn-preset-active': selectedPreset === 'month' }"
                            @click="selectPreset('month')"
                        >
                            Tháng này
                        </button>
                    </div>

                    <!-- Khoảng ngày Từ ngày -> Đến ngày -->
                    <div class="row g-2 align-items-center mb-3">
                        <div class="col-5">
                            <label class="font-11 text-muted fw-semibold mb-1 d-block">Từ ngày</label>
                            <input 
                                type="date" 
                                class="form-control font-12 rounded-3 border bg-light shadow-none py-1.5 px-2" 
                                v-model="filterDateFrom"
                                @change="selectedPreset = 'custom'"
                            />
                        </div>
                        <div class="col-2 text-center pt-3">
                            <span class="font-16 text-muted fw-bold">→</span>
                        </div>
                        <div class="col-5">
                            <label class="font-11 text-muted fw-semibold mb-1 d-block">Đến ngày</label>
                            <input 
                                type="date" 
                                class="form-control font-12 rounded-3 border bg-light shadow-none py-1.5 px-2" 
                                v-model="filterDateTo"
                                @change="selectedPreset = 'custom'"
                            />
                        </div>
                    </div>

                    <!-- Footer: Khoảng ngày tùy chọn & Nút Áp dụng -->
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="font-12 text-muted fw-medium">Khoảng ngày tùy chọn</span>
                        <button 
                            type="button"
                            class="btn btn-apply rounded-3 font-13 fw-bold px-4 py-1.5 text-white shadow-xs"
                            @click="applyDateFilter"
                        >
                            Áp dụng
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- 1. 4 Metric Status KPI Cards (Ánh xạ từ dat_tour, hoa_don, lich_su_giao_dich, ho_so_doi_tac) -->
        <div class="row g-3 mb-4">
            <!-- Metric 1: TỔNG DOANH THU SÀN (GMV) - Bảng hoa_don & dat_tour -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E7E9EB; width: 42px; height: 42px;">
                            <i class="bx bx-credit-card font-20" style="color: #242424;"></i>
                        </div>
                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #E7E9EB; color: #242424;">
                            ↗ +22.4%
                        </span>
                    </div>
                    <div>
                        <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG DOANH THU SÀN (GMV)</div>
                        <div class="d-flex align-items-baseline gap-1 mt-1">
                            <span class="font-26 fw-bold text-dark">{{ statsData.gmv }}</span>
                            <span class="font-14 fw-bold" style="color: #242424;">đ</span>
                        </div>
                    </div>
                    <div class="p-2 rounded-3 mt-2 font-11 d-flex justify-content-between align-items-center" style="background-color: #F4F5F7; border: 1px solid rgba(36, 36, 36, 0.08);">
                        <span class="text-muted">Phí sàn thực thu (10%):</span>
                        <strong style="color: #242424;">{{ statsData.platformFee }} đ</strong>
                    </div>
                </div>
            </div>

            <!-- Metric 2: ĐƠN ĐẶT TOUR & KHÁCH - Bảng dat_tour -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E0F2FE; width: 42px; height: 42px;">
                            <i class="bx bx-shopping-bag font-20" style="color: #0284C7;"></i>
                        </div>
                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #E0F2FE; color: #0284C7;">
                            ↗ +14.8%
                        </span>
                    </div>
                    <div>
                        <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG ĐƠN ĐẶT TOUR (DAT_TOUR)</div>
                        <div class="d-flex align-items-baseline gap-2 mt-1">
                            <span class="font-26 fw-bold text-dark">{{ statsData.totalBookings }}</span>
                            <span class="text-muted font-12 fw-normal">đơn</span>
                        </div>
                    </div>
                    <div class="p-2 rounded-3 mt-2 font-11 d-flex justify-content-between align-items-center" style="background-color: #F0F9FF;">
                        <span class="text-muted">Tổng số du khách tham gia:</span>
                        <strong class="text-primary">{{ statsData.totalTourists }} khách</strong>
                    </div>
                </div>
            </div>

            <!-- Metric 3: GIAO DỊCH QUA CỔNG - Bảng lich_su_giao_dich -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #F5F3FF; width: 42px; height: 42px;">
                            <i class="bx bx-check-shield font-20" style="color: #7C3AED;"></i>
                        </div>
                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #F5F3FF; color: #7C3AED;">
                            98.6% Thành Công
                        </span>
                    </div>
                    <div>
                        <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">THANH TOÁN THÀNH CÔNG</div>
                        <div class="d-flex align-items-baseline gap-2 mt-1">
                            <span class="font-26 fw-bold text-dark">{{ statsData.successTransactions }}</span>
                            <span class="text-muted font-12 fw-normal">giao dịch</span>
                        </div>
                    </div>
                    <div class="p-2 rounded-3 mt-2 font-11 text-muted d-flex justify-content-between align-items-center" style="background-color: #FAF5FF;">
                        <span>VNPay / MoMo / Visa:</span>
                        <strong class="text-dark">142/142 API SLA</strong>
                    </div>
                </div>
            </div>

            <!-- Metric 4: ĐỐI TÁC LỮ HÀNH & TOUR - Bảng ho_so_doi_tac & tour_du_lich -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #F1F5F9; width: 42px; height: 42px;">
                            <i class="bx bx-buildings font-20" style="color: #475569;"></i>
                        </div>
                        <span class="badge rounded-pill font-11 fw-semibold px-2 py-0-5" style="background-color: #F1F5F9; color: #475569;">
                            84.3% lấp chỗ
                        </span>
                    </div>
                    <div>
                        <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">ĐỐI TÁC LỮ HÀNH &amp; TOUR</div>
                        <div class="d-flex align-items-baseline gap-2 mt-1">
                            <span class="font-26 fw-bold text-dark">856</span>
                            <span class="text-muted font-12 fw-normal">DN đã KYC</span>
                        </div>
                    </div>
                    <div class="p-2 rounded-3 mt-2 font-11 d-flex justify-content-between align-items-center" style="background-color: #F8FAFC;">
                        <span class="text-muted">Đang mở bán:</span>
                        <strong class="text-dark">1.240 Tour tuyến</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. HÀNG BIỂU ĐỒ 1: Xu Hướng Doanh Thu & Cơ Cấu Thanh Toán -->
        <div class="row g-4 mb-4">
            <!-- Biểu Đồ 1 (Col-lg-8): Xu Hướng Dòng Tiền & Đơn Đặt Tour Cao Điểm (DIFF 2025) -->
            <div class="col-12 col-xl-8">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Header & Legend -->
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge-dot-pink"></span>
                                    <h5 class="fw-bold text-dark mb-0 font-16">Xu Hướng Dòng Tiền &amp; Doanh Thu Đặt Tour (DIFF 2025)</h5>
                                </div>
                                <p class="font-11 text-muted mb-0 mt-1">
                                    Thống kê dòng tiền từ bảng <code>hoa_don</code> &amp; <code>dat_tour</code> theo các mốc thời gian lọc
                                </p>
                            </div>
                            <div class="d-flex align-items-center gap-3 font-11">
                                <span class="d-flex align-items-center gap-1">
                                    <span class="legend-dot" style="background-color: #242424;"></span> Tour Tuyến
                                </span>
                                <span class="d-flex align-items-center gap-1">
                                    <span class="legend-dot" style="background-color: #0284C7;"></span> Vé &amp; Buffet
                                </span>
                                <span class="d-flex align-items-center gap-1">
                                    <span class="legend-dot" style="background-color: #7C3AED;"></span> Phí Sàn (10%)
                                </span>
                            </div>
                        </div>

                        <!-- SVG Curved Trend Chart -->
                        <div class="position-relative my-2" style="height: 220px;">
                            <svg width="100%" height="220" viewBox="0 0 800 220" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="pinkGrad" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#242424" stop-opacity="0.25" />
                                        <stop offset="100%" stop-color="#242424" stop-opacity="0.0" />
                                    </linearGradient>
                                    <linearGradient id="blueGrad" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#0284C7" stop-opacity="0.2" />
                                        <stop offset="100%" stop-color="#0284C7" stop-opacity="0.0" />
                                    </linearGradient>
                                </defs>

                                <!-- Grid Horizontal Lines -->
                                <line x1="0" y1="40" x2="800" y2="40" stroke="#F1F5F9" stroke-width="1" />
                                <line x1="0" y1="90" x2="800" y2="90" stroke="#F1F5F9" stroke-width="1" />
                                <line x1="0" y1="140" x2="800" y2="140" stroke="#F1F5F9" stroke-width="1" />
                                <line x1="0" y1="190" x2="800" y2="190" stroke="#F1F5F9" stroke-width="1" />

                                <!-- Area 1: Tour Tuyến (Pure Black) -->
                                <path d="M 0,170 C 150,165 250,150 400,140 C 500,125 650,90 800,80 L 800,220 L 0,220 Z" fill="url(#pinkGrad)" />
                                <path d="M 0,170 C 150,165 250,150 400,140 C 500,125 650,90 800,80" fill="none" stroke="#242424" stroke-width="3" />

                                <!-- Area 2: Vé & Buffet (Blue) -->
                                <path d="M 0,190 C 150,185 250,175 400,165 C 500,150 650,130 800,120 L 800,220 L 0,220 Z" fill="url(#blueGrad)" />
                                <path d="M 0,190 C 150,185 250,175 400,165 C 500,150 650,130 800,120" fill="none" stroke="#0284C7" stroke-width="2.5" />

                                <!-- Line 3: Phí Sàn 10% (Purple Dashed) -->
                                <path d="M 0,205 C 150,202 250,198 400,192 C 500,185 650,175 800,170" fill="none" stroke="#7C3AED" stroke-width="2" stroke-dasharray="4 3" />

                                <!-- Key Points Markers -->
                                <circle cx="800" cy="80" r="5" fill="#242424" stroke="#FFFFFF" stroke-width="2" />
                                <circle cx="800" cy="120" r="4" fill="#0284C7" stroke="#FFFFFF" stroke-width="2" />
                                <circle cx="800" cy="170" r="3.5" fill="#7C3AED" stroke="#FFFFFF" stroke-width="2" />
                            </svg>

                            <!-- X Axis Labels -->
                            <div class="d-flex justify-content-between font-11 text-muted mt-2 pt-1 border-top">
                                <span>Tuần 1 (Khai mạc DIFF)</span>
                                <span>Tuần 2 (Đêm thi 1 &amp; 2)</span>
                                <span>Tuần 3 (Đêm thi 3 &amp; 4)</span>
                                <span class="fw-bold text-danger">Tuần 4 (Chung kết Lễ hội)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Highlight Banner -->
                    <div class="p-3 rounded-4 mt-3 d-flex flex-wrap align-items-center justify-content-between gap-2"
                        style="background-color: #E7E9EB; border: 1px solid rgba(36, 36, 36, 0.15);">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                style="background-color: #FFFFFF; width: 28px; height: 28px; min-width: 28px;">
                                <i class="bx bx-broadcast font-16" style="color: #242424;"></i>
                            </div>
                            <span class="font-12 text-dark">
                                Cao điểm Lễ Hội Pháo Hoa Quốc Tế ghi nhận doanh thu tăng vọt <strong style="color: #242424;">+38.5%</strong> so với chỉ tiêu tháng.
                            </span>
                        </div>
                        <a href="javascript:void(0)" class="font-11 fw-bold text-decoration-none d-flex align-items-center gap-1"
                            style="color: #242424;" @click="openModalLuongTien">
                            <span>Chi tiết nhật ký luồng tiền</span>
                            <i class="bx bx-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Biểu Đồ 2 (Col-lg-4): Cơ Cấu Phương Thức Thanh Toán (Bảng lich_su_giao_dich) -->
            <div class="col-12 col-xl-4">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-dot" style="background-color: #0284C7;"></span>
                                <h5 class="fw-bold text-dark mb-0 font-16">Cơ Cấu Cổng Thanh Toán</h5>
                            </div>
                            <span class="badge rounded-pill font-11 fw-semibold px-2 py-0-5" style="background-color: #E0F2FE; color: #0284C7;">
                                Bảng: lich_su_giao_dich
                            </span>
                        </div>
                        <p class="font-11 text-muted mb-3">
                            Tỷ trọng doanh thu theo từng phương thức giao dịch điện tử
                        </p>

                        <!-- Circular Donut SVG Chart for Payment Gateways -->
                        <div class="position-relative d-flex align-items-center justify-content-center my-3" style="width: 170px; height: 170px; margin: 0 auto;">
                            <svg width="170" height="170" viewBox="0 0 170 170">
                                <!-- Background Circle -->
                                <circle cx="85" cy="85" r="65" fill="none" stroke="#F1F5F9" stroke-width="18" />

                                <!-- VNPay (52%) -> Pure Black -->
                                <circle cx="85" cy="85" r="65" fill="none" stroke="#242424" stroke-width="18"
                                    stroke-dasharray="212.3 196.1" stroke-dashoffset="0"
                                    transform="rotate(-90 85 85)" />

                                <!-- MoMo (28%) -> Purple -->
                                <circle cx="85" cy="85" r="65" fill="none" stroke="#7C3AED" stroke-width="18"
                                    stroke-dasharray="114.3 294.1" stroke-dashoffset="-212.3"
                                    transform="rotate(-90 85 85)" />

                                <!-- Visa/Mastercard (14%) -> Blue -->
                                <circle cx="85" cy="85" r="65" fill="none" stroke="#0284C7" stroke-width="18"
                                    stroke-dasharray="57.1 351.3" stroke-dashoffset="-326.6"
                                    transform="rotate(-90 85 85)" />

                                <!-- Tiền mặt / Chuyển khoản (6%) -> Amber -->
                                <circle cx="85" cy="85" r="65" fill="none" stroke="#D97706" stroke-width="18"
                                    stroke-dasharray="24.5 383.9" stroke-dashoffset="-383.7"
                                    transform="rotate(-90 85 85)" />
                            </svg>

                            <!-- Center Label -->
                            <div class="position-absolute text-center d-flex flex-column align-items-center justify-content-center">
                                <span class="font-18 fw-bold text-dark lh-1 mb-1">98.6%</span>
                                <span class="font-8 text-muted text-uppercase tracking-wider">TỶ LỆ KHỚP LỆNH</span>
                            </div>
                        </div>

                        <!-- Distribution Breakdown List -->
                        <div class="d-flex flex-column gap-2 mt-2 font-12">
                            <!-- VNPay -->
                            <div class="d-flex align-items-center justify-content-between pb-1 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="legend-dot" style="background-color: #242424;"></span>
                                    <span class="text-dark">Cổng VNPay-QR (vnpay)</span>
                                </div>
                                <div class="text-end">
                                    <span class="badge rounded-pill font-10 fw-bold me-1" style="background-color: #E7E9EB; color: #242424;">52%</span>
                                    <small class="text-muted font-10">9.578 Tỷ đ</small>
                                </div>
                            </div>

                            <!-- MoMo -->
                            <div class="d-flex align-items-center justify-content-between pb-1 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="legend-dot" style="background-color: #7C3AED;"></span>
                                    <span class="text-dark">Ví điện tử MoMo (momo)</span>
                                </div>
                                <div class="text-end">
                                    <span class="badge rounded-pill font-10 fw-bold me-1" style="background-color: #F5F3FF; color: #7C3AED;">28%</span>
                                    <small class="text-muted font-10">5.157 Tỷ đ</small>
                                </div>
                            </div>

                            <!-- Visa/Mastercard -->
                            <div class="d-flex align-items-center justify-content-between pb-1 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="legend-dot" style="background-color: #0284C7;"></span>
                                    <span class="text-dark">Thẻ Quốc Tế Visa/Master</span>
                                </div>
                                <div class="text-end">
                                    <span class="badge rounded-pill font-10 fw-bold me-1" style="background-color: #E0F2FE; color: #0284C7;">14%</span>
                                    <small class="text-muted font-10">2.578 Tỷ đ</small>
                                </div>
                            </div>

                            <!-- Tiền mặt -->
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="legend-dot" style="background-color: #D97706;"></span>
                                    <span class="text-dark">Tiền mặt / Tại Quầy</span>
                                </div>
                                <div class="text-end">
                                    <span class="badge rounded-pill font-10 fw-bold me-1" style="background-color: #FEF3C7; color: #D97706;">6%</span>
                                    <small class="text-muted font-10">1.107 Tỷ đ</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. HÀNG BIỂU ĐỒ 2: Danh Mục Điểm Đến & Trạng Thái Đơn Hàng (danh_muc_dia_diem & dat_tour) -->
        <div class="row g-4 mb-4">
            <!-- Biểu Đồ 3 (Col-lg-6): Phân Bổ Tour Theo Danh Mục Địa Điểm (danh_muc_dia_diem) -->
            <div class="col-12 col-xl-6">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-dot" style="background-color: #242424;"></span>
                                <h5 class="fw-bold text-dark mb-0 font-16">Phân Bổ Tour Theo Danh Mục Địa Điểm</h5>
                            </div>
                            <span class="badge rounded-pill font-11 fw-semibold px-2 py-0-5" style="background-color: #E7E9EB; color: #242424;">
                                Bảng: danh_muc_dia_diem
                            </span>
                        </div>
                        <p class="font-11 text-muted mb-3">
                            Tỷ lệ phân loại các gói tour du lịch theo 5 danh mục điểm đến chính thống của TP Đà Nẵng
                        </p>

                        <!-- Horizontal Bars for 5 Categories -->
                        <div class="d-flex flex-column gap-3 my-2">
                            <!-- Category 1: Danh lam thắng cảnh -->
                            <div>
                                <div class="d-flex justify-content-between align-items-center font-12 mb-1">
                                    <span class="fw-semibold text-dark">
                                        <i class="bx bx-landscape me-1" style="color: #242424;"></i> 1. Danh lam thắng cảnh (Bà Nà, Đèo Hải Vân...)
                                    </span>
                                    <span class="fw-bold" style="color: #242424;">38% (472 tour)</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 9px; background-color: #F1F5F9;">
                                    <div class="progress-bar rounded-pill" style="width: 38%; background-color: #242424;"></div>
                                </div>
                            </div>

                            <!-- Category 2: Điểm vui chơi & Check-in -->
                            <div>
                                <div class="d-flex justify-content-between align-items-center font-12 mb-1">
                                    <span class="fw-semibold text-dark">
                                        <i class="bx bx-camera me-1 text-primary"></i> 2. Điểm vui chơi &amp; Check-in (Cầu Vàng, Asia Park...)
                                    </span>
                                    <span class="fw-bold text-primary">24% (298 tour)</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 9px; background-color: #F1F5F9;">
                                    <div class="progress-bar rounded-pill" style="width: 24%; background-color: #0284C7;"></div>
                                </div>
                            </div>

                            <!-- Category 3: Khu du lịch sinh thái & Thiên nhiên -->
                            <div>
                                <div class="d-flex justify-content-between align-items-center font-12 mb-1">
                                    <span class="fw-semibold text-dark">
                                        <i class="bx bx-tree me-1 text-success"></i> 3. KDL Sinh thái &amp; Thiên nhiên (Sơn Trà, Suối Mơ...)
                                    </span>
                                    <span class="fw-bold text-success">16% (198 tour)</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 9px; background-color: #F1F5F9;">
                                    <div class="progress-bar rounded-pill" style="width: 16%; background-color: #16A34A;"></div>
                                </div>
                            </div>

                            <!-- Category 4: Ẩm thực & Đặc sản địa phương -->
                            <div>
                                <div class="d-flex justify-content-between align-items-center font-12 mb-1">
                                    <span class="fw-semibold text-dark">
                                        <i class="bx bx-restaurant me-1 text-purple"></i> 4. Ẩm thực &amp; Đặc sản địa phương (Helio, Bánh tráng...)
                                    </span>
                                    <span class="fw-bold text-purple">14% (174 tour)</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 9px; background-color: #F1F5F9;">
                                    <div class="progress-bar rounded-pill" style="width: 14%; background-color: #7C3AED;"></div>
                                </div>
                            </div>

                            <!-- Category 5: Di tích lịch sử & Văn hóa -->
                            <div>
                                <div class="d-flex justify-content-between align-items-center font-12 mb-1">
                                    <span class="fw-semibold text-dark">
                                        <i class="bx bx-building-house me-1 text-warning"></i> 5. Di tích lịch sử &amp; Văn hóa (Bảo tàng Chăm...)
                                    </span>
                                    <span class="fw-bold text-warning">8% (98 tour)</span>
                                </div>
                                <div class="progress rounded-pill" style="height: 9px; background-color: #F1F5F9;">
                                    <div class="progress-bar rounded-pill" style="width: 8%; background-color: #D97706;"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center font-11 text-muted">
                        <span>Tổng số <b>1.240 Tour tuyến</b> liên kết POI được AI thẩm định</span>
                        <router-link to="/admin/danh-muc-dia-diem" class="fw-semibold text-decoration-none" style="color: #242424;">
                            Xem danh mục POI &rarr;
                        </router-link>
                    </div>
                </div>
            </div>

            <!-- Biểu Đồ 4 (Col-lg-6): Tỷ Lệ Trạng Thái Đơn Đặt Tour (Bảng dat_tour) -->
            <div class="col-12 col-xl-6">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-dot" style="background-color: #16A34A;"></span>
                                <h5 class="fw-bold text-dark mb-0 font-16">Tỷ Lệ Trạng Thái Đơn Đặt Tour</h5>
                            </div>
                            <span class="badge rounded-pill font-11 fw-semibold px-2 py-0-5" style="background-color: #DCFCE7; color: #16A34A;">
                                Bảng: dat_tour
                            </span>
                        </div>
                        <p class="font-11 text-muted mb-3">
                            Kiểm soát vòng đời xử lý đơn đặt tour theo các trạng thái nghiệp vụ chuẩn
                        </p>

                        <!-- Stacked Status Bar & Metric Cards -->
                        <div class="my-2">
                            <div class="d-flex rounded-pill overflow-hidden shadow-xs mb-3" style="height: 18px;">
                                <div style="width: 78.5%; background-color: #16A34A;" title="hoan_thanh: 78.5%"></div>
                                <div style="width: 14.2%; background-color: #242424;" title="da_xac_nhan: 14.2%"></div>
                                <div style="width: 4.8%; background-color: #D97706;" title="cho_xac_nhan: 4.8%"></div>
                                <div style="width: 2.5%; background-color: #DC2626;" title="da_huy / tu_choi: 2.5%"></div>
                            </div>

                            <div class="row g-2 font-11">
                                <!-- Status 1: Hoàn thành -->
                                <div class="col-6 col-sm-3">
                                    <div class="p-2 rounded-3 border" style="background-color: #F0FDF4;">
                                        <div class="d-flex align-items-center gap-1.5 mb-1">
                                            <span class="legend-dot" style="background-color: #16A34A;"></span>
                                            <span class="fw-bold text-dark">Hoàn thành</span>
                                        </div>
                                        <div class="font-14 fw-bold text-success">78.5%</div>
                                        <small class="text-muted font-10">19.507 đơn</small>
                                    </div>
                                </div>

                                <!-- Status 2: Đã xác nhận -->
                                <div class="col-6 col-sm-3">
                                    <div class="p-2 rounded-3 border" style="background-color: #F8FAFC;">
                                        <div class="d-flex align-items-center gap-1.5 mb-1">
                                            <span class="legend-dot" style="background-color: #242424;"></span>
                                            <span class="fw-bold text-dark">Đã xác nhận</span>
                                        </div>
                                        <div class="font-14 fw-bold text-dark">14.2%</div>
                                        <small class="text-muted font-10">3.529 đơn</small>
                                    </div>
                                </div>

                                <!-- Status 3: Chờ xác nhận -->
                                <div class="col-6 col-sm-3">
                                    <div class="p-2 rounded-3 border" style="background-color: #FFFBEB;">
                                        <div class="d-flex align-items-center gap-1.5 mb-1">
                                            <span class="legend-dot" style="background-color: #D97706;"></span>
                                            <span class="fw-bold text-dark">Chờ xác nhận</span>
                                        </div>
                                        <div class="font-14 fw-bold text-warning">4.8%</div>
                                        <small class="text-muted font-10">1.193 đơn</small>
                                    </div>
                                </div>

                                <!-- Status 4: Đã hủy / Từ chối -->
                                <div class="col-6 col-sm-3">
                                    <div class="p-2 rounded-3 border" style="background-color: #FEF2F2;">
                                        <div class="d-flex align-items-center gap-1.5 mb-1">
                                            <span class="legend-dot" style="background-color: #DC2626;"></span>
                                            <span class="fw-bold text-dark">Đã hủy/Từ chối</span>
                                        </div>
                                        <div class="font-14 fw-bold text-danger">2.5%</div>
                                        <small class="text-muted font-10">621 đơn</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-2.5 rounded-3 mt-3 font-11 d-flex justify-content-between align-items-center" style="background-color: #F8FAFC; border: 1px dashed #CBD5E1;">
                            <span class="text-muted">
                                <i class="bx bx-shield-check text-success me-1"></i> Tỷ lệ hoàn tiền theo <code>chinh_sach_huy_tour</code>:
                            </span>
                            <span class="fw-bold text-dark">99.2% tự động hoàn qua API Ngân hàng</span>
                        </div>
                    </div>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center font-11 text-muted">
                        <span>Tổng <b>24.850 đơn đặt tour</b> đã ghi nhận trong kỳ báo cáo</span>
                        <router-link to="/admin/tour" class="fw-semibold text-decoration-none" style="color: #242424;">
                            Quản lý tour &rarr;
                        </router-link>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. HÀNG BIỂU ĐỒ 3: Lưu Lượng Theo Địa Bàn & Đánh Giá Chất Lượng (quan_huyen & danh_gia) -->
        <div class="row g-4 mb-4">
            <!-- Biểu Đồ 5 (Col-lg-6): Lưu Lượng Du Khách Theo 7 Quận / Huyện -->
            <div class="col-12 col-xl-6">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge-dot-purple"></span>
                                <h5 class="fw-bold text-dark mb-0 font-16">Lưu Lượng Du Khách Theo Địa Bàn</h5>
                            </div>
                            <span class="badge rounded-pill font-11 fw-semibold px-2 py-0-5" style="background-color: #F5F3FF; color: #7C3AED;">
                                34.250 Khách
                            </span>
                        </div>
                        <p class="font-11 text-muted mb-3">
                            Phân bổ du khách đang check-in và lưu trú tại các trung tâm thuộc TP Đà Nẵng
                        </p>

                        <!-- Circular Donut SVG Chart -->
                        <div class="position-relative d-flex align-items-center justify-content-center my-3" style="width: 170px; height: 170px; margin: 0 auto;">
                            <svg width="170" height="170" viewBox="0 0 170 170">
                                <circle cx="85" cy="85" r="65" fill="none" stroke="#F1F5F9" stroke-width="18" />

                                <!-- Segment 1: Bán đảo Sơn Trà & Mỹ Khê (35%) -> Pure Black -->
                                <circle cx="85" cy="85" r="65" fill="none" stroke="#242424" stroke-width="18"
                                    stroke-dasharray="142.9 265.5" stroke-dashoffset="0"
                                    transform="rotate(-90 85 85)" />

                                <!-- Segment 2: Ngũ Hành Sơn (28%) -> Purple -->
                                <circle cx="85" cy="85" r="65" fill="none" stroke="#7C3AED" stroke-width="18"
                                    stroke-dasharray="114.3 294.1" stroke-dashoffset="-142.9"
                                    transform="rotate(-90 85 85)" />

                                <!-- Segment 3: Hải Châu (22%) -> Cyan/Blue -->
                                <circle cx="85" cy="85" r="65" fill="none" stroke="#0284C7" stroke-width="18"
                                    stroke-dasharray="89.8 318.6" stroke-dashoffset="-257.2"
                                    transform="rotate(-90 85 85)" />

                                <!-- Segment 4: Bà Nà Hills & Hòa Vang (15%) -> Rose -->
                                <circle cx="85" cy="85" r="65" fill="none" stroke="#F43F5E" stroke-width="18"
                                    stroke-dasharray="61.2 347.2" stroke-dashoffset="-347"
                                    transform="rotate(-90 85 85)" />
                            </svg>

                            <div class="position-absolute text-center d-flex flex-column align-items-center justify-content-center">
                                <span class="font-20 fw-bold text-dark lh-1 mb-1">100%</span>
                                <span class="font-8 text-muted text-uppercase tracking-wider">ĐỘ PHỦ ĐÀ NẴNG</span>
                            </div>
                        </div>

                        <!-- Distribution Breakdown List -->
                        <div class="d-flex flex-column gap-2 mt-2">
                            <!-- Dist 1 -->
                            <div class="d-flex align-items-center justify-content-between pb-1 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="legend-dot" style="background-color: #242424;"></span>
                                    <span class="font-12 text-dark">Bán đảo Sơn Trà &amp; Mỹ Khê</span>
                                </div>
                                <div class="text-end">
                                    <span class="badge rounded-pill font-10 fw-bold me-1" style="background-color: #E7E9EB; color: #242424;">35%</span>
                                    <small class="text-muted font-10">(12.050 khách)</small>
                                </div>
                            </div>

                            <!-- Dist 2 -->
                            <div class="d-flex align-items-center justify-content-between pb-1 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="legend-dot" style="background-color: #7C3AED;"></span>
                                    <span class="font-12 text-dark">Ngũ Hành Sơn &amp; Resort Ven Biển</span>
                                </div>
                                <div class="text-end">
                                    <span class="badge rounded-pill font-10 fw-bold me-1" style="background-color: #F5F3FF; color: #7C3AED;">28%</span>
                                    <small class="text-muted font-10">(9.590 khách)</small>
                                </div>
                            </div>

                            <!-- Dist 3 -->
                            <div class="d-flex align-items-center justify-content-between pb-1 border-bottom">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="legend-dot" style="background-color: #0284C7;"></span>
                                    <span class="font-12 text-dark">Hải Châu (Phố đi bộ &amp; Cầu Rồng)</span>
                                </div>
                                <div class="text-end">
                                    <span class="badge rounded-pill font-10 fw-bold me-1" style="background-color: #E0F2FE; color: #0284C7;">22%</span>
                                    <small class="text-muted font-10">(7.535 khách)</small>
                                </div>
                            </div>

                            <!-- Dist 4 -->
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="legend-dot" style="background-color: #F43F5E;"></span>
                                    <span class="font-12 text-dark">Bà Nà Hills &amp; Hòa Vang</span>
                                </div>
                                <div class="text-end">
                                    <span class="badge rounded-pill font-10 fw-bold me-1" style="background-color: #FFE4E6; color: #F43F5E;">15%</span>
                                    <small class="text-muted font-10">(5.145 khách)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Biểu Đồ 6 (Col-lg-6): Đánh Giá Chất Lượng & Phản Hồi Du Khách (Bảng danh_gia) -->
            <div class="col-12 col-xl-6">
                <div class="card border-0 shadow-xs rounded-4 p-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="legend-dot" style="background-color: #D97706;"></span>
                                <h5 class="fw-bold text-dark mb-0 font-16">Chất Lượng Dịch Vụ &amp; Review (Bảng danh_gia)</h5>
                            </div>
                            <span class="badge rounded-pill font-11 fw-semibold px-2 py-0-5" style="background-color: #FEF3C7; color: #D97706;">
                                154.200 Đánh Giá
                            </span>
                        </div>
                        <p class="font-11 text-muted mb-3">
                            Phân tích điểm số hài lòng của du khách sau khi hoàn thành tour tuyến
                        </p>

                        <!-- Score Overview & Rating Stars Bars -->
                        <div class="row g-3 align-items-center my-2">
                            <!-- Overall Score Box -->
                            <div class="col-12 col-sm-4 text-center border-end">
                                <div class="font-36 fw-bold text-dark lh-1 mb-1">4.86</div>
                                <div class="text-warning font-16 mb-1">★★★★★</div>
                                <div class="font-11 text-muted">Điểm đánh giá TB</div>
                                <span class="badge rounded-pill font-10 fw-bold mt-2" style="background-color: #DCFCE7; color: #16A34A;">
                                    98.4% Hài Lòng
                                </span>
                            </div>

                            <!-- Rating Breakdown Bars -->
                            <div class="col-12 col-sm-8">
                                <div class="d-flex flex-column gap-1.5 font-11">
                                    <!-- 5 sao -->
                                    <div class="d-flex align-items-center gap-2">
                                        <span style="width: 45px;" class="text-muted fw-semibold">5 sao</span>
                                        <div class="progress flex-grow-1 rounded-pill" style="height: 7px; background-color: #F1F5F9;">
                                            <div class="progress-bar rounded-pill" style="width: 88.6%; background-color: #16A34A;"></div>
                                        </div>
                                        <span style="width: 45px;" class="text-end fw-bold text-dark">88.6%</span>
                                    </div>

                                    <!-- 4 sao -->
                                    <div class="d-flex align-items-center gap-2">
                                        <span style="width: 45px;" class="text-muted fw-semibold">4 sao</span>
                                        <div class="progress flex-grow-1 rounded-pill" style="height: 7px; background-color: #F1F5F9;">
                                            <div class="progress-bar rounded-pill" style="width: 7.2%; background-color: #0284C7;"></div>
                                        </div>
                                        <span style="width: 45px;" class="text-end fw-bold text-dark">7.2%</span>
                                    </div>

                                    <!-- 3 sao -->
                                    <div class="d-flex align-items-center gap-2">
                                        <span style="width: 45px;" class="text-muted fw-semibold">3 sao</span>
                                        <div class="progress flex-grow-1 rounded-pill" style="height: 7px; background-color: #F1F5F9;">
                                            <div class="progress-bar rounded-pill" style="width: 2.8%; background-color: #D97706;"></div>
                                        </div>
                                        <span style="width: 45px;" class="text-end fw-bold text-dark">2.8%</span>
                                    </div>

                                    <!-- 1-2 sao -->
                                    <div class="d-flex align-items-center gap-2">
                                        <span style="width: 45px;" class="text-muted fw-semibold">1-2 sao</span>
                                        <div class="progress flex-grow-1 rounded-pill" style="height: 7px; background-color: #F1F5F9;">
                                            <div class="progress-bar rounded-pill" style="width: 1.4%; background-color: #DC2626;"></div>
                                        </div>
                                        <span style="width: 45px;" class="text-end fw-bold text-danger">1.4%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-2.5 rounded-3 mt-3 font-11 d-flex justify-content-between align-items-center" style="background-color: #F0FDF4; border: 1px solid #BBF7D0;">
                            <span class="text-muted">
                                <i class="bx bx-check-circle text-success me-1"></i> Tỷ lệ review gắn thẻ GPS Check-in:
                            </span>
                            <strong class="text-success">98.4% Đã xác thực thực tế</strong>
                        </div>
                    </div>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center font-11 text-muted">
                        <span>Giám sát tự động bởi <b>AI Guardian Bot</b> 24/7</span>
                        <router-link to="/admin/danh-gia" class="fw-semibold text-decoration-none" style="color: #242424;">
                            Kiểm duyệt đánh giá &rarr;
                        </router-link>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. Hàng Đợi Tác Vụ Cần Xử Lý Gấp (Priority Queue) -->
        <div class="card border-0 shadow-xs rounded-4 mb-4 p-4 bg-white">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEE2E2; width: 34px; height: 34px;">
                        <i class="bx bx-shield-quarter font-18 text-danger"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-0 font-15">Hàng Đợi Tác Vụ Cần Xử Lý Gấp (Priority Queue)</h5>
                        <p class="font-11 text-muted mb-0">
                            Các cuộc thẩm định / phê duyệt trong ngày liên quan đến hợp đồng đối tác và lệnh hủy tour khẩn cấp.
                        </p>
                    </div>
                </div>
                <span class="badge rounded-pill font-11 fw-bold px-3 py-1" style="background-color: #FEE2E2; color: #DC2626;">
                    3 Nhiệm Vụ Khẩn Cấp
                </span>
            </div>

            <!-- 3 Queue Cards -->
            <div class="row g-3">
                <!-- Task 1: 12 Đối tác lữ hành mới nộp hồ sơ -->
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded-4 border bg-white h-100 d-flex flex-column justify-content-between priority-task-card shadow-2xs">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #E7E9EB; color: #242424;">
                                    KYC Doanh Nghiệp
                                </span>
                                <span class="font-10 text-muted">Chờ 2 giờ trước</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1 font-13">12 Đối tác lữ hành mới nộp hồ sơ</h6>
                            <p class="font-11 text-muted mb-3" style="line-height: 1.45;">
                                Doanh nghiệp đã nộp Giấy phép kinh doanh lữ hành quốc tế và chứng thư ký quỹ cần duyệt trước đợt bán pháo hoa tuần tới.
                            </p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="font-11 text-muted fw-bold">SLA: 24h</span>
                            <router-link to="/admin/doi-tac" class="btn btn-pink-gradient text-white btn-sm rounded-pill font-11 fw-bold px-3 py-1 shadow-xs">
                                Duyệt Hồ Sơ
                            </router-link>
                        </div>
                    </div>
                </div>

                <!-- Task 2: 8 Tour cao điểm nộp bảng giá DIFF -->
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded-4 border bg-white h-100 d-flex flex-column justify-content-between priority-task-card shadow-2xs">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #E0F2FE; color: #0284C7;">
                                    Kiểm Soát Biểu Giá
                                </span>
                                <span class="font-10 text-muted">Chờ 45 phút trước</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1 font-13">8 Tour cao điểm nộp bảng giá DIFF</h6>
                            <p class="font-11 text-muted mb-3" style="line-height: 1.45;">
                                Xác minh tính minh bạch, cam kết không phụ thu trái phép cho các tour Du thuyền Sông Hàn xem pháo hoa.
                            </p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="font-11 text-muted fw-bold">SLA: 12h</span>
                            <router-link to="/admin/tour" class="btn btn-sm rounded-pill font-11 fw-bold px-3 py-1 text-white shadow-xs" style="background-color: #0284C7;">
                                Thẩm Định Giá
                            </router-link>
                        </div>
                    </div>
                </div>

                <!-- Task 3: 2 Báo cáo tranh chấp du khách -->
                <div class="col-12 col-lg-4">
                    <div class="p-3 rounded-4 border h-100 d-flex flex-column justify-content-between priority-task-card shadow-2xs"
                        style="background-color: #FFF5F5; border-color: #FECDD3 !important;">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #DC2626; color: #FFFFFF;">
                                    Hủy Vé F1 - Khẩn Cấp
                                </span>
                                <span class="font-10 text-danger fw-bold">Còn 1h15m</span>
                            </div>
                            <h6 class="fw-bold text-danger mb-1 font-13">2 Báo cáo tranh chấp du khách</h6>
                            <p class="font-11 text-muted mb-3" style="line-height: 1.45;">
                                Sự cố đò lặn biển Cù Lao Chàm và tranh chấp hoàn hủy vé du thuyền có can thiệp của đường dây nóng Trung tâm Hỗ trợ Du khách.
                            </p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="border-color: #FECDD3 !important;">
                            <span class="font-11 text-muted fw-bold">SLA: 4 giờ</span>
                            <router-link to="/admin/bao-cao-vi-pham" class="btn btn-sm btn-danger rounded-pill font-11 fw-bold px-3 py-1 shadow-xs">
                                Giải Quyết Ngay
                            </router-link>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. Top 5 Tour Du Lịch Doanh Thu Cao Nhất Tháng (tour_du_lich & dat_tour) -->
        <div class="card border-0 shadow-xs rounded-4 p-4 bg-white mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div>
                    <h5 class="fw-bold text-dark mb-0 font-15">Top 5 Tour Du Lịch Doanh Thu Cao Nhất Tháng</h5>
                    <p class="font-11 text-muted mb-0">Bảng xếp hạng đóng góp GMV lớn nhất cho sàn du lịch thông minh Đà Nẵng</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="font-11 text-muted">Lọc theo:</span>
                    <span class="badge rounded-pill font-11 fw-bold px-3 py-1" style="background-color: #E7E9EB; color: #242424; border: 1px solid rgba(36, 36, 36, 0.15);">
                        Mùa Lễ Hội DIFF 2025
                    </span>
                </div>
            </div>

            <!-- Table Ranking -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 font-12">
                    <thead class="table-light text-uppercase font-10 text-muted">
                        <tr>
                            <th class="ps-3">HẠNG &amp; TOUR TUYẾN</th>
                            <th>ĐƠN VỊ LỮ HÀNH</th>
                            <th class="text-center">SỐ CHỖ ĐÃ BÁN</th>
                            <th class="text-center">DOANH THU THỰC THU</th>
                            <th class="text-center">ĐÁNH GIÁ</th>
                            <th class="text-center pe-3">TRẠNG THÁI AN TOÀN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="item in topTours" :key="item.rank">
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="rank-badge-number" :style="getRankBadgeStyle(item.rank)">
                                        {{ item.rank }}
                                    </span>
                                    <img :src="item.image" :alt="item.name" class="tour-thumb rounded-circle shadow-xs" />
                                    <div>
                                        <div class="fw-bold text-dark font-13">{{ item.name }}</div>
                                        <small class="text-muted font-11">{{ item.subtext }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">{{ item.agency }}</span>
                            </td>
                            <td class="text-center">
                                <strong class="text-dark font-13">{{ item.seats }}</strong>
                                <div class="font-10 text-muted">vé</div>
                            </td>
                            <td class="text-center">
                                <strong class="font-13" style="color: #242424;">{{ item.revenue }}</strong>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-1" style="background-color: #E7E9EB; color: #242424;">
                                    ★ {{ item.rating }}
                                </span>
                            </td>
                            <td class="text-center pe-3">
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-1 d-inline-flex align-items-center gap-1"
                                    style="background-color: #E0F2FE; color: #0284C7;">
                                    <span class="status-indicator-blue"></span> Đạt Tiêu Chuẩn 100%
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 border-top mt-3 font-11 text-muted">
                <span>Hiển thị 5 trong tổng số 1.240 tour du lịch hoạt động</span>
                <a href="javascript:void(0)" class="fw-bold text-decoration-none d-flex align-items-center gap-1" style="color: #242424;" @click="openModalFullRanking">
                    <span>Xem Toàn Bộ Bảng Xếp Hạng &amp; Báo Cáo Doanh Thu</span>
                    <i class="bx bx-chevron-right"></i>
                </a>
            </div>
        </div>

        <!-- ================= MODALS ================= -->

        <!-- 1. Modal: Xuất Báo Cáo PDF / Excel -->
        <div v-if="showModalXuat" class="modal-backdrop-custom d-flex align-items-center justify-content-center">
            <div class="modal-dialog-custom bg-white rounded-4 shadow-lg p-4" style="max-width: 580px; width: 90%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E7E9EB; width: 36px; height: 36px;">
                            <i class="bx bx-download font-20" style="color: #242424;"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0 font-16">Xuất Báo Cáo Điều Hành Hệ Thống</h5>
                    </div>
                    <button class="btn btn-light btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center"
                        style="width: 28px; height: 28px;" @click="showModalXuat = false">
                        <i class="bx bx-x font-18 text-muted"></i>
                    </button>
                </div>

                <div class="mb-3">
                    <label class="form-label font-11 fw-bold text-muted text-uppercase mb-1">CHỌN LOẠI BÁO CÁO CẦN KẾT XUẤT:</label>
                    <div class="d-flex flex-column gap-2">
                        <label class="d-flex align-items-center gap-2 p-2 rounded-3 border cursor-pointer hover-bg-light">
                            <input type="radio" name="reportType" checked />
                            <div>
                                <strong class="font-12 text-dark d-block">Báo Cáo Tổng Quan GMV &amp; Hoa Hồng Sàn (DIFF 2025)</strong>
                                <small class="text-muted font-11">Bao gồm bảng kê luồng tiền, doanh thu theo đơn vị lữ hành và đối soát ngân hàng.</small>
                            </div>
                        </label>
                        <label class="d-flex align-items-center gap-2 p-2 rounded-3 border cursor-pointer hover-bg-light">
                            <input type="radio" name="reportType" />
                            <div>
                                <strong class="font-12 text-dark d-block">Báo Cáo Lưu Lượng Khách Du Lịch &amp; Tỷ Lệ Lấp Chỗ</strong>
                                <small class="text-muted font-11">Phân bổ 7 quận/huyện, số lượng khách check-in và tải lượng tour.</small>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button class="btn btn-outline-secondary rounded-pill px-4 py-2 font-12 fw-semibold" @click="showModalXuat = false">
                        Hủy
                    </button>
                    <button class="btn btn-pink-gradient text-white rounded-pill px-4 py-2 font-12 fw-bold" @click="thucHienXuat">
                        <i class="bx bx-file me-1"></i> Tải Báo Cáo
                    </button>
                </div>
            </div>
        </div>

        <!-- 2. Modal: Chi Tiết Nhật Ký Luồng Tiền -->
        <div v-if="showModalMoneyFlow" class="modal-backdrop-custom d-flex align-items-center justify-content-center">
            <div class="modal-dialog-custom bg-white rounded-4 shadow-lg p-4" style="max-width: 720px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E7E9EB; width: 36px; height: 36px;">
                            <i class="bx bx-line-chart font-20" style="color: #242424;"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-0 font-16">Chi Tiết Nhật Ký Luồng Tiền DIFF 2025</h5>
                    </div>
                    <button class="btn btn-light btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center"
                        style="width: 28px; height: 28px;" @click="showModalMoneyFlow = false">
                        <i class="bx bx-x font-18 text-muted"></i>
                    </button>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-sm font-11 mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Giai Đoạn</th>
                                <th>Doanh Thu Tour</th>
                                <th>Vé Phụ Phí &amp; Buffet</th>
                                <th>Phí Sàn Thực Thu</th>
                                <th>Tăng Trưởng</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Tuần 1</strong> (Khai mạc)</td>
                                <td>3.450.000.000 đ</td>
                                <td>820.000.000 đ</td>
                                <td>427.000.000 đ</td>
                                <td><span class="text-success fw-bold">+14.2%</span></td>
                            </tr>
                            <tr>
                                <td><strong>Tuần 2</strong> (Đêm thi 1 &amp; 2)</td>
                                <td>4.120.000.000 đ</td>
                                <td>950.000.000 đ</td>
                                <td>507.000.000 đ</td>
                                <td><span class="text-success fw-bold">+18.5%</span></td>
                            </tr>
                            <tr>
                                <td><strong>Tuần 3</strong> (Đêm thi 3 &amp; 4)</td>
                                <td>4.850.000.000 đ</td>
                                <td>1.120.000.000 đ</td>
                                <td>597.000.000 đ</td>
                                <td><span class="text-success fw-bold">+24.0%</span></td>
                            </tr>
                            <tr>
                                <td><strong>Tuần 4</strong> (Chung kết Lễ hội)</td>
                                <td class="fw-bold" style="color: #242424;">6.000.500.000 đ</td>
                                <td class="text-primary fw-bold">1.422.000.000 đ</td>
                                <td class="text-purple fw-bold">742.250.000 đ</td>
                                <td><span class="badge bg-danger text-white">+38.5%</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end pt-2">
                    <button class="btn btn-pink-gradient text-white rounded-pill px-4 py-2 font-12 fw-bold" @click="showModalMoneyFlow = false">
                        Đóng
                    </button>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
export default {
    name: 'ThongKeAdminComponent',
    data() {
        return {
            // Dropdown & Filter state
            showDateFilterDropdown: false,
            selectedPreset: 'month', // 'today', '7days', 'month', 'custom'
            filterDateFrom: '2026-10-01',
            filterDateTo: '2026-10-31',

            // Syncing & Modals
            isSyncing: false,
            showModalXuat: false,
            showModalMoneyFlow: false,

            // Dữ liệu thống kê động theo bộ lọc
            statsData: {
                gmv: '18.420.500.000',
                platformFee: '1.842.050.000',
                totalBookings: '24.850',
                totalTourists: '148.920',
                successTransactions: '24.502'
            },

            // Danh sách Top 5 Tour từ cơ sở dữ liệu tour_du_lich & dat_tour
            topTours: [
                {
                    rank: 1,
                    name: 'Du Thuyền Sông Hàn Khám Phá DIFF Đêm Chung Kết',
                    subtext: 'Tour VIP 4 Giờ • Ăn tối buffet • Live Dining',
                    agency: 'Danang River Cruise Co.',
                    seats: '4.850',
                    revenue: '5.820.000.000 đ',
                    rating: '4.96',
                    image: 'https://images.unsplash.com/photo-1544644181-1484b3fdfc62?auto=format&fit=crop&w=120&q=80'
                },
                {
                    rank: 2,
                    name: 'Combo Trọn Gói Bà Nà Hills & Cầu Vàng Bản Cao Cấp',
                    subtext: 'Cáp Treo 2 Chiều • Buffet Pháp',
                    agency: 'Sun World Danang Travel',
                    seats: '3.920',
                    revenue: '4.312.000.000 đ',
                    rating: '4.91',
                    image: 'https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=120&q=80'
                },
                {
                    rank: 3,
                    name: 'Tour Sinh Thái Lặn Ngắm San Hô Cù Lao Chàm - Bãi Chồng',
                    subtext: 'Ca Nô Đời Mới • Hải sản Bãi Chồng',
                    agency: 'Miền Trung Explorer Corp',
                    seats: '3.140',
                    revenue: '2.669.000.000 đ',
                    rating: '4.88',
                    image: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=120&q=80'
                },
                {
                    rank: 4,
                    name: 'Khám Phá Di Sản Ngũ Hành Sơn & Phố Cổ Hội An Lung Linh',
                    subtext: 'Tour Trọn Ngày • Xe Limousine DCar',
                    agency: 'Heritage Routes Vietnam',
                    seats: '2.610',
                    revenue: '2.107.500.000 đ',
                    rating: '4.85',
                    image: 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?auto=format&fit=crop&w=120&q=80'
                },
                {
                    rank: 5,
                    name: 'Trekking Bán Đảo Sơn Trà & Ngắm Voọc Chà Vá Chân Nâu',
                    subtext: 'Chuyên Gia Bản Địa • Safari Jeep',
                    agency: 'Green Wildlife Danang',
                    seats: '1.420',
                    revenue: '1.420.000.000 đ',
                    rating: '4.95',
                    image: 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=120&q=80'
                }
            ]
        };
    },
    computed: {
        displayDateRangeText() {
            if (this.selectedPreset === 'today') return 'Hôm nay';
            if (this.selectedPreset === '7days') return '7 ngày qua';
            if (this.selectedPreset === 'month') return 'Tháng này (DIFF 2025)';
            return `${this.formatDisplayDate(this.filterDateFrom)} - ${this.formatDisplayDate(this.filterDateTo)}`;
        },
        formattedDateRangeLabel() {
            return `${this.formatDisplayDate(this.filterDateFrom)} → ${this.formatDisplayDate(this.filterDateTo)}`;
        },
        selectedPresetLabel() {
            if (this.selectedPreset === 'today') return 'Hôm nay';
            if (this.selectedPreset === '7days') return '7 ngày qua';
            if (this.selectedPreset === 'month') return 'Tháng này';
            return 'Tùy chọn';
        }
    },
    methods: {
        toggleDateFilterDropdown() {
            this.showDateFilterDropdown = !this.showDateFilterDropdown;
        },
        formatDisplayDate(dateStr) {
            if (!dateStr) return '';
            const parts = dateStr.split('-');
            if (parts.length === 3) {
                return `${parts[2]}/${parts[1]}/${parts[0]}`;
            }
            return dateStr;
        },
        formatYMD(d) {
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return `${y}-${m}-${day}`;
        },
        selectPreset(preset) {
            this.selectedPreset = preset;
            const now = new Date();

            if (preset === 'today') {
                const todayStr = this.formatYMD(now);
                this.filterDateFrom = todayStr;
                this.filterDateTo = todayStr;
            } else if (preset === '7days') {
                const sevenDaysAgo = new Date();
                sevenDaysAgo.setDate(now.getDate() - 7);
                this.filterDateFrom = this.formatYMD(sevenDaysAgo);
                this.filterDateTo = this.formatYMD(now);
            } else if (preset === 'month') {
                const startOfMonth = new Date(now.getFullYear(), now.getMonth(), 1);
                const endOfMonth = new Date(now.getFullYear(), now.getMonth() + 1, 0);
                this.filterDateFrom = this.formatYMD(startOfMonth);
                this.filterDateTo = this.formatYMD(endOfMonth);
            }
        },
        applyDateFilter() {
            this.showDateFilterDropdown = false;
            this.isSyncing = true;

            setTimeout(() => {
                this.isSyncing = false;
                if (this.selectedPreset === 'today') {
                    this.statsData = {
                        gmv: '1.240.000.000',
                        platformFee: '124.000.000',
                        totalBookings: '1.420',
                        totalTourists: '4.850',
                        successTransactions: '1.398'
                    };
                } else if (this.selectedPreset === '7days') {
                    this.statsData = {
                        gmv: '6.450.000.000',
                        platformFee: '645.000.000',
                        totalBookings: '8.120',
                        totalTourists: '38.450',
                        successTransactions: '8.010'
                    };
                } else {
                    this.statsData = {
                        gmv: '18.420.500.000',
                        platformFee: '1.842.050.000',
                        totalBookings: '24.850',
                        totalTourists: '148.920',
                        successTransactions: '24.502'
                    };
                }

                alert(`Đã áp dụng bộ lọc dữ liệu thống kê từ ngày ${this.formatDisplayDate(this.filterDateFrom)} đến ${this.formatDisplayDate(this.filterDateTo)} thành công!`);
            }, 400);
        },
        getRankBadgeStyle(rank) {
            if (rank === 1) return { backgroundColor: '#E7E9EB', color: '#242424', border: '1px solid rgba(36, 36, 36, 0.2)' };
            if (rank === 2) return { backgroundColor: '#F5F3FF', color: '#7C3AED', border: '1px solid #DDD6FE' };
            if (rank === 3) return { backgroundColor: '#E0F2FE', color: '#0284C7', border: '1px solid #BAE6FD' };
            return { backgroundColor: '#F1F5F9', color: '#64748B', border: '1px solid #E2E8F0' };
        },
        dongBoDuLieu() {
            this.isSyncing = true;
            setTimeout(() => {
                this.isSyncing = false;
                alert('Đã làm mới và đồng bộ toàn bộ dữ liệu KPI, Đơn hàng và Doanh thu theo thời gian thực!');
            }, 600);
        },
        openModalXuatBaoCao() {
            this.showModalXuat = true;
        },
        thucHienXuat() {
            this.showModalXuat = false;
            alert('Hệ thống đang xuất bản tệp báo cáo PDF/Excel (Executive Summary). Tệp sẽ được tải xuống tự động!');
        },
        openModalLuongTien() {
            this.showModalMoneyFlow = true;
        },
        openModalFullRanking() {
            alert('Đang mở báo cáo chi tiết xếp hạng toàn bộ 1.240 tour du lịch trên cổng SmartTrip AI Đà Nẵng...');
        }
    }
};
</script>

<style scoped>
.executive-dashboard-page {
    background-color: #F8FAFC;
    min-height: 100vh;
}

/* Colors & Buttons in Pure Black (#242424) & Pure White (#E7E9EB) */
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

.legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

.badge-dot-pink {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #242424;
    display: inline-block;
}

.badge-dot-purple {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #7C3AED;
    display: inline-block;
}

/* BỘ LỌC NGÀY THỐNG KÊ (HIỂN THỊ TRỰC TIẾP RA NGOÀI, KHÔNG BỊ KHUẤT) */
.date-filter-static-card {
    border: 1px solid rgba(0, 0, 0, 0.08) !important;
    background-color: #FFFFFF;
    transition: box-shadow 0.2s ease;
}
.date-filter-static-card:hover {
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06) !important;
}

.filter-blue-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #2563EB;
    display: inline-block;
}

.btn-preset {
    background-color: #FFFFFF;
    border: 1px solid #E2E8F0;
    color: #334155;
    padding: 6px 10px;
    transition: all 0.15s ease;
}
.btn-preset:hover {
    background-color: #F8FAFC;
    border-color: #CBD5E1;
}
.btn-preset-active {
    background-color: #242424 !important;
    border-color: #242424 !important;
    color: #E7E9EB !important;
    font-weight: 600;
}

.btn-apply {
    background-color: #2563EB;
    border: 1px solid #2563EB;
    transition: all 0.2s ease;
}
.btn-apply:hover {
    background-color: #1D4ED8;
    border-color: #1D4ED8;
    transform: translateY(-1px);
}

/* KPI & Ranking Elements */
.kpi-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border-color: #E2E8F0 !important;
}
.kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.tour-thumb {
    width: 36px;
    height: 36px;
    object-fit: cover;
}

.rank-badge-number {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
}

.status-indicator-blue {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: #0284C7;
    display: inline-block;
}

.priority-task-card {
    transition: all 0.2s ease;
    border-color: #E2E8F0 !important;
}
.priority-task-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
}

/* Modal Backdrop */
.modal-backdrop-custom {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(15, 23, 42, 0.55);
    backdrop-filter: blur(4px);
    z-index: 1060;
}

.shadow-xs {
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}
.shadow-2xs {
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);
}

.font-8 { font-size: 8px; }
.font-10 { font-size: 10px; }
.font-11 { font-size: 11px; }
.font-12 { font-size: 12px; }
.font-13 { font-size: 13px; }
.font-14 { font-size: 14px; }
.font-15 { font-size: 15px; }
.font-16 { font-size: 16px; }
.font-18 { font-size: 18px; }
.font-20 { font-size: 20px; }
.font-24 { font-size: 24px; }
.font-26 { font-size: 26px; }
.font-36 { font-size: 36px; }

.tracking-wider { letter-spacing: 0.05em; }
</style>
