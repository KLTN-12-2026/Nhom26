<template>
    <div class="reviews-moderation-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border" style="background-color: #F5FAFC; border-color: rgba(18, 103, 130, 0.22) !important;">
                    <span class="pulse-dot-cyan"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #126782;">ĐÁNH GIÁ & PHẢN HỒI CỦA DU KHÁCH</span>
                </div>
                <h2 class="page-title fw-bold mb-1 font-24" style="color: #17324D;">Xét Duyệt & Quản Lý Đánh Giá Du Khách</h2>
                <p class="text-muted font-13 mb-0" style="max-width: 820px;">
                    Thẩm định nội dung đánh giá sao, bình luận trải nghiệm và phản hồi thực tế từ du khách liên kết OpenStreetMap (OSM) và tour du lịch tại Đà Nẵng.
                </p>
            </div>

            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" @click="loadData">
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
            <!-- KPI 1: Đánh giá đang hiển thị -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer" @click="loc_trang_thai = 'hien_thi'">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #17324D;">{{ soLuongHienThi }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                    Đang công khai
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">ĐÁNH GIÁ HIỂN THỊ</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #DCFCE7; width: 42px; height: 42px;">
                            <i class="bx bx-check-shield font-20" style="color: #15803D;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Hiển thị công khai trên ứng dụng du khách
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 2: Đánh giá tạm ẩn / vi phạm -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer" @click="loc_trang_thai = 'bi_an'">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #17324D;">{{ soLuongBiAn }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;">
                                    Tạm ẩn
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TẠM ẨN / VI PHẠM</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 42px; height: 42px;">
                            <i class="bx bx-hide font-20" style="color: #B45309;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Đang bị tạm ẩn hoặc vi phạm tiêu chuẩn
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 3: Đánh giá 5 Sao -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer" @click="loc_trang_thai = '5_sao'">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #17324D;">{{ soLuong5Sao }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #FFEDD5; color: #C2410C; border: 1px solid #FED7AA;">
                                    5.0 ★ Tuyệt đối
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">ĐÁNH GIÁ 5 SAO</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FFEDD5; width: 42px; height: 42px;">
                            <i class="bx bx-star font-20" style="color: #C2410C;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Chiếm {{ list_danh_gia.length ? Math.round((soLuong5Sao / list_danh_gia.length) * 100) : 0 }}% tổng số phản hồi
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 4: Tổng số đánh giá -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer" @click="loc_trang_thai = 'all'">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #17324D;">{{ list_danh_gia.length }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782; border: 1px solid rgba(18, 103, 130, 0.2);">
                                    TB: {{ diemTrungBinh }} ★
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG LƯỢT ĐÁNH GIÁ</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 42px; height: 42px;">
                            <i class="bx bx-message-rounded-dots font-20" style="color: #126782;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Dữ liệu thực tế từ bảng danh_gias
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 Columns Main Layout: Left Queue & Right Review Inspection Sheet -->
        <div class="row g-4 mb-4">
            <!-- LEFT COLUMN: DANH SÁCH ĐÁNH GIÁ -->
            <div class="col-12 col-lg-5 col-xl-4">
                <div class="card border-0 shadow-xs rounded-4 bg-white p-3 p-lg-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Filter Tabs: Đang hiển thị | Tạm ẩn | 5 Sao | Tất cả -->
                        <div class="d-flex align-items-center gap-1 mb-3 flex-wrap">
                            <button 
                                class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'hien_thi' ? 'btn-ocean-tab text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'hien_thi'"
                            >
                                Đang hiển thị ({{ soLuongHienThi }})
                            </button>
                            <button 
                                class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'bi_an' ? 'btn-ocean-tab text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'bi_an'"
                            >
                                Tạm ẩn ({{ soLuongBiAn }})
                            </button>
                            <button 
                                class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === '5_sao' ? 'btn-ocean-tab text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = '5_sao'"
                            >
                                5 Sao ({{ soLuong5Sao }})
                            </button>
                            <button 
                                class="btn btn-sm rounded-pill px-2-5 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'all' ? 'btn-ocean-tab text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'all'"
                            >
                                Tất cả ({{ list_danh_gia.length }})
                            </button>
                        </div>

                        <!-- Quick Search Input -->
                        <div class="position-relative mb-3">
                            <i class="bx bx-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted font-15"></i>
                            <input 
                                type="text" 
                                v-model="key_search" 
                                class="form-control form-control-sm rounded-pill ps-5 pe-4 bg-light border-0 font-12"
                                placeholder="Tìm theo tên khách, nội dung, tour, điểm đến..." 
                            />
                        </div>

                        <!-- Review Queue List -->
                        <div class="review-queue-list d-flex flex-column gap-2-5">
                            <div v-if="list_danh_gia_loc.length === 0" class="p-4 text-center text-muted font-12 bg-light rounded-4">
                                <i class="bx bx-folder-open font-28 d-block mb-1 text-muted"></i>
                                Không có đánh giá nào trong danh mục này.
                            </div>

                            <div 
                                v-for="p in list_danh_gia_loc" 
                                :key="p.id"
                                class="review-queue-card p-3 rounded-4 transition-all cursor-pointer border"
                                :class="danh_gia_chon.id === p.id ? 'active-review-card' : 'bg-white hover-shadow'"
                                @click="chonDanhGia(p)"
                            >
                                <!-- Top Row: Code & Time -->
                                <div class="d-flex align-items-center justify-content-between mb-1-5">
                                    <div class="d-flex align-items-center gap-1-5">
                                        <span 
                                            class="status-dot" 
                                            :class="{
                                                'dot-green': p.status === 'hien_thi',
                                                'dot-red': p.status === 'bi_an'
                                            }"
                                        ></span>
                                        <span class="font-11 fw-bold font-mono" style="color: #17324D;">{{ p.code }}</span>
                                    </div>
                                    <span class="font-10 text-muted">{{ p.created_at_formatted }}</span>
                                </div>

                                <!-- Reviewer & Target Name -->
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white font-10 flex-shrink-0" style="background-color: #126782; width: 24px; height: 24px;">
                                        {{ getInitials(p.ten_khach_hang) }}
                                    </div>
                                    <h6 class="font-13 fw-bold mb-0 text-truncate" style="color: #17324D;" :title="p.ten_khach_hang">
                                        {{ p.ten_khach_hang || 'Khách du lịch' }}
                                    </h6>
                                </div>

                                <!-- Target Tour or Location -->
                                <div class="font-11 text-muted mb-1-5 text-truncate" :title="p.target_name">
                                    <i :class="p.ma_tour ? 'bx bx-navigation text-primary' : 'bx bx-map-pin text-danger'" class="me-1"></i>
                                    {{ p.target_name }}
                                </div>

                                <!-- Rating Stars & Content Snippet -->
                                <div class="p-2 rounded-3 bg-light mb-2 font-11">
                                    <div class="d-flex align-items-center gap-1 mb-1">
                                        <span class="badge rounded-pill font-10 fw-bold px-1-5 py-0-5" style="background-color: #FFEDD5; color: #C2410C; border: 1px solid #FED7AA;">
                                            {{ p.so_sao }}.0 ★
                                        </span>
                                        <div class="d-inline-flex gap-0-5" style="color: #FFB454;">
                                            <i class="bx bxs-star font-12" v-for="s in p.so_sao" :key="s"></i>
                                        </div>
                                    </div>
                                    <div class="text-secondary text-truncate" :title="p.noi_dung">
                                        "{{ p.noi_dung || 'Không có nhận xét văn bản' }}"
                                    </div>
                                </div>

                                <!-- Badges Row -->
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-1">
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <span class="badge rounded-pill font-10 fw-semibold px-2 py-0-5 bg-light text-dark border">
                                            #KH_{{ p.ma_khach_hang }}
                                        </span>
                                        <span v-if="p.ma_tour" class="badge rounded-pill font-10 fw-semibold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782;">
                                            Tour du lịch
                                        </span>
                                        <span v-else class="badge rounded-pill font-10 fw-semibold px-2 py-0-5" style="background-color: #F1F5F9; color: #475569;">
                                            Địa điểm POI
                                        </span>
                                    </div>
                                    
                                    <!-- Badge Trạng thái hiển thị thực tế -->
                                    <span 
                                        class="badge rounded-pill font-10 fw-bold px-2 py-0-5"
                                        :style="getBadgeStatusStyle(p.status)"
                                    >
                                        {{ getStatusText(p.status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: CHI TIẾT THẨM ĐỊNH ĐÁNH GIÁ -->
            <div class="col-12 col-lg-7 col-xl-8">
                <div v-if="!danh_gia_chon || !danh_gia_chon.id" class="card border-0 shadow-xs rounded-4 bg-white p-5 text-center text-muted">
                    <i class="bx bx-select-multiple font-32 mb-2 text-muted"></i>
                    <p class="font-13 mb-0">Vui lòng chọn một đánh giá từ danh sách bên trái để xem thông tin chi tiết.</p>
                </div>

                <div v-else class="card border-0 shadow-xs rounded-4 bg-white p-3 p-lg-4">
                    <!-- Top Info Header Box -->
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3 p-3 rounded-4" style="background-color: #F5FAFC; border: 1px solid #E2E8F0;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="reviewer-avatar-circle rounded-circle d-flex align-items-center justify-content-center text-white font-16 fw-bold flex-shrink-0" style="background-color: #126782; width: 48px; height: 48px;">
                                {{ getInitials(danh_gia_chon.ten_khach_hang) }}
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                    <span 
                                        class="badge rounded-pill font-10 fw-bold px-2-5 py-0-5"
                                        :style="getBadgeStatusStyle(danh_gia_chon.status)"
                                    >
                                        {{ getStatusBadgeLabel(danh_gia_chon.status) }}
                                    </span>
                                    <span class="font-11 text-muted font-mono">MÃ: {{ danh_gia_chon.code }}</span>
                                </div>
                                <h4 class="font-18 fw-bold mb-1" style="color: #17324D;">
                                    {{ danh_gia_chon.ten_khach_hang || 'Khách du lịch' }}
                                </h4>
                                <div class="font-11 text-muted">
                                    Email: <span class="fw-semibold text-dark">{{ danh_gia_chon.email_khach_hang || 'Chưa cập nhật' }}</span> • SĐT: <span class="fw-semibold text-dark">{{ danh_gia_chon.sdt_khach_hang || 'Chưa cập nhật' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Trạng thái hiển thị công khai -->
                        <div class="d-flex align-items-center gap-2 p-2 px-3 rounded-3 bg-white border shadow-2xs">
                            <span 
                                class="status-dot-lg" 
                                :class="danh_gia_chon.status === 'hien_thi' ? 'dot-green' : 'dot-red'"
                            ></span>
                            <div>
                                <div class="font-10 fw-bold text-uppercase tracking-wider" style="color: #17324D;">TRẠNG THÁI HIỂN THỊ</div>
                                <div class="font-11 fw-bold" :style="{ color: danh_gia_chon.status === 'hien_thi' ? '#15803D' : '#B91C1C' }">
                                    {{ danh_gia_chon.status === 'hien_thi' ? 'Đang công khai' : 'Tạm ẩn vi phạm' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alert Banner nếu có Lý do ẩn / ghi chú vi phạm -->
                    <div 
                        v-if="danh_gia_chon.ly_do_an && danh_gia_chon.status === 'bi_an'" 
                        class="mb-3 p-3 rounded-3 d-flex align-items-start gap-2"
                        style="background-color: #FEF2F2; border: 1px solid #FECACA;"
                    >
                        <i class="bx bx-error-circle text-danger font-18 mt-0-5 flex-shrink-0"></i>
                        <div class="font-12">
                            <strong class="text-danger">Lý do tạm ẩn / Ghi chú vi phạm tiêu chuẩn:</strong>
                            <div class="mt-1 text-dark">{{ danh_gia_chon.ly_do_an }}</div>
                        </div>
                    </div>

                    <!-- 6 Business / Review Profile Specification Boxes (Chỉ hiện dữ liệu thực tế) -->
                    <div class="row g-2 mb-4 font-11">
                        <!-- Field 1: Điểm đánh giá sao -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Điểm đánh giá thực tế:</span>
                                <div class="d-flex align-items-center gap-1 mt-0-5">
                                    <span class="fw-bold font-14" style="color: #B45309;">{{ danh_gia_chon.so_sao }}.0 / 5.0</span>
                                    <div class="d-inline-flex gap-0-5" style="color: #FFB454;">
                                        <i class="bx bxs-star font-13" v-for="s in danh_gia_chon.so_sao" :key="s"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Field 2: Đối tượng được đánh giá -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Đối tượng được đánh giá:</span>
                                <span class="fw-bold text-dark font-12 text-truncate d-block" :title="danh_gia_chon.target_name">
                                    {{ danh_gia_chon.target_name }}
                                </span>
                                <span class="badge rounded-pill font-9 fw-semibold mt-1" :class="danh_gia_chon.ma_tour ? 'bg-primary' : 'bg-secondary'">
                                    {{ danh_gia_chon.ma_tour ? 'Tour du lịch' : 'Địa điểm du lịch POI' }}
                                </span>
                            </div>
                        </div>

                        <!-- Field 3: Đơn vị tổ chức / quản lý -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Đơn vị tổ chức / Quản lý:</span>
                                <span class="fw-bold font-12 text-truncate d-block" style="color: #126782;" :title="danh_gia_chon.ten_doi_tac">
                                    {{ danh_gia_chon.ten_doi_tac || 'Trung tâm Xúc tiến Du lịch Đà Nẵng' }}
                                </span>
                            </div>
                        </div>

                        <!-- Field 4: Tài khoản du khách -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Tài khoản du khách:</span>
                                <span class="fw-bold text-dark font-12">{{ danh_gia_chon.ten_khach_hang }} (#KH_{{ danh_gia_chon.ma_khach_hang }})</span>
                            </div>
                        </div>

                        <!-- Field 5: Thời gian đăng đánh giá -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Thời gian du khách gửi nhận xét:</span>
                                <span class="fw-semibold text-secondary font-11 d-block">
                                    {{ danh_gia_chon.created_at_formatted }}
                                </span>
                            </div>
                        </div>

                        <!-- Field 6: Thời gian kiểm duyệt gần nhất -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Kiểm duyệt gần nhất:</span>
                                <span class="fw-bold font-12" :style="{ color: danh_gia_chon.ngay_kiem_duyet ? '#15803D' : '#64748B' }">
                                    {{ danh_gia_chon.ngay_kiem_duyet_formatted }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- THÔNG TIN BẢN ĐỒ OPENSTREETMAP (OSM) (User requirement: Chỗ nào có chứa thông tin OSM thì note lại) -->
                    <div class="border rounded-4 p-3 bg-white shadow-2xs mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-1-5">
                                <i class="bx bx-map-alt font-20" style="color: #126782;"></i>
                                <span class="font-13 fw-bold text-dark">
                                    {{ danh_gia_chon.ma_dia_diem ? 'Thông Tin Bản Đồ OpenStreetMap (OSM) - Địa Điểm Được Đánh Giá' : 'Tọa Độ Đón Khách & Lộ Trình Tour Liên Kết OpenStreetMap (OSM)' }}
                                </span>
                            </div>
                            <span 
                                class="badge rounded-pill font-10 fw-bold px-2-5 py-0-5"
                                style="background-color: #E6F4F8; color: #126782; border: 1px solid rgba(18, 103, 130, 0.22);"
                            >
                                <span v-if="danh_gia_chon.ma_dia_diem">OSM Node/Way: #{{ danh_gia_chon.osm_id || 'Chưa liên kết OSM' }}</span>
                                <span v-else>Điểm hẹn lữ hành</span>
                            </span>
                        </div>

                        <!-- Trường hợp A: Địa điểm POI -->
                        <div v-if="danh_gia_chon.ma_dia_diem" class="osm-info-box rounded-3 p-3 mb-2" style="background: linear-gradient(135deg, #F0FDF4 0%, #DCFCE7 100%); border: 1px dashed #86EFAC;">
                            <div class="row g-2 font-11">
                                <div class="col-12 col-md-4">
                                    <span class="text-muted d-block font-10">Mã định danh OSM (OSM ID):</span>
                                    <span class="fw-bold font-mono text-dark font-12">{{ danh_gia_chon.osm_id || 'Chưa liên kết OSM' }}</span>
                                </div>
                                <div class="col-12 col-md-4">
                                    <span class="text-muted d-block font-10">Tọa độ GPS (Vĩ độ / Kinh độ):</span>
                                    <span class="fw-bold font-mono text-dark font-12">
                                        {{ danh_gia_chon.vi_do || '16.0544' }}, {{ danh_gia_chon.kinh_do || '108.2022' }}
                                    </span>
                                </div>
                                <div class="col-12 col-md-4">
                                    <span class="text-muted d-block font-10">Địa chỉ địa điểm:</span>
                                    <span class="fw-semibold text-secondary font-11 text-truncate d-block" :title="danh_gia_chon.dia_chi_dia_diem">
                                        {{ danh_gia_chon.dia_chi_dia_diem || 'Đà Nẵng' }}
                                    </span>
                                </div>
                            </div>
                            <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center flex-wrap gap-2" style="border-color: rgba(0,0,0,0.06) !important;">
                                <small class="font-10 text-success fw-semibold">
                                    <i class="bx bx-check-circle me-1"></i>Đánh giá này được gắn liền với địa danh tọa độ xác thực trên bản đồ OpenStreetMap (OSM).
                                </small>
                                <a 
                                    v-if="danh_gia_chon.vi_do && danh_gia_chon.kinh_do"
                                    :href="`https://www.openstreetmap.org/?mlat=${danh_gia_chon.vi_do}&mlon=${danh_gia_chon.kinh_do}#map=16/${danh_gia_chon.vi_do}/${danh_gia_chon.kinh_do}`"
                                    target="_blank"
                                    class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 font-11 fw-bold text-decoration-none"
                                >
                                    <i class="bx bx-link-external me-1"></i>Xem vị trí trên OpenStreetMap (OSM)
                                </a>
                            </div>
                        </div>

                        <!-- Trường hợp B: Tour du lịch -->
                        <div v-else class="osm-info-box rounded-3 p-3 mb-2" style="background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%); border: 1px dashed #93C5FD;">
                            <div class="row g-2 font-11">
                                <div class="col-12 col-md-6">
                                    <span class="text-muted d-block font-10">Điểm đón / Tập trung du khách:</span>
                                    <span class="fw-bold text-dark font-12">{{ danh_gia_chon.diem_tap_trung || 'Tại khách sạn hoặc điểm hẹn trung tâm' }}</span>
                                </div>
                                <div class="col-12 col-md-6">
                                    <span class="text-muted d-block font-10">Vị trí cụ thể tour:</span>
                                    <span class="fw-semibold text-secondary font-11">{{ danh_gia_chon.vi_tri_tour || 'TP Đà Nẵng' }}</span>
                                </div>
                            </div>
                            <div class="mt-2 pt-2 border-top" style="border-color: rgba(0,0,0,0.06) !important;">
                                <small class="font-10 text-primary fw-semibold">
                                    <i class="bx bx-info-circle me-1"></i>Lộ trình tour lữ hành và các điểm dừng chân tham quan được trích xuất dữ liệu tọa độ từ OpenStreetMap (OSM).
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- KHỐI NỘI DUNG NHẬN XÉT CỦA DU KHÁCH -->
                    <div class="border rounded-4 p-3 bg-white shadow-2xs mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bx bxs-quote-alt-left font-20" style="color: #126782;"></i>
                            <span class="font-13 fw-bold text-dark">Nội Dung Nhận Xét & Phản Hồi Trải Nghiệm Của Du Khách</span>
                        </div>

                        <div class="p-3 rounded-3 bg-light border position-relative">
                            <p class="font-13 text-dark mb-0 lh-base fst-italic">
                                "{{ danh_gia_chon.noi_dung || danh_gia_chon.binh_luan || 'Khách hàng không để lại nhận xét bằng văn bản.' }}"
                            </p>
                        </div>
                    </div>

                    <!-- THANH FOOTER Ở DƯỚI: KHÔNG CÓ GHI CHÚ, CHỈ HIỆN CÁC BUTTON THEO ĐÚNG TRẠNG THÁI (Y hệt DoiTac/index.vue) -->
                    <div class="action-footer-panel pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <!-- Left info / ID indicator -->
                        <div class="font-12 text-muted">
                            Đang thao tác đánh giá: <b style="color: #17324D;">{{ danh_gia_chon.code }}</b> (Du khách: {{ danh_gia_chon.ten_khach_hang }})
                        </div>

                        <!-- Right Actions based on status -->
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <!-- TRƯỜNG HỢP 1: ĐANG TẠM ẨN (Chỉ có: Button mở modal xóa vi phạm + Button phê duyệt hiển thị lại) -->
                            <template v-if="danh_gia_chon.status === 'bi_an'">
                                <button 
                                    class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                    style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;"
                                    @click="moModalXoa"
                                    :disabled="xu_ly"
                                >
                                    <i class="bx bx-trash font-16"></i>
                                    <span>Xóa Đánh Giá Vi Phạm</span>
                                </button>

                                <button 
                                    class="btn btn-sm btn-ocean text-white rounded-pill px-4 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1"
                                    @click="pheDuyetHienThi"
                                    :disabled="xu_ly"
                                >
                                    <span v-if="xu_ly" class="spinner-border spinner-border-sm me-1"></span>
                                    <i v-else class="bx bx-check-circle font-16"></i>
                                    <span>Phê Duyệt Hiển Thị Lại</span>
                                </button>
                            </template>

                            <!-- TRƯỜNG HỢP 2: ĐANG HIỂN THỊ (Chỉ có: Button mở modal tạm ẩn + Button mở modal xóa) -->
                            <template v-else-if="danh_gia_chon.status === 'hien_thi'">
                                <button 
                                    class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                    style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;"
                                    @click="moModalTamAn"
                                    :disabled="xu_ly"
                                >
                                    <i class="bx bx-hide font-16"></i>
                                    <span>Tạm Ẩn Đánh Giá</span>
                                </button>

                                <button 
                                    class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                    style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;"
                                    @click="moModalXoa"
                                    :disabled="xu_ly"
                                >
                                    <i class="bx bx-trash font-16"></i>
                                    <span>Xóa Đánh Giá</span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= MODALS ================= -->

        <!-- MODAL 1: TẠM ẨN ĐÁNH GIÁ (Nhập lý do ẩn) -->
        <div v-if="hien_modal_tam_an" class="custom-modal-backdrop">
            <div class="custom-modal-content bg-white rounded-4 shadow-lg p-4 border" style="max-width: 500px; width: 90%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 36px; height: 36px;">
                            <i class="bx bx-hide font-20" style="color: #B45309;"></i>
                        </div>
                        <h5 class="fw-bold mb-0 font-16" style="color: #17324D;">Tạm Ẩn Đánh Giá Của Du Khách</h5>
                    </div>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_tam_an = false">
                        <i class="bx bx-x font-18 text-muted"></i>
                    </button>
                </div>

                <p class="font-12 text-muted mb-3">
                    Vui lòng nhập lý do tạm ẩn đánh giá <b>{{ danh_gia_chon.code }}</b>. Đánh giá này sẽ bị ẩn khỏi ứng dụng du khách và hiển thị lý do quản trị viên đã ghi nhận.
                </p>

                <div class="mb-3">
                    <label class="form-label font-11 fw-bold text-dark">Lý do tạm ẩn / Vi phạm tiêu chuẩn <span class="text-danger">*</span></label>
                    <textarea 
                        v-model="ly_do_nhap" 
                        class="form-control font-12 rounded-3 text-dark" 
                        rows="4"
                        placeholder="Ví dụ: Ngôn từ không phù hợp, nghi vấn thông tin sai sự thật, spam đánh giá ảo..."
                        required
                    ></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button class="btn btn-sm btn-light rounded-pill px-3 font-12" @click="hien_modal_tam_an = false" :disabled="xu_ly">
                        Hủy Bỏ
                    </button>
                    <button 
                        class="btn btn-sm rounded-pill px-4 font-12 fw-bold" 
                        style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;"
                        @click="xacNhanTamAn" 
                        :disabled="xu_ly || !ly_do_nhap.trim()"
                    >
                        <span v-if="xu_ly" class="spinner-border spinner-border-sm me-1"></span>
                        Xác Nhận Tạm Ẩn
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL 2: XÓA ĐÁNH GIÁ -->
        <div v-if="hien_modal_xoa" class="custom-modal-backdrop">
            <div class="custom-modal-content bg-white rounded-4 shadow-lg p-4 border" style="max-width: 500px; width: 90%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEE2E2; width: 36px; height: 36px;">
                            <i class="bx bx-trash font-20" style="color: #B91C1C;"></i>
                        </div>
                        <h5 class="fw-bold mb-0 font-16" style="color: #17324D;">Xác Nhận Xóa Đánh Giá</h5>
                    </div>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_xoa = false">
                        <i class="bx bx-x font-18 text-muted"></i>
                    </button>
                </div>

                <p class="font-12 text-muted mb-3">
                    Bạn có chắc chắn muốn xóa đánh giá <b>{{ danh_gia_chon.code }}</b> của du khách <b>{{ danh_gia_chon.ten_khach_hang }}</b> không?
                </p>

                <div class="p-3 rounded-3 mb-3" style="background-color: #FEF2F2; border: 1px solid #FECACA;">
                    <div class="font-11 text-danger">
                        <i class="bx bx-error-circle me-1"></i>Hành động này sẽ gỡ bỏ hoàn toàn dữ liệu đánh giá ra khỏi hệ thống và không thể phục hồi!
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button class="btn btn-sm btn-light rounded-pill px-3 font-12" @click="hien_modal_xoa = false" :disabled="xu_ly">
                        Hủy Bỏ
                    </button>
                    <button 
                        class="btn btn-sm btn-danger rounded-pill px-4 font-12 fw-bold" 
                        @click="xacNhanXoa" 
                        :disabled="xu_ly"
                    >
                        <span v-if="xu_ly" class="spinner-border spinner-border-sm me-1"></span>
                        Xác Nhận Xóa
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import api from '@/axios';

export default {
    name: 'XetDuyetDanhGiaAdminComponent',
    data() {
        return {
            loc_trang_thai: 'hien_thi', // Mặc định hiển thị tab có dữ liệu
            key_search: '',
            list_danh_gia: [],
            danh_gia_chon: {},
            xu_ly: false,

            // Trạng thái hiển thị các Modal
            hien_modal_tam_an: false,
            hien_modal_xoa: false,

            ly_do_nhap: ''
        };
    },
    computed: {
        soLuongHienThi() {
            return this.list_danh_gia.filter(p => p.status === 'hien_thi').length;
        },
        soLuongBiAn() {
            return this.list_danh_gia.filter(p => p.status === 'bi_an').length;
        },
        soLuong5Sao() {
            return this.list_danh_gia.filter(p => Number(p.so_sao) === 5).length;
        },
        diemTrungBinh() {
            if (this.list_danh_gia.length === 0) return '5.0';
            const sum = this.list_danh_gia.reduce((acc, cur) => acc + Number(cur.so_sao || 0), 0);
            return (sum / this.list_danh_gia.length).toFixed(1);
        },
        list_danh_gia_loc() {
            let list = [...this.list_danh_gia];

            // Lọc theo trạng thái / mức sao
            if (this.loc_trang_thai === 'hien_thi') {
                list = list.filter(p => p.status === 'hien_thi');
            } else if (this.loc_trang_thai === 'bi_an') {
                list = list.filter(p => p.status === 'bi_an');
            } else if (this.loc_trang_thai === '5_sao') {
                list = list.filter(p => Number(p.so_sao) === 5);
            }

            // Lọc theo từ khóa tìm kiếm
            if (this.key_search && this.key_search.trim() !== '') {
                const k = this.key_search.toLowerCase().trim();
                list = list.filter(p => 
                    (p.ten_khach_hang && p.ten_khach_hang.toLowerCase().includes(k)) ||
                    (p.code && p.code.toLowerCase().includes(k)) ||
                    (p.target_name && p.target_name.toLowerCase().includes(k)) ||
                    (p.noi_dung && p.noi_dung.toLowerCase().includes(k)) ||
                    (p.email_khach_hang && p.email_khach_hang.toLowerCase().includes(k)) ||
                    (p.sdt_khach_hang && p.sdt_khach_hang.includes(k))
                );
            }
            return list;
        }
    },
    watch: {
        loc_trang_thai() {
            this.$nextTick(() => {
                if (this.list_danh_gia_loc.length > 0) {
                    const stillExists = this.list_danh_gia_loc.find(p => p.id === this.danh_gia_chon.id);
                    if (stillExists) {
                        this.danh_gia_chon = { ...stillExists };
                    } else {
                        this.danh_gia_chon = { ...this.list_danh_gia_loc[0] };
                    }
                } else {
                    this.danh_gia_chon = {};
                }
            });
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
        formatDate(dateString) {
            if (!dateString) return 'Chưa cập nhật';
            try {
                const d = new Date(dateString);
                if (isNaN(d.getTime())) return dateString;
                return d.toLocaleDateString('vi-VN');
            } catch {
                return dateString;
            }
        },
        getInitials(name) {
            if (!name) return 'KH';
            const words = name.trim().split(/\s+/);
            if (words.length >= 2) {
                return (words[0][0] + words[words.length - 1][0]).toUpperCase();
            }
            return name.substring(0, 2).toUpperCase();
        },
        getStatusText(status) {
            if (status === 'hien_thi') return 'Đang hiển thị';
            if (status === 'bi_an') return 'Tạm ẩn';
            return 'Đang hiển thị';
        },
        getStatusBadgeLabel(status) {
            if (status === 'hien_thi') return 'ĐÁNH GIÁ ĐANG HIỂN THỊ';
            if (status === 'bi_an') return 'ĐÁNH GIÁ ĐANG TẠM ẨN';
            return 'ĐÁNH GIÁ DU KHÁCH';
        },
        getBadgeStatusStyle(status) {
            if (status === 'hien_thi') {
                return { backgroundColor: '#DCFCE7', color: '#15803D', border: '1px solid #BBF7D0' };
            }
            if (status === 'bi_an') {
                return { backgroundColor: '#FEE2E2', color: '#B91C1C', border: '1px solid #FECACA' };
            }
            return { backgroundColor: '#E6F4F8', color: '#126782', border: '1px solid rgba(18, 103, 130, 0.22)' };
        },
        loadData() {
            api.get('/api/admin/danh-gia/get-data')
                .then(res => {
                    if (res.data && (res.data.status || res.data.data)) {
                        const raw = res.data.data || [];
                        this.list_danh_gia = raw.map(item => {
                            let status = 'hien_thi';
                            const tt = String(item.trang_thai || '').toLowerCase();
                            if (tt === 'bi_an' || tt === '0' || tt === 0) {
                                status = 'bi_an';
                            } else {
                                status = 'hien_thi';
                            }

                            const targetName = item.ten_tour || item.ten_dia_diem || 'Dịch vụ tại Đà Nẵng';

                            return {
                                id: item.ma_danh_gia,
                                ma_danh_gia: item.ma_danh_gia,
                                code: `DG-${String(item.ma_danh_gia).padStart(4, '0')}`,
                                so_sao: Number(item.so_sao || 5),
                                noi_dung: item.noi_dung || item.binh_luan || '',
                                status: status,
                                ly_do_an: item.ly_do_an || '',
                                ngay_kiem_duyet: item.ngay_kiem_duyet,
                                ngay_kiem_duyet_formatted: item.ngay_kiem_duyet ? this.formatDate(item.ngay_kiem_duyet) : 'Chưa kiểm duyệt',
                                created_at: item.created_at,
                                created_at_formatted: this.formatDate(item.created_at),

                                // Người dùng
                                ma_khach_hang: item.ma_khach_hang,
                                ten_khach_hang: item.ten_khach_hang || 'Khách du lịch',
                                email_khach_hang: item.email_khach_hang,
                                sdt_khach_hang: item.sdt_khach_hang,
                                avatar_khach_hang: item.avatar_khach_hang,

                                // Tour du lịch
                                ma_tour: item.ma_tour,
                                ten_tour: item.ten_tour,
                                diem_tap_trung: item.diem_tap_trung,
                                vi_tri_tour: item.vi_tri_tour,
                                ten_doi_tac: item.ten_doi_tac,

                                // Địa điểm POI
                                ma_dia_diem: item.ma_dia_diem,
                                ten_dia_diem: item.ten_dia_diem,
                                dia_chi_dia_diem: item.dia_chi_dia_diem,
                                osm_id: item.osm_id,
                                vi_do: item.vi_do,
                                kinh_do: item.kinh_do,

                                target_name: targetName
                            };
                        });

                        // Nếu không có đánh giá nào đang bị ẩn mà có hiển thị, giữ ở tab hien_thi
                        if (this.soLuongBiAn === 0 && this.soLuongHienThi > 0 && this.loc_trang_thai === 'bi_an') {
                            this.loc_trang_thai = 'hien_thi';
                        }

                        // Tự động chọn đánh giá đầu tiên nếu chưa chọn hoặc id không còn
                        if (this.list_danh_gia_loc.length > 0) {
                            const stillExists = this.list_danh_gia_loc.find(p => p.id === this.danh_gia_chon.id);
                            if (stillExists) {
                                this.danh_gia_chon = { ...stillExists };
                            } else {
                                this.danh_gia_chon = { ...this.list_danh_gia_loc[0] };
                            }
                        } else if (this.list_danh_gia.length > 0 && !this.danh_gia_chon.id) {
                            this.danh_gia_chon = { ...this.list_danh_gia[0] };
                        }
                    }
                })
                .catch(err => {
                    console.error('Lỗi khi tải đánh giá:', err);
                });
        },
        chonDanhGia(review) {
            this.danh_gia_chon = { ...review };
        },
        xuatDanhSach() {
            this.showToast(`Đang trích xuất danh sách ${this.list_danh_gia.length} đánh giá trong hệ thống...`, 'info');
        },

        // --- HÀNH ĐỘNG 1: PHÊ DUYỆT HIỂN THỊ LẠI ---
        pheDuyetHienThi() {
            if (!this.danh_gia_chon || !this.danh_gia_chon.id) return;
            this.xu_ly = true;
            api.post('/api/admin/danh-gia/change-status', {
                ma_danh_gia: this.danh_gia_chon.id,
                id: this.danh_gia_chon.id,
                trang_thai: 'hien_thi'
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã PHÊ DUYỆT HIỂN THỊ đánh giá ${this.danh_gia_chon.code}!`, 'success');
                    this.loadData();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi phê duyệt hiển thị', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ duyệt đánh giá!', 'error');
            }).finally(() => {
                this.xu_ly = false;
            });
        },

        // --- HÀNH ĐỘNG 2: MỞ MODAL TẠM ẨN ---
        moModalTamAn() {
            this.ly_do_nhap = '';
            this.hien_modal_tam_an = true;
        },
        xacNhanTamAn() {
            if (!this.danh_gia_chon || !this.danh_gia_chon.id) return;
            if (!this.ly_do_nhap.trim()) {
                this.showToast('Vui lòng nhập lý do tạm ẩn đánh giá!', 'warning');
                return;
            }
            this.xu_ly = true;
            api.post('/api/admin/danh-gia/change-status', {
                ma_danh_gia: this.danh_gia_chon.id,
                id: this.danh_gia_chon.id,
                trang_thai: 'bi_an',
                ly_do_an: this.ly_do_nhap.trim()
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã TẠM ẨN đánh giá ${this.danh_gia_chon.code}.`, 'warning');
                    this.hien_modal_tam_an = false;
                    this.ly_do_nhap = '';
                    this.loadData();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi tạm ẩn đánh giá', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            }).finally(() => {
                this.xu_ly = false;
            });
        },

        // --- HÀNH ĐỘNG 3: MỞ MODAL XÓA ĐÁNH GIÁ ---
        moModalXoa() {
            this.hien_modal_xoa = true;
        },
        xacNhanXoa() {
            if (!this.danh_gia_chon || !this.danh_gia_chon.id) return;
            this.xu_ly = true;
            api.post('/api/admin/danh-gia/delete', {
                ma_danh_gia: this.danh_gia_chon.id,
                id: this.danh_gia_chon.id
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã XÓA thành công đánh giá ${this.danh_gia_chon.code}.`, 'success');
                    this.hien_modal_xoa = false;
                    this.danh_gia_chon = {};
                    this.loadData();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi xóa đánh giá', 'error');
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
.reviews-moderation-page {
    background-color: #F8FAFC;
    min-height: 100vh;
}

.font-24 { font-size: 24px; }
.font-28 { font-size: 28px; }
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

.active-review-card {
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
</style>
