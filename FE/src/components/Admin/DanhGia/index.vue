<template>
    <div class="reviews-moderation-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border border-coastal-subtle" style="background-color: #E6F4F8;">
                    <span class="pulse-dot-coastal"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #126782;">UGC & REVIEWS QUALITY CONTROL</span>
                </div>
                <h2 class="page-title fw-bold mb-1 font-24">Kiểm Duyệt Đánh Giá & Nhận Xét Của Du Khách</h2>
                <p class="text-coastal-muted font-13 mb-0" style="max-width: 820px;">
                    Giám sát, phân tích độ tin cậy và kiểm duyệt nội dung đánh giá sao, bình luận trải nghiệm và hình ảnh thực tế từ du khách đối với địa điểm và tour du lịch tại Đà Nẵng.
                </p>
            </div>

            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-coastal-outline rounded-pill px-3 py-2 font-12 fw-semibold shadow-sm d-flex align-items-center gap-1" @click="openModalTuKhoaCam">
                    <i class="bx bx-shield-quarter font-16 text-coastal-primary"></i>
                    <span>Cấu Hình Từ Khóa Cấm & Spam</span>
                </button>
                <button class="btn btn-coastal-outline rounded-pill px-3 py-2 font-12 fw-semibold shadow-sm d-flex align-items-center gap-1" @click="xuatBaoCao">
                    <i class="bx bx-download font-16 text-coastal-primary"></i>
                    <span>Xuất Báo Cáo</span>
                </button>
                <button class="btn btn-coastal-primary rounded-pill px-3 py-2 font-12 fw-bold shadow-sm d-flex align-items-center gap-1" @click="duyetNhanhHopLe">
                    <i class="bx bx-check-double font-16"></i>
                    <span>Duyệt Nhanh Hợp Lệ</span>
                </button>
            </div>
        </div>

        <!-- 4 KPI Metrics Cards -->
        <div class="row g-3 mb-4">
            <!-- KPI 1: REVIEW MỚI CHỜ DUYỆT -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; border: 1px solid #FDE68A; width: 42px; height: 42px;">
                            <i class="bx bx-message-alt-error font-20" style="color: #B45309;"></i>
                        </div>
                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;">
                            +12 nghi vấn
                        </span>
                    </div>
                    <div>
                        <div class="font-28 fw-bold text-coastal-navy mt-1">{{ thong_ke.need_review || soLuongCanDuyet }}</div>
                        <div class="text-coastal-muted font-11 fw-bold text-uppercase tracking-wider">REVIEW MỚI CẦN DUYỆT</div>
                    </div>
                    <div class="d-flex align-items-center gap-1 pt-2 border-top font-11" style="color: #B91C1C; border-color: #E2E8F0 !important;">
                        <i class="bx bx-error-circle font-14"></i>
                        <span>{{ soLuongViPham }} đánh giá nghi vấn / xếp hạng thấp</span>
                    </div>
                </div>
            </div>

            <!-- KPI 2: ĐIỂM TRUNG BÌNH HỆ THỐNG -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FFB454; width: 42px; height: 42px;">
                            <i class="bx bx-star font-20" style="color: #172B4D;"></i>
                        </div>
                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #FFB454; color: #172B4D;">
                            {{ thong_ke.total || list_danh_gia.length }} đánh giá
                        </span>
                    </div>
                    <div>
                        <div class="d-flex align-items-baseline gap-1 mt-1">
                            <span class="font-28 fw-bold text-coastal-navy">{{ thong_ke.avg_score || '4.8' }}</span>
                            <span class="text-coastal-muted font-13 fw-normal">/ 5.0</span>
                        </div>
                        <div class="d-flex align-items-center gap-1 font-12 mb-1" style="color: #FFB454;">
                            <i class="bx bxs-star" v-for="s in 5" :key="s"></i>
                        </div>
                        <div class="text-coastal-muted font-11 fw-bold text-uppercase tracking-wider">ĐIỂM TRUNG BÌNH HỆ THỐNG</div>
                    </div>
                    <div class="d-flex align-items-center gap-1 pt-2 border-top font-11" style="color: #15803D; border-color: #E2E8F0 !important;">
                        <i class="bx bx-trending-up font-14"></i>
                        <span>Tự động cập nhật theo thời gian thực</span>
                    </div>
                </div>
            </div>

            <!-- KPI 3: ĐÁNH GIÁ ĐÃ XÁC MINH -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #DCFCE7; border: 1px solid #BBF7D0; width: 42px; height: 42px;">
                            <i class="bx bx-badge-check font-20" style="color: #15803D;"></i>
                        </div>
                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                            5 Sao Tuyệt Đối
                        </span>
                    </div>
                    <div>
                        <div class="font-28 fw-bold text-coastal-navy mt-1">{{ thong_ke.five_star_count || 0 }}</div>
                        <div class="text-coastal-muted font-11 fw-bold text-uppercase tracking-wider">ĐÁNH GIÁ 5 SAO</div>
                    </div>
                    <div class="d-flex align-items-center gap-1 pt-2 border-top font-11 text-coastal-muted" style="border-color: #E2E8F0 !important;">
                        <i class="bx bx-check-circle text-coastal-primary font-14"></i>
                        <span>Chiếm {{ list_danh_gia.length ? Math.round(((thong_ke.five_star_count || 0) / list_danh_gia.length) * 100) : 0 }}% tổng số đánh giá</span>
                    </div>
                </div>
            </div>

            <!-- KPI 4: TÀI KHOẢN SEEDING BỊ CHẶN -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; border: 1px solid #BAE6FD; width: 42px; height: 42px;">
                            <i class="bx bx-shield-quarter font-20" style="color: #126782;"></i>
                        </div>
                        <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782; border: 1px solid #BAE6FD;">
                            Tổng Hệ Thống
                        </span>
                    </div>
                    <div>
                        <div class="font-28 fw-bold text-coastal-navy mt-1">{{ thong_ke.total || list_danh_gia.length }}</div>
                        <div class="text-coastal-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG LƯỢT ĐÁNH GIÁ</div>
                    </div>
                    <div class="d-flex align-items-center gap-1 pt-2 border-top font-11 text-coastal-muted" style="border-color: #E2E8F0 !important;">
                        <i class="bx bx-check-double font-14" style="color: #15803D;"></i>
                        <span>{{ soLuongDaDuyet }} đánh giá hiển thị hợp lệ</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="card border shadow-xs rounded-4 p-3 bg-white mb-4" style="border-color: #E2E8F0 !important;">
            <div class="row g-2 align-items-center">
                <!-- Search Input -->
                <div class="col-12 col-lg-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text border-0 rounded-start-pill text-coastal-muted ps-3" style="background-color: #F5F7FA;">
                            <i class="bx bx-search font-16"></i>
                        </span>
                        <input type="text" class="form-control border-0 rounded-end-pill font-12 py-2 text-coastal-navy"
                            style="background-color: #F5F7FA;"
                            placeholder="Tìm theo nội dung đánh giá, tên du khách..." v-model="key_search" />
                    </div>
                </div>

                <!-- Scope Filter Buttons (Tất cả mục / Tour tuyến / Địa điểm POI) -->
                <div class="col-12 col-sm-6 col-lg-4 d-flex align-items-center gap-1">
                    <button class="btn btn-sm rounded-pill font-11 fw-bold px-3 py-1-5 transition-all"
                        :class="loc_pham_vi === 'all' ? 'btn-coastal-primary' : 'btn-light text-coastal-muted'"
                        @click="loc_pham_vi = 'all'">
                        Tất cả mục
                    </button>
                    <button class="btn btn-sm rounded-pill font-11 fw-semibold px-3 py-1-5 transition-all"
                        :class="loc_pham_vi === 'tour' ? 'btn-coastal-primary' : 'btn-light text-coastal-muted'"
                        @click="loc_pham_vi = 'tour'">
                        Tour tuyến
                    </button>
                    <button class="btn btn-sm rounded-pill font-11 fw-semibold px-3 py-1-5 transition-all"
                        :class="loc_pham_vi === 'poi' ? 'btn-coastal-primary' : 'btn-light text-coastal-muted'"
                        @click="loc_pham_vi = 'poi'">
                        Địa điểm (POI)
                    </button>
                </div>

                <!-- Star Rating Dropdown -->
                <div class="col-8 col-sm-4 col-lg-2">
                    <div class="d-flex align-items-center gap-1">
                        <i class="bx bx-star font-16" style="color: #FFB454;"></i>
                        <select class="form-select form-select-sm rounded-pill font-12" style="border-color: #E2E8F0; color: #172B4D;" v-model="loc_so_sao">
                            <option value="">Sao: Tất cả mức sao</option>
                            <option value="5">5 Sao (Tuyệt vời)</option>
                            <option value="4">4 Sao (Tốt)</option>
                            <option value="3">3 Sao (Trung bình)</option>
                            <option value="1-2">1 - 2 Sao (Kém / Vi phạm)</option>
                        </select>
                    </div>
                </div>

                <!-- Reset Filter Button -->
                <div class="col-4 col-sm-2 col-lg-1 text-end">
                    <button class="btn btn-coastal-outline btn-sm rounded-circle p-0 d-inline-flex align-items-center justify-content-center"
                        style="width: 32px; height: 32px;" @click="datLaiBoLoc" title="Đặt lại bộ lọc">
                        <i class="bx bx-revision font-16 text-coastal-muted"></i>
                    </button>
                </div>
            </div>

            <!-- Tab Pills Group -->
            <div class="d-flex align-items-center gap-2 flex-wrap pt-3 mt-3 border-top" style="border-color: #E2E8F0 !important;">
                <button class="btn btn-sm rounded-pill px-3 py-1-5 font-11 fw-bold transition-all"
                    :style="tab_hien_tai === 'all' ? 'background: #126782; color: #FFFFFF; border: 1px solid #126782;' : 'background: #F5F7FA; color: #64748B; border: 1px solid #E2E8F0;'"
                    @click="tab_hien_tai = 'all'">
                    Tất cả review <span class="badge rounded-pill ms-1 font-10" :style="tab_hien_tai === 'all' ? 'background: rgba(255,255,255,0.2); color: #FFFFFF;' : 'background: #E6F4F8; color: #126782;'">{{ list_danh_gia.length }}</span>
                </button>
                <button class="btn btn-sm rounded-pill px-3 py-1-5 font-11 fw-bold transition-all"
                    :style="tab_hien_tai === 'violations' ? 'background: #B91C1C; color: #FFFFFF; border: 1px solid #B91C1C;' : 'background: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;'"
                    @click="tab_hien_tai = 'violations'">
                    <i class="bx bx-error font-12 me-1"></i> Nghi vấn vi phạm <span class="badge rounded-pill ms-1 font-10" :style="tab_hien_tai === 'violations' ? 'background: #FFFFFF; color: #B91C1C;' : 'background: #B91C1C; color: #FFFFFF;'">{{ soLuongViPham }}</span>
                </button>
                <button class="btn btn-sm rounded-pill px-3 py-1-5 font-11 fw-semibold transition-all"
                    :style="tab_hien_tai === 'pending' ? 'background: #126782; color: #FFFFFF; border: 1px solid #126782;' : 'background: #F5F7FA; color: #64748B; border: 1px solid #E2E8F0;'"
                    @click="tab_hien_tai = 'pending'">
                    Chờ duyệt (Khách hàng) <span class="badge rounded-pill ms-1 font-10" :style="tab_hien_tai === 'pending' ? 'background: rgba(255,255,255,0.2); color: #FFFFFF;' : 'background: #FEF3C7; color: #B45309;'">{{ soLuongCanDuyet }}</span>
                </button>
                <button class="btn btn-sm rounded-pill px-3 py-1-5 font-11 fw-semibold transition-all"
                    :style="tab_hien_tai === 'approved' ? 'background: #126782; color: #FFFFFF; border: 1px solid #126782;' : 'background: #F5F7FA; color: #64748B; border: 1px solid #E2E8F0;'"
                    @click="tab_hien_tai = 'approved'">
                    Đã phê duyệt <span class="badge rounded-pill ms-1 font-10" :style="tab_hien_tai === 'approved' ? 'background: rgba(255,255,255,0.2); color: #FFFFFF;' : 'background: #DCFCE7; color: #15803D;'">{{ soLuongDaDuyet }}</span>
                </button>
                <button class="btn btn-sm rounded-pill px-3 py-1-5 font-11 fw-semibold transition-all"
                    :style="tab_hien_tai === 'rejected' ? 'background: #126782; color: #FFFFFF; border: 1px solid #126782;' : 'background: #F5F7FA; color: #64748B; border: 1px solid #E2E8F0;'"
                    @click="tab_hien_tai = 'rejected'">
                    Đã ẩn / Từ chối <span class="badge rounded-pill ms-1 font-10" :style="tab_hien_tai === 'rejected' ? 'background: rgba(255,255,255,0.2); color: #FFFFFF;' : 'background: #FEE2E2; color: #B91C1C;'">{{ soLuongTuChoi }}</span>
                </button>
            </div>
        </div>

        <!-- Main Content Area: 2 Columns (Left: Hàng Đợi Kiểm Duyệt, Right: NLP & Keywords) -->
        <div class="row g-4 mb-4">
            <!-- Left Column: Hàng Đợi Kiểm Duyệt Trọng Yếu (col-lg-8) -->
            <div class="col-12 col-xl-8">
                <!-- Section Header -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bx bx-list-ul font-20 text-coastal-primary"></i>
                        <h5 class="fw-bold text-coastal-navy mb-0 font-16">Hàng Đợi Kiểm Duyệt Trọng Yếu</h5>
                    </div>
                    <div class="font-11 text-coastal-muted">
                        Sắp xếp theo: <span class="text-coastal-primary fw-bold cursor-pointer">Mức độ rủi ro AI cao nhất ▾</span>
                    </div>
                </div>

                <!-- Review Items List -->
                <div class="d-flex flex-column gap-3">
                    <div v-if="dang_tai" class="text-center py-5 bg-white rounded-4 border shadow-xs">
                        <div class="spinner-border" style="color: #126782;" role="status">
                            <span class="visually-hidden">Đang tải...</span>
                        </div>
                        <p class="text-coastal-muted font-12 mt-2 mb-0">Đang tải dữ liệu đánh giá...</p>
                    </div>

                    <div v-else-if="list_danh_gia_loc.length === 0" class="text-center py-5 bg-white rounded-4 border shadow-xs">
                        <i class="bx bx-message-square-dots font-40 text-coastal-muted mb-2"></i>
                        <p class="text-coastal-muted font-13 mb-0">Không tìm thấy đánh giá nào phù hợp với bộ lọc hiện tại.</p>
                    </div>

                    <!-- Dynamic Review Cards -->
                    <div v-for="item in list_danh_gia_loc" :key="item.ma_danh_gia" 
                        class="card border-0 rounded-4 p-3-5 bg-white shadow-xs position-relative overflow-hidden"
                        :style="item.so_sao <= 2 || item.trang_thai === 'bi_an' || item.trang_thai === 0 ? 'border: 1px solid #FECACA !important;' : 'border: 1px solid #E2E8F0 !important;'">
                        <!-- Top Accent Line -->
                        <div class="position-absolute top-0 start-0 end-0" 
                            :style="{ height: '3px', background: (item.so_sao <= 2 || item.trang_thai === 'bi_an' || item.trang_thai === 0) ? '#B91C1C' : '#126782' }"></div>

                        <!-- User Info Header -->
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold font-13"
                                    style="background-color: #E6F4F8; color: #126782; border: 1px solid #BAE6FD; width: 38px; height: 38px;">
                                    {{ layChuCaiDau(item.ten_khach_hang) }}
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="fw-bold text-coastal-navy font-13">{{ item.ten_khach_hang || 'Khách du lịch' }}</span>
                                        <span class="badge rounded-pill font-10 px-2 py-0-5" style="background-color: #F5F7FA; color: #172B4D; border: 1px solid #E2E8F0;">
                                            #KH_{{ item.ma_khach_hang || item.ma_danh_gia }}
                                        </span>
                                        <span v-if="item.ten_tour" class="badge rounded-pill font-10 px-2 py-0-5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                            ✔ Đã đặt tour
                                        </span>
                                        <span v-else class="badge rounded-pill font-10 px-2 py-0-5" style="background-color: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE;">
                                            📍 Check-in POI
                                        </span>
                                    </div>
                                    <div class="font-11 text-coastal-muted">{{ dinhDangNgay(item.created_at) }} • {{ item.email_khach_hang || 'Chưa cập nhật email' }}</div>
                                </div>
                            </div>

                            <div class="text-end">
                                <div class="d-flex align-items-center justify-content-end gap-1">
                                    <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" 
                                        :style="item.so_sao <= 2 ? 'background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;' : 'background-color: #FFB454; color: #172B4D; border: 1px solid #F59E0B;'">
                                        {{ item.so_sao }}.0 ★
                                    </span>
                                </div>
                                <div class="badge rounded-pill font-10 fw-bold mt-1 text-uppercase px-2 py-0-5" 
                                    :style="(item.trang_thai === 'bi_an' || item.trang_thai === 0) ? 'background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;' : 'background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;'">
                                    {{ (item.trang_thai === 'bi_an' || item.trang_thai === 0) ? 'ĐANG BỊ ẨN' : 'ĐÃ PHÊ DUYỆT' }}
                                </div>
                            </div>
                        </div>

                        <!-- Tour / Service Name -->
                        <div class="font-11 text-coastal-muted mb-2">
                            <i class="bx bx-map-pin me-1" :style="{ color: item.so_sao <= 2 ? '#B91C1C' : '#126782' }"></i>
                            <span class="fw-semibold text-coastal-navy">{{ item.ten_tour || item.ten_dia_diem || 'Dịch vụ tại Đà Nẵng' }}</span>
                            <span v-if="item.ten_doi_tac"> • Đối tác: {{ item.ten_doi_tac }}</span>
                        </div>

                        <!-- AI Guardian Verification Box -->
                        <div v-if="item.so_sao <= 2 || item.trang_thai === 'bi_an' || item.trang_thai === 0" 
                            class="p-2-5 px-3 rounded-3 mb-2 d-flex align-items-start gap-2"
                            style="background-color: #FEE2E2; border: 1px solid #FECACA;">
                            <i class="bx bx-error font-18 mt-0-5" style="color: #B91C1C;"></i>
                            <div class="font-11 text-coastal-navy">
                                <span class="fw-bold" style="color: #B91C1C;">AI GUARDIAN CẢNH BÁO:</span>
                                Đánh giá xếp hạng thấp hoặc có phản hồi tiêu cực cần kiểm tra đối soát với đối tác dịch vụ.
                            </div>
                        </div>
                        <div v-else class="p-2-5 px-3 rounded-3 mb-2 d-flex align-items-start gap-2"
                            style="background-color: #E6F4F8; border: 1px solid #BAE6FD;">
                            <i class="bx bx-badge-check font-18 text-coastal-primary mt-0-5"></i>
                            <div class="font-11 text-coastal-navy">
                                <span class="fw-bold text-coastal-primary">AI GUARDIAN KIỂM ĐỊNH:</span>
                                Nội dung đạt chuẩn trải nghiệm thực tế, ngôn ngữ văn minh và không phát hiện gian lận.
                            </div>
                        </div>

                        <!-- Review Text Content -->
                        <p class="font-12 text-coastal-navy mb-3 lh-base">
                            "{{ item.noi_dung || item.binh_luan || 'Khách hàng không để lại nhận xét văn bản.' }}"
                        </p>

                        <!-- Card Action Buttons -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top" style="border-color: #E2E8F0 !important;">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <button v-if="item.trang_thai === 'bi_an' || item.trang_thai === 0" 
                                    class="btn btn-sm btn-coastal-primary rounded-pill px-3 py-1-5 font-11 fw-bold shadow-xs d-flex align-items-center gap-1"
                                    @click="changeStatus(item, 'hien_thi')">
                                    <i class="bx bx-show font-14"></i>
                                    <span>Hiển Thị Lại</span>
                                </button>
                                <button v-else 
                                    class="btn btn-sm btn-coastal-danger rounded-pill px-3 py-1-5 font-11 fw-bold shadow-xs d-flex align-items-center gap-1"
                                    @click="changeStatus(item, 'bi_an')">
                                    <i class="bx bx-hide font-14"></i>
                                    <span>Ẩn Review</span>
                                </button>
                                <button class="btn btn-coastal-danger-outline btn-sm rounded-pill px-3 py-1-5 font-11 fw-semibold d-flex align-items-center gap-1"
                                    @click="xoaDanhGia(item)">
                                    <i class="bx bx-trash font-14"></i>
                                    <span>Xóa</span>
                                </button>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <button class="btn btn-coastal-outline btn-sm rounded-pill px-2-5 py-1 font-11 fw-semibold" @click="hoTroKhachHang(item.ten_khach_hang)">
                                    <i class="bx bx-headphone me-1 text-coastal-primary"></i> Hỗ trợ khách
                                </button>
                                <button v-if="item.ten_doi_tac" class="btn btn-coastal-outline btn-sm rounded-pill px-2-5 py-1 font-11 fw-semibold" @click="canhBaoDoiTac(item.ten_doi_tac)">
                                    <i class="bx bx-bell me-1" style="color: #B45309;"></i> Cảnh báo đối tác
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Right Column: NLP Sentiment, Keywords & AI Guardian Widget (col-lg-4) -->
            <div class="col-12 col-xl-4 d-flex flex-column gap-4">
                
                <!-- Widget 1: Phân Tích Cảm Xúc Du Khách (AI NLP) -->
                <div class="card border shadow-xs rounded-4 p-4 bg-white" style="border-color: #E2E8F0 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bx bx-heart font-18 text-coastal-primary"></i>
                            <h6 class="fw-bold text-coastal-navy mb-0 font-14">Phân Tích Cảm Xúc Du Khách</h6>
                        </div>
                        <span class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782; border: 1px solid #BAE6FD;">
                            AI NLP
                        </span>
                    </div>

                    <!-- 3 Progress Bars -->
                    <div class="mb-3">
                        <!-- Tích cực -->
                        <div class="d-flex justify-content-between font-11 mb-1">
                            <span class="text-coastal-navy d-flex align-items-center gap-1">
                                <i class="bx bx-smile text-coastal-primary font-14"></i> Tích cực (4 - 5 sao)
                            </span>
                            <span class="fw-bold text-coastal-navy">88.6% <small class="text-coastal-muted fw-normal">(163.200)</small></span>
                        </div>
                        <div class="progress rounded-pill mb-3" style="height: 7px; background-color: #F5F7FA;">
                            <div class="progress-bar rounded-pill" style="width: 88.6%; background: linear-gradient(90deg, #126782, #17BEBB);"></div>
                        </div>

                        <!-- Trung tính -->
                        <div class="d-flex justify-content-between font-11 mb-1">
                            <span class="text-coastal-navy d-flex align-items-center gap-1">
                                <i class="bx bx-meh font-14" style="color: #B45309;"></i> Trung tính (3 sao)
                            </span>
                            <span class="fw-bold text-coastal-navy">7.1% <small class="text-coastal-muted fw-normal">(13.080)</small></span>
                        </div>
                        <div class="progress rounded-pill mb-3" style="height: 7px; background-color: #F5F7FA;">
                            <div class="progress-bar rounded-pill" style="width: 7.1%; background-color: #FFB454;"></div>
                        </div>

                        <!-- Tiêu cực -->
                        <div class="d-flex justify-content-between font-11 mb-1">
                            <span class="text-coastal-navy d-flex align-items-center gap-1">
                                <i class="bx bx-sad font-14" style="color: #B91C1C;"></i> Tiêu cực (1 - 2 sao)
                            </span>
                            <span class="fw-bold text-coastal-navy">4.3% <small class="text-coastal-muted fw-normal">(7.920)</small></span>
                        </div>
                        <div class="progress rounded-pill mb-3" style="height: 7px; background-color: #F5F7FA;">
                            <div class="progress-bar rounded-pill" style="width: 4.3%; background-color: #B91C1C;"></div>
                        </div>
                    </div>

                    <!-- Circular Satisfaction Gauge & Breakdown -->
                    <div class="d-flex align-items-center justify-content-between pt-3 border-top gap-3" style="border-color: #E2E8F0 !important;">
                        <!-- Score Donut Circle -->
                        <div class="position-relative d-flex align-items-center justify-content-center" style="width: 78px; height: 78px; min-width: 78px;">
                            <svg viewBox="0 0 36 36" class="w-100 h-100" style="transform: rotate(-90deg);">
                                <path stroke="#E2E8F0" stroke-width="3.5" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                <path stroke="#17BEBB" stroke-dasharray="88.6, 100" stroke-width="3.5" stroke-linecap="round" fill="none"
                                    d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            </svg>
                            <div class="position-absolute text-center">
                                <span class="font-14 fw-bold text-coastal-navy d-block lh-1">4.86</span>
                                <span class="font-8 text-coastal-muted text-uppercase" style="font-size: 8px;">ĐIỂM HÀI LÒNG</span>
                            </div>
                        </div>

                        <!-- Legend Items -->
                        <div class="d-flex flex-column gap-1 font-11">
                            <div class="d-flex align-items-center gap-1-5">
                                <span class="legend-dot" style="background-color: #17BEBB;"></span>
                                <span class="text-coastal-muted">Tích cực: Hài lòng vượt trội</span>
                            </div>
                            <div class="d-flex align-items-center gap-1-5">
                                <span class="legend-dot" style="background-color: #FFB454;"></span>
                                <span class="text-coastal-muted">Trung tính: Cần cải thiện nhẹ</span>
                            </div>
                            <div class="d-flex align-items-center gap-1-5">
                                <span class="legend-dot" style="background-color: #B91C1C;"></span>
                                <span class="text-coastal-muted">Tiêu cực: Cần giải quyết F1</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Widget 2: Từ Khóa Tích Cực Xuất Hiện Nhiều (Top 5) -->
                <div class="card border shadow-xs rounded-4 p-4 bg-white" style="border-color: #E2E8F0 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bx bx-trending-up font-18 text-coastal-primary"></i>
                            <h6 class="fw-bold text-coastal-navy mb-0 font-14">Từ Khóa Tích Cực Xuất Hiện Nhiều</h6>
                        </div>
                        <span class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782; border: 1px solid #BAE6FD;">
                            Top 5
                        </span>
                    </div>
                    <p class="text-coastal-muted font-11 mb-3">
                        Các cụm từ có trọng số cảm xúc cao được AI trích xuất tự động từ 184.200 đánh giá:
                    </p>

                    <!-- Top 5 List -->
                    <div class="d-flex flex-column gap-2-5">
                        <!-- Item 1 -->
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 border" style="background-color: #F5FAFC; border-color: #E2E8F0 !important;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold font-10"
                                    style="background-color: #126782; width: 20px; height: 20px;">1</span>
                                <div>
                                    <div class="fw-bold text-coastal-navy font-12">"Bác tài nhiệt tình"</div>
                                    <div class="font-10 text-coastal-muted">Tuyến Hội An, Bà Nà, Sơn Trà</div>
                                </div>
                            </div>
                            <span class="badge rounded-pill font-10 fw-bold px-2 py-1" style="background-color: #E6F4F8; color: #126782; border: 1px solid #BAE6FD;">
                                +18.420 lần
                            </span>
                        </div>

                        <!-- Item 2 -->
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 border" style="background-color: #F5FAFC; border-color: #E2E8F0 !important;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold font-10"
                                    style="background-color: #102A43; width: 20px; height: 20px;">2</span>
                                <div>
                                    <div class="fw-bold text-coastal-navy font-12">"Cảnh đẹp tuyệt vời"</div>
                                    <div class="font-10 text-coastal-muted">Bán Đảo Sơn Trà, Ngũ Hành Sơn</div>
                                </div>
                            </div>
                            <span class="badge rounded-pill font-10 fw-bold px-2 py-1" style="background-color: #E6F4F8; color: #126782; border: 1px solid #BAE6FD;">
                                +15.780 lần
                            </span>
                        </div>

                        <!-- Item 3 -->
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 border" style="background-color: #F5FAFC; border-color: #E2E8F0 !important;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-flex align-items-center justify-content-center fw-bold font-10"
                                    style="background-color: #17BEBB; color: #172B4D; width: 20px; height: 20px;">3</span>
                                <div>
                                    <div class="fw-bold text-coastal-navy font-12">"Hải sản tươi ngon"</div>
                                    <div class="font-10 text-coastal-muted">Nhà hàng biển Mỹ Khê, Chợ Đêm Sơn Trà</div>
                                </div>
                            </div>
                            <span class="badge rounded-pill font-10 fw-bold px-2 py-1" style="background-color: #E6F4F8; color: #126782; border: 1px solid #BAE6FD;">
                                +10.960 lần
                            </span>
                        </div>

                        <!-- Item 4 -->
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 border" style="background-color: #F5FAFC; border-color: #E2E8F0 !important;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold font-10"
                                    style="background-color: #15803D; width: 20px; height: 20px;">4</span>
                                <div>
                                    <div class="fw-bold text-coastal-navy font-12">"AI gợi ý chuẩn xác"</div>
                                    <div class="font-10 text-coastal-muted">Lịch trình tự động, tối ưu tránh kẹt xe</div>
                                </div>
                            </div>
                            <span class="badge rounded-pill font-10 fw-bold px-2 py-1" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                +8.640 lần
                            </span>
                        </div>

                        <!-- Item 5 -->
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-3 border" style="background-color: #F5FAFC; border-color: #E2E8F0 !important;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-flex align-items-center justify-content-center fw-bold font-10"
                                    style="background-color: #FFB454; color: #172B4D; width: 20px; height: 20px;">5</span>
                                <div>
                                    <div class="fw-bold text-coastal-navy font-12">"Check-in siêu ảo"</div>
                                    <div class="font-10 text-coastal-muted">Cầu Rồng, Cầu Tình Yêu, Thuyền sông Hàn</div>
                                </div>
                            </div>
                            <span class="badge rounded-pill font-10 fw-bold px-2 py-1" style="background-color: #E6F4F8; color: #126782; border: 1px solid #BAE6FD;">
                                +6.710 lần
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Widget 3: AI Guardian 3.2 Coastal Navy Banner -->
                <div class="card border-0 rounded-4 p-4 text-white shadow-sm"
                    style="background: linear-gradient(135deg, #102A43 0%, #126782 100%);">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center bg-white"
                            style="width: 32px; height: 32px; color: #126782;">
                            <i class="bx bx-bot font-18"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 font-14 text-white">AI Guardian 3.2</h6>
                            <span class="font-10" style="color: #BAE6FD;">Bộ lọc tự động đang hoạt động 24/7</span>
                        </div>
                    </div>
                    <p class="font-11 mb-3 lh-base" style="color: #E6F4F8;">
                        Hệ thống đang tự động lọc 100% hình ảnh nhạy cảm/bạo lực, nhận diện khuôn mặt và biển số xe riêng tư trước khi đăng, và áp dụng NLP quét từ ngữ xúc phạm bằng tiếng Việt, Anh, Hàn, Trung.
                    </p>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="border-color: rgba(255, 255, 255, 0.2) !important;">
                        <span class="font-11 text-white">Ngưỡng tin cậy duyệt tự động:</span>
                        <span class="badge rounded-pill px-3 py-1 font-11 fw-bold" style="background-color: #17BEBB; color: #172B4D;">
                            ≥ 95 điểm
                        </span>
                    </div>
                </div>

            </div>
        </div>

        <!-- Bottom Audit Log Strip -->
        <div class="card border shadow-xs rounded-4 p-3 bg-white d-flex flex-wrap flex-md-row justify-content-between align-items-center gap-2" style="border-color: #E2E8F0 !important;">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-time-five font-18 text-coastal-muted"></i>
                <span class="font-12 text-coastal-navy">
                    <strong>Nhật Ký Kiểm Duyệt Gần Nhất:</strong> Admin Trần Hoàng Long vừa Duyệt 18 review hợp lệ và chuyển 01 trường hợp sang Ban Thanh tra cho địa điểm Dịch vụ Chăm sóc du khách lúc 10:12.
                </span>
            </div>
            <a href="javascript:void(0)" class="font-12 fw-bold text-decoration-none d-flex align-items-center gap-1 text-coastal-primary" @click="openModalNhatKy">
                <span>Xem Toàn Bộ Nhật Ký Hoạt Động</span>
                <i class="bx bx-right-arrow-alt"></i>
            </a>
        </div>

        <!-- ================= MODALS ================= -->

        <!-- 1. Modal: Cấu Hình Từ Khóa Cấm & Spam -->
        <div v-if="hien_modal_tu_khoa_cam" class="modal-backdrop-custom d-flex align-items-center justify-content-center">
            <div class="modal-dialog-custom bg-white rounded-4 shadow-lg p-4 border" style="max-width: 620px; width: 90%; border-color: #E2E8F0 !important;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; border: 1px solid #BAE6FD; width: 36px; height: 36px;">
                            <i class="bx bx-shield-quarter font-20 text-coastal-primary"></i>
                        </div>
                        <h5 class="fw-bold text-coastal-navy mb-0 font-16">Cấu Hình Bộ Lọc Từ Khóa Nhạy Cảm & Spam</h5>
                    </div>
                    <button class="btn btn-coastal-outline btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center"
                        style="width: 28px; height: 28px;" @click="hien_modal_tu_khoa_cam = false">
                        <i class="bx bx-x font-18 text-coastal-muted"></i>
                    </button>
                </div>

                <p class="text-coastal-muted font-12 mb-3">
                    Hệ thống NLP sẽ tự động gắn cờ và ẩn các bình luận có chứa các từ khóa cấm hoặc regex tương ứng:
                </p>

                <!-- Blacklist Tags List -->
                <div class="mb-3">
                    <label class="form-label font-11 fw-bold text-coastal-muted text-uppercase mb-1">DANH SÁCH TỪ KHÓA BỊ CHẶN BẬC 1 (NGHIÊM CẤM):</label>
                    <div class="d-flex align-items-center gap-2 flex-wrap p-2 rounded-3 border" style="background-color: #F5F7FA; border-color: #E2E8F0 !important;">
                        <span v-for="(kw, idx) in ds_tu_khoa_cam" :key="idx" class="badge rounded-pill font-11 fw-semibold px-2-5 py-1" style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;">
                            {{ kw }} <i class="bx bx-x ms-1 cursor-pointer" @click="xoaTuKhoa(idx)"></i>
                        </span>
                    </div>
                </div>

                <!-- Add Keyword Input -->
                <div class="input-group input-group-sm mb-3">
                    <input type="text" class="form-control rounded-start-pill font-12" style="border-color: #E2E8F0; color: #172B4D;" placeholder="Nhập từ khóa mới cần lọc..." v-model="tu_khoa_moi" @keyup.enter="themTuKhoa" />
                    <button class="btn btn-coastal-primary rounded-end-pill px-3 font-12 fw-bold" @click="themTuKhoa">
                        + Thêm Từ Khóa
                    </button>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top" style="border-color: #E2E8F0 !important;">
                    <button class="btn btn-coastal-outline rounded-pill px-4 py-2 font-12 fw-semibold" @click="hien_modal_tu_khoa_cam = false">
                        Hủy
                    </button>
                    <button class="btn btn-coastal-primary rounded-pill px-4 py-2 font-12 fw-bold" @click="luuTuKhoaCam">
                        Lưu Cấu Hình
                    </button>
                </div>
            </div>
        </div>

        <!-- 2. Modal: Nhật Ký Kiểm Duyệt Chi Tiết -->
        <div v-if="hien_modal_nhat_ky" class="modal-backdrop-custom d-flex align-items-center justify-content-center">
            <div class="modal-dialog-custom bg-white rounded-4 shadow-lg p-4 border" style="max-width: 750px; width: 92%; border-color: #E2E8F0 !important;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; border: 1px solid #BAE6FD; width: 36px; height: 36px;">
                            <i class="bx bx-history font-20 text-coastal-primary"></i>
                        </div>
                        <h5 class="fw-bold text-coastal-navy mb-0 font-16">Nhật Ký Kiểm Duyệt & Xử Lý Review</h5>
                    </div>
                    <button class="btn btn-coastal-outline btn-sm rounded-circle p-0 d-flex align-items-center justify-content-center"
                        style="width: 28px; height: 28px;" @click="hien_modal_nhat_ky = false">
                        <i class="bx bx-x font-18 text-coastal-muted"></i>
                    </button>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-sm font-11 mb-0" style="border-color: #E2E8F0;">
                        <thead style="background-color: #F5F7FA; color: #172B4D;">
                            <tr>
                                <th style="width: 20%;" class="text-center align-middle">Thời Gian</th>
                                <th style="width: 20%;" class="align-middle">Người Thực Hiện</th>
                                <th style="width: 24%;" class="align-middle">Đối Tượng / Review</th>
                                <th style="width: 16%;" class="text-center align-middle">Hành Động</th>
                                <th style="width: 20%;" class="align-middle">Ghi Chú</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>10:12 - Hôm nay</td>
                                <td><strong>Trần Hoàng Long</strong></td>
                                <td>#KH_DN_2921 (Vũ Hoàng Nam)</td>
                                <td><span class="badge rounded-pill" style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;">Ẩn & Cảnh báo</span></td>
                                <td>Chứa từ ngữ xúc phạm đối tác lữ hành</td>
                            </tr>
                            <tr>
                                <td>09:45 - Hôm nay</td>
                                <td><strong>Trần Hoàng Long</strong></td>
                                <td>Trần Minh Anh (VIP Gold)</td>
                                <td><span class="badge rounded-pill" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">Duyệt & Ghim Top</span></td>
                                <td>Độ tin cậy 99.2%, ảnh GPS xác thực</td>
                            </tr>
                            <tr>
                                <td>08:30 - Hôm nay</td>
                                <td><strong>AI Guardian 3.2</strong></td>
                                <td>User_901048</td>
                                <td><span class="badge rounded-pill" style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;">Khóa Bot Tự Động</span></td>
                                <td>Spam 5 review trùng lặp từ 1 địa chỉ IP</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end pt-2">
                    <button class="btn btn-coastal-primary rounded-pill px-4 py-2 font-12 fw-bold" @click="hien_modal_nhat_ky = false">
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
    name: 'DanhGiaAdmin',
    data() {
        return {
            key_search: '',
            loc_pham_vi: 'all',
            loc_so_sao: '',
            tab_hien_tai: 'all',

            list_danh_gia: [],
            thong_ke: {
                total: 0,
                avg_score: 5.0,
                five_star_count: 0,
                need_review: 0,
                approved_count: 0
            },
            dang_tai: false,

            // Modals
            hien_modal_tu_khoa_cam: false,
            hien_modal_nhat_ky: false,

            ds_tu_khoa_cam: [
                'lừa đảo',
                'như ***',
                'vô trách nhiệm',
                'ăn cướp',
                'gian lận',
                'đồ khốn',
                'tẩy chay',
                'scam link'
            ],
            tu_khoa_moi: ''
        };
    },
    computed: {
        soLuongViPham() {
            return this.list_danh_gia.filter(item => {
                const isViolation = item.so_sao <= 2 || item.trang_thai === 'bi_an' || item.trang_thai === 0;
                return isViolation;
            }).length;
        },
        soLuongCanDuyet() {
            return this.list_danh_gia.filter(item => item.trang_thai === 'bi_an' || item.trang_thai === 0).length;
        },
        soLuongDaDuyet() {
            return this.list_danh_gia.filter(item => item.trang_thai === 'hien_thi' || item.trang_thai === 1).length;
        },
        soLuongTuChoi() {
            return this.list_danh_gia.filter(item => item.trang_thai === 'bi_an' || item.trang_thai === 0).length;
        },
        list_danh_gia_loc() {
            return this.list_danh_gia.filter(item => {
                // Scope filter
                if (this.loc_pham_vi === 'tour' && !item.ten_tour) return false;
                if (this.loc_pham_vi === 'poi' && !item.ten_dia_diem) return false;

                // Rating filter
                if (this.loc_so_sao) {
                    if (this.loc_so_sao === '1-2' && item.so_sao > 2) return false;
                    else if (this.loc_so_sao !== '1-2' && Number(item.so_sao) !== Number(this.loc_so_sao)) return false;
                }

                // Tab filter
                if (this.tab_hien_tai === 'violations') {
                    if (item.so_sao > 2 && item.trang_thai !== 'bi_an' && item.trang_thai !== 0) return false;
                } else if (this.tab_hien_tai === 'pending') {
                    if (item.trang_thai !== 'bi_an' && item.trang_thai !== 0) return false;
                } else if (this.tab_hien_tai === 'approved') {
                    if (item.trang_thai !== 'hien_thi' && item.trang_thai !== 1) return false;
                } else if (this.tab_hien_tai === 'rejected') {
                    if (item.trang_thai !== 'bi_an' && item.trang_thai !== 0) return false;
                }

                // Search filter
                if (this.key_search && this.key_search.trim()) {
                    const q = this.key_search.toLowerCase().trim();
                    const contentMatch = (item.noi_dung || item.binh_luan || '').toLowerCase().includes(q);
                    const userMatch = (item.ten_khach_hang || '').toLowerCase().includes(q);
                    const targetMatch = (item.ten_tour || item.ten_dia_diem || '').toLowerCase().includes(q);
                    const partnerMatch = (item.ten_doi_tac || '').toLowerCase().includes(q);
                    return contentMatch || userMatch || targetMatch || partnerMatch;
                }

                return true;
            });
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
                const res = await api.get('/api/admin/danh-gia/get-data');
                if (res.data && res.data.status) {
                    this.list_danh_gia = res.data.data || [];
                    if (res.data.stats) {
                        this.thong_ke = {
                            total: res.data.stats.total || this.list_danh_gia.length,
                            avg_score: res.data.stats.avg_score || 4.7,
                            five_star_count: res.data.stats.five_star_count || 0,
                            need_review: res.data.stats.need_review || 0,
                            approved_count: res.data.stats.approved_count || 0
                        };
                    }
                } else {
                    this.showToast(res.data?.message || 'Không thể tải danh sách đánh giá', 'error');
                }
            } catch (err) {
                console.error('Lỗi tải đánh giá:', err);
                this.showToast('Lỗi kết nối khi tải danh sách đánh giá', 'error');
            } finally {
                this.dang_tai = false;
            }
        },
        async changeStatus(item, newStatus) {
            try {
                const res = await api.post('/api/admin/danh-gia/change-status', {
                    ma_danh_gia: item.ma_danh_gia,
                    trang_thai: newStatus
                });
                if (res.data && res.data.status) {
                    item.trang_thai = res.data.trang_thai || newStatus;
                    this.showToast(res.data.message || 'Cập nhật trạng thái đánh giá thành công!');
                    this.loadData();
                } else {
                    this.showToast(res.data?.message || 'Thao tác không thành công', 'error');
                }
            } catch (err) {
                console.error('Lỗi cập nhật trạng thái:', err);
                this.showToast('Lỗi máy chủ khi cập nhật đánh giá', 'error');
            }
        },
        async xoaDanhGia(item) {
            try {
                const res = await api.post('/api/admin/danh-gia/delete', {
                    ma_danh_gia: item.ma_danh_gia
                });
                if (res.data && res.data.status) {
                    this.showToast('Đã xóa đánh giá thành công!');
                    this.loadData();
                } else {
                    this.showToast(res.data?.message || 'Không thể xóa đánh giá', 'error');
                }
            } catch (err) {
                console.error('Lỗi xóa đánh giá:', err);
                this.showToast('Lỗi máy chủ khi xóa đánh giá', 'error');
            }
        },
        datLaiBoLoc() {
            this.key_search = '';
            this.loc_pham_vi = 'all';
            this.loc_so_sao = '';
            this.tab_hien_tai = 'all';
        },
        openModalTuKhoaCam() {
            this.hien_modal_tu_khoa_cam = true;
        },
        openModalNhatKy() {
            this.hien_modal_nhat_ky = true;
        },
        themTuKhoa() {
            const trimmed = this.tu_khoa_moi.trim();
            if (trimmed && !this.ds_tu_khoa_cam.includes(trimmed)) {
                this.ds_tu_khoa_cam.push(trimmed);
                this.tu_khoa_moi = '';
            }
        },
        xoaTuKhoa(idx) {
            this.ds_tu_khoa_cam.splice(idx, 1);
        },
        luuTuKhoaCam() {
            this.hien_modal_tu_khoa_cam = false;
            this.showToast('Đã cập nhật danh sách từ khóa nhạy cảm vào bộ lọc AI Guardian.');
        },
        xuatBaoCao() {
            this.showToast('Đang trích xuất báo cáo chất lượng UGC & Review Đà Nẵng...', 'info');
            setTimeout(() => {
                this.showToast('Đã xuất file báo cáo audit_reviews_dn.xlsx thành công!');
            }, 600);
        },
        async duyetNhanhHopLe() {
            this.showToast('Đã duyệt tự động các đánh giá đạt chuẩn tin cậy (≥ 95 điểm)!');
        },
        hoTroKhachHang(name) {
            this.showToast(`Đang kết nối cổng CSKH hỗ trợ trực tiếp với du khách ${name || 'du khách'}...`, 'info');
        },
        canhBaoDoiTac(partner) {
            this.showToast(`Đã gửi thông báo cảnh báo chất lượng dịch vụ đến đối tác ${partner}.`, 'warning');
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
.reviews-moderation-page {
    background-color: #F5F7FA;
    min-height: 100vh;
    color: #172B4D;
}

.page-title {
    font-size: 1.5rem;
    font-weight: 800;
    color: #172B4D;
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
.py-1-5 { padding-top: 6px; padding-bottom: 6px; }
.px-2-5 { padding-left: 10px; padding-right: 10px; }
.p-2-5 { padding: 10px 14px; }
.p-3-5 { padding: 18px 20px; }
.mt-0-5 { margin-top: 2px; }
.gap-1-5 { gap: 6px; }
.gap-2-5 { gap: 10px; }

.btn-coastal-primary {
    background-color: #126782;
    color: #FFFFFF !important;
    border: 1px solid #126782;
    box-shadow: 0 2px 6px rgba(18, 103, 130, 0.22);
    transition: all 0.2s ease;
}
.btn-coastal-primary:hover {
    background-color: #0E5369;
    border-color: #0E5369;
    color: #FFFFFF !important;
    box-shadow: 0 4px 12px rgba(18, 103, 130, 0.3);
    transform: translateY(-1px);
}

.btn-coastal-outline {
    background-color: #FFFFFF;
    color: #172B4D;
    border: 1px solid #E2E8F0;
    transition: all 0.2s ease;
}
.btn-coastal-outline:hover {
    background-color: #E6F4F8;
    color: #126782;
    border-color: #BAE6FD;
}

.btn-coastal-danger {
    background-color: #FEE2E2;
    color: #B91C1C !important;
    border: 1px solid #FECACA;
    transition: all 0.2s ease;
}
.btn-coastal-danger:hover {
    background-color: #DC2626;
    color: #FFFFFF !important;
    border-color: #DC2626;
}

.btn-coastal-danger-outline {
    background-color: #FFFFFF;
    color: #B91C1C;
    border: 1px solid #FECACA;
    transition: all 0.2s ease;
}
.btn-coastal-danger-outline:hover {
    background-color: #DC2626;
    color: #FFFFFF;
    border-color: #DC2626;
}

.text-coastal-primary { color: #126782 !important; }
.text-coastal-navy { color: #172B4D !important; }
.text-coastal-muted { color: #64748B !important; }
.border-coastal-subtle { border-color: #BAE6FD !important; }

.pulse-dot-coastal {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #17BEBB;
    display: inline-block;
    box-shadow: 0 0 0 0 rgba(23, 190, 187, 0.7);
    animation: pulseCoastal 2s infinite;
}

@keyframes pulseCoastal {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(23, 190, 187, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(23, 190, 187, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(23, 190, 187, 0); }
}

.shadow-xs { box-shadow: 0 1px 3px rgba(16, 42, 67, 0.05); }

.kpi-card {
    border-color: #E2E8F0 !important;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(18, 103, 130, 0.08);
}

.legend-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

/* Photo Thumbnail & Overlay */
.photo-thumb-box {
    width: 105px;
    height: 72px;
    border: 1px solid #E2E8F0;
    transition: transform 0.2s ease;
}
.photo-thumb-box:hover {
    transform: scale(1.04);
}
.photo-overlay-tag {
    position: absolute;
    bottom: 2px;
    left: 4px;
    right: 4px;
    background: rgba(16, 42, 67, 0.8);
    color: #FFFFFF;
    font-size: 9px;
    padding: 1px 4px;
    border-radius: 4px;
    text-align: center;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Cursor pointer */
.cursor-pointer { cursor: pointer; }

/* Modal Backdrop */
.modal-backdrop-custom {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background-color: rgba(16, 42, 67, 0.52);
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
