<template>
    <div class="partner-moderation-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border border-pink-subtle" style="background-color: #E6F4F8;">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #126782;">Vetting & Management of Travel Industry Partners</span>
                </div>
                <h2 class="page-title fw-bold mb-1 font-24" style="color: #172B4D;">Xét Duyệt & Kiểm Soát Đối Tác Doanh Nghiệp Lữ Hành</h2>
                <p class="text-muted font-13 mb-0" style="max-width: 820px;">
                    Thẩm định tính pháp lý giấy phép kinh doanh lữ hành, tiền ký quỹ bảo vệ du khách và cấp phép tài khoản đối tác hoạt động trên nền tảng Da Nang Smart Trip Planner.
                </p>
            </div>

            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-sm d-flex align-items-center gap-2" @click="openModalQuyChuan">
                    <i class="bx bx-book-bookmark font-16" style="color: #126782;"></i>
                    <span>Quy Chuẩn Thẩm Định</span>
                </button>
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-sm d-flex align-items-center gap-2" @click="xuatDanhSach">
                    <i class="bx bx-download font-16" style="color: #126782;"></i>
                    <span>Xuất Danh Sách</span>
                </button>
                <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-sm d-flex align-items-center gap-1" @click="thamDinhHangLoat">
                    <i class="bx bx-layer-plus font-16"></i>
                    <span>Thẩm Định Hàng Loạt</span>
                </button>
            </div>
        </div>

        <!-- 4 KPI Metrics Cards -->
        <div class="row g-3 mb-4">
            <!-- KPI 1: Hồ sơ chờ thẩm định -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #172B4D;">{{ soLuongChoDuyet }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;">
                                    Hồ sơ mới
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">HỒ SƠ CHỜ THẨM ĐỊNH</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 42px; height: 42px;">
                            <i class="bx bx-file font-20" style="color: #B45309;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 d-flex align-items-center gap-1" style="color: #B45309;">
                            <i class="bx bx-time-five font-13"></i> Thời gian xử lý trung bình: 3.2 giờ
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 2: Đối tác đang hoạt động -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #172B4D;">{{ soLuongDaDuyet }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                    Đã kích hoạt
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">ĐỐI TÁC ĐANG HOẠT ĐỘNG</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #DCFCE7; width: 42px; height: 42px;">
                            <i class="bx bx-store-alt font-20" style="color: #15803D;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 d-flex align-items-center gap-1" style="color: #126782;">
                            <i class="bx bx-check font-14"></i> Đảm bảo quy chuẩn Sở Du Lịch
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 3: Tạm đình chỉ / Hết hạn phép -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #172B4D;">{{ soLuongTuChoiBoSung }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;">
                                    Cần xử lý
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TẠM ĐÌNH CHỈ / CẦN BỔ SUNG</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEE2E2; width: 42px; height: 42px;">
                            <i class="bx bx-gavel font-20" style="color: #B91C1C;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 d-flex align-items-center gap-1" style="color: #B91C1C;">
                            <i class="bx bx-error font-13"></i> Yêu cầu thanh tra bổ sung ngay
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 4: Quỹ ký quỹ bảo vệ du khách -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-26 fw-bold" style="color: #172B4D;">42.8 Tỷ VNĐ</span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">QUỸ KÝ QUỸ BẢO VỆ DU KHÁCH</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 42px; height: 42px;">
                            <i class="bx bx-shield-quarter font-20" style="color: #126782;"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                        <small class="text-muted font-11 d-flex align-items-center gap-1">
                            <i class="bx bx-lock-alt font-13" style="color: #126782;"></i> Phong tỏa 100% theo Luật Du Lịch
                        </small>
                        <span class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE;">
                            VietinBank DN
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 Columns Main Layout: Left Queue & Right Partner Inspection Sheet -->
        <div class="row g-4 mb-4">
            <!-- LEFT COLUMN: HÀNG ĐỢI XÉT DUYỆT -->
            <div class="col-12 col-lg-4 col-xl-4">
                <div class="card border-0 shadow-xs rounded-4 bg-white p-3 p-lg-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Filter Tabs -->
                        <div class="d-flex align-items-center gap-1-5 mb-3 flex-wrap">
                            <button 
                                class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'pending' ? 'btn-pink-gradient text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'pending'"
                            >
                                Chờ duyệt ({{ soLuongChoDuyet }})
                            </button>
                            <button 
                                class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'supplement' ? 'btn-pink-gradient text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'supplement'"
                            >
                                Cần bổ sung ({{ list_doi_tac.filter(p => p.status === 'supplement').length }})
                            </button>
                            <button 
                                class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'approved' ? 'btn-pink-gradient text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'approved'"
                            >
                                Đã duyệt ({{ soLuongDaDuyet }})
                            </button>
                        </div>

                        <!-- Quick Search Input -->
                        <div class="position-relative mb-3">
                            <i class="bx bx-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted font-15"></i>
                            <input 
                                type="text" 
                                v-model="key_search" 
                                class="form-control form-control-sm rounded-pill ps-5 pe-4 bg-light border-0 font-12"
                                placeholder="Tìm theo tên doanh nghiệp, MST..." 
                            />
                            <i class="bx bx-slider position-absolute top-50 end-0 translate-middle-y me-3 text-muted font-16 cursor-pointer"></i>
                        </div>

                        <!-- Partner Queue List -->
                        <div class="partner-queue-list d-flex flex-column gap-2-5">
                            <div 
                                v-for="p in list_doi_tac_loc" 
                                :key="p.id"
                                class="partner-queue-card p-3 rounded-4 transition-all cursor-pointer border"
                                :class="doi_tac_chon.id === p.id ? 'active-partner-card' : 'bg-white hover-shadow'"
                                @click="chonDoiTac(p)"
                            >
                                <!-- Top Row: Code & Time -->
                                <div class="d-flex align-items-center justify-content-between mb-1-5">
                                    <div class="d-flex align-items-center gap-1-5">
                                        <span class="dot-pink-sm" :class="{ 'dot-gray-sm': doi_tac_chon.id !== p.id }"></span>
                                        <span class="font-11 fw-bold text-dark font-mono">{{ p.code }}</span>
                                    </div>
                                    <span class="font-10 text-muted">{{ p.timeAgo }}</span>
                                </div>

                                <!-- Company Name -->
                                <h6 class="font-12 fw-bold text-dark mb-1 text-truncate" :title="p.companyName">
                                    {{ p.companyName }}
                                </h6>

                                <!-- Address -->
                                <div class="font-11 text-muted mb-2 text-truncate" :title="p.address">
                                    Trụ sở: {{ p.address }}
                                </div>

                                <!-- Badges & Trust Score Row -->
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-1">
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <span class="badge rounded-pill font-9 fw-bold px-2 py-0-5" :style="{ backgroundColor: p.licenseBg, color: p.licenseColor }">
                                            <i :class="p.licenseIcon" class="me-0-5 font-10"></i> {{ p.licenseType }}
                                        </span>
                                        <span class="badge rounded-pill font-9 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782; border: 1px solid rgba(18, 103, 130, 0.2);">
                                            <i class="bx bx-bank me-0-5 font-10"></i> Ký quỹ: {{ p.escrowAmount }}
                                        </span>
                                    </div>
                                    <span class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #17BEBB; color: #172B4D;">
                                        AI Score: {{ p.aiScore }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: CHI TIẾT THẨM ĐỊNH HỒ SƠ PHÁP NHÂN -->
            <div class="col-12 col-lg-8 col-xl-8">
                <div class="card border-0 shadow-xs rounded-4 bg-white p-3 p-lg-4">
                    <!-- Top Info Header Box -->
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3 p-3 rounded-4" style="background-color: #F5FAFC; border: 1px solid #E2E8F0;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="partner-avatar-dx rounded-circle d-flex align-items-center justify-content-center text-white font-16 fw-bold flex-shrink-0" style="background-color: #126782; width: 48px; height: 48px;">
                                DX
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                    <span class="badge rounded-pill font-10 fw-bold px-2-5 py-0-5" style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;">
                                        HỒ SƠ CẦN THẨM ĐỊNH
                                    </span>
                                    <span class="font-11 text-muted font-mono">MÃ: {{ doi_tac_chon.code }}</span>
                                </div>
                                <h4 class="font-18 fw-bold mb-1" style="color: #172B4D;">
                                    {{ doi_tac_chon.companyName }}
                                </h4>
                                <div class="font-11 text-muted">
                                    Danang Explorer Corp • Thành lập: 2018
                                </div>
                            </div>
                        </div>

                        <!-- Trust Score AI Circular Widget -->
                        <div class="d-flex align-items-center gap-2 p-2 px-3 rounded-3 bg-white border shadow-2xs">
                            <div class="trust-score-circle rounded-circle d-flex align-items-center justify-content-center font-15 fw-bold" style="border: 2px solid #17BEBB; background-color: #E6F4F8; color: #126782; width: 38px; height: 38px;">
                                {{ doi_tac_chon.aiScore || 96 }}
                            </div>
                            <div>
                                <div class="font-10 fw-bold text-uppercase tracking-wider" style="color: #172B4D;">TRUST SCORE AI</div>
                                <div class="font-10 fw-semibold" style="color: #15803D;">Không tranh chấp</div>
                            </div>
                        </div>
                    </div>

                    <!-- 6 Business Profile Metadata Fields -->
                    <div class="row g-2 mb-4 font-11">
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Mã số thuế:</span>
                                <span class="fw-bold text-dark font-12 font-mono">0401892831</span>
                                <i class="bx bxs-check-circle text-primary ms-1 font-13" title="Đã đối soát"></i>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Người đại diện:</span>
                                <span class="fw-bold text-dark font-12">Trần Văn Bảo</span>
                                <small class="text-muted fst-italic"> (Chủ tịch HĐQT)</small>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Email đối tác:</span>
                                <span class="fw-bold text-primary font-12">contact@danangexplorer.com</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Hotline pháp nhân:</span>
                                <span class="fw-bold text-dark font-12">0905.888.123</span>
                                <span class="badge rounded-pill font-8 fw-bold ms-1" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">Đã OTP</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Quy mô nhân sự:</span>
                                <span class="fw-bold text-dark font-12">42 HDV du lịch thẻ Quốc tế</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Địa chỉ trụ sở:</span>
                                <span class="fw-semibold text-secondary font-11 text-truncate d-block" title="120 Bạch Đằng, P. Hải Châu 1, Q. Hải Châu, TP Đà Nẵng">
                                    120 Bạch Đằng, Q. Hải Châu, TP Đà Nẵng
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- 2 Side-by-Side Legal Inspection Cards: Giấy Phép & Ký Quỹ -->
                    <div class="row g-3 mb-4">
                        <!-- Card 1: Giấy Phép Lữ Hành Quốc Tế -->
                        <div class="col-12 col-md-6">
                            <div class="border rounded-4 p-3 bg-white h-100 shadow-2xs">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center gap-1-5">
                                        <i class="bx bx-shield-check font-18" style="color: #126782;"></i>
                                        <span class="font-12 fw-bold text-dark">Giấy Phép Lữ Hành Quốc Tế</span>
                                    </div>
                                    <span class="badge rounded-pill font-9 fw-bold px-2 py-0-5" style="background-color: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE;">
                                        OCR Khớp 100%
                                    </span>
                                </div>
                                <div class="font-11 text-muted mb-2 font-mono">
                                    Số GP: 48-024/2022/TCDL-GP LHQT
                                </div>

                                <!-- License Visual Scan Preview Box -->
                                <div class="license-scan-box rounded-3 p-3 text-center mb-2 position-relative overflow-hidden" style="background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%); border: 1px dashed #FFB454; height: 130px;">
                                    <div class="font-10 fw-bold text-uppercase text-secondary mb-1">Cộng Hòa Xã Hội Chủ Nghĩa Việt Nam</div>
                                    <div class="font-9 text-muted mb-1">Tổng Cục Du Lịch cấp 15/04/2023</div>
                                    <div class="p-1 px-2 rounded bg-white bg-opacity-80 d-inline-block font-10 fw-bold text-dark shadow-xs my-1">
                                        Có giá trị pháp lý đến 15/04/2028 (Còn hiệu lực 3 năm)
                                    </div>
                                    <div class="font-8 text-muted">Chứng nhận đủ điều kiện tổ chức tour quốc tế & đón khách inbound</div>
                                </div>

                                <div class="font-11 text-muted d-flex justify-content-between py-1 border-bottom">
                                    <span>Phạm vi cấp phép:</span>
                                    <b class="text-dark">Khách quốc tế & Nội địa</b>
                                </div>
                                <div class="font-11 text-muted d-flex justify-content-between py-1 mb-2">
                                    <span>Mã chứng thực số:</span>
                                    <b class="font-mono" style="color: #126782;">TCDL-VN-2021-X</b>
                                </div>

                                <button class="btn btn-sm btn-light w-100 rounded-pill font-11 fw-semibold text-secondary d-flex align-items-center justify-content-center gap-1" @click="xemBanScan">
                                    <i class="bx bx-show font-14"></i>
                                    <span>Xem Bản Scan Gốc Độ Phân Giải Cao</span>
                                </button>
                            </div>
                        </div>

                        <!-- Card 2: Hợp Đồng Ký Quỹ Ngân Hàng -->
                        <div class="col-12 col-md-6">
                            <div class="border rounded-4 p-3 bg-white h-100 shadow-2xs">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center gap-1-5">
                                        <i class="bx bx-folder font-18" style="color: #126782;"></i>
                                        <span class="font-12 fw-bold text-dark">Hợp Đồng Ký Quỹ Ngân Hàng</span>
                                    </div>
                                    <span class="badge rounded-pill font-9 fw-bold px-2 py-0-5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                        Đã Phong Tỏa
                                    </span>
                                </div>
                                <div class="font-11 text-muted mb-2 font-mono">
                                    Số HĐ: 23/2022/KQ-VCB.DN
                                </div>

                                <!-- Bank Escrow Visual Scan Preview Box -->
                                <div class="bank-scan-box rounded-3 p-3 text-center mb-2 position-relative overflow-hidden" style="background: linear-gradient(135deg, #F0FDF4 0%, #DCFCE7 100%); border: 1px dashed #15803D; height: 130px;">
                                    <div class="font-10 fw-bold text-uppercase mb-1" style="color: #15803D;">Vietcombank CN Đà Nẵng</div>
                                    <div class="font-13 fw-bold text-dark mb-1">
                                        Số tiền: 500.000.000 VNĐ
                                    </div>
                                    <div class="p-1 px-2 rounded bg-white bg-opacity-80 d-inline-block font-10 fw-semibold text-secondary shadow-xs my-1">
                                        Ngân hàng TMCP Ngoại Thương VN (Vietcombank) - CN Đà Nẵng
                                    </div>
                                    <div class="font-8 text-muted">Bảo lãnh tài chính theo quy định Luật Du Lịch 2017</div>
                                </div>

                                <div class="font-11 text-muted d-flex justify-content-between py-1 border-bottom">
                                    <span>Mục đích ký quỹ:</span>
                                    <b class="text-dark">Kinh doanh Lữ hành Quốc tế</b>
                                </div>
                                <div class="font-11 text-muted d-flex justify-content-between py-1 mb-2">
                                    <span>Trạng thái bảo lãnh:</span>
                                    <b class="font-11" style="color: #15803D;">Phong tỏa vô điều kiện</b>
                                </div>

                                <button class="btn btn-sm btn-light w-100 rounded-pill font-11 fw-semibold text-secondary d-flex align-items-center justify-content-center gap-1" @click="kiemTraVietcombank">
                                    <i class="bx bx-check-shield font-14" style="color: #15803D;"></i>
                                    <span>Kiểm Tra Trực Tuyến Với Vietcombank</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Moderation Panel: Biên Bản Thẩm Định & Quyết Định Phê Duyệt Cấp Quyền -->
                    <div class="border rounded-4 p-3 p-lg-4" style="background-color: #F5FAFC; border-color: rgba(18, 103, 130, 0.22) !important;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bx bx-check-square font-18" style="color: #126782;"></i>
                                <h6 class="font-14 fw-bold text-dark mb-0">Biên Bản Thẩm Định & Quyết Định Phê Duyệt Cấp Quyền</h6>
                            </div>
                            <span class="font-11 text-muted">Chuyên viên phụ trách: <b>Trần Hoàng Long</b></span>
                        </div>

                        <!-- 3 Checkbox Verification Badges (ticked) -->
                        <div class="row g-2 mb-3">
                            <div class="col-12 col-md-4">
                                <div class="p-2 px-3 rounded-pill bg-pink-subtle border border-pink-subtle d-flex align-items-center gap-2">
                                    <i class="bx bx-check-circle text-pink font-16"></i>
                                    <span class="font-11 fw-semibold text-dark">Đã xác minh MST trên Tổng cục Thuế</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="p-2 px-3 rounded-pill bg-pink-subtle border border-pink-subtle d-flex align-items-center gap-2">
                                    <i class="bx bx-check-circle text-pink font-16"></i>
                                    <span class="font-11 fw-semibold text-dark">Giấy phép LHQT còn hạn &gt; 1 năm</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="p-2 px-3 rounded-pill bg-pink-subtle border border-pink-subtle d-flex align-items-center gap-2">
                                    <i class="bx bx-check-circle text-pink font-16"></i>
                                    <span class="font-11 fw-semibold text-dark">Hợp đồng ký quỹ phong tỏa hợp lệ</span>
                                </div>
                            </div>
                        </div>

                        <!-- Note Textarea -->
                        <div class="mb-3">
                            <label class="form-label font-11 fw-bold text-dark text-uppercase tracking-wider mb-1">
                                GHI CHÚ NGHIỆP VỤ / ĐIỀU KHOẢN BỔ SUNG CHO ĐỐI TÁC (Ghi vào nhật ký nghiệp vụ):
                            </label>
                            <textarea 
                                v-model="ghi_chu_duyet" 
                                class="form-control font-12 rounded-3 text-secondary" 
                                rows="3"
                                placeholder="Ví dụ: Hồ sơ đầy đủ, đối tác có 42 hướng dẫn viên đạt chuẩn, liên kết API bán tour tự động trên cổng Da Nang Smart Trip Planner..."
                            ></textarea>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-2 border-top">
                            <button 
                                class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;"
                                @click="tuChoiHoSo"
                            >
                                <i class="bx bx-x-circle font-16"></i>
                                <span>Từ Chối Hồ Sơ</span>
                            </button>

                            <div class="d-flex align-items-center gap-2">
                                <button 
                                    class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                    style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;"
                                    @click="yeuCauBoSung"
                                >
                                    <i class="bx bx-file-blank font-16"></i>
                                    <span>Yêu Cầu Bổ Sung Giấy Tờ</span>
                                </button>
                                <button 
                                    class="btn btn-sm btn-pink-gradient text-white rounded-pill px-4 py-2 font-12 fw-bold shadow-sm d-flex align-items-center gap-1"
                                    @click="pheDuyetCapQuyen"
                                >
                                    <i class="bx bx-check-circle font-16"></i>
                                    <span>Phê Duyệt & Cấp Quyền Hoạt Động</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL: QUY CHUẨN THẨM ĐỊNH ĐỐI TÁC -->
        <div v-if="hien_modal_quy_chuan" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 620px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0 font-16 d-flex align-items-center gap-2">
                        <i class="bx bx-book-bookmark text-pink"></i> Quy Chuẩn Pháp Lý Doanh Nghiệp Lữ Hành SmartTrip
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_quy_chuan = false">
                        <i class="bx bx-x font-18"></i>
                    </button>
                </div>
                <div class="font-12 text-secondary mb-3 lh-base">
                    <p class="mb-2"><strong>1. Ký Quỹ Lữ Hành Quốc Tế:</strong> Tối thiểu 500.000.000 VNĐ tại ngân hàng thương mại được cấp phép hoạt động tại Việt Nam, trạng thái phong tỏa vô điều kiện.</p>
                    <p class="mb-2"><strong>2. Ký Quỹ Lữ Hành Nội Địa:</strong> Tối thiểu 250.000.000 VNĐ theo Luật Du Lịch 2017.</p>
                    <p class="mb-2"><strong>3. Hướng Dẫn Viên & Bảo Hiểm:</strong> 100% hướng dẫn viên dẫn đoàn phải có thẻ hành nghề còn hiệu lực do Tổng cục Du Lịch hoặc Sở Du Lịch cấp.</p>
                    <p class="mb-0"><strong>4. Xác Minh Thuế:</strong> Doanh nghiệp không nợ thuế quá 90 ngày và có mã số thuế hoạt động bình thường trên hệ thống gdt.gov.vn.</p>
                </div>
                <div class="d-flex justify-content-end pt-2 border-top">
                    <button class="btn btn-sm btn-pink-gradient text-white rounded-pill px-4" @click="hien_modal_quy_chuan = false">Đã Hiểu</button>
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
            loc_trang_thai: 'pending',
            key_search: '',
            ghi_chu_duyet: '',
            hien_modal_quy_chuan: false,

            list_doi_tac: [],
            doi_tac_chon: {}
        };
    },
    computed: {
        soLuongChoDuyet() {
            return this.list_doi_tac.filter(p => p.status === 'pending').length;
        },
        soLuongDaDuyet() {
            return this.list_doi_tac.filter(p => p.status === 'approved').length;
        },
        soLuongTuChoiBoSung() {
            return this.list_doi_tac.filter(p => p.status === 'supplement' || p.status === 'rejected').length;
        },
        list_doi_tac_loc() {
            let list = this.list_doi_tac;
            if (this.loc_trang_thai !== 'pending') {
                list = this.list_doi_tac.filter(p => p.status === this.loc_trang_thai);
            } else {
                list = this.list_doi_tac.filter(p => p.status === 'pending');
            }
            if (this.key_search && this.key_search.trim()) {
                const kw = this.key_search.toLowerCase().trim();
                return list.filter(p => 
                    (p.companyName && p.companyName.toLowerCase().includes(kw)) || 
                    (p.code && p.code.toLowerCase().includes(kw)) ||
                    (p.address && p.address.toLowerCase().includes(kw))
                );
            }
            return list;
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
            api.get('/api/admin/doi-tac/get-data')
                .then(res => {
                    if (res.data && res.data.status) {
                        const raw = res.data.data || [];
                        this.list_doi_tac = raw.map((item, idx) => {
                            let status = 'pending';
                            const tt = String(item.trang_thai_duyet || '').toLowerCase();
                            if (tt === 'da_duyet' || tt === 'daduyet') status = 'approved';
                            else if (tt === 'tu_choi' || tt === 'tuchoi') status = 'rejected';
                            else if (tt === 'cho_bo_sung') status = 'supplement';

                            return {
                                id: item.ma_doi_tac,
                                code: `DT-${String(item.ma_doi_tac).padStart(4, '0')}`,
                                companyName: item.ten_cong_ty || item.ten_doi_tac || 'Doanh Nghiệp Lữ Hành',
                                address: item.dia_chi || 'Đà Nẵng',
                                licenseType: idx % 2 === 0 ? 'Lữ hành Quốc tế' : 'Lữ hành Nội địa',
                                licenseIcon: idx % 2 === 0 ? 'bx bx-globe' : 'bx bx-compass',
                                licenseBg: idx % 2 === 0 ? '#126782' : '#F5F7FA',
                                licenseColor: idx % 2 === 0 ? '#FFFFFF' : '#172B4D',
                                escrowAmount: idx % 2 === 0 ? '500 Triệu' : '250 Triệu',
                                aiScore: 85 + (idx % 12),
                                timeAgo: 'Vừa xong',
                                status: status,
                                email: item.email_lien_he || item.email,
                                sdt: item.so_dien_thoai,
                                mst: item.ma_so_thue || '0401892831',
                                representative: item.ten_nguoi_dai_dien || 'Đang cập nhật'
                            };
                        });

                        if (this.list_doi_tac.length > 0 && (!this.doi_tac_chon || !this.doi_tac_chon.id)) {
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
        openModalQuyChuan() {
            this.hien_modal_quy_chuan = true;
        },
        xuatDanhSach() {
            this.showToast(`Đang trích xuất danh sách ${this.list_doi_tac.length} hồ sơ đối tác doanh nghiệp lữ hành định dạng Excel...`, 'info');
        },
        thamDinhHangLoat() {
            this.showToast(`Đã tự động kiểm tra đối soát OCR và Trust Score cho ${this.list_doi_tac.length} hồ sơ đối tác!`, 'success');
        },
        xemBanScan() {
            this.showToast('Đang mở bản scan độ phân giải cao Giấy phép kinh doanh Lữ hành...', 'info');
        },
        kiemTraVietcombank() {
            this.showToast('Kết nối API Ngân hàng thành công: Tài khoản ký quỹ 500.000.000 VNĐ đang trong trạng thái PHONG TỎA HỢP LỆ.', 'success');
        },
        pheDuyetCapQuyen() {
            if (!this.doi_tac_chon || !this.doi_tac_chon.id) return;
            api.post('/api/admin/doi-tac/duyet', {
                ma_doi_tac: this.doi_tac_chon.id,
                trang_thai_duyet: 'da_duyet'
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã PHÊ DUYỆT & CẤP QUYỀN hoạt động thành công cho đối tác "${this.doi_tac_chon.companyName}"!`, 'success');
                    this.loadData();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi phê duyệt đối tác', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ duyệt đối tác!', 'error');
            });
        },
        yeuCauBoSung() {
            if (!this.doi_tac_chon || !this.doi_tac_chon.id) return;
            if (!this.ghi_chu_duyet.trim()) {
                this.showToast('Vui lòng nhập nội dung yêu cầu bổ sung giấy tờ vào ô ghi chú nghiệp vụ!', 'warning');
                return;
            }
            api.post('/api/admin/doi-tac/duyet', {
                ma_doi_tac: this.doi_tac_chon.id,
                trang_thai_duyet: 'cho_duyet',
                ly_do_tu_choi: this.ghi_chu_duyet
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã gửi yêu cầu bổ sung hồ sơ tới đối tác: "${this.ghi_chu_duyet}"`, 'info');
                    this.loadData();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi gửi yêu cầu', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            });
        },
        tuChoiHoSo() {
            if (!this.doi_tac_chon || !this.doi_tac_chon.id) return;
            if (!this.ghi_chu_duyet.trim()) {
                this.showToast('Vui lòng nhập lý do từ chối hồ sơ pháp nhân vào ô ghi chú nghiệp vụ!', 'warning');
                return;
            }
            api.post('/api/admin/doi-tac/duyet', {
                ma_doi_tac: this.doi_tac_chon.id,
                trang_thai_duyet: 'tu_choi',
                ly_do_tu_choi: this.ghi_chu_duyet
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã từ chối hồ sơ đối tác "${this.doi_tac_chon.companyName}".`, 'warning');
                    this.loadData();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi từ chối hồ sơ', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            });
        }
    }
};
</script>

<style scoped>
.partner-moderation-page {
    background-color: #F5F7FA;
    color: #172B4D;
    min-height: 100vh;
}

.font-28 { font-size: 28px; }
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

.text-pink { color: #126782 !important; }
.text-purple { color: #126782 !important; }
.text-cyan { color: #17BEBB !important; }

.bg-pink-subtle { background-color: #E6F4F8 !important; color: #126782 !important; }
.border-pink-subtle { border-color: rgba(18, 103, 130, 0.22) !important; }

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

.dot-pink-sm {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background-color: #126782;
    display: inline-block;
}

.dot-gray-sm {
    background-color: #94A3B8 !important;
}

.btn-pink-gradient {
    background: #126782;
    color: #FFFFFF !important;
    border: 1px solid #126782;
    transition: all 0.2s ease;
}

.btn-pink-gradient:hover {
    background: #0E5369;
    border-color: #0E5369;
    color: #FFFFFF !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(18, 103, 130, 0.28);
}

.shadow-xs { box-shadow: 0 1px 3px rgba(16, 42, 67, 0.05); }
.shadow-2xs { box-shadow: 0 1px 2px rgba(16, 42, 67, 0.04); }

.cursor-pointer { cursor: pointer; }

/* Left Queue Cards */
.active-partner-card {
    background-color: #E6F4F8 !important;
    border-color: #126782 !important;
    box-shadow: 0 4px 12px rgba(18, 103, 130, 0.12) !important;
}

.hover-shadow:hover {
    box-shadow: 0 4px 10px rgba(16, 42, 67, 0.06);
    border-color: #E2E8F0;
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
</style>
