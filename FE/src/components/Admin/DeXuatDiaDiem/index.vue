<template>
    <div class="poi-moderation-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border" style="background-color: #F5FAFC; border-color: rgba(18, 103, 130, 0.22) !important;">
                    <span class="pulse-dot-cyan"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #126782;">KIỂM ĐỊNH TỌA ĐỘ GIS & ĐỀ XUẤT ĐIỂM ĐẾN (POI)</span>
                </div>
                <h2 class="page-title fw-bold mb-1 font-24" style="color: #17324D;">Xét Duyệt & Quản Lý Đề Xuất Địa Điểm</h2>
                <p class="text-muted font-13 mb-0" style="max-width: 820px;">
                    Thẩm định thông tin địa điểm du lịch, tọa độ bản đồ OpenStreetMap (OSM), danh mục và phê duyệt cấp phép đồng bộ vào kho dữ liệu TP Đà Nẵng.
                </p>
            </div>

            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" @click="layDuLieu">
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
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">ĐỊA ĐIỂM CHỜ DUYỆT</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 42px; height: 42px;">
                            <i class="bx bx-time-five font-20" style="color: #B45309;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Địa điểm mới đề xuất đang chờ thẩm định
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
                                    Đang hoạt động
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">ĐỊA ĐIỂM ĐÃ DUYỆT</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #DCFCE7; width: 42px; height: 42px;">
                            <i class="bx bx-check-shield font-20" style="color: #15803D;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Đã phê duyệt hiển thị trên bản đồ du lịch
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
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">CẦN BỔ SUNG TỌA ĐỘ / HỒ SƠ</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FFEDD5; width: 42px; height: 42px;">
                            <i class="bx bx-edit font-20" style="color: #C2410C;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Chờ đối tác cập nhật tọa độ OSM / ảnh thực tế
                        </small>
                    </div>
                </div>
            </div>

            <!-- KPI 4: Tổng số địa điểm đề xuất -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between cursor-pointer" @click="loc_trang_thai = 'all'">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="font-28 fw-bold" style="color: #17324D;">{{ list_de_xuat.length }}</span>
                                <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782; border: 1px solid rgba(18, 103, 130, 0.2);">
                                    Toàn bộ
                                </span>
                            </div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG ĐỊA ĐIỂM HỆ THỐNG</div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 42px; height: 42px;">
                            <i class="bx bx-map-pin font-20" style="color: #126782;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="font-11 text-muted">
                            Dữ liệu thực tế từ bảng dia_diems
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 Columns Main Layout: Left Queue & Right POI Inspection Sheet -->
        <div class="row g-4 mb-4">
            <!-- LEFT COLUMN: DANH SÁCH ĐỊA ĐIỂM ĐỀ XUẤT -->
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
                                placeholder="Tìm theo tên địa điểm, địa chỉ, danh mục..." 
                            />
                        </div>

                        <!-- POI Queue List -->
                        <div class="poi-queue-list d-flex flex-column gap-2-5">
                            <div v-if="list_de_xuat_loc.length === 0" class="p-4 text-center text-muted font-12 bg-light rounded-4">
                                <i class="bx bx-folder-open font-28 d-block mb-1 text-muted"></i>
                                Không có địa điểm nào trong danh mục này.
                            </div>

                            <div 
                                v-for="p in list_de_xuat_phan_trang" 
                                :key="p.id"
                                class="poi-queue-card p-3 rounded-4 transition-all cursor-pointer border"
                                :class="de_xuat_chon.id === p.id ? 'active-poi-card' : 'bg-white hover-shadow'"
                                @click="chonDeXuat(p)"
                            >
                                <!-- Top Row: Code & Time -->
                                <div class="d-flex align-items-center justify-content-between mb-1-5">
                                    <div class="d-flex align-items-center gap-1-5">
                                        <span 
                                            class="status-dot" 
                                            :class="{
                                                'dot-green': p.status === 'approved',
                                                'dot-amber': p.status === 'pending',
                                                'dot-orange': p.status === 'supplement',
                                                'dot-red': p.status === 'rejected'
                                            }"
                                        ></span>
                                        <span class="font-11 fw-bold font-mono" style="color: #17324D;">{{ p.code }}</span>
                                    </div>
                                    <span class="font-10 text-muted">{{ p.created_at_formatted }}</span>
                                </div>

                                <!-- POI Name with thumbnail -->
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <img 
                                        :src="p.hinh_anh" 
                                        :alt="p.ten_dia_diem"
                                        class="rounded-3 object-fit-cover border flex-shrink-0"
                                        style="width: 48px; height: 48px;"
                                        @error="xuLyLoiAnh"
                                    />
                                    <div class="overflow-hidden">
                                        <h6 class="font-13 fw-bold mb-0 text-truncate" style="color: #17324D;" :title="p.ten_dia_diem">
                                            {{ p.ten_dia_diem }}
                                        </h6>
                                        <div class="font-11 text-muted text-truncate" :title="p.dia_chi">
                                            {{ p.dia_chi }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Badges Row (Chỉ hiển thị dữ liệu thực tế từ Database) -->
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-1">
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <span class="badge rounded-pill font-10 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782;">
                                            {{ p.ten_danh_muc || 'Địa điểm du lịch' }}
                                        </span>
                                        <span class="badge rounded-pill font-10 fw-semibold px-2 py-0-5 bg-light text-dark border">
                                            {{ p.gia_tham_khao_str }}
                                        </span>
                                        <span v-if="p.osm_id" class="badge rounded-pill font-10 fw-semibold px-2 py-0-5 font-mono" style="background-color: #E0F2FE; color: #0369A1;">
                                            OSM
                                        </span>
                                    </div>
                                    
                                    <!-- Badge Trạng thái duyệt thực tế -->
                                    <span 
                                        class="badge rounded-pill font-10 fw-bold px-2 py-0-5"
                                        :style="layKieuHuyHieuTrangThai(p.status)"
                                    >
                                        {{ layNhanTrangThai(p.status) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Pagination Footer -->
                        <div v-if="list_de_xuat_loc.length > 0" class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top mt-3 font-12">
                            <div class="text-muted">
                                Hiển thị <b>{{ (trang_hien_tai - 1) * so_muc_moi_trang + 1 }} – {{ Math.min(trang_hien_tai * so_muc_moi_trang, list_de_xuat_loc.length) }}</b> trong <b>{{ list_de_xuat_loc.length }}</b>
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
                </div>
            </div>

            <!-- RIGHT COLUMN: CHI TIẾT THẨM ĐỊNH ĐỊA ĐIỂM (POI) -->
            <div class="col-12 col-lg-7 col-xl-8">
                <div v-if="!de_xuat_chon || !de_xuat_chon.id" class="card border-0 shadow-xs rounded-4 bg-white p-5 text-center text-muted">
                    <i class="bx bx-select-multiple font-32 mb-2 text-muted"></i>
                    <p class="font-13 mb-0">Vui lòng chọn một địa điểm từ danh sách bên trái để xem thông tin chi tiết.</p>
                </div>

                <div v-else class="card border-0 shadow-xs rounded-4 bg-white p-3 p-lg-4">
                    <!-- Top Info Header Box -->
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3 p-3 rounded-4" style="background-color: #F5FAFC; border: 1px solid #E2E8F0;">
                        <div class="d-flex align-items-center gap-3">
                            <img 
                                :src="de_xuat_chon.hinh_anh" 
                                :alt="de_xuat_chon.ten_dia_diem"
                                class="rounded-4 object-fit-cover border flex-shrink-0 shadow-2xs"
                                style="width: 58px; height: 58px;"
                                @error="xuLyLoiAnh"
                            />
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                    <span 
                                        class="badge rounded-pill font-10 fw-bold px-2-5 py-0-5"
                                        :style="layKieuHuyHieuTrangThai(de_xuat_chon.status)"
                                    >
                                        {{ layNhanHuyHieuTrangThai(de_xuat_chon.status) }}
                                    </span>
                                    <span class="font-11 text-muted font-mono">MÃ ĐIỂM: {{ de_xuat_chon.code }}</span>
                                    <span class="badge rounded-pill font-10 fw-semibold px-2 py-0-5 bg-light text-dark border">
                                        {{ de_xuat_chon.ten_danh_muc || 'Địa điểm du lịch' }}
                                    </span>
                                </div>
                                <h4 class="font-18 fw-bold mb-1" style="color: #17324D;">
                                    {{ de_xuat_chon.ten_dia_diem }}
                                </h4>
                                <div class="font-11 text-muted">
                                    Đơn vị đề xuất: <span class="fw-bold text-dark">{{ de_xuat_chon.ten_doi_tac || de_xuat_chon.ten_nguoi_tao || 'Ban Quản Trị Hệ Thống' }}</span> • Địa bàn: {{ de_xuat_chon.ten_phuong_xa || 'Đà Nẵng' }} • Ngày nộp: {{ de_xuat_chon.created_at_formatted }}
                                </div>
                            </div>
                        </div>

                        <!-- Trạng thái hoạt động POI -->
                        <div class="d-flex align-items-center gap-2 p-2 px-3 rounded-3 bg-white border shadow-2xs">
                            <span 
                                class="status-dot-lg" 
                                :class="de_xuat_chon.trang_thai == 1 ? 'dot-green' : 'dot-red'"
                            ></span>
                            <div>
                                <div class="font-10 fw-bold text-uppercase tracking-wider" style="color: #17324D;">TRẠNG THÁI HOẠT ĐỘNG</div>
                                <div class="font-11 fw-bold" :style="{ color: de_xuat_chon.trang_thai == 1 ? '#15803D' : '#B91C1C' }">
                                    {{ de_xuat_chon.trang_thai == 1 ? 'Đang hoạt động' : 'Tạm tắt hiển thị' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alert Banner nếu có Lý do từ chối / Nội dung yêu cầu bổ sung -->
                    <div 
                        v-if="de_xuat_chon.ly_do_tu_choi && (de_xuat_chon.status === 'supplement' || de_xuat_chon.status === 'rejected')" 
                        class="mb-3 p-3 rounded-3 d-flex align-items-start gap-2"
                        :style="{
                            backgroundColor: de_xuat_chon.status === 'supplement' ? '#FFFBEB' : '#FEF2F2',
                            border: de_xuat_chon.status === 'supplement' ? '1px solid #FDE68A' : '1px solid #FECACA'
                        }"
                    >
                        <i 
                            :class="de_xuat_chon.status === 'supplement' ? 'bx bx-info-circle text-warning' : 'bx bx-x-circle text-danger'" 
                            class="font-18 mt-0-5 flex-shrink-0"
                        ></i>
                        <div class="font-12">
                            <strong :class="de_xuat_chon.status === 'supplement' ? 'text-warning' : 'text-danger'">
                                {{ de_xuat_chon.status === 'supplement' ? 'Nội dung yêu cầu bổ sung tọa độ / hồ sơ:' : 'Lý do từ chối / thu hồi địa điểm:' }}
                            </strong>
                            <div class="mt-1 text-dark">{{ de_xuat_chon.ly_do_tu_choi }}</div>
                        </div>
                    </div>

                    <!-- 6 POI Specifications Fields (CHỈ HIỆN THÔNG TIN THỰC TẾ TRONG DATABASE) -->
                    <div class="row g-2 mb-4 font-11">
                        <!-- Field 1: Danh mục địa điểm -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Danh mục phân loại:</span>
                                <span class="fw-bold font-12" style="color: #126782;">{{ de_xuat_chon.ten_danh_muc || 'Chưa phân loại' }}</span>
                            </div>
                        </div>

                        <!-- Field 2: Giá vé tham khảo -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Giá vé tham khảo:</span>
                                <span class="fw-bold text-dark font-12">{{ de_xuat_chon.gia_tham_khao_str }}</span>
                            </div>
                        </div>

                        <!-- Field 3: Thời lượng tham quan -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Thời lượng tham quan dự kiến:</span>
                                <span class="fw-bold text-dark font-12">{{ de_xuat_chon.thoi_luong_tham_quan || 60 }} phút</span>
                            </div>
                        </div>

                        <!-- Field 4: Giờ mở - đóng cửa -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Khung giờ hoạt động:</span>
                                <span class="fw-bold text-dark font-12">{{ de_xuat_chon.gio_hoat_dong }}</span>
                            </div>
                        </div>

                        <!-- Field 5: Địa bàn hành chính -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Địa bàn phường / xã:</span>
                                <span class="fw-bold text-dark font-12 text-truncate d-block" :title="de_xuat_chon.ten_phuong_xa">
                                    {{ de_xuat_chon.ten_phuong_xa || 'TP Đà Nẵng' }}
                                </span>
                            </div>
                        </div>

                        <!-- Field 6: Người tạo / Đơn vị đề xuất -->
                        <div class="col-12 col-md-4">
                            <div class="p-2-5 rounded-3 bg-light border h-100">
                                <span class="text-muted d-block font-10">Đơn vị đề xuất:</span>
                                <span class="fw-semibold text-secondary font-11 text-truncate d-block" :title="de_xuat_chon.ten_doi_tac || de_xuat_chon.ten_nguoi_tao">
                                    {{ de_xuat_chon.ten_doi_tac || de_xuat_chon.ten_nguoi_tao || 'Ban Quản Trị Hệ Thống' }}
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
                                        <span class="d-block font-10 text-muted">Định danh OpenStreetMap OSM ID và tọa độ GPS WGS84 thực địa</span>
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
                                            Dữ liệu OpenStreetMap của địa điểm được lưu trực tiếp tại bảng <code>dia_diems</code> với các trường:
                                            <code>osm_id</code> (Định danh Node/Way OpenStreetMap),
                                            <code>vi_do</code> (Vĩ độ Latitude),
                                            <code>kinh_do</code> (Kinh độ Longitude),
                                            <code>dia_chi</code> và <code>ma_xa</code> (Mã phường xã hành chính). Dữ liệu này dùng để tối ưu thuật toán lộ trình OSRM và hiển thị bản đồ GIS.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Hiển thị chi tiết tọa độ OSM của địa điểm -->
                            <div class="p-3 rounded-3 border bg-white d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div>
                                    <div class="font-11 text-muted mb-1">
                                        <i class="bx bx-map font-14 text-secondary me-1"></i>Địa chỉ thực tế: <b class="text-dark">{{ de_xuat_chon.dia_chi }}</b>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 flex-wrap font-11">
                                        <!-- OSM ID Tag -->
                                        <span class="badge rounded-pill px-2-5 py-1 font-mono" style="background-color: #E6F4F8; color: #126782; border: 1px solid rgba(18, 103, 130, 0.25);">
                                            <i class="bx bx-barcode font-12 me-1"></i> OSM ID: <b>{{ de_xuat_chon.osm_id || 'Chưa liên kết OSM ID' }}</b>
                                        </span>

                                        <!-- Lat/Lng GPS Tag -->
                                        <span class="badge rounded-pill px-2-5 py-1 font-mono bg-light text-dark border">
                                            <i class="bx bx-crosshair font-12 me-1 text-danger"></i> Tọa độ OSM: {{ dinhDangToaDo(de_xuat_chon.vi_do) }}, {{ dinhDangToaDo(de_xuat_chon.kinh_do) }}
                                        </span>

                                        <!-- Mã Xã/Phường -->
                                        <span v-if="de_xuat_chon.ma_xa" class="badge rounded-pill px-2 py-0-5 bg-light text-muted border font-mono">
                                            Mã Xã: {{ de_xuat_chon.ma_xa }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Nút liên kết xem trực tiếp trên bản đồ OpenStreetMap -->
                                <a 
                                    v-if="de_xuat_chon.vi_do && de_xuat_chon.kinh_do"
                                    :href="`https://www.openstreetmap.org/?mlat=${de_xuat_chon.vi_do}&mlon=${de_xuat_chon.kinh_do}#map=16/${de_xuat_chon.vi_do}/${de_xuat_chon.kinh_do}`"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-sm btn-light rounded-pill px-3 py-1-5 font-11 fw-bold border d-flex align-items-center gap-1 shadow-2xs"
                                    style="color: #126782;"
                                    title="Mở tọa độ địa điểm trực tiếp trên trang chủ OpenStreetMap"
                                >
                                    <i class="bx bx-link-external font-14"></i>
                                    <span>Xem trên OpenStreetMap (OSM)</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- KHỐI MÔ TẢ & THẺ PHÂN LOẠI SỞ THÍCH DU KHÁCH (TỪ DATABASE) -->
                    <div class="border rounded-4 p-3 bg-white shadow-2xs mb-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bx bx-purchase-tag font-18" style="color: #126782;"></i>
                            <span class="font-12 fw-bold text-dark">Thẻ Phân Loại Sở Thích & Mô Tả Chi Tiết</span>
                        </div>

                        <!-- Thẻ sở thích du khách (bảng dia_diem_thes & the_so_thichs) -->
                        <div class="mb-3">
                            <span class="text-muted d-block font-10 fw-bold text-uppercase mb-1-5">Thẻ gắn liền với thuật toán đề xuất:</span>
                            <div v-if="de_xuat_chon.the_so_thich && de_xuat_chon.the_so_thich.length > 0" class="d-flex align-items-center gap-1-5 flex-wrap">
                                <span 
                                    v-for="tag in de_xuat_chon.the_so_thich" 
                                    :key="tag.ma_the"
                                    class="badge rounded-pill font-11 px-2-5 py-1"
                                    style="background-color: #E6F4F8; color: #126782; border: 1px solid rgba(18, 103, 130, 0.2);"
                                >
                                    #{{ tag.ten_the }}
                                </span>
                            </div>
                            <div v-else class="text-muted font-11">
                                Chưa gán thẻ sở thích riêng cho địa điểm này.
                            </div>
                        </div>

                        <!-- Mô tả tổng quan -->
                        <div>
                            <span class="text-muted d-block font-10 fw-bold text-uppercase mb-1">Mô tả tổng quan địa điểm:</span>
                            <div class="p-2-5 rounded-3 bg-light border text-secondary font-11 lh-base">
                                {{ de_xuat_chon.mo_ta || 'Chưa có thông tin mô tả chi tiết cho địa điểm này.' }}
                            </div>
                        </div>
                    </div>

                    <!-- THANH FOOTER Ở DƯỚI: KHÔNG CÓ GHI CHÚ, CHỈ HIỆN CÁC BUTTON THEO ĐÚNG TRẠNG THÁI (Y hệt DoiTac & Tour) -->
                    <div class="action-footer-panel pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <!-- Left info / ID indicator -->
                        <div class="font-12 text-muted">
                            Đang thao tác địa điểm: <b style="color: #17324D;">{{ de_xuat_chon.ten_dia_diem }}</b> ({{ de_xuat_chon.code }})
                        </div>

                        <!-- Right Actions based on status -->
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <!-- TRƯỜNG HỢP 1: DANH SÁCH CHỜ DUYỆT (Chỉ có: Button mở modal từ chối + Button phê duyệt) -->
                            <template v-if="de_xuat_chon.status === 'pending'">
                                <button 
                                    class="btn btn-sm rounded-pill px-3 py-2 font-12 fw-bold d-flex align-items-center gap-1"
                                    style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;"
                                    @click="moModalTuChoi"
                                >
                                    <i class="bx bx-x-circle font-16"></i>
                                    <span>Từ Chối Đề Xuất</span>
                                </button>

                                <button 
                                    class="btn btn-sm btn-ocean text-white rounded-pill px-4 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1"
                                    @click="pheDuyetDiaDiem"
                                >
                                    <i class="bx bx-check-circle font-16"></i>
                                    <span>Phê Duyệt</span>
                                </button>
                            </template>

                            <!-- TRƯỜNG HỢP 2: ĐÃ DUYỆT RỒI (Chỉ có: Button mở modal yêu cầu bổ sung + Button mở modal thu hồi) -->
                            <template v-else-if="de_xuat_chon.status === 'approved'">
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
                                    @click="pheDuyetDiaDiem"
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
        <!-- MODAL 1: TỪ CHỐI ĐỀ XUẤT ĐỊA ĐIỂM (Dành cho hồ sơ chờ duyệt) -->
        <!-- ============================================================== -->
        <div v-if="hien_modal_tu_choi" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 520px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-danger mb-0 font-16 d-flex align-items-center gap-2">
                        <i class="bx bx-x-circle font-20"></i> Từ Chối Đề Xuất Địa Điểm
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_tu_choi = false">
                        <i class="bx bx-x font-18"></i>
                    </button>
                </div>
                <div class="font-12 text-secondary mb-3">
                    Bạn đang từ chối phê duyệt địa điểm <b class="text-dark">{{ de_xuat_chon.ten_dia_diem }}</b>. Vui lòng nhập lý do từ chối:
                </div>
                <div class="mb-3">
                    <textarea 
                        v-model="ly_do_nhap" 
                        class="form-control font-12 rounded-3 text-secondary" 
                        rows="4" 
                        placeholder="Nhập lý do từ chối (ví dụ: Địa điểm không chính xác, sai lệch tọa độ GPS thực địa, trùng lặp với điểm đến đã có...)"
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
        <!-- MODAL 2: YÊU CẦU BỔ SUNG THÔNG TIN (Dành cho địa điểm)         -->
        <!-- ============================================================== -->
        <div v-if="hien_modal_bo_sung" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 520px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 font-16 d-flex align-items-center gap-2" style="color: #C2410C;">
                        <i class="bx bx-edit font-20"></i> Yêu Cầu Bổ Sung Thông Tin Địa Điểm
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_bo_sung = false">
                        <i class="bx bx-x font-18"></i>
                    </button>
                </div>
                <div class="font-12 text-secondary mb-3">
                    Nhập nội dung tọa độ OSM, ảnh thực tế hoặc giấy phép kinh doanh cần người đề xuất bổ sung cho địa điểm <b class="text-dark">{{ de_xuat_chon.ten_dia_diem }}</b>:
                </div>
                <div class="mb-3">
                    <textarea 
                        v-model="ly_do_nhap" 
                        class="form-control font-12 rounded-3 text-secondary" 
                        rows="4" 
                        placeholder="Ví dụ: Bổ sung mã OpenStreetMap OSM ID chính xác, cập nhật lại vĩ độ/kinh độ cổng chính, gửi thêm ảnh mặt tiền thực tế..."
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
        <!-- MODAL 3: THU HỒI LẠI ĐỊA ĐIỂM (Dành cho địa điểm đã duyệt)    -->
        <!-- ============================================================== -->
        <div v-if="hien_modal_thu_hoi" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 520px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-danger mb-0 font-16 d-flex align-items-center gap-2">
                        <i class="bx bx-shield-x font-20"></i> Thu Hồi Quyền Hiển Thị Địa Điểm
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_thu_hoi = false">
                        <i class="bx bx-x font-18"></i>
                    </button>
                </div>
                <div class="font-12 text-secondary mb-3">
                    Thu hồi địa điểm <b class="text-dark">{{ de_xuat_chon.ten_dia_diem }}</b> khỏi kho địa điểm du khách. Điểm đến này sẽ bị tạm ẩn khỏi bản đồ và chuyển về trạng thái Từ chối.
                </div>
                <div class="mb-3">
                    <textarea 
                        v-model="ly_do_nhap" 
                        class="form-control font-12 rounded-3 text-secondary" 
                        rows="4" 
                        placeholder="Nhập lý do thu hồi (ví dụ: Địa điểm ngừng hoạt động, thông tin sai lệch so với thực tế, phản ánh từ du khách...)"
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
    name: 'DeXuatDiaDiemAdminComponent',
    data() {
        return {
            loc_trang_thai: 'pending',
            key_search: '',
            xu_ly: false,

            hien_modal_tu_choi: false,
            hien_modal_bo_sung: false,
            hien_modal_thu_hoi: false,
            ly_do_nhap: '',

            list_de_xuat: [],
            de_xuat_chon: {},
            so_muc_moi_trang: 10,
            trang_hien_tai: 1
        };
    },
    computed: {
        soLuongChoDuyet() {
            return this.list_de_xuat.filter(p => p.status === 'pending').length;
        },
        soLuongDaDuyet() {
            return this.list_de_xuat.filter(p => p.status === 'approved').length;
        },
        soLuongCanBoSung() {
            return this.list_de_xuat.filter(p => p.status === 'supplement').length;
        },
        soLuongTuChoi() {
            return this.list_de_xuat.filter(p => p.status === 'rejected').length;
        },
        list_de_xuat_loc() {
            let list = this.list_de_xuat;
            if (this.loc_trang_thai === 'pending') {
                list = list.filter(p => p.status === 'pending');
            } else if (this.loc_trang_thai === 'approved') {
                list = list.filter(p => p.status === 'approved');
            } else if (this.loc_trang_thai === 'supplement') {
                list = list.filter(p => p.status === 'supplement');
            } else if (this.loc_trang_thai === 'rejected') {
                list = list.filter(p => p.status === 'rejected');
            }

            if (this.key_search && this.key_search.trim()) {
                const kw = this.key_search.trim().toLowerCase();
                list = list.filter(p => 
                    (p.ten_dia_diem && p.ten_dia_diem.toLowerCase().includes(kw)) ||
                    (p.code && p.code.toLowerCase().includes(kw)) ||
                    (p.dia_chi && p.dia_chi.toLowerCase().includes(kw)) ||
                    (p.ten_danh_muc && p.ten_danh_muc.toLowerCase().includes(kw)) ||
                    (p.ten_phuong_xa && p.ten_phuong_xa.toLowerCase().includes(kw)) ||
                    (p.ten_doi_tac && p.ten_doi_tac.toLowerCase().includes(kw)) ||
                    (p.ten_nguoi_tao && p.ten_nguoi_tao.toLowerCase().includes(kw))
                );
            }
            return list;
        },
        list_de_xuat_phan_trang() {
            const start = (this.trang_hien_tai - 1) * this.so_muc_moi_trang;
            return this.list_de_xuat_loc.slice(start, start + this.so_muc_moi_trang);
        },
        tongSoTrang() {
            return Math.ceil(this.list_de_xuat_loc.length / this.so_muc_moi_trang) || 1;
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
    watch: {
        key_search() {
            this.trang_hien_tai = 1;
        },
        loc_trang_thai() {
            this.trang_hien_tai = 1;
            if (this.list_de_xuat_loc.length > 0) {
                const exists = this.list_de_xuat_loc.find(p => p.id === this.de_xuat_chon.id);
                if (!exists) {
                    this.de_xuat_chon = { ...this.list_de_xuat_loc[0] };
                }
            }
        }
    },
    mounted() {
        this.layDuLieu();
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
        dinhDangNgay(dt) {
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
        dinhDangToaDo(val) {
            if (val === null || val === undefined || val === '') return 'N/A';
            const num = Number(val);
            return isNaN(num) ? val : num.toFixed(6);
        },
        xuLyLoiAnh(e) {
            e.target.src = 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=400&auto=format&fit=crop&q=60';
        },
        layNhanTrangThai(st) {
            if (st === 'approved') return 'Đã Duyệt';
            if (st === 'pending') return 'Chờ Duyệt';
            if (st === 'supplement') return 'Cần Bổ Sung';
            if (st === 'rejected') return 'Từ Chối';
            return 'Chờ Duyệt';
        },
        layNhanHuyHieuTrangThai(st) {
            if (st === 'approved') return 'ĐỊA ĐIỂM ĐÃ PHÊ DUYỆT';
            if (st === 'pending') return 'CHỜ THẨM ĐỊNH';
            if (st === 'supplement') return 'CẦN BỔ SUNG TỌA ĐỘ / HỒ SƠ';
            if (st === 'rejected') return 'ĐÃ TỪ CHỐI / THU HỒI';
            return 'CHỜ DUYỆT';
        },
        layKieuHuyHieuTrangThai(st) {
            if (st === 'approved') {
                return { backgroundColor: '#DCFCE7', color: '#15803D', border: '1px solid #BBF7D0' };
            } else if (st === 'supplement') {
                return { backgroundColor: '#FFEDD5', color: '#C2410C', border: '1px solid #FED7AA' };
            } else if (st === 'rejected') {
                return { backgroundColor: '#FEE2E2', color: '#B91C1C', border: '1px solid #FECACA' };
            }
            return { backgroundColor: '#FEF3C7', color: '#B45309', border: '1px solid #FDE68A' };
        },

        layDuLieu() {
            api.get('/api/admin/dia-diem/get-data')
                .then(res => {
                    if (res.data && (res.data.status || res.data.data)) {
                        const raw = res.data.data || [];
                        this.list_de_xuat = raw.map(item => {
                            let status = 'pending';
                            const tt = String(item.trang_thai_duyet || '').toLowerCase();
                            if (tt === 'da_duyet' || tt === 'daduyet' || tt === 'approved') {
                                status = 'approved';
                            } else if (tt === 'tu_choi' || tt === 'tuchoi' || tt === 'rejected') {
                                status = 'rejected';
                            } else if (tt === 'can_bo_sung' || tt === 'canbosung' || tt === 'supplement' || tt === 'cho_bo_sung') {
                                status = 'supplement';
                            }

                            const gia = Number(item.gia_tham_khao || 0);
                            const giaStr = gia === 0 ? 'Miễn phí vé' : gia.toLocaleString('vi-VN') + ' đ';

                            const openHour = item.gio_mo_cua ? String(item.gio_mo_cua).substring(0, 5) : '07:00';
                            const closeHour = item.gio_dong_cua ? String(item.gio_dong_cua).substring(0, 5) : '18:00';

                            return {
                                id: item.ma_dia_diem,
                                code: `POI-${String(item.ma_dia_diem).padStart(4, '0')}`,
                                ten_dia_diem: item.ten_dia_diem,
                                hinh_anh: item.hinh_anh || item.hinh_anh_dai_dien || 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=400&auto=format&fit=crop&q=60',
                                mo_ta: item.mo_ta || 'Chưa cập nhật mô tả tổng quan cho địa điểm này.',
                                dia_chi: item.dia_chi || 'Đà Nẵng',
                                ma_xa: item.ma_xa,
                                ten_phuong_xa: item.ten_phuong_xa || 'TP Đà Nẵng',
                                ten_danh_muc: item.ten_danh_muc || 'Địa điểm du lịch',
                                ma_danh_muc: item.ma_danh_muc,
                                gia_tham_khao: gia,
                                gia_tham_khao_str: giaStr,
                                thoi_luong_tham_quan: Number(item.thoi_luong_tham_quan || 60),
                                gio_hoat_dong: `${openHour} - ${closeHour}`,

                                // Thông tin OpenStreetMap (OSM)
                                osm_id: item.osm_id,
                                vi_do: item.vi_do,
                                kinh_do: item.kinh_do,

                                // Thẻ sở thích
                                the_so_thich: Array.isArray(item.the_so_thich) ? item.the_so_thich : [],

                                // Đơn vị đề xuất / người tạo
                                nguoi_tao_id: item.nguoi_tao_id,
                                ten_nguoi_tao: item.ten_nguoi_tao,
                                ten_doi_tac: item.ten_doi_tac,
                                sdt_doi_tac: item.sdt_doi_tac,
                                email_doi_tac: item.email_doi_tac,

                                // Trạng thái kiểm duyệt
                                status: status,
                                trang_thai: Number(item.trang_thai ?? 1),
                                ly_do_tu_choi: item.ly_do_tu_choi,
                                created_at: item.created_at,
                                created_at_formatted: this.dinhDangNgay(item.created_at)
                            };
                        });

                        // Nếu không có địa điểm nào chờ duyệt nhưng có địa điểm đã duyệt, tự động chuyển tab sang approved
                        if (this.soLuongChoDuyet === 0 && this.soLuongDaDuyet > 0 && this.loc_trang_thai === 'pending') {
                            this.loc_trang_thai = 'approved';
                        }

                        // Tự động chọn địa điểm đầu tiên trong bộ lọc
                        if (this.list_de_xuat_loc.length > 0) {
                            const stillExists = this.list_de_xuat_loc.find(p => p.id === this.de_xuat_chon.id);
                            if (stillExists) {
                                this.de_xuat_chon = { ...stillExists };
                            } else {
                                this.de_xuat_chon = { ...this.list_de_xuat_loc[0] };
                            }
                        } else if (this.list_de_xuat.length > 0) {
                            this.de_xuat_chon = { ...this.list_de_xuat[0] };
                        }
                    }
                })
                .catch(err => {
                    console.error('Lỗi khi tải danh sách địa điểm đề xuất:', err);
                });
        },
        chonDeXuat(p) {
            this.de_xuat_chon = { ...p };
        },
        xuatDanhSach() {
            this.showToast(`Đang trích xuất danh sách ${this.list_de_xuat.length} địa điểm trong hệ thống...`, 'info');
        },

        // --- HÀNH ĐỘNG 1: PHÊ DUYỆT ĐỊA ĐIỂM ---
        pheDuyetDiaDiem() {
            if (!this.de_xuat_chon || !this.de_xuat_chon.id) return;
            this.xu_ly = true;
            api.post('/api/admin/dia-diem/duyet', {
                ma_dia_diem: this.de_xuat_chon.id,
                id: this.de_xuat_chon.id,
                trang_thai_duyet: 'da_duyet'
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã PHÊ DUYỆT thành công địa điểm "${this.de_xuat_chon.ten_dia_diem}"!`, 'success');
                    this.layDuLieu();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi phê duyệt địa điểm', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ kiểm duyệt!', 'error');
            }).finally(() => {
                this.xu_ly = false;
            });
        },

        // --- HÀNH ĐỘNG 2: MỞ MODAL TỪ CHỐI (CHO ĐỊA ĐIỂM CHỜ DUYỆT) ---
        moModalTuChoi() {
            this.ly_do_nhap = '';
            this.hien_modal_tu_choi = true;
        },
        xacNhanTuChoi() {
            if (!this.de_xuat_chon || !this.de_xuat_chon.id) return;
            if (!this.ly_do_nhap.trim()) {
                this.showToast('Vui lòng nhập lý do từ chối địa điểm!', 'warning');
                return;
            }
            this.xu_ly = true;
            api.post('/api/admin/dia-diem/duyet', {
                ma_dia_diem: this.de_xuat_chon.id,
                id: this.de_xuat_chon.id,
                trang_thai_duyet: 'tu_choi',
                ly_do_tu_choi: this.ly_do_nhap.trim()
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã TỪ CHỐI địa điểm "${this.de_xuat_chon.ten_dia_diem}".`, 'warning');
                    this.hien_modal_tu_choi = false;
                    this.ly_do_nhap = '';
                    this.layDuLieu();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi từ chối địa điểm', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            }).finally(() => {
                this.xu_ly = false;
            });
        },

        // --- HÀNH ĐỘNG 3: MỞ MODAL YÊU CẦU BỔ SUNG THÔNG TIN (CHO ĐÃ DUYỆT HOẶC CHỜ) ---
        moModalYeuCauBoSung() {
            this.ly_do_nhap = '';
            this.hien_modal_bo_sung = true;
        },
        xacNhanYeuCauBoSung() {
            if (!this.de_xuat_chon || !this.de_xuat_chon.id) return;
            if (!this.ly_do_nhap.trim()) {
                this.showToast('Vui lòng nhập nội dung tọa độ / thông tin cần bổ sung!', 'warning');
                return;
            }
            this.xu_ly = true;
            api.post('/api/admin/dia-diem/duyet', {
                ma_dia_diem: this.de_xuat_chon.id,
                id: this.de_xuat_chon.id,
                trang_thai_duyet: 'can_bo_sung',
                ly_do_tu_choi: this.ly_do_nhap.trim()
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã gửi YÊU CẦU BỔ SUNG cho địa điểm "${this.de_xuat_chon.ten_dia_diem}"!`, 'info');
                    this.hien_modal_bo_sung = false;
                    this.ly_do_nhap = '';
                    this.layDuLieu();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi gửi yêu cầu bổ sung', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            }).finally(() => {
                this.xu_ly = false;
            });
        },

        // --- HÀNH ĐỘNG 4: MỞ MODAL THU HỒI LẠI (CHO ĐỊA ĐIỂM ĐÃ DUYỆT) ---
        moModalThuHoi() {
            this.ly_do_nhap = '';
            this.hien_modal_thu_hoi = true;
        },
        xacNhanThuHoi() {
            if (!this.de_xuat_chon || !this.de_xuat_chon.id) return;
            if (!this.ly_do_nhap.trim()) {
                this.showToast('Vui lòng nhập lý do thu hồi địa điểm!', 'warning');
                return;
            }
            this.xu_ly = true;
            api.post('/api/admin/dia-diem/duyet', {
                ma_dia_diem: this.de_xuat_chon.id,
                id: this.de_xuat_chon.id,
                trang_thai_duyet: 'tu_choi',
                ly_do_tu_choi: this.ly_do_nhap.trim()
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast(`Đã THU HỒI địa điểm "${this.de_xuat_chon.ten_dia_diem}".`, 'warning');
                    this.hien_modal_thu_hoi = false;
                    this.ly_do_nhap = '';
                    this.layDuLieu();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi thu hồi địa điểm', 'error');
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
.poi-moderation-page {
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

.active-poi-card {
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
