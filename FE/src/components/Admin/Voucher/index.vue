<template>
    <div class="voucher-campaign-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2" style="background-color: #E6F4F8; border: 1px solid rgba(18, 103, 130, 0.22);">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #126782;">PLATFORM PROMOTIONS & SUBSIDY CAMPAIGNS</span>
                </div>
                <h2 class="page-title fw-bold text-dark mb-1 font-24">Quản Lý Chiến Dịch Voucher Sàn Du Lịch Đà Nẵng</h2>
                <p class="text-muted font-13 mb-0" style="max-width: 820px;">
                    Phát hành và điều phối ngân sách mã giảm giá do nền tảng tài trợ nhằm kích cầu du lịch TP Đà Nẵng, thúc đẩy du khách đặt tour và trải nghiệm dịch vụ mùa lễ hội DIFF 2025.
                </p>
            </div>

            <!-- Top Action Buttons -->
            <div class="d-flex flex-column align-items-end gap-2">
                <button class="btn btn-pink-gradient text-white rounded-pill px-4 py-2 font-12 fw-bold shadow-sm d-flex align-items-center gap-1" @click="moModalThem">
                    <i class="bx bx-plus font-16"></i>
                    <span>+ Tạo Chiến Dịch Voucher Mới</span>
                </button>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-1-5 font-11 fw-semibold shadow-2xs d-flex align-items-center gap-1" @click="moModalGiaiNgan">
                        <i class="bx bx-history font-14 text-purple"></i>
                        <span>Lịch Sử Giải Ngân</span>
                    </button>
                    <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-1-5 font-11 fw-semibold shadow-2xs d-flex align-items-center gap-1" @click="xuatBaoCaoRoi">
                        <i class="bx bx-download font-14" style="color: #126782;"></i>
                        <span>Xuất Báo Cáo ROI</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- 4 KPI Metrics Cards -->
        <div class="row g-3 mb-4">
            <!-- KPI 1: Ngân sách tài trợ đã duyệt -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">NGÂN SÁCH TÀI TRỢ ĐÃ DUYỆT</div>
                            <div class="font-22 fw-bold text-dark mt-1">2.500.000.000 đ</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 42px; height: 42px;">
                            <i class="bx bx-coin-stack font-20" style="color: #126782;"></i>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between align-items-center font-11 mb-1">
                            <span class="text-muted">Đã giải ngân: <b>1.620.000.000 đ</b></span>
                            <span class="fw-bold" style="color: #126782;">64.8%</span>
                        </div>
                        <div class="progress rounded-pill" style="height: 6px;">
                            <div class="progress-bar" style="width: 64.8%; background-color: #126782;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KPI 2: Voucher đang hoạt động -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">VOUCHER ĐANG HOẠT ĐỘNG</div>
                            <div class="d-flex align-items-baseline gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">08</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;">
                                    Kích cầu DIFF 2025
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 42px; height: 42px;">
                            <i class="bx bx-store-alt font-20" style="color: #B45309;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="text-muted font-11 d-flex align-items-center gap-1">
                            <i class="bx bx-check-circle font-14" style="color: #15803D;"></i> 100% tự động áp mã qua thuật toán SmartTrip AI
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 3: Lượt áp dụng thành công -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">LƯỢT ÁP DỤNG THÀNH CÔNG</div>
                            <div class="font-28 fw-bold text-dark mt-1">24.850</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #DBEAFE; width: 42px; height: 42px;">
                            <i class="bx bx-user-check font-20" style="color: #1D4ED8;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 fw-semibold" style="color: #1D4ED8;">
                            ↗ +18.4% so với cùng kỳ tuần trước
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 4: GMV Tour nhờ Voucher -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 text-white border shadow-xs h-100 d-flex flex-column justify-content-between" style="background: linear-gradient(135deg, #102A43 0%, #126782 100%); border-color: #102A43 !important;">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="font-11 fw-bold text-uppercase tracking-wider" style="color: #CBD5E1;">GMV TOUR NHỜ VOUCHER</div>
                            <div class="font-22 fw-bold text-white mt-1">14.850.000.000 đ</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: rgba(255, 255, 255, 0.16); width: 42px; height: 42px;">
                            <i class="bx bx-rocket font-20" style="color: #FFB454;"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top border-white border-opacity-25 font-11">
                        <span style="color: #E2E8F0;">18.450 đơn hoàn tất</span>
                        <span class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #FFB454; color: #172B4D;">
                            ROI x 9.1 LẦN
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="card border-0 rounded-4 shadow-xs bg-white p-3 mb-4">
            <!-- Row 1: Search + Category + Advanced Filter -->
            <div class="row g-2 align-items-center mb-3">
                <div class="col-12 col-md-6">
                    <div class="position-relative">
                        <i class="bx bx-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted font-16"></i>
                        <input 
                            type="text" 
                            v-model="key_search" 
                            class="form-control form-control-sm rounded-pill ps-5 bg-light border-0 font-12"
                            placeholder="Tìm theo mã voucher (VD: DANANG_DIFF25), tên chiến dịch"
                        />
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <select class="form-select form-select-sm rounded-pill bg-light border-0 font-12" v-model="loc_danh_muc">
                        <option value="">Tất cả danh mục tour áp dụng</option>
                        <option value="diff">Tour Pháo Hoa DIFF</option>
                        <option value="sea">Tour Biển Đảo & SUP</option>
                        <option value="heritage">Tour Di Sản & Văn Hóa</option>
                        <option value="combo">Tour Combo Ghép Nhóm</option>
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <button class="btn btn-sm btn-light w-100 rounded-pill font-12 fw-semibold text-secondary d-flex align-items-center justify-content-center gap-1" @click="datLaiBoLoc">
                        <i class="bx bx-slider-alt font-14"></i>
                        <span>Bộ lọc nâng cao</span>
                    </button>
                </div>
            </div>

            <!-- Row 2: Status Pills Filter -->
            <div class="d-flex align-items-center gap-1-5 flex-wrap font-11">
                <button 
                    class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                    :class="tab_hien_tai === 'active' ? 'btn-pink-gradient text-white shadow-xs' : 'btn-light text-muted'"
                    @click="tab_hien_tai = 'active'"
                >
                    Đang diễn ra (8)
                </button>
                <button 
                    class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                    :class="tab_hien_tai === 'upcoming' ? 'btn-pink-gradient text-white shadow-xs' : 'btn-light text-muted'"
                    @click="tab_hien_tai = 'upcoming'"
                >
                    Sắp phát hành (3)
                </button>
                <button 
                    class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                    :class="tab_hien_tai === 'expired' ? 'btn-pink-gradient text-white shadow-xs' : 'btn-light text-muted'"
                    @click="tab_hien_tai = 'expired'"
                >
                    Hết hạn / Hết ngân sách (15)
                </button>
                <button 
                    class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                    :class="tab_hien_tai === 'paused' ? 'btn-pink-gradient text-white shadow-xs' : 'btn-light text-muted'"
                    @click="tab_hien_tai = 'paused'"
                >
                    Tạm dừng (1)
                </button>
                <span class="badge rounded-pill font-11 fw-bold px-3 py-1 ms-md-auto" style="background-color: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE;">
                    ⚡ Áp dụng toàn sàn
                </span>
                <span class="badge rounded-pill font-11 fw-bold px-3 py-1" style="background-color: #E6F4F8; color: #126782; border: 1px solid rgba(18, 103, 130, 0.25);">
                    Khách hàng mới
                </span>
            </div>
        </div>

        <!-- Section Title: Chiến Dịch Voucher Toàn Sàn Đang Kích Hoạt -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <span class="dot-pink"></span>
                <h5 class="fw-bold text-dark mb-0 font-16">Chiến Dịch Voucher Toàn Sàn Đang Kích Hoạt</h5>
                <span class="text-muted font-12 fst-italic d-none d-md-inline">(Tự động cập nhật thời gian thực từ cơ sở dữ liệu `voucher_tour`)</span>
            </div>
            <span class="font-11 fw-semibold cursor-pointer d-flex align-items-center gap-1" style="color: #126782;" @click="lamMoiDuLieu">
                <i class="bx bx-refresh font-14" :class="{ 'bx-spin': dang_lam_moi }"></i> Cập nhật: 2 phút trước
            </span>
        </div>

        <!-- 4 Active Voucher Cards (2x2 Grid Khớp 100% Ảnh) -->
        <div class="row g-3 mb-4">
            <!-- Card 1: DANANG_DIFF25 -->
            <div class="col-12 col-lg-6">
                <div class="voucher-campaign-card p-3 p-lg-4 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Top Header -->
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2-5">
                                <div class="voucher-icon-circle rounded-circle d-flex align-items-center justify-content-center font-16 fw-bold" style="background-color: #E6F4F8; width: 40px; height: 40px; color: #126782;">
                                    %
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="font-14 fw-bold font-mono" style="color: #126782;">DANANG_DIFF25</span>
                                        <i class="bx bx-copy text-muted cursor-pointer font-13" title="Sao chép mã" @click="saoChepMa('DANANG_DIFF25')"></i>
                                    </div>
                                    <h6 class="font-13 fw-bold text-dark mb-0">Đại Tiệc Pháo Hoa Quốc Tế DIFF 2025</h6>
                                </div>
                            </div>
                            <span class="badge rounded-pill font-10 fw-bold px-2-5 py-1 d-inline-flex align-items-center gap-1" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                <span class="dot-green"></span> Hoạt động
                            </span>
                        </div>

                        <!-- Discount Details Box -->
                        <div class="p-2-5 rounded-3 bg-light d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="font-10 text-muted d-block text-uppercase">MỨC GIẢM ƯU ĐÃI</span>
                                <span class="font-13 fw-bold" style="color: #126782;">Giảm 20% (Tối đa 300.000 đ)</span>
                            </div>
                            <div class="text-end">
                                <span class="font-10 text-muted d-block text-uppercase">ĐƠN TỐI THIỂU</span>
                                <span class="font-13 fw-bold text-dark">1.200.000 đ</span>
                            </div>
                        </div>

                        <!-- Description -->
                        <p class="font-11 text-muted mb-3 lh-sm">
                            Áp dụng cho mọi tour du thuyền ngắm pháo hoa Sông Hàn, tour lặn san hô, tour combo ngắm view DIFF và dịch vụ du lịch đối tác Đà Nẵng đã xác minh.
                        </p>

                        <!-- Progress Bar & Quota -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center font-11 mb-1">
                                <span class="text-muted">Ngân sách đã dùng: <b>78.4%</b> (627.2M / 800M đ)</span>
                                <span class="fw-bold" style="color: #126782;">3.920 / 5.000 mã</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 6px;">
                                <div class="progress-bar" style="width: 78.4%; background-color: #126782;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top font-11">
                        <span class="text-muted d-flex align-items-center gap-1">
                            <i class="bx bx-time-five font-13"></i> Hết hạn: 30/06/2025
                        </span>
                        <div class="d-flex align-items-center gap-1-5">
                            <button class="btn btn-sm btn-outline-secondary bg-white rounded-pill px-3 py-1 font-11 fw-semibold shadow-2xs" @click="giaHanNganSach('DANANG_DIFF25')">
                                Gia hạn ngân sách
                            </button>
                            <button class="btn btn-sm btn-light rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 26px; height: 26px;" @click="suaVoucher('DANANG_DIFF25')">
                                <i class="bx bx-edit font-14"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2: WELCOME_DANANG -->
            <div class="col-12 col-lg-6">
                <div class="voucher-campaign-card p-3 p-lg-4 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Top Header -->
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2-5">
                                <div class="voucher-icon-circle rounded-circle d-flex align-items-center justify-content-center text-purple font-16 fw-bold" style="background-color: #DBEAFE; width: 40px; height: 40px;">
                                    đ
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="font-14 fw-bold text-purple font-mono">WELCOME_DANANG</span>
                                        <i class="bx bx-copy text-muted cursor-pointer font-13" title="Sao chép mã" @click="saoChepMa('WELCOME_DANANG')"></i>
                                    </div>
                                    <h6 class="font-13 fw-bold text-dark mb-0">Chào Bạn Mới – Tải App & Đặt Tour Lần Đầu</h6>
                                </div>
                            </div>
                            <span class="badge rounded-pill font-10 fw-bold px-2-5 py-1" style="background-color: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE;">
                                Toàn Sàn
                            </span>
                        </div>

                        <!-- Discount Details Box -->
                        <div class="p-2-5 rounded-3 bg-light d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="font-10 text-muted d-block text-uppercase">MỨC GIẢM ƯU ĐÃI</span>
                                <span class="font-13 fw-bold text-purple">Giảm thẳng 50.000 đ</span>
                            </div>
                            <div class="text-end">
                                <span class="font-10 text-muted d-block text-uppercase">TỶ LỆ KÍCH HOẠT TOUR</span>
                                <span class="font-13 fw-bold" style="color: #15803D;">42.6% Chuyển đổi</span>
                            </div>
                        </div>

                        <!-- Description -->
                        <p class="font-11 text-muted mb-3 lh-sm">
                            Dành riêng cho khách du lịch lần đầu đăng ký tài khoản người dùng, sử dụng công cụ tạo lịch trình thông minh AI Đà Nẵng.
                        </p>

                        <!-- Progress Bar & Quota -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center font-11 mb-1">
                                <span class="text-muted">Lượt dùng: <b>60.6%</b></span>
                                <span class="fw-bold text-purple">18.200 / 30.000 mã</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 6px;">
                                <div class="progress-bar" style="width: 60.6%; background-color: #1D4ED8;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top font-11">
                        <span class="text-muted d-flex align-items-center gap-1">
                            <i class="bx bx-infinite font-14"></i> Hiệu lực: Vô thời hạn (Ngân sách mở)
                        </span>
                        <div class="d-flex align-items-center gap-1-5">
                            <button class="btn btn-sm btn-outline-secondary bg-white rounded-pill px-3 py-1 font-11 fw-semibold shadow-2xs" @click="chiTietTepKhach">
                                Chi tiết tệp khách
                            </button>
                            <button class="btn btn-sm btn-light rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 26px; height: 26px;" @click="suaVoucher('WELCOME_DANANG')">
                                <i class="bx bx-edit font-14"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 3: COMBO_HE_RUC_RO -->
            <div class="col-12 col-lg-6">
                <div class="voucher-campaign-card p-3 p-lg-4 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Top Header -->
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2-5">
                                <div class="voucher-icon-circle rounded-circle d-flex align-items-center justify-content-center font-16 fw-bold" style="background-color: #17BEBB; color: #172B4D; width: 40px; height: 40px;">
                                    V
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="font-14 fw-bold font-mono" style="color: #126782;">COMBO_HE_RUC_RO</span>
                                        <i class="bx bx-copy text-muted cursor-pointer font-13" title="Sao chép mã" @click="saoChepMa('COMBO_HE_RUC_RO')"></i>
                                    </div>
                                    <h6 class="font-13 fw-bold text-dark mb-0">Tour Ghép Gia Đình & Nhóm Bạn Hè 2025</h6>
                                </div>
                            </div>
                            <span class="badge rounded-pill font-10 fw-bold px-2-5 py-1" style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;">
                                Sắp hết mã (89%)
                            </span>
                        </div>

                        <!-- Discount Details Box -->
                        <div class="p-2-5 rounded-3 bg-light d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="font-10 text-muted d-block text-uppercase">MỨC GIẢM ƯU ĐÃI</span>
                                <span class="font-13 fw-bold" style="color: #126782;">Giảm ngay 500.000 đ</span>
                            </div>
                            <div class="text-end">
                                <span class="font-10 text-muted d-block text-uppercase">ÁP DỤNG ĐƠN TỪ</span>
                                <span class="font-13 fw-bold text-dark">3 khách người lớn</span>
                            </div>
                        </div>

                        <!-- Description -->
                        <p class="font-11 text-muted mb-3 lh-sm">
                            Áp dụng độc quyền danh mục Tour Bà Nà Hills Cáp Treo và Tour Lặn Ngắm San Hô Cù Lao Chàm. Hỗ trợ kích cầu dịch vụ lưu trú.
                        </p>

                        <!-- Progress Bar & Quota -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center font-11 mb-1">
                                <span class="text-muted">Tiến độ phát hành: <b>890 / 1.000 mã</b></span>
                                <span class="fw-bold" style="color: #B91C1C;">Còn 110 suất</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 6px;">
                                <div class="progress-bar" style="width: 89%; background-color: #17BEBB;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top font-11">
                        <span class="text-muted d-flex align-items-center gap-1">
                            <i class="bx bx-time-five font-13"></i> Hết hạn: 15/08/2025
                        </span>
                        <div class="d-flex align-items-center gap-1-5">
                            <button class="btn btn-sm btn-pink-gradient text-white rounded-pill px-3 py-1 font-11 fw-bold shadow-2xs" @click="bomThemMa('COMBO_HE_RUC_RO')">
                                Bơm thêm 500 mã
                            </button>
                            <button class="btn btn-sm btn-light rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 26px; height: 26px;" @click="suaVoucher('COMBO_HE_RUC_RO')">
                                <i class="bx bx-edit font-14"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: SONTRA_SUNSET -->
            <div class="col-12 col-lg-6">
                <div class="voucher-campaign-card p-3 p-lg-4 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Top Header -->
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div class="d-flex align-items-center gap-2-5">
                                <div class="voucher-icon-circle rounded-circle d-flex align-items-center justify-content-center font-16 fw-bold" style="background-color: #FFB454; width: 40px; height: 40px; color: #172B4D;">
                                    %
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="font-14 fw-bold font-mono" style="color: #172B4D;">SONTRA_SUNSET</span>
                                        <i class="bx bx-copy text-muted cursor-pointer font-13" title="Sao chép mã" @click="saoChepMa('SONTRA_SUNSET')"></i>
                                    </div>
                                    <h6 class="font-13 fw-bold text-dark mb-0">Hoàng Hôn Bán Đảo Sơn Trà & Chèo SUP</h6>
                                </div>
                            </div>
                            <span class="badge rounded-pill font-10 fw-bold px-2-5 py-1 d-inline-flex align-items-center gap-1" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                <span class="dot-green"></span> Đang chạy
                            </span>
                        </div>

                        <!-- Discount Details Box -->
                        <div class="p-2-5 rounded-3 bg-light d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="font-10 text-muted d-block text-uppercase">MỨC GIẢM ƯU ĐÃI</span>
                                <span class="font-13 fw-bold" style="color: #B45309;">Giảm 15% Tour Biển</span>
                            </div>
                            <div class="text-end">
                                <span class="font-10 text-muted d-block text-uppercase">ĐƠN TỐI THIỂU</span>
                                <span class="font-13 fw-bold text-dark">450.000 đ</span>
                            </div>
                        </div>

                        <!-- Description -->
                        <p class="font-11 text-muted mb-3 lh-sm">
                            Hỗ trợ đẩy mạnh các hoạt động du lịch thể thao nước tại bãi Trảm Sa, ngắm Vọoc chà vá chân nâu Sơn Trà và thưởng thức hải sản địa phương.
                        </p>

                        <!-- Progress Bar & Quota -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center font-11 mb-1">
                                <span class="text-muted">Tiến độ tiêu thụ: <b>80.0%</b></span>
                                <span class="fw-bold" style="color: #172B4D;">640 / 800 mã</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 6px;">
                                <div class="progress-bar" style="width: 80%; background-color: #FFB454;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top font-11">
                        <span class="text-muted d-flex align-items-center gap-1">
                            <i class="bx bx-time-five font-13"></i> Hết hạn: 31/07/2025
                        </span>
                        <div class="d-flex align-items-center gap-1-5">
                            <button class="btn btn-sm btn-outline-secondary bg-white rounded-pill px-3 py-1 font-11 fw-semibold shadow-2xs" @click="baoCaoDoiTac('SONTRA_SUNSET')">
                                Báo cáo đối tác
                            </button>
                            <button class="btn btn-sm btn-light rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 26px; height: 26px;" @click="suaVoucher('SONTRA_SUNSET')">
                                <i class="bx bx-edit font-14"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Master Log Table: Nhật Ký Nghiệp Vụ Phát Hành & Điều Phối Voucher -->
        <div class="card border-0 rounded-4 shadow-xs bg-white overflow-hidden mb-3">
            <div class="d-flex justify-content-between align-items-center p-3 px-4 border-bottom flex-wrap gap-2">
                <div>
                    <h6 class="font-14 fw-bold text-dark mb-0">Nhật Ký Nghiệp Vụ Phát Hành & Điều Phối Voucher</h6>
                    <small class="text-muted font-11">Dữ liệu lưu vết từ bảng `vouchers`, `nhat_ky_nghiep_vu` và đối soát tài chính</small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="font-11 text-muted">Hiển thị {{ list_voucher_loc.length > 0 ? (trang_hien_tai - 1) * so_muc_moi_trang + 1 : 0 }} – {{ Math.min(trang_hien_tai * so_muc_moi_trang, list_voucher_loc.length) }} / {{ list_voucher_loc.length }} chiến dịch</span>
                    <button class="btn btn-sm btn-light rounded-pill px-3 py-1 font-11 fw-semibold text-secondary" @click="xemToanBoLog">
                        Xem toàn bộ
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 font-12">
                    <thead style="background-color: #F5FAFC; border-bottom: 1px solid #E2E8F0;">
                        <tr class="font-11 text-muted text-uppercase tracking-wider">
                            <th class="ps-4 py-3" style="width: 5%;">#</th>
                            <th class="py-3" style="width: 22%;">MÃ &amp; CHIẾN DỊCH</th>
                            <th class="py-3" style="width: 16%;">LOẠI GIẢM</th>
                            <th class="py-3" style="width: 14%;">NGÂN SÁCH CẤP</th>
                            <th class="py-3" style="width: 16%;">ĐÃ SỬ DỤNG</th>
                            <th class="py-3" style="width: 12%;">THỜI HẠN</th>
                            <th class="py-3" style="width: 10%;">TRẠNG THÁI</th>
                            <th class="py-3 pe-4 text-center" style="width: 8%;">THAO TÁC</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="list_voucher_loc.length === 0">
                            <td colspan="8" class="text-center py-4 text-muted font-12">
                                <i class="bx bx-folder-open font-22 d-block mb-1 text-muted"></i>
                                Không tìm thấy chiến dịch voucher nào.
                            </td>
                        </tr>
                        <tr v-for="(v, idx) in list_voucher_phan_trang" :key="v.ma_voucher || idx">
                            <td class="ps-4 py-3 text-muted font-11">
                                {{ (trang_hien_tai - 1) * so_muc_moi_trang + idx + 1 }}
                            </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge rounded-pill font-10 fw-bold px-2 py-0-5 font-mono" style="background-color: #E6F4F8; color: #126782;">
                                        {{ v.ma_giam_gia }}
                                    </span>
                                    <span class="fw-bold text-dark">{{ v.ten_voucher || v.ma_giam_gia }}</span>
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="fw-semibold" style="color: #126782;">
                                    {{ v.loai_giam_gia === 'phan_tram' ? (Number(v.gia_tri_giam) + '% (Tối đa ' + Number(v.giam_toi_da || 0).toLocaleString('vi-VN') + ' đ)') : ('Giảm ' + Number(v.gia_tri_giam).toLocaleString('vi-VN') + ' đ') }}
                                </span>
                            </td>
                            <td class="py-3 fw-bold text-dark">
                                {{ Number(v.gia_tri_don_toi_thieu || 0).toLocaleString('vi-VN') }} đ
                            </td>
                            <td class="py-3">
                                <span class="fw-bold text-dark">
                                    {{ v.so_lan_da_dung || 0 }} / {{ v.gioi_han_su_dung || '∞' }}
                                </span>
                            </td>
                            <td class="py-3 text-muted font-11">
                                {{ dinhDangNgay(v.ngay_bat_dau) }} – {{ dinhDangNgay(v.ngay_ket_thuc) }}
                            </td>
                            <td class="py-3">
                                <span v-if="v.trang_thai_kich_hoat" class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                    Hoạt động
                                </span>
                                <span v-else class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;">
                                    Tạm dừng
                                </span>
                            </td>
                            <td class="py-3 pe-4 text-center">
                                <button class="btn btn-sm btn-light rounded-circle p-1" @click="thaoTacDong(v.ma_giam_gia)">
                                    <i class="bx bx-dots-vertical-rounded font-14"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            <div v-if="list_voucher_loc.length > 0" class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 px-4 border-top font-12 bg-white">
                <div class="text-muted">
                    Hiển thị <b>{{ (trang_hien_tai - 1) * so_muc_moi_trang + 1 }} – {{ Math.min(trang_hien_tai * so_muc_moi_trang, list_voucher_loc.length) }}</b> trong tổng số <b>{{ list_voucher_loc.length }}</b> chiến dịch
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

        <!-- MODAL: TẠO CHIẾN DỊCH VOUCHER MỚI -->
        <div v-if="hien_modal_them" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 600px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0 font-16 d-flex align-items-center gap-2">
                        <i class="bx bx-gift" style="color: #126782;"></i> Tạo Chiến Dịch Voucher Kích Cầu Mới
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_them = false">
                        <i class="bx bx-x font-18"></i>
                    </button>
                </div>
                <div class="row g-2 mb-3 font-12">
                    <div class="col-6">
                        <label class="form-label font-11 fw-bold text-uppercase">Mã Voucher (Code) *</label>
                        <input type="text" v-model="create_voucher.ma_voucher" class="form-control font-12 rounded-3 font-mono text-uppercase" placeholder="VD: SUMMER_DANANG_25" />
                    </div>
                    <div class="col-6">
                        <label class="form-label font-11 fw-bold text-uppercase">Tên Chiến Dịch *</label>
                        <input type="text" v-model="create_voucher.ten_voucher" class="form-control font-12 rounded-3" placeholder="Nhập tên chiến dịch..." />
                    </div>
                </div>
                <div class="row g-2 mb-3 font-12">
                    <div class="col-4">
                        <label class="form-label font-11 fw-bold text-uppercase">Loại Giảm Giá</label>
                        <select v-model="create_voucher.loai_voucher" class="form-select font-12 rounded-3">
                            <option value="percent">Phần trăm (%)</option>
                            <option value="fixed">Số tiền cố định (VNĐ)</option>
                        </select>
                    </div>
                    <div class="col-4">
                        <label class="form-label font-11 fw-bold text-uppercase">Mức Giảm</label>
                        <input type="number" v-model.number="create_voucher.gia_tri_giam" class="form-control font-12 rounded-3" placeholder="20 hoặc 50000" />
                    </div>
                    <div class="col-4">
                        <label class="form-label font-11 fw-bold text-uppercase">Giảm Tối Đa (VNĐ)</label>
                        <input type="number" v-model.number="create_voucher.giam_toi_da" class="form-control font-12 rounded-3" placeholder="300000" />
                    </div>
                </div>
                <div class="row g-2 mb-3 font-12">
                    <div class="col-6">
                        <label class="form-label font-11 fw-bold text-uppercase">Tổng Ngân Sách (VNĐ)</label>
                        <input type="number" v-model.number="create_voucher.ngan_sach" class="form-control font-12 rounded-3" placeholder="500000000" />
                    </div>
                    <div class="col-6">
                        <label class="form-label font-11 fw-bold text-uppercase">Số Lượng Quota Phát Hành</label>
                        <input type="number" v-model.number="create_voucher.so_luong" class="form-control font-12 rounded-3" placeholder="2000" />
                    </div>
                </div>
                <div class="mb-3 font-12">
                    <label class="form-label font-11 fw-bold text-uppercase">Mô Tả Điều Kiện Áp Dụng</label>
                    <textarea v-model="create_voucher.mo_ta" class="form-control font-12 rounded-3" rows="2" placeholder="Áp dụng cho mọi tour du lịch đối tác..."></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button class="btn btn-sm btn-light rounded-pill px-3" @click="hien_modal_them = false">Hủy</button>
                    <button class="btn btn-sm btn-pink-gradient text-white rounded-pill px-4 fw-bold" @click="xacNhanThemVoucher">
                        Phát Hành Voucher
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import api from '@/axios';

export default {
    name: 'VoucherCampaignAdminComponent',
    data() {
        return {
            key_search: '',
            loc_danh_muc: '',
            tab_hien_tai: 'active',
            dang_lam_moi: false,
            hien_modal_them: false,
            list_voucher: [],
            so_muc_moi_trang: 10,
            trang_hien_tai: 1,

            create_voucher: {
                ma_voucher: '',
                ten_voucher: '',
                loai_voucher: 'percent',
                gia_tri_giam: 20,
                giam_toi_da: 300000,
                ngan_sach: 500000000,
                so_luong: 2000,
                mo_ta: ''
            }
        };
    },
    watch: {
        key_search() {
            this.trang_hien_tai = 1;
        },
        tab_hien_tai() {
            this.trang_hien_tai = 1;
        }
    },
    computed: {
        list_voucher_loc() {
            let list = this.list_voucher;
            if (this.key_search && this.key_search.trim()) {
                const kw = this.key_search.toLowerCase().trim();
                list = list.filter(v => 
                    (v.ma_giam_gia && v.ma_giam_gia.toLowerCase().includes(kw)) ||
                    (v.ten_voucher && v.ten_voucher.toLowerCase().includes(kw))
                );
            }
            return list;
        },
        list_voucher_phan_trang() {
            const start = (this.trang_hien_tai - 1) * this.so_muc_moi_trang;
            return this.list_voucher_loc.slice(start, start + this.so_muc_moi_trang);
        },
        tongSoTrang() {
            return Math.ceil(this.list_voucher_loc.length / this.so_muc_moi_trang) || 1;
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
        dinhDangNgay(dateStr) {
            if (!dateStr) return 'N/A';
            try {
                const d = new Date(dateStr);
                if (isNaN(d.getTime())) return dateStr;
                return d.toLocaleDateString('vi-VN');
            } catch {
                return dateStr;
            }
        },
        showToast(message, type = 'info') {
            if (this.$toast) {
                if (type === 'success') this.$toast.success(message);
                else if (type === 'error') this.$toast.error(message);
                else if (type === 'warning') this.$toast.warning(message);
                else this.$toast.info(message);
            }
        },
        layDuLieu() {
            api.get('/api/admin/voucher/get-data')
                .then(res => {
                    if (res.data && res.data.status) {
                        this.list_voucher = res.data.data || [];
                    }
                })
                .catch(err => {
                    console.error('Lỗi khi tải voucher:', err);
                });
        },
        saoChepMa(code) {
            navigator.clipboard.writeText(code).then(() => {
                this.showToast(`Đã sao chép mã voucher "${code}" vào clipboard!`, 'success');
            }).catch(() => {
                this.showToast(`Mã voucher: ${code}`, 'info');
            });
        },
        moModalThem() {
            this.create_voucher = {
                ma_voucher: `DN_PROMO_${Date.now().toString().slice(-4)}`,
                ten_voucher: '',
                loai_voucher: 'percent',
                gia_tri_giam: 20,
                giam_toi_da: 300000,
                ngan_sach: 500000000,
                so_luong: 2000,
                mo_ta: ''
            };
            this.hien_modal_them = true;
        },
        xacNhanThemVoucher() {
            if (!this.create_voucher.ma_voucher.trim() || !this.create_voucher.ten_voucher.trim()) {
                this.showToast('Vui lòng nhập đầy đủ Mã và Tên chiến dịch!', 'warning');
                return;
            }

            api.post('/api/admin/voucher/store', {
                ma_giam_gia: this.create_voucher.ma_voucher,
                ten_voucher: this.create_voucher.ten_voucher,
                loai_giam_gia: this.create_voucher.loai_voucher === 'percent' ? 'phan_tram' : 'so_tien',
                gia_tri_giam: this.create_voucher.gia_tri_giam,
                giam_toi_da: this.create_voucher.giam_toi_da,
                gia_tri_don_toi_thieu: 500000,
                gioi_han_su_dung: this.create_voucher.so_luong,
                ngay_bat_dau: new Date().toISOString().slice(0, 19).replace('T', ' '),
                ngay_ket_thuc: new Date(Date.now() + 60*24*3600*1000).toISOString().slice(0, 19).replace('T', ' ')
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Tạo chiến dịch voucher "${this.create_voucher.ten_voucher}" thành công!`, 'success');
                    this.layDuLieu();
                    this.hien_modal_them = false;
                } else {
                    this.showToast(res.data.message || 'Lỗi khi tạo voucher', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            });
        },
        moModalGiaiNgan() {
            this.showToast('Đang mở báo cáo đối soát & lịch sử giải ngân ngân sách kích cầu du lịch DIFF 2025.', 'info');
        },
        xuatBaoCaoRoi() {
            this.showToast('Đang trích xuất báo cáo ROI chiến dịch voucher định dạng PDF & Excel...', 'info');
        },
        datLaiBoLoc() {
            this.key_search = '';
            this.loc_danh_muc = '';
            this.tab_hien_tai = 'active';
            this.showToast('Đã đặt lại bộ lọc nâng cao.', 'info');
        },
        lamMoiDuLieu() {
            this.dang_lam_moi = true;
            this.layDuLieu();
            setTimeout(() => {
                this.dang_lam_moi = false;
                this.showToast('Dữ liệu các chiến dịch voucher toàn sàn đã được đồng bộ mới nhất!', 'success');
            }, 800);
        },
        giaHanNganSach(code) {
            this.showToast(`Mở cổng nạp thêm 200.000.000 VNĐ ngân sách vào chiến dịch ${code}.`, 'info');
        },
        chiTietTepKhach() {
            this.showToast('Đang mở tệp dữ liệu khách hàng du lịch đăng ký tải app lần đầu.', 'info');
        },
        bomThemMa(code) {
            this.showToast(`Đã cấp bổ sung thành công 500 mã ưu đãi vào chiến dịch ${code}!`, 'success');
        },
        baoCaoDoiTac(code) {
            this.showToast(`Đang trích xuất báo cáo doanh số cho các đối tác tham gia chiến dịch ${code}.`, 'info');
        },
        suaVoucher(code) {
            this.showToast(`Mở trình cấu hình chiến dịch voucher ${code}.`, 'info');
        },
        xemToanBoLog() {
            this.showToast(`Đang hiển thị toàn bộ ${this.list_voucher.length} nhật ký nghiệp vụ phát hành voucher toàn sàn.`, 'info');
        },
        thaoTacDong(code) {
            this.showToast(`Chiến dịch: ${code}`, 'info');
        }
    }
};
</script>

<style scoped>
.voucher-campaign-page {
    background-color: #F5F7FA;
    color: #172B4D;
    min-height: 100vh;
}

.text-dark,
.page-title {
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

.font-28 { font-size: 28px; }
.font-24 { font-size: 24px; }
.font-22 { font-size: 22px; }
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

.text-pink { color: #126782 !important; }
.text-purple { color: #1D4ED8 !important; }
.text-cyan { color: #126782 !important; }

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

.dot-pink {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #126782;
    display: inline-block;
}

.dot-green {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: #15803D;
    display: inline-block;
}

.btn-pink-gradient {
    background: linear-gradient(135deg, #126782 0%, #0E5369 100%) !important;
    border: 1px solid #126782 !important;
    color: #FFFFFF !important;
    transition: all 0.2s ease;
}

.btn-pink-gradient:hover {
    background: #0E5369 !important;
    color: #FFFFFF !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(18, 103, 130, 0.28);
}

.shadow-xs { box-shadow: 0 1px 3px rgba(16, 42, 67, 0.06); }
.shadow-2xs { box-shadow: 0 1px 2px rgba(16, 42, 67, 0.04); }

.cursor-pointer { cursor: pointer; }

.voucher-campaign-card {
    transition: all 0.2s ease;
}

.voucher-campaign-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(16, 42, 67, 0.08) !important;
}

.p-2-5 { padding: 10px; }
.gap-1-5 { gap: 6px; }
.gap-2-5 { gap: 10px; }
.tracking-wider { letter-spacing: 0.05em; }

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
    animation: modalScaleIn 0.2s ease-out;
}

@keyframes modalScaleIn {
    from { transform: scale(0.95); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

.transition-all {
    transition: all 0.2s ease;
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
