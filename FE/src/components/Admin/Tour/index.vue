<template>
    <div class="tour-moderation-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border" style="background-color: #F5FAFC; border-color: rgba(18, 103, 130, 0.22) !important;">
                    <span class="pulse-dot-cyan"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #126782;">KIỂM ĐỊNH LỘ TRÌNH & BIỂU GIÁ TOUR DU LỊCH</span>
                </div>
                <h2 class="page-title fw-bold mb-1 font-24" style="color: #17324D;">Xét Duyệt & Quản Lý Tour Du Lịch</h2>
                <p class="text-muted font-13 mb-0" style="max-width: 820px;">
                    Thẩm định thông tin tour, lộ trình liên kết OpenStreetMap (OSM), biểu giá vé và phê duyệt cấp phép hoạt động trên hệ thống Da Nang Smart Trip Planner.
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
            <!-- KPI 1: Chờ thẩm định -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer" @click="loc_trang_thai = 'pending'">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #17324D;">{{ soLuongChoDuyet }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;">
                                    Chờ xử lý
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TOUR CHỜ DUYỆT</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 42px; height: 42px;">
                            <i class="bx bx-time-five font-20" style="color: #B45309;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Tour mới tạo đang chờ quản trị viên duyệt
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 2: Đã phê duyệt -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer" @click="loc_trang_thai = 'approved'">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #17324D;">{{ soLuongDaDuyet }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                    Đang mở bán
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TOUR ĐÃ DUYỆT</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #DCFCE7; width: 42px; height: 42px;">
                            <i class="bx bx-check-shield font-20" style="color: #15803D;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Đã phê duyệt hiển thị trên sàn du khách
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 3: Cần bổ sung thông tin -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer" @click="loc_trang_thai = 'supplement'">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #17324D;">{{ soLuongCanBoSung }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #FFEDD5; color: #C2410C; border: 1px solid #FED7AA;">
                                    Cần bổ sung
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">CẦN BỔ SUNG LỘ TRÌNH</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FFEDD5; width: 42px; height: 42px;">
                            <i class="bx bx-edit font-20" style="color: #C2410C;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Chờ đối tác cập nhật lịch trình / biểu giá
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 4: Tổng số tour -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer" @click="loc_trang_thai = 'all'">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #17324D;">{{ list_tour.length }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782; border: 1px solid rgba(18, 103, 130, 0.2);">
                                    Toàn bộ
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG TOUR HỆ THỐNG</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 42px; height: 42px;">
                            <i class="bx bx-map-pin font-20" style="color: #126782;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Dữ liệu thực tế từ bảng tour_du_lichs
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 Columns Main Layout: Left Queue & Right Tour Inspection Sheet -->
        <div class="row g-4 mb-4">
            <!-- LEFT COLUMN: DANH SÁCH TOUR DU LỊCH -->
            <div class="col-12 col-lg-5 col-xl-4">
                <div class="card border-0 shadow-xs rounded-4 bg-white p-3 p-lg-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Filter Tabs: Chờ duyệt | Cần bổ sung | Đã duyệt | Từ chối -->
                        <div class="d-flex align-items-center gap-1 mb-3 flex-wrap">
                            <button 
                                class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'pending' ? 'btn-ocean-tab text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'pending'"
                            >
                                Chờ duyệt ({{ soLuongChoDuyet }})
                            </button>
                            <button 
                                class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'supplement' ? 'btn-ocean-tab text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'supplement'"
                            >
                                Cần bổ sung ({{ soLuongCanBoSung }})
                            </button>
                            <button 
                                class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'approved' ? 'btn-ocean-tab text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'approved'"
                            >
                                Đã duyệt ({{ soLuongDaDuyet }})
                            </button>
                            <button 
                                v-if="soLuongTuChoi > 0"
                                class="btn btn-sm rounded-pill px-2-5 py-1 font-11 fw-bold transition-all"
                                :class="loc_trang_thai === 'rejected' ? 'btn-danger text-white shadow-xs' : 'btn-light text-muted'"
                                @click="loc_trang_thai = 'rejected'"
                            >
                                Từ chối ({{ soLuongTuChoi }})
                            </button>
                        </div>

                        <!-- Quick Search Input -->
                        <div class="position-relative mb-3">
                            <i class="bx bx-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted font-15"></i>
                            <input 
                                type="text" 
                                v-model="key_search" 
                                class="form-control form-control-sm rounded-pill ps-5 pe-4 bg-light border-0 font-12"
                                placeholder="Tìm theo tên tour, mã tour, đối tác..." 
                            />
                        </div>

                        <!-- Tour Queue List -->
                        <div class="tour-queue-list d-flex flex-column gap-2-5">
                            <div v-if="list_tour_loc.length === 0" class="p-4 text-center text-muted font-12 bg-light rounded-4">
                                <i class="bx bx-folder-open font-28 d-block mb-1 text-muted"></i>
                                Không có tour nào trong danh mục này.
                            </div>

                            <div 
                                v-for="t in list_tour_loc" 
                                :key="t.id"
                                class="tour-queue-card p-3 rounded-4 transition-all cursor-pointer border"
                                :class="tour_chon.id === t.id ? 'active-tour-card' : 'bg-white hover-shadow'"
                                @click="chonTour(t)"
                            >
                                <!-- Top Row: Code & Time -->
                                <div class="d-flex align-items-center justify-content-between mb-1-5">
                                    <div class="d-flex align-items-center gap-1-5">
                                        <span 
                                            class="status-dot" 
                                            :class="{
                                                'dot-green': t.status === 'approved',
                                                'dot-amber': t.status === 'pending',
                                                'dot-orange': t.status === 'supplement',
                                                'dot-red': t.status === 'rejected'
                                            }"
                                        ></span>
                                        <span class="font-11 fw-bold font-mono" style="color: #17324D;">{{ t.code }}</span>
                                    </div>
                                    <span class="font-10 text-muted">{{ t.created_at_formatted }}</span>
                                </div>

                                <!-- Tour Name with thumbnail -->
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <img 
                                        :src="t.hinh_anh" 
                                        :alt="t.ten_tour"
                                        class="rounded-3 object-fit-cover border flex-shrink-0"
                                        style="width: 48px; height: 48px;"
                                        @error="handleImgError"
                                    />
                                    <div class="overflow-hidden">
                                        <h6 class="font-13 fw-bold mb-0 text-truncate" style="color: #17324D;" :title="t.ten_tour">
                                            {{ t.ten_tour }}
                                        </h6>
                                        <div class="font-11 text-muted text-truncate" :title="t.ten_doi_tac">
                                            Đơn vị: <b class="text-dark">{{ t.ten_doi_tac }}</b>
                                        </div>
                                    </div>
                                </div>

                                <!-- Badges Row (Chỉ hiển thị dữ liệu thực tế từ Database) -->
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-1">
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <span class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782;">
                                            {{ t.gia_nguoi_lon_str }}
                                        </span>
                                        <span class="badge rounded-pill font-10 fw-semibold px-2 py-0-5 bg-light text-dark border">
                                            {{ t.so_ngay }} Ngày
                                        </span>
                                        <span v-if="t.tuyen_diem && t.tuyen_diem.length > 0" class="badge rounded-pill font-10 fw-semibold px-2 py-0-5" style="background-color: #E0F2FE; color: #0369A1;">
                                            <i class="bx bx-map-pin me-0-5 font-10"></i>{{ t.tuyen_diem.length }} Điểm OSM
                                        </span>
                                    </div>
                                    
                                    <!-- Badge Trạng thái duyệt thực tế -->
                                    <span 
                                        class="badge rounded-pill font-10 fw-bold px-2 py-0-5"
                                        :style="getBadgeStatusStyle(t.status)"
                                    >
                                        {{ getStatusText(t.status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: CHI TIẾT THẨM ĐỊNH TOUR DU LỊCH -->
            <div class="col-12 col-lg-7 col-xl-8">
                <div v-if="!tour_chon || !tour_chon.id" class="card border-0 shadow-xs rounded-4 bg-white p-5 text-center text-muted">
                    <i class="bx bx-select-multiple font-32 mb-2 text-muted"></i>
                    <p class="font-13 mb-0">Vui lòng chọn một tour du lịch từ danh sách bên trái để xem thông tin chi tiết.</p>
                </div>

                <div v-else class="card border-0 shadow-xs rounded-4 bg-white p-3 p-lg-4">
                    <!-- Top Info Header Box -->
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3 p-3 rounded-4" style="background-color: #F5FAFC; border: 1px solid #E2E8F0;">
                        <div class="d-flex align-items-center gap-3">
                            <img 
                                :src="tour_chon.hinh_anh" 
                                :alt="tour_chon.ten_tour"
                                class="rounded-4 object-fit-cover border flex-shrink-0 shadow-2xs"
                                style="width: 58px; height: 58px;"
                                @error="handleImgError"
                            />
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                    <span 
                                        class="badge rounded-pill font-10 fw-bold px-2-5 py-0-5"
                                        :style="getBadgeStatusStyle(tour_chon.status)"
                                    >
                                        {{ getStatusBadgeLabel(tour_chon.status) }}
                                    </span>
                                    <span class="font-11 text-muted font-mono">MÃ TOUR: {{ tour_chon.code }}</span>
                                </div>
                                <h4 class="font-18 fw-bold mb-1" style="color: #17324D;">
                                    {{ tour_chon.ten_tour }}
                                </h4>
                                <div class="font-11 text-muted">
                                    Đơn vị tổ chức: <span class="fw-bold text-dark">{{ tour_chon.ten_doi_tac }}</span> • Hotline: {{ tour_chon.so_dien_thoai_doi_tac }} • Ngày nộp: {{ tour_chon.created_at_formatted }}
                                </div>
                            </div>
                        </div>

                        <!-- Trạng thái hoạt động mở bán (trang_thai) -->
                        <div class="d-flex align-items-center gap-2 p-2 px-3 rounded-3 bg-white border shadow-2xs">
                            <span 
                                class="status-dot-lg" 
                                :class="tour_chon.trang_thai == 1 ? 'dot-green' : 'dot-red'"
                            ></span>
                            <div>
                                <div class="font-10 fw-bold text-uppercase tracking-wider" style="color: #17324D;">TRẠNG THÁI MỞ BÁN</div>
                                <div class="font-11 fw-bold" :style="{ color: tour_chon.trang_thai == 1 ? '#15803D' : '#B91C1C' }">
                                    {{ tour_chon.trang_thai == 1 ? 'Đang mở bán' : 'Tạm tắt mở bán' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alert Banner nếu có Lý do từ chối / Nội dung yêu cầu bổ sung -->
                    <div 
                        v-if="tour_chon.ly_do_tu_choi && (tour_chon.status === 'supplement' || tour_chon.status === 'rejected')" 
                        class="mb-3 p-3 rounded-3 d-flex align-items-start gap-2"
                        :style="{
                            backgroundColor: tour_chon.status === 'supplement' ? '#FFFBEB' : '#FEF2F2',
                            border: tour_chon.status === 'supplement' ? '1px solid #FDE68A' : '1px solid #FECACA'
                        }"
                    >
                        <i 
                            :class="tour_chon.status === 'supplement' ? 'bx bx-info-circle text-warning' : 'bx bx-x-circle text-danger'" 
                            class="font-18 mt-0-5 flex-shrink-0"
                        ></i>
                        <div class="font-12">
                            <strong :class="tour_chon.status === 'supplement' ? 'text-warning' : 'text-danger'">
                                {{ tour_chon.status === 'supplement' ? 'Nội dung yêu cầu bổ sung lộ trình / biểu giá:' : 'Lý do từ chối / thu hồi quyền bán tour:' }}
                            </strong>
                            <div class="mt-1 text-dark">{{ tour_chon.ly_do_tu_choi }}</div>
                        </div>
                    </div>

                    <!-- 6 Tour Core Specifications & Pricing Fields (CHỈ HIỆN THÔNG TIN THỰC TẾ TRONG DATABASE) -->
                    <div class="row g-2 mb-4 font-11">
                        <!-- Field 1: Giá vé người lớn -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Giá vé người lớn:</span>
                                <span class="fw-bold font-13" style="color: #126782;">{{ tour_chon.gia_nguoi_lon_str }}</span>
                            </div>
                        </div>

                        <!-- Field 2: Giá vé trẻ em -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Giá vé trẻ em:</span>
                                <span class="fw-bold text-dark font-12">{{ tour_chon.gia_tre_em_str }}</span>
                            </div>
                        </div>

                        <!-- Field 3: Giá vé em bé -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Giá vé em bé (dưới 5 tuổi):</span>
                                <span class="fw-bold text-dark font-12">{{ tour_chon.gia_em_be_str }}</span>
                            </div>
                        </div>

                        <!-- Field 4: Thời lượng tour -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Thời lượng tour:</span>
                                <span class="fw-bold text-dark font-12">{{ tour_chon.so_ngay }} Ngày</span>
                            </div>
                        </div>

                        <!-- Field 5: Điểm hẹn tập trung -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Điểm đón tập trung:</span>
                                <span class="fw-bold text-dark font-12 text-truncate d-block" :title="tour_chon.diem_tap_trung">
                                    {{ tour_chon.diem_tap_trung }}
                                </span>
                            </div>
                        </div>

                        <!-- Field 6: Vị trí cụ thể -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Vị trí địa bàn cụ thể:</span>
                                <span class="fw-semibold text-secondary font-11 text-truncate d-block" :title="tour_chon.vi_tri_cu_the">
                                    {{ tour_chon.vi_tri_cu_the }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================================================================= -->
                    <!-- [KHỐI THÔNG TIN BẢN ĐỒ OPENSTREETMAP (OSM)]                                             -->
                    <!-- Note rõ toàn bộ vị trí & thông tin bản đồ OpenStreetMap lấy từ database BE để kiểm duyệt -->
                    <!-- ========================================================================================= -->
                    <div class="mb-4">
                        <div class="border rounded-4 p-3 bg-white shadow-2xs" style="border-color: rgba(18, 103, 130, 0.28) !important;">
                            <!-- Header khối OSM -->
                            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bx bx-map-alt font-20" style="color: #126782;"></i>
                                    <div>
                                        <span class="font-13 fw-bold text-dark">[THÔNG TIN BẢN ĐỒ OPENSTREETMAP (OSM)]</span>
                                        <span class="d-block font-10 text-muted">Lộ trình tuyến điểm đồng bộ mã OSM ID và tọa độ GPS thực tế</span>
                                    </div>
                                </div>
                                <span class="badge rounded-pill font-10 fw-bold px-2-5 py-0-5" style="background-color: #E6F4F8; color: #126782; border: 1px solid rgba(18, 103, 130, 0.2);">
                                    <i class="bx bx-check-double me-0-5"></i> Dữ liệu OSM Database
                                </span>
                            </div>

                            <!-- NOTE KỸ THUẬT RÕ RÀNG CHO USER/DEVELOPER VỀ VỊ TRÍ DỮ LIỆU OSM -->
                            <div class="osm-note-box rounded-3 p-2-5 px-3 mb-3" style="background-color: #F8FAFC; border: 1px dashed #126782;">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="bx bx-info-circle font-16 mt-0-5" style="color: #126782;"></i>
                                    <div class="font-11 text-secondary">
                                        <strong style="color: #17324D;">NOTE DỮ LIỆU BẢN ĐỒ OSM:</strong>
                                        <div class="mt-0-5 lh-base">
                                            Dữ liệu OpenStreetMap được trích xuất trực tiếp từ bảng <code>dia_diems</code> (chứa <code>osm_id</code>, <code>vi_do</code>, <code>kinh_do</code>) kết nối qua bảng quan hệ lộ trình <code>tuyen_diem_tours</code> (theo thứ tự <code>thu_tu</code>). Điểm xuất phát đón khách gắn liền với <code>tour_du_lichs.diem_tap_trung</code> và <code>tour_du_lichs.vi_tri_cu_the</code>.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Danh sách tuyến điểm OSM thực tế -->
                            <div v-if="tour_chon.tuyen_diem && tour_chon.tuyen_diem.length > 0" class="d-flex flex-column gap-2">
                                <div 
                                    v-for="point in tour_chon.tuyen_diem" 
                                    :key="point.ma_dia_diem"
                                    class="p-2-5 rounded-3 border bg-white d-flex justify-content-between align-items-start flex-wrap gap-2 hover-shadow transition-all"
                                >
                                    <div class="d-flex align-items-start gap-2-5">
                                        <!-- Thứ tự ghé thăm -->
                                        <span class="rounded-circle d-flex align-items-center justify-content-center font-11 fw-bold text-white flex-shrink-0 mt-0-5" style="background-color: #126782; width: 24px; height: 24px;">
                                            {{ point.thu_tu }}
                                        </span>
                                        <div>
                                            <div class="font-12 fw-bold text-dark mb-0-5">
                                                {{ point.ten_dia_diem }}
                                            </div>
                                            <div class="font-11 text-muted mb-1 text-truncate" style="max-width: 480px;" :title="point.dia_chi">
                                                <i class="bx bx-map font-12 text-secondary"></i> {{ point.dia_chi }}
                                            </div>

                                            <!-- Các trường OSM định danh & Tọa độ GPS -->
                                            <div class="d-flex align-items-center gap-1-5 flex-wrap font-10">
                                                <!-- OSM ID Tag -->
                                                <span class="badge rounded-pill px-2 py-0-5 font-mono" style="background-color: #E6F4F8; color: #126782; border: 1px solid rgba(18, 103, 130, 0.25);">
                                                    <i class="bx bx-barcode font-11 me-0-5"></i> OSM ID: <b>{{ point.osm_id || 'Chưa đồng bộ' }}</b>
                                                </span>

                                                <!-- Lat/Lng GPS Tag -->
                                                <span class="badge rounded-pill px-2 py-0-5 font-mono bg-light text-dark border">
                                                    <i class="bx bx-crosshair font-11 me-0-5 text-danger"></i> Tọa độ OSM: {{ formatCoordinate(point.vi_do) }}, {{ formatCoordinate(point.kinh_do) }}
                                                </span>

                                                <!-- Thời lượng tham quan -->
                                                <span v-if="point.thoi_luong_tham_quan" class="badge rounded-pill px-2 py-0-5 bg-light text-muted border">
                                                    <i class="bx bx-time font-11 me-0-5"></i> {{ point.thoi_luong_tham_quan }} phút
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Link kiểm tra trên OpenStreetMap -->
                                    <a 
                                        v-if="point.vi_do && point.kinh_do"
                                        :href="`https://www.openstreetmap.org/?mlat=${point.vi_do}&mlon=${point.kinh_do}#map=16/${point.vi_do}/${point.kinh_do}`"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-sm btn-light rounded-pill px-2-5 py-1 font-10 fw-semibold border d-flex align-items-center gap-1"
                                        style="color: #126782;"
                                        title="Mở tọa độ điểm đến trên bản đồ OpenStreetMap"
                                    >
                                        <i class="bx bx-link-external font-12"></i>
                                        <span>Xem trên OSM</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Nếu chưa cấu hình tuyến điểm -->
                            <div v-else class="p-3 text-center text-muted font-11 bg-light rounded-3">
                                <i class="bx bx-map-pin font-20 text-muted d-block mb-1"></i>
                                Tour chưa liên kết điểm đến trong bảng <code>tuyen_diem_tours</code>. Điểm đón tập trung tại: <b>{{ tour_chon.diem_tap_trung }}</b> ({{ tour_chon.vi_tri_cu_the }}).
                            </div>
                        </div>
                    </div>

                    <!-- KHỐI LỊCH KHỞI HÀNH THỰC TẾ & CHÍNH SÁCH HỦY (TỪ DATABASE) -->
                    <div class="row g-3 mb-4">
                        <!-- Cột trái: Lịch Khởi Hành Thực Tế -->
                        <div class="col-12 col-md-6">
                            <div class="border rounded-4 p-3 bg-white h-100 shadow-2xs">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center gap-1-5">
                                        <i class="bx bx-calendar-event font-18" style="color: #126782;"></i>
                                        <span class="font-12 fw-bold text-dark">Lịch Khởi Hành Thực Tế</span>
                                    </div>
                                    <span class="badge rounded-pill font-9 fw-bold px-2 py-0-5 bg-light text-dark border">
                                        {{ tour_chon.lich_khoi_hanh ? tour_chon.lich_khoi_hanh.length : 0 }} Chuyến
                                    </span>
                                </div>

                                <div v-if="tour_chon.lich_khoi_hanh && tour_chon.lich_khoi_hanh.length > 0" class="d-flex flex-column gap-1-5 font-11">
                                    <div 
                                        v-for="lkh in tour_chon.lich_khoi_hanh.slice(0, 4)" 
                                        :key="lkh.ma_lich_khoi_hanh"
                                        class="p-2 rounded-3 bg-light border d-flex justify-content-between align-items-center"
                                    >
                                        <div>
                                            <span class="fw-bold text-dark">{{ formatDate(lkh.ngay_khoi_hanh) }}</span>
                                            <span class="text-muted ms-1">({{ formatTime(lkh.gio_khoi_hanh) }})</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="font-10 text-muted">Còn {{ lkh.so_cho_con_lai }}/{{ lkh.tong_so_cho }} chỗ</span>
                                            <span 
                                                class="badge rounded-pill font-9 px-1-5 py-0-5"
                                                :style="{
                                                    backgroundColor: lkh.trang_thai === 'mo_ban' ? '#DCFCE7' : '#FEE2E2',
                                                    color: lkh.trang_thai === 'mo_ban' ? '#15803D' : '#B91C1C'
                                                }"
                                            >
                                                {{ lkh.trang_thai === 'mo_ban' ? 'Mở bán' : 'Tắt bán' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div v-else class="text-muted font-11 p-3 text-center bg-light rounded-3">
                                    Chưa có lịch khởi hành mở bán trong hệ thống.
                                </div>
                            </div>
                        </div>

                        <!-- Cột phải: Chính Sách Hủy Tour Thực Tế -->
                        <div class="col-12 col-md-6">
                            <div class="border rounded-4 p-3 bg-white h-100 shadow-2xs">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center gap-1-5">
                                        <i class="bx bx-calendar-x font-18" style="color: #126782;"></i>
                                        <span class="font-12 fw-bold text-dark">Chính Sách Hủy Tour</span>
                                    </div>
                                    <span class="badge rounded-pill font-9 fw-bold px-2 py-0-5 bg-light text-dark border">
                                        {{ tour_chon.chinh_sach_huy ? tour_chon.chinh_sach_huy.length : 0 }} Mốc hoàn
                                    </span>
                                </div>

                                <div v-if="tour_chon.chinh_sach_huy && tour_chon.chinh_sach_huy.length > 0" class="d-flex flex-column gap-1-5 font-11">
                                    <div 
                                        v-for="cs in tour_chon.chinh_sach_huy" 
                                        :key="cs.ma_chinh_sach"
                                        class="p-2 rounded-3 bg-light border d-flex justify-content-between align-items-center"
                                    >
                                        <span class="text-secondary">Trước {{ cs.so_gio_truoc_khoi_hanh }} giờ</span>
                                        <span class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                            Hoàn {{ cs.ti_le_hoan_tien }}%
                                        </span>
                                    </div>
                                </div>
                                <div v-else class="text-muted font-11 p-3 text-center bg-light rounded-3">
                                    Chưa cập nhật mốc hoàn tiền riêng cho tour này.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KHỐI NỘI DUNG TOUR: MÔ TẢ & BAO GỒM / KHÔNG BAO GỒM -->
                    <div class="border rounded-4 p-3 bg-white shadow-2xs mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bx bx-detail font-18" style="color: #126782;"></i>
                            <span class="font-12 fw-bold text-dark">Nội Dung Chi Tiết Tour & Quyền Lợi Đi Kèm</span>
                        </div>

                        <div class="row g-2 font-11">
                            <div class="col-12 col-md-6">
                                <div class="p-2-5 rounded-3 bg-light border h-100">
                                    <span class="text-muted d-block font-10 fw-bold text-uppercase mb-1">Dịch vụ bao gồm:</span>
                                    <div class="text-dark lh-base">{{ tour_chon.noi_dung_bao_gom }}</div>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="p-2-5 rounded-3 bg-light border h-100">
                                    <span class="text-muted d-block font-10 fw-bold text-uppercase mb-1">Dịch vụ không bao gồm:</span>
                                    <div class="text-dark lh-base">{{ tour_chon.noi_dung_khong_bao_gom }}</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-2-5 rounded-3 bg-light border">
                                    <span class="text-muted d-block font-10 fw-bold text-uppercase mb-1">Mô tả tổng quát tour:</span>
                                    <div class="text-secondary lh-base">{{ tour_chon.mo_ta }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- THANH FOOTER Ở DƯỚI: KHÔNG CÓ GHI CHÚ, CHỈ HIỆN CÁC BUTTON THEO ĐÚNG TRẠNG THÁI (Y hệt DoiTac/index.vue) -->
                    <div class="action-footer-panel pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <!-- Left info / ID indicator -->
                        <div class="font-12 text-muted">
                            Đang thao tác tour: <b style="color: #17324D;">{{ tour_chon.ten_tour }}</b> ({{ tour_chon.code }})
                        </div>

                        <!-- Right Actions based on status -->
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <!-- TRƯỜNG HỢP 1: DANH SÁCH CHỜ DUYỆT (Chỉ có: Button mở modal từ chối + Button phê duyệt) -->
                            <template v-if="tour_chon.status === 'pending'">
                                <button 
                                    class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                    style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;"
                                    @click="moModalTuChoi"
                                >
                                    <i class="bx bx-x-circle font-16"></i>
                                    <span>Từ Chối Tour</span>
                                </button>

                                <button 
                                    class="btn btn-sm btn-ocean text-white rounded-pill px-4 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1"
                                    @click="pheDuyetTour"
                                >
                                    <i class="bx bx-check-circle font-16"></i>
                                    <span>Phê Duyệt</span>
                                </button>
                            </template>

                            <!-- TRƯỜNG HỢP 2: ĐÃ DUYỆT RỒI (Chỉ có: Button mở modal yêu cầu bổ sung + Button mở modal thu hồi) -->
                            <template v-else-if="tour_chon.status === 'approved'">
                                <button 
                                    class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                    style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;"
                                    @click="moModalYeuCauBoSung"
                                >
                                    <i class="bx bx-edit font-16"></i>
                                    <span>Yêu Cầu Bổ Sung Thông Tin</span>
                                </button>

                                <button 
                                    class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                    style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;"
                                    @click="moModalThuHoi"
                                >
                                    <i class="bx bx-shield-x font-16"></i>
                                    <span>Thu Hồi Lại</span>
                                </button>
                            </template>

                            <!-- TRƯỜNG HỢP 3: ĐANG CẦN BỔ SUNG HOẶC TỪ CHỐI -->
                            <template v-else>
                                <button 
                                    class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                    style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;"
                                    @click="moModalYeuCauBoSung"
                                >
                                    <i class="bx bx-edit font-16"></i>
                                    <span>Yêu Cầu Bổ Sung Lại</span>
                                </button>

                                <button 
                                    class="btn btn-sm btn-ocean text-white rounded-pill px-4 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1"
                                    @click="pheDuyetTour"
                                >
                                    <i class="bx bx-check-circle font-16"></i>
                                    <span>Xem Xét Phê Duyệt Lại</span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- MODAL 1: TỪ CHỐI DUYỆT TOUR (Dành cho hồ sơ chờ duyệt)       -->
        <!-- ============================================================== -->
        <div v-if="hien_modal_tu_choi" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 520px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-danger mb-0 font-16 d-flex align-items-center gap-2">
                        <i class="bx bx-x-circle font-20"></i> Từ Chối Phê Duyệt Tour Du Lịch
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_tu_choi = false">
                        <i class="bx bx-x font-18"></i>
                    </button>
                </div>
                <div class="font-12 text-secondary mb-3">
                    Bạn đang từ chối tour <b class="text-dark">{{ tour_chon.ten_tour }}</b> của đối tác <b>{{ tour_chon.ten_doi_tac }}</b>. Vui lòng nhập lý do từ chối:
                </div>
                <div class="mb-3">
                    <textarea 
                        v-model="ly_do_nhap" 
                        class="form-control font-12 rounded-3 text-secondary" 
                        rows="4" 
                        placeholder="Nhập lý do từ chối (ví dụ: Tuyến điểm chưa rõ ràng, biểu giá vé không khớp quy định, thiếu điểm tập trung đón khách...)"
                    ></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button class="btn btn-sm btn-light rounded-pill px-3 font-12 fw-semibold" @click="hien_modal_tu_choi = false">
                        Hủy Bỏ
                    </button>
                    <button class="btn btn-sm btn-danger rounded-pill px-4 font-12 fw-bold" :disabled="xu_ly" @click="xacNhanTuChoi">
                        <span v-if="xu_ly" class="spinner-border spinner-border-sm me-1"></span>
                        Xác Nhận Từ Chối
                    </button>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- MODAL 2: YÊU CẦU BỔ SUNG THÔNG TIN (Dành cho tour đã duyệt)    -->
        <!-- ============================================================== -->
        <div v-if="hien_modal_bo_sung" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 520px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 font-16 d-flex align-items-center gap-2" style="color: #C2410C;">
                        <i class="bx bx-edit font-20"></i> Yêu Cầu Bổ Sung Thông Tin Tour
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_bo_sung = false">
                        <i class="bx bx-x font-18"></i>
                    </button>
                </div>
                <div class="font-12 text-secondary mb-3">
                    Nhập nội dung các điểm đến, tọa độ OSM, biểu giá hoặc lịch khởi hành mà đối tác <b class="text-dark">{{ tour_chon.ten_doi_tac }}</b> cần bổ sung:
                </div>
                <div class="mb-3">
                    <textarea 
                        v-model="ly_do_nhap" 
                        class="form-control font-12 rounded-3 text-secondary" 
                        rows="4" 
                        placeholder="Ví dụ: Bổ sung tọa độ OpenStreetMap cho trạm dừng chân, cập nhật thêm lịch khởi hành tháng tới, điều chỉnh giá trẻ em..."
                    ></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button class="btn btn-sm btn-light rounded-pill px-3 font-12 fw-semibold" @click="hien_modal_bo_sung = false">
                        Hủy Bỏ
                    </button>
                    <button class="btn btn-sm rounded-pill px-4 font-12 fw-bold text-white" style="background-color: #EA580C;" :disabled="xu_ly" @click="xacNhanYeuCauBoSung">
                        <span v-if="xu_ly" class="spinner-border spinner-border-sm me-1"></span>
                        Gửi Yêu Cầu Bổ Sung
                    </button>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- MODAL 3: THU HỒI LẠI QUYỀN MỞ BÁN (Dành cho tour đã duyệt)    -->
        <!-- ============================================================== -->
        <div v-if="hien_modal_thu_hoi" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 520px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-danger mb-0 font-16 d-flex align-items-center gap-2">
                        <i class="bx bx-shield-x font-20"></i> Thu Hồi Quyền Mở Bán Tour
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_thu_hoi = false">
                        <i class="bx bx-x font-18"></i>
                    </button>
                </div>
                <div class="font-12 text-secondary mb-3">
                    Thu hồi quyền mở bán tour <b class="text-dark">{{ tour_chon.ten_tour }}</b> của đối tác <b>{{ tour_chon.ten_doi_tac }}</b>. Tour sẽ bị gỡ khỏi sàn và chuyển về trạng thái Từ chối.
                </div>
                <div class="mb-3">
                    <textarea 
                        v-model="ly_do_nhap" 
                        class="form-control font-12 rounded-3 text-secondary" 
                        rows="4" 
                        placeholder="Nhập lý do thu hồi (ví dụ: Vi phạm lộ trình an toàn, phản ánh tiêu cực từ du khách, dừng hợp tác...)"
                    ></textarea>
                </div>
                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button class="btn btn-sm btn-light rounded-pill px-3 font-12 fw-semibold" @click="hien_modal_thu_hoi = false">
                        Hủy Bỏ
                    </button>
                    <button class="btn btn-sm btn-danger rounded-pill px-4 font-12 fw-bold" :disabled="xu_ly" @click="xacNhanThuHoi">
                        <span v-if="xu_ly" class="spinner-border spinner-border-sm me-1"></span>
                        Xác Nhận Thu Hồi
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import api from '@/axios';

export default {
    name: 'KiemDuyetTourAdminComponent',
    data() {
        return {
            loc_trang_thai: 'pending',
            key_search: '',
            xu_ly: false,

            hien_modal_tu_choi: false,
            hien_modal_bo_sung: false,
            hien_modal_thu_hoi: false,
            ly_do_nhap: '',

            list_tour: [],
            tour_chon: {}
        };
    },
    computed: {
        soLuongChoDuyet() {
            return this.list_tour.filter(t => t.status === 'pending').length;
        },
        soLuongDaDuyet() {
            return this.list_tour.filter(t => t.status === 'approved').length;
        },
        soLuongCanBoSung() {
            return this.list_tour.filter(t => t.status === 'supplement').length;
        },
        soLuongTuChoi() {
            return this.list_tour.filter(t => t.status === 'rejected').length;
        },
        list_tour_loc() {
            let list = this.list_tour;
            if (this.loc_trang_thai === 'pending') {
                list = list.filter(t => t.status === 'pending');
            } else if (this.loc_trang_thai === 'approved') {
                list = list.filter(t => t.status === 'approved');
            } else if (this.loc_trang_thai === 'supplement') {
                list = list.filter(t => t.status === 'supplement');
            } else if (this.loc_trang_thai === 'rejected') {
                list = list.filter(t => t.status === 'rejected');
            }

            if (this.key_search && this.key_search.trim()) {
                const kw = this.key_search.trim().toLowerCase();
                list = list.filter(t => 
                    (t.ten_tour && t.ten_tour.toLowerCase().includes(kw)) ||
                    (t.code && t.code.toLowerCase().includes(kw)) ||
                    (t.ten_doi_tac && t.ten_doi_tac.toLowerCase().includes(kw)) ||
                    (t.diem_tap_trung && t.diem_tap_trung.toLowerCase().includes(kw)) ||
                    (t.vi_tri_cu_the && t.vi_tri_cu_the.toLowerCase().includes(kw))
                );
            }
            return list;
        }
    },
    watch: {
        loc_trang_thai() {
            if (this.list_tour_loc.length > 0) {
                const exists = this.list_tour_loc.find(t => t.id === this.tour_chon.id);
                if (!exists) {
                    this.tour_chon = { ...this.list_tour_loc[0] };
                }
            }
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
        formatDate(dt) {
            if (!dt) return 'Chưa cập nhật';
            try {
                const d = new Date(dt);
                if (isNaN(d.getTime())) return dt;
                return d.toLocaleDateString('vi-VN', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric'
                });
            } catch {
                return dt;
            }
        },
        formatTime(t) {
            if (!t) return '';
            return String(t).substring(0, 5);
        },
        formatCurrency(val) {
            const num = Number(val || 0);
            if (num <= 0) return '0 đ';
            return num.toLocaleString('vi-VN') + ' đ';
        },
        formatCoordinate(val) {
            if (val === null || val === undefined || val === '') return 'N/A';
            const num = Number(val);
            return isNaN(num) ? val : num.toFixed(6);
        },
        handleImgError(e) {
            e.target.src = 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=400&auto=format&fit=crop&q=60';
        },
        getStatusText(st) {
            if (st === 'approved') return 'Đã Duyệt';
            if (st === 'pending') return 'Chờ Duyệt';
            if (st === 'supplement') return 'Cần Bổ Sung';
            if (st === 'rejected') return 'Từ Chối';
            return 'Chờ Duyệt';
        },
        getStatusBadgeLabel(st) {
            if (st === 'approved') return 'TOUR ĐÃ PHÊ DUYỆT';
            if (st === 'pending') return 'CHỜ THẨM ĐỊNH';
            if (st === 'supplement') return 'CẦN BỔ SUNG LỘ TRÌNH';
            if (st === 'rejected') return 'ĐÃ TỪ CHỐI / THU HỒI';
            return 'CHỜ DUYỆT';
        },
        getBadgeStatusStyle(st) {
            if (st === 'approved') {
                return { backgroundColor: '#DCFCE7', color: '#15803D', border: '1px solid #BBF7D0' };
            } else if (st === 'supplement') {
                return { backgroundColor: '#FFEDD5', color: '#C2410C', border: '1px solid #FED7AA' };
            } else if (st === 'rejected') {
                return { backgroundColor: '#FEE2E2', color: '#B91C1C', border: '1px solid #FECACA' };
            }
            return { backgroundColor: '#FEF3C7', color: '#B45309', border: '1px solid #FDE68A' };
        },

        loadData() {
            api.get('/api/admin/tour/get-data')
                .then(res => {
                    if (res.data && res.data.status) {
                        const raw = res.data.data || [];
                        this.list_tour = raw.map(item => {
                            let status = 'pending';
                            const tt = String(item.trang_thai_duyet || '').toLowerCase();
                            if (tt === 'da_duyet' || tt === 'daduyet' || tt === 'approved') {
                                status = 'approved';
                            } else if (tt === 'tu_choi' || tt === 'tuchoi' || tt === 'rejected') {
                                status = 'rejected';
                            } else if (tt === 'can_bo_sung' || tt === 'canbosung' || tt === 'supplement' || tt === 'cho_bo_sung') {
                                status = 'supplement';
                            }

                            const giaAdult = Number(item.gia_nguoi_lon || item.gia_tour || 0);
                            const giaChild = Number(item.gia_tre_em || 0);
                            const giaBaby = Number(item.gia_em_be || 0);

                            return {
                                id: item.ma_tour,
                                code: `TOUR-${String(item.ma_tour).padStart(4, '0')}`,
                                ten_tour: item.ten_tour,
                                hinh_anh: item.hinh_anh || item.hinh_anh_dai_dien || 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=400&auto=format&fit=crop&q=60',
                                mo_ta: item.mo_ta || 'Chưa cập nhật mô tả tổng quan cho tour này.',
                                so_ngay: Number(item.so_ngay || 1),
                                gia_nguoi_lon: giaAdult,
                                gia_nguoi_lon_str: this.formatCurrency(giaAdult),
                                gia_tre_em: giaChild,
                                gia_tre_em_str: this.formatCurrency(giaChild),
                                gia_em_be: giaBaby,
                                gia_em_be_str: giaBaby > 0 ? this.formatCurrency(giaBaby) : 'Miễn phí',
                                diem_tap_trung: item.diem_tap_trung || 'Chưa cập nhật điểm hẹn đón khách',
                                vi_tri_cu_the: item.vi_tri_cu_the || 'Đà Nẵng',
                                noi_dung_bao_gom: item.noi_dung_bao_gom || 'Xe du lịch, hướng dẫn viên, vé tham quan theo chương trình.',
                                noi_dung_khong_bao_gom: item.noi_dung_khong_bao_gom || 'Chi phí cá nhân, đồ uống trong bữa ăn, tiền tip.',
                                trang_thai: Number(item.trang_thai ?? 1),
                                status: status,
                                ly_do_tu_choi: item.ly_do_tu_choi,
                                created_at: item.created_at,
                                created_at_formatted: this.formatDate(item.created_at),

                                // Thông tin đối tác lữ hành thực tế từ bảng ho_so_doi_tacs
                                ma_doi_tac: item.ma_doi_tac,
                                ten_doi_tac: item.ten_doi_tac || 'Doanh Nghiệp Lữ Hành',
                                mst_doi_tac: item.mst_doi_tac || 'Chưa cập nhật',
                                email_doi_tac: item.email_doi_tac || 'Chưa cập nhật',
                                so_dien_thoai_doi_tac: item.so_dien_thoai_doi_tac || 'Chưa cập nhật',
                                dia_chi_doi_tac: item.dia_chi_doi_tac || 'Đà Nẵng',
                                nguoi_dai_dien_doi_tac: item.nguoi_dai_dien_doi_tac || 'Chưa cập nhật',

                                // Tuyến điểm tích hợp OpenStreetMap (OSM)
                                tuyen_diem: Array.isArray(item.tuyen_diem) ? item.tuyen_diem : [],

                                // Lịch khởi hành
                                lich_khoi_hanh: Array.isArray(item.lich_khoi_hanh) ? item.lich_khoi_hanh : [],

                                // Chính sách hủy tour
                                chinh_sach_huy: Array.isArray(item.chinh_sach_huy) ? item.chinh_sach_huy : []
                            };
                        });

                        // Nếu tab đang chọn là pending mà không có tour nào chờ duyệt, tự chuyển sang approved để hiển thị tour có sẵn
                        if (this.soLuongChoDuyet === 0 && this.soLuongDaDuyet > 0 && this.loc_trang_thai === 'pending') {
                            this.loc_trang_thai = 'approved';
                        }

                        // Tự động chọn tour đầu tiên trong bộ lọc nếu có
                        if (this.list_tour_loc.length > 0) {
                            const stillExists = this.list_tour_loc.find(t => t.id === this.tour_chon.id);
                            if (stillExists) {
                                this.tour_chon = { ...stillExists };
                            } else {
                                this.tour_chon = { ...this.list_tour_loc[0] };
                            }
                        } else if (this.list_tour.length > 0) {
                            this.tour_chon = { ...this.list_tour[0] };
                        }
                    }
                })
                .catch(err => {
                    console.error('Lỗi khi tải tour:', err);
                });
        },
        chonTour(tour) {
            this.tour_chon = { ...tour };
        },
        xuatDanhSach() {
            this.showToast(`Đang trích xuất danh sách ${this.list_tour.length} tour du lịch trong hệ thống...`, 'info');
        },

        // --- HÀNH ĐỘNG 1: PHÊ DUYỆT TOUR ---
        pheDuyetTour() {
            if (!this.tour_chon || !this.tour_chon.id) return;
            this.xu_ly = true;
            api.post('/api/admin/tour/duyet', {
                ma_tour: this.tour_chon.id,
                trang_thai_duyet: 'da_duyet'
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã PHÊ DUYỆT thành công tour "${this.tour_chon.ten_tour}"!`, 'success');
                    this.loadData();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi phê duyệt tour', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ duyệt tour!', 'error');
            }).finally(() => {
                this.xu_ly = false;
            });
        },

        // --- HÀNH ĐỘNG 2: MỞ MODAL TỪ CHỐI (CHO TOUR CHỜ DUYỆT) ---
        moModalTuChoi() {
            this.ly_do_nhap = '';
            this.hien_modal_tu_choi = true;
        },
        xacNhanTuChoi() {
            if (!this.tour_chon || !this.tour_chon.id) return;
            if (!this.ly_do_nhap.trim()) {
                this.showToast('Vui lòng nhập lý do từ chối tour!', 'warning');
                return;
            }
            this.xu_ly = true;
            api.post('/api/admin/tour/duyet', {
                ma_tour: this.tour_chon.id,
                trang_thai_duyet: 'tu_choi',
                ly_do_tu_choi: this.ly_do_nhap.trim()
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã TỪ CHỐI phê duyệt tour "${this.tour_chon.ten_tour}".`, 'warning');
                    this.hien_modal_tu_choi = false;
                    this.ly_do_nhap = '';
                    this.loadData();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi từ chối tour', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            }).finally(() => {
                this.xu_ly = false;
            });
        },

        // --- HÀNH ĐỘNG 3: MỞ MODAL YÊU CẦU BỔ SUNG THÔNG TIN (CHO TOUR ĐÃ DUYỆT HOẶC CHỜ) ---
        moModalYeuCauBoSung() {
            this.ly_do_nhap = '';
            this.hien_modal_bo_sung = true;
        },
        xacNhanYeuCauBoSung() {
            if (!this.tour_chon || !this.tour_chon.id) return;
            if (!this.ly_do_nhap.trim()) {
                this.showToast('Vui lòng nhập nội dung lộ trình / thông tin cần bổ sung!', 'warning');
                return;
            }
            this.xu_ly = true;
            api.post('/api/admin/tour/duyet', {
                ma_tour: this.tour_chon.id,
                trang_thai_duyet: 'can_bo_sung',
                ly_do_tu_choi: this.ly_do_nhap.trim()
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã gửi YÊU CẦU BỔ SUNG cho tour "${this.tour_chon.ten_tour}"!`, 'info');
                    this.hien_modal_bo_sung = false;
                    this.ly_do_nhap = '';
                    this.loadData();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi gửi yêu cầu bổ sung', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            }).finally(() => {
                this.xu_ly = false;
            });
        },

        // --- HÀNH ĐỘNG 4: MỞ MODAL THU HỒI LẠI (CHO TOUR ĐÃ DUYỆT) ---
        moModalThuHoi() {
            this.ly_do_nhap = '';
            this.hien_modal_thu_hoi = true;
        },
        xacNhanThuHoi() {
            if (!this.tour_chon || !this.tour_chon.id) return;
            if (!this.ly_do_nhap.trim()) {
                this.showToast('Vui lòng nhập lý do thu hồi quyền mở bán tour!', 'warning');
                return;
            }
            this.xu_ly = true;
            api.post('/api/admin/tour/duyet', {
                ma_tour: this.tour_chon.id,
                trang_thai_duyet: 'tu_choi',
                ly_do_tu_choi: this.ly_do_nhap.trim()
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã THU HỒI quyền mở bán tour "${this.tour_chon.ten_tour}".`, 'warning');
                    this.hien_modal_thu_hoi = false;
                    this.ly_do_nhap = '';
                    this.loadData();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi thu hồi tour', 'error');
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
.tour-moderation-page {
    background-color: #F5FAFC;
    color: #17324D;
    min-height: 100vh;
}

.font-28 { font-size: 28px; }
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

.active-tour-card {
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
