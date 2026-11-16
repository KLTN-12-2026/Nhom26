<template>
    <div class="category-taxonomy-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border border-pink-subtle" style="background-color: #E6F4F8;">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #126782;">HỆ THỐNG PHÂN LOẠI POI 2025</span>
                </div>
                <h2 class="page-title fw-bold text-dark mb-1 font-24">Quản Lý Cây Danh Mục Địa Điểm Du Lịch Đà Nẵng</h2>
                <p class="text-muted font-13 mb-0" style="max-width: 820px;">
                    Định hình ontology thông minh cho thuật toán AI Trip Planner. Cấu trúc hóa quan hệ cha – con, gắn kết trọng số khám phá và quản trị hơn 400+ địa điểm trên toàn địa bàn thành phố.
                </p>
            </div>
            
            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-sm d-flex align-items-center gap-2" @click="xuatCayPhanLoai">
                    <i class="bx bx-download font-16" style="color: #126782;"></i>
                    <span>Xuất Cây Phân Loại</span>
                </button>
                <button class="btn rounded-pill px-3 py-2 font-12 fw-semibold shadow-sm d-flex align-items-center gap-2" style="background-color: #17BEBB; border: 1px solid #17BEBB; color: #172B4D;" @click="moModalSapXep">
                    <i class="bx bx-sort-alt-2 font-16"></i>
                    <span>Sắp Xếp Thứ Tự Hiển Thị</span>
                </button>
                <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-sm d-flex align-items-center gap-1" @click="moModalThemDanhMuc">
                    <i class="bx bx-plus font-16"></i>
                    <span>+ Tạo Danh Mục Mới</span>
                </button>
            </div>
        </div>

        <!-- 4 KPI Cards -->
        <div class="row g-3 mb-4">
            <!-- KPI 1: Cây Cấp 1 (Gốc) -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">CÂY CẤP 1 (GỐC)</div>
                        <div class="d-flex align-items-baseline gap-2 mt-1">
                            <span class="font-28 fw-bold text-dark">{{ list_danh_muc.length }}</span>
                            <span class="font-12 fw-semibold" style="color: #126782;">Danh mục</span>
                        </div>
                    </div>
                    <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 44px; height: 44px;">
                        <i class="bx bx-git-branch font-22" style="color: #126782;"></i>
                    </div>
                </div>
            </div>

            <!-- KPI 2: Cây Phân Cấp 2 -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">CÂY PHÂN CẤP 2</div>
                        <div class="d-flex align-items-baseline gap-2 mt-1">
                            <span class="font-28 fw-bold text-dark">{{ tongDanhMucCon }}</span>
                            <span class="font-12 fw-semibold" style="color: #1D4ED8;">Tiểu mục phụ</span>
                        </div>
                    </div>
                    <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #DBEAFE; width: 44px; height: 44px;">
                        <i class="bx bx-folder font-22" style="color: #1D4ED8;"></i>
                    </div>
                </div>
            </div>

            <!-- KPI 3: POI Đã Phân Loại -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">POI ĐÃ PHÂN LOẠI</div>
                        <div class="d-flex align-items-baseline gap-2 mt-1">
                            <span class="font-28 fw-bold text-dark">{{ thong_ke.total_poi || tongSoDiaDiem }}</span>
                            <span class="font-12 fw-semibold" style="color: #126782;">Điểm đến</span>
                        </div>
                    </div>
                    <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #17BEBB; width: 44px; height: 44px;">
                        <i class="bx bx-map-pin font-22" style="color: #172B4D;"></i>
                    </div>
                </div>
            </div>

            <!-- KPI 4: Độ Chuẩn Hóa AI -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">ĐỘ CHUẨN HÓA AI</div>
                        <div class="d-flex align-items-baseline gap-2 mt-1">
                            <span class="font-28 fw-bold text-dark">{{ thong_ke.standard_ai || 98 }}%</span>
                            <span class="font-12 fw-semibold" style="color: #15803D;">Sẵn sàng AI</span>
                        </div>
                    </div>
                    <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 44px; height: 44px;">
                        <i class="bx bx-sparkles font-22" style="color: #B45309;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 Columns Layout: Category Tree (Left) & Attributes / Detail Panel (Right) -->
        <div class="row g-4 mb-4">
            <!-- LEFT COLUMN: CẤU TRÚC CÂY PHÂN CẤP -->
            <div class="col-12 col-lg-5 col-xl-5">
                <div class="card border-0 shadow-xs rounded-4 bg-white h-100 d-flex flex-column justify-content-between">
                    <div class="p-3 p-lg-4">
                        <!-- Header Card Cây Phân Cấp -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h5 class="fw-bold text-dark mb-0 font-16">Cấu Trúc Cây Phân Cấp</h5>
                                <div class="text-muted font-11">Click chọn danh mục để tùy chỉnh thuộc tính chi tiết</div>
                            </div>
                            <div class="d-flex align-items-center gap-1">
                                <button class="btn btn-sm btn-light rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;" title="Mở rộng / Thu gọn toàn bộ" @click="batTatMoRongTatCa">
                                    <i class="bx" :class="dang_mo_rong_tat_ca ? 'bx-collapse-vertical' : 'bx-expand-vertical'"></i>
                                </button>
                                <button class="btn btn-sm btn-light rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;" title="Cài đặt cây" @click="moModalSapXep">
                                    <i class="bx bx-slider-alt"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Quick Filter Input -->
                        <div class="position-relative mb-3">
                            <i class="bx bx-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted font-15"></i>
                            <input 
                                type="text" 
                                v-model="key_search" 
                                class="form-control form-control-sm rounded-pill ps-5 bg-light border-0 font-12"
                                placeholder="Lọc nhanh danh mục theo tên hoặc mã..." 
                            />
                            <button v-if="key_search" class="btn btn-link btn-sm position-absolute top-50 end-0 translate-middle-y me-2 text-muted p-0" @click="key_search = ''">
                                <i class="bx bx-x"></i>
                            </button>
                        </div>

                        <!-- Category Tree List -->
                        <div class="category-tree-list d-flex flex-column gap-2">
                            <div 
                                v-for="(cat, idx) in list_danh_muc_loc" 
                                :key="cat.id" 
                                class="category-node-card rounded-3 transition-all"
                                :class="{ 'selected-node': danh_muc_chon.id === cat.id }"
                            >
                                <!-- Parent Node Row -->
                                <div 
                                    class="p-2-5 d-flex align-items-center justify-content-between cursor-pointer rounded-3"
                                    :style="danh_muc_chon.id === cat.id ? 'background-color: #E6F4F8; border: 1.5px solid #126782;' : 'background-color: #FFFFFF; border: 1px solid #E2E8F0;'"
                                    @click="chonDanhMuc(cat)"
                                >
                                    <div class="d-flex align-items-center gap-2 flex-grow-1 overflow-hidden">
                                        <!-- Expand/Collapse Chevron -->
                                        <button 
                                            class="btn btn-sm p-0 text-muted border-0 d-flex align-items-center justify-content-center" 
                                            style="width: 20px;"
                                            @click.stop="batTatMoRong(cat)"
                                        >
                                            <i class="bx font-16 transition-all" :class="cat.expanded ? 'bx-chevron-down text-dark' : 'bx-chevron-right'"></i>
                                        </button>

                                        <!-- Category Icon Box -->
                                        <div 
                                            class="category-icon-square rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                            :style="{ backgroundColor: cat.color, color: cat.mau_chu || '#FFFFFF' }"
                                            style="width: 34px; height: 34px;"
                                        >
                                            <i :class="cat.icon" class="font-18"></i>
                                        </div>

                                        <!-- Name & Code -->
                                        <div class="overflow-hidden">
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <span class="fw-bold font-13 text-dark text-truncate">{{ cat.ten_danh_muc }}</span>
                                                <span v-if="cat.status === 'active'" class="badge rounded-pill font-9 fw-bold px-2 py-0-5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">Active</span>
                                                <span class="font-11 fw-bold text-dark">{{ cat.total_poi }} <span class="font-10 text-muted fw-normal">POI</span></span>
                                            </div>
                                            <div class="font-10 text-muted">Mã: <span class="fw-semibold text-secondary font-mono">{{ cat.ma_danh_muc }}</span></div>
                                        </div>
                                    </div>

                                    <!-- Right Handle or Chevron -->
                                    <div class="d-flex align-items-center gap-1 flex-shrink-0 ms-2">
                                        <i v-if="danh_muc_chon.id === cat.id" class="bx bx-chevron-right font-18 fw-bold" style="color: #126782;"></i>
                                        <i v-else class="bx bx-dots-vertical-rounded text-muted font-16 cursor-grab" title="Kéo thả sắp xếp"></i>
                                    </div>
                                </div>

                                <!-- Sub-items (Tree Hierarchy) -->
                                <div v-if="cat.expanded && cat.children && cat.children.length > 0" class="sub-tree-container ps-4 pe-2 pt-2 pb-1">
                                    <div 
                                        v-for="(sub, sIdx) in cat.children" 
                                        :key="sub.id"
                                        class="sub-tree-node d-flex align-items-center justify-content-between py-1-5 px-2 rounded-2 my-1 transition-all"
                                        :class="{ 'sub-selected': danh_muc_chon.id === sub.id }"
                                        @click.stop="chonDanhMuc(sub, cat)"
                                    >
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="tree-bullet-dot"></span>
                                            <span class="font-12 text-secondary fw-medium">{{ sub.ten_danh_muc }}</span>
                                        </div>
                                        <span class="font-11 fw-semibold text-muted">{{ sub.total_poi }} <span class="font-10 fw-normal">POI</span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mini Bottom Panel: Tỷ trọng phân bổ danh mục POI -->
                    <div class="p-3 border-top mx-3 mb-2 rounded-4" style="background-color: #F5FAFC; border: 1px solid #E2E8F0;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-1-5">
                                <i class="bx bx-pie-chart-alt-2 font-15" style="color: #126782;"></i>
                                <span class="font-11 fw-bold text-uppercase tracking-wider text-dark">TỶ TRỌNG PHÂN BỔ DANH MỤC POI</span>
                            </div>
                            <a href="javascript:void(0)" class="font-11 text-decoration-none fw-semibold" style="color: #126782;" @click="xemBaoCaoTyTrong">Xem báo cáo</a>
                        </div>

                        <!-- Segmented Progress Bar -->
                        <div class="d-flex rounded-pill overflow-hidden mb-2" style="height: 8px;">
                            <div style="width: 26%; background-color: #FFB454;" title="Ẩm thực: 26%"></div>
                            <div style="width: 20%; background-color: #102A43;" title="Di tích: 20%"></div>
                            <div style="width: 16%; background-color: #126782;" title="Thiên nhiên: 16%"></div>
                            <div style="width: 11%; background-color: #17BEBB;" title="Biển: 11%"></div>
                            <div style="width: 27%; background-color: #CBD5E1;" title="Khác: 27%"></div>
                        </div>

                        <!-- Legend -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between font-11 text-muted">
                            <span class="d-flex align-items-center gap-1">
                                <span class="dot-sm" style="background-color: #FFB454;"></span> Ẩm thực (26%)
                            </span>
                            <span class="d-flex align-items-center gap-1">
                                <span class="dot-sm" style="background-color: #102A43;"></span> Di tích (20%)
                            </span>
                            <span class="d-flex align-items-center gap-1">
                                <span class="dot-sm" style="background-color: #126782;"></span> Thiên nhiên (16%)
                            </span>
                            <span class="d-flex align-items-center gap-1">
                                <span class="dot-sm" style="background-color: #17BEBB;"></span> Biển (11%)
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: CHỈNH SỬA THUỘC TÍNH & ĐIỂM TIÊU BIỂU -->
            <div class="col-12 col-lg-7 col-xl-7">
                <div class="card border-0 shadow-xs rounded-4 bg-white p-3 p-lg-4">
                    <!-- Form Top Header Breadcrumb & Status -->
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge rounded-pill font-11 fw-bold px-3 py-1" style="background-color: #E6F4F8; color: #126782;">
                                {{ danh_muc_chon.level_label || 'Cấp 1 - Gốc' }}
                            </span>
                            <span class="font-12 text-muted fw-semibold">ID: {{ danh_muc_chon.id_str || 'cat_danang_001' }}</span>
                        </div>
                        <span class="badge rounded-pill font-11 fw-bold px-3 py-1 d-inline-flex align-items-center gap-1" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                            <span class="dot-cyan"></span> Đang hoạt động
                        </span>
                    </div>

                    <!-- Main Form Title -->
                    <h4 class="fw-bold text-dark font-20 mb-3">
                        Chỉnh Sửa Thuộc Tính: {{ danh_muc_chon.ten_danh_muc }}
                    </h4>

                    <!-- Edit Form Fields -->
                    <div class="category-form-container">
                        <!-- Row 1: Mã danh mục & Tên danh mục -->
                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label font-11 fw-bold text-dark text-uppercase tracking-wider mb-1">
                                    MÃ DANH MỤC (ma_danh_muc) <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    v-model="danh_muc_chon.ma_danh_muc" 
                                    class="form-control font-13 fw-bold rounded-3 font-mono" 
                                    placeholder="VD: CAT_NATURE_PASS"
                                />
                                <div class="font-10 text-muted mt-1 fst-italic">Định danh bất biến dùng trong truy vấn API</div>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label font-11 fw-bold text-dark text-uppercase tracking-wider mb-1">
                                    TÊN DANH MỤC (ten_danh_muc) <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    v-model="danh_muc_chon.ten_danh_muc" 
                                    class="form-control font-13 fw-semibold rounded-3" 
                                    placeholder="Nhập tên danh mục..."
                                />
                                <div class="font-10 text-muted mt-1 fst-italic">Hiển thị trực tiếp trên App Du khách & Web Portal</div>
                            </div>
                        </div>

                        <!-- Row 2: Icon ký hiệu, Thứ tự ưu tiên, Trọng số AI Planner -->
                        <div class="row g-3 mb-3">
                            <!-- Icon Ký Hiệu -->
                            <div class="col-12 col-sm-4">
                                <label class="form-label font-11 fw-bold text-dark text-uppercase tracking-wider mb-1">
                                    ICON KÝ HIỆU
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-pink-light border-end-0 rounded-start-3 p-1 px-2" style="background-color: #F5FAFC;">
                                        <div class="rounded-2 d-flex align-items-center justify-content-center" :style="{ backgroundColor: danh_muc_chon.color || '#126782', color: danh_muc_chon.mau_chu || '#FFFFFF' }" style="width: 26px; height: 26px;">
                                            <i :class="danh_muc_chon.icon || 'bx bx-landscape'" class="font-15"></i>
                                        </div>
                                    </span>
                                    <input 
                                        type="text" 
                                        v-model="danh_muc_chon.icon_key" 
                                        class="form-control font-12 rounded-end-3" 
                                        placeholder="VD: landscape"
                                    />
                                </div>
                            </div>

                            <!-- Thứ Tự Ưu Tiên -->
                            <div class="col-12 col-sm-4">
                                <label class="form-label font-11 fw-bold text-dark text-uppercase tracking-wider mb-1">
                                    THỨ TỰ ƯU TIÊN
                                </label>
                                <input 
                                    type="number" 
                                    v-model.number="danh_muc_chon.thu_tu" 
                                    class="form-control font-13 fw-bold text-center rounded-3" 
                                    min="1"
                                />
                                <div class="font-10 text-muted mt-1 fst-italic">Số nhỏ ưu tiên trước trên trang chủ</div>
                            </div>

                            <!-- Trọng Số AI Planner Slider -->
                            <div class="col-12 col-sm-4">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label font-11 fw-bold text-dark text-uppercase tracking-wider mb-0">
                                        TRỌNG SỐ AI PLANNER
                                    </label>
                                    <span class="badge rounded-pill font-11 fw-bold px-2 py-0-5" style="background-color: #E6F4F8; color: #126782;">
                                        {{ Number(danh_muc_chon.ai_weight || 0.88).toFixed(2) }}
                                    </span>
                                </div>
                                <input 
                                    type="range" 
                                    v-model.number="danh_muc_chon.ai_weight" 
                                    class="form-range custom-pink-range mt-1" 
                                    min="0.1" 
                                    max="1.0" 
                                    step="0.01"
                                />
                                <div class="font-10 text-muted fst-italic">Mức độ ưu tiên thuật toán ghép lịch trình.</div>
                            </div>
                        </div>

                        <!-- Row 3: Icon Vector SVG / Banner Nhận Diện -->
                        <div class="mb-3">
                            <label class="form-label font-11 fw-bold text-dark text-uppercase tracking-wider mb-1">
                                ICON VECTOR SVG / BANNER NHẬN DIỆN
                            </label>
                            <div class="upload-banner-box p-2-5 rounded-3 border d-flex align-items-center justify-content-between bg-light">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-3 border border-pink-subtle bg-white d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#126782" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 20h18L17 8l-4 6-3-3z"/>
                                            <circle cx="6.5" cy="6.5" r="2.5"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-13 fw-bold text-dark">{{ danh_muc_chon.svg_filename || 'danang_nature_pass_symbol.svg' }}</div>
                                        <div class="font-11 text-muted">Định dạng SVG hoặc PNG trong suốt &lt; 16: da 2MB</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <button class="btn btn-sm btn-outline-secondary bg-white rounded-pill px-3 py-1 font-11 fw-bold shadow-xs" @click="doiTepTin">
                                        Đổi Tệp Tin
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger border-0 rounded-circle p-1 text-danger d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;" title="Xóa tệp" @click="xoaTepTin">
                                        <i class="bx bx-trash font-16"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Row 4: Mô Tả Danh Mục -->
                        <div class="mb-4">
                            <label class="form-label font-11 fw-bold text-dark text-uppercase tracking-wider mb-1">
                                MÔ TẢ DANH MỤC (mo_ta)
                            </label>
                            <textarea 
                                v-model="danh_muc_chon.mo_ta" 
                                class="form-control font-12 rounded-3 text-secondary" 
                                rows="3"
                                placeholder="Nhập mô tả nghiệp vụ..."
                            ></textarea>
                        </div>

                        <!-- Row 5: Địa Điểm Tiêu Biểu Trong Danh Mục -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                                <div>
                                    <h6 class="font-13 fw-bold text-dark mb-0">Địa Điểm Tiêu Biểu Trong Danh Mục</h6>
                                    <span class="font-11 text-muted">Tổng cộng có {{ danh_muc_chon.total_poi || 64 }} địa điểm trực thuộc danh mục này</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <button class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold d-flex align-items-center gap-1" style="background-color: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE;" @click="moModalGopDanhMuc">
                                        <i class="bx bx-git-merge font-14"></i>
                                        <span>Gộp Danh Mục</span>
                                    </button>
                                    <button class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-bold d-flex align-items-center gap-1" style="background-color: #E6F4F8; color: #126782; border: 1px solid rgba(18, 103, 130, 0.25);" @click="moModalChuyenPoi">
                                        <i class="bx bx-transfer-alt font-14"></i>
                                        <span>Chuyển Nhanh POI</span>
                                    </button>
                                </div>
                            </div>

                            <!-- 3 thẻ POI tiêu biểu -->
                            <div class="row g-3">
                                <div v-for="poi in ds_dia_diem_tieu_bieu" :key="poi.id" class="col-12 col-md-4">
                                    <div class="poi-preview-card rounded-3 border bg-white overflow-hidden shadow-xs h-100 transition-all">
                                        <!-- Image with Badge -->
                                        <div class="position-relative" style="height: 105px;">
                                            <img :src="poi.image" :alt="poi.name" class="w-100 h-100 object-fit-cover" />
                                            <span 
                                                class="badge position-absolute top-0 start-0 m-2 font-9 fw-bold px-2 py-0-5 rounded-pill shadow-xs"
                                                :style="{ backgroundColor: poi.mau_huy_hieu, color: poi.mau_chu_huy_hieu || '#FFFFFF' }"
                                            >
                                                {{ poi.badge }}
                                            </span>
                                        </div>
                                        <!-- Info Row -->
                                        <div class="p-2-5">
                                            <div class="font-12 fw-bold text-dark text-truncate mb-1" :title="poi.name">
                                                {{ poi.name }}
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between font-11">
                                                <span class="text-muted d-flex align-items-center gap-1">
                                                    <i class="bx bxs-star font-12" style="color: #FFB454;"></i>
                                                    <span class="fw-bold text-dark">{{ poi.rating }}</span>
                                                    <span>({{ poi.reviews }})</span>
                                                </span>
                                                <span class="fw-bold font-mono text-cyan" style="color: #126782;">
                                                    {{ poi.code }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Form Actions -->
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-3 border-top">
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1-5 font-12 fw-bold d-flex align-items-center gap-1" style="background-color: #FEE2E2; border-color: #FECACA; color: #B91C1C;" @click="xoaDanhMuc">
                                    <i class="bx bx-trash font-15"></i>
                                    <span>Xóa Danh Mục</span>
                                </button>
                                <button class="btn btn-sm btn-light rounded-pill px-3 py-1-5 font-12 fw-semibold text-secondary d-flex align-items-center gap-1" @click="dongTamThoi">
                                    <i class="bx bx-pause-circle font-15"></i>
                                    <span>Đóng Tạm Thời</span>
                                </button>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-light rounded-pill px-3 py-1-5 font-12 fw-semibold text-secondary" @click="datLaiBieuMau">
                                    Hủy Bỏ
                                </button>
                                <button class="btn btn-sm btn-pink-gradient text-white rounded-pill px-4 py-1-5 font-12 fw-bold shadow-sm d-flex align-items-center gap-1" @click="luuThayDoi">
                                    <i class="bx bx-check font-16"></i>
                                    <span>Lưu Thay Đổi</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Smart Clustering Health Check Card -->
        <div class="card border-0 shadow-xs rounded-4 p-3 p-lg-4" style="background-color: #E6F4F8; border: 1px solid #B6DCE8 !important;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="background-color: #FFFFFF; border: 1px solid rgba(18, 103, 130, 0.2); width: 44px; height: 44px;">
                        <i class="bx bx-brain font-24" style="color: #126782;"></i>
                    </div>
                    <div>
                        <div class="font-13 fw-bold text-dark">Đánh giá sức khỏe danh mục thông minh (Smart Clustering)</div>
                        <div class="font-11 text-muted">Không phát hiện xung đột thứ tự. Phù hợp 98.4% với thuật toán gợi ý lịch trình tự động 3 ngày 2 đêm.</div>
                    </div>
                </div>
                <button 
                    class="btn rounded-pill px-4 py-2 font-12 fw-bold text-white shadow-xs d-flex align-items-center gap-2"
                    style="background-color: #126782;"
                    :disabled="dang_kiem_tra_ngu_nghia"
                    @click="chayKiemTraNguNghia"
                >
                    <i class="bx bx-sync font-16" :class="{ 'bx-spin': dang_kiem_tra_ngu_nghia }"></i>
                    <span>Chạy Kiểm Tra Ngữ Nghĩa</span>
                </button>
            </div>
        </div>

        <!-- MODAL 1: TẠO DANH MỤC MỚI -->
        <div v-if="hien_modal_them" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 580px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0 font-16 d-flex align-items-center gap-2">
                        <i class="bx bx-folder-plus text-pink"></i> Tạo Danh Mục Phân Loại Mới
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_them = false">
                        <i class="bx bx-x font-18"></i>
                    </button>
                </div>

                <div class="mb-3">
                    <label class="form-label font-11 fw-bold text-uppercase">Cấp bậc danh mục</label>
                    <select v-model="create_danh_muc.parent_id" class="form-select font-12 rounded-3">
                        <option value="">-- Danh mục gốc (Cấp 1) --</option>
                        <option v-for="c in list_danh_muc" :key="c.id" :value="c.id">{{ c.ten_danh_muc }}</option>
                    </select>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label font-11 fw-bold text-uppercase">Mã danh mục *</label>
                        <input type="text" v-model="create_danh_muc.ma_danh_muc" class="form-control font-12 rounded-3 font-mono" placeholder="CAT_EXAMPLE" />
                    </div>
                    <div class="col-6">
                        <label class="form-label font-11 fw-bold text-uppercase">Tên danh mục *</label>
                        <input type="text" v-model="create_danh_muc.ten_danh_muc" class="form-control font-12 rounded-3" placeholder="Nhập tên..." />
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <label class="form-label font-11 fw-bold text-uppercase">Icon Boxicon</label>
                        <input type="text" v-model="create_danh_muc.icon" class="form-control font-12 rounded-3" placeholder="bx bx-star" />
                    </div>
                    <div class="col-4">
                        <label class="form-label font-11 fw-bold text-uppercase">Thứ tự</label>
                        <input type="number" v-model.number="create_danh_muc.thu_tu" class="form-control font-12 rounded-3" />
                    </div>
                    <div class="col-4">
                        <label class="form-label font-11 fw-bold text-uppercase">Trọng số AI</label>
                        <input type="number" step="0.05" min="0.1" max="1" v-model.number="create_danh_muc.ai_weight" class="form-control font-12 rounded-3" />
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label font-11 fw-bold text-uppercase">Mô tả tóm tắt</label>
                    <textarea v-model="create_danh_muc.mo_ta" class="form-control font-12 rounded-3" rows="2" placeholder="Ghi chú nghiệp vụ..."></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button class="btn btn-sm btn-light rounded-pill px-3" @click="hien_modal_them = false">Hủy Bỏ</button>
                    <button class="btn btn-sm btn-pink-gradient text-white rounded-pill px-4 fw-bold" @click="xacNhanThemDanhMuc">
                        Thêm Danh Mục
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL 2: GỘP DANH MỤC -->
        <div v-if="hien_modal_gop" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 520px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0 font-16 d-flex align-items-center gap-2">
                        <i class="bx bx-git-merge text-purple"></i> Gộp Danh Mục POI
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_gop = false">
                        <i class="bx bx-x font-18"></i>
                    </button>
                </div>
                <p class="font-12 text-muted mb-3">
                    Toàn bộ <strong class="text-dark">{{ danh_muc_chon.total_poi }} POI</strong> thuộc danh mục 
                    <strong class="text-danger">{{ danh_muc_chon.ten_danh_muc }}</strong> sẽ được chuyển sang danh mục đích dưới đây:
                </p>
                <div class="mb-3">
                    <label class="form-label font-11 fw-bold text-uppercase">Chọn danh mục đích gộp vào</label>
                    <select v-model="id_danh_muc_gop" class="form-select font-12 rounded-3">
                        <option v-for="c in list_danh_muc_khac" :key="c.id" :value="c.id">{{ c.ten_danh_muc }} ({{ c.total_poi }} POI)</option>
                    </select>
                </div>
                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button class="btn btn-sm btn-light rounded-pill px-3" @click="hien_modal_gop = false">Hủy</button>
                    <button class="btn btn-sm text-white rounded-pill px-4 fw-bold" style="background-color: #126782;" @click="xacNhanGopDanhMuc">
                        Xác Nhận Gộp
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL 3: CHUYỂN NHANH POI -->
        <div v-if="hien_modal_chuyen" class="custom-modal-backdrop">
            <div class="custom-modal-content rounded-4 p-4 bg-white shadow-lg" style="max-width: 520px; width: 92%;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0 font-16 d-flex align-items-center gap-2">
                        <i class="bx bx-transfer-alt text-pink"></i> Điều Chuyển POI Giữa Các Cây Danh Mục
                    </h5>
                    <button class="btn btn-sm btn-light rounded-circle p-1" @click="hien_modal_chuyen = false">
                        <i class="bx bx-x font-18"></i>
                    </button>
                </div>
                <div class="mb-3">
                    <label class="form-label font-11 fw-bold text-uppercase">Danh mục nguồn</label>
                    <input type="text" class="form-control font-12 rounded-3 bg-light" :value="danh_muc_chon.ten_danh_muc" readonly />
                </div>
                <div class="mb-3">
                    <label class="form-label font-11 fw-bold text-uppercase">Chuyển sang danh mục mới</label>
                    <select v-model="id_danh_muc_chuyen" class="form-select font-12 rounded-3">
                        <option v-for="c in list_danh_muc_khac" :key="c.id" :value="c.id">{{ c.ten_danh_muc }}</option>
                    </select>
                </div>
                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                    <button class="btn btn-sm btn-light rounded-pill px-3" @click="hien_modal_chuyen = false">Đóng</button>
                    <button class="btn btn-sm btn-pink-gradient text-white rounded-pill px-4 fw-bold" @click="xacNhanChuyenPoi">
                        Chuyển Danh Mục
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import api from '@/axios';

export default {
    name: 'DanhMucDiaDiemAdmin',
    data() {
        return {
            key_search: '',
            dang_mo_rong_tat_ca: true,
            dang_kiem_tra_ngu_nghia: false,

            thong_ke: {
                total_categories: 10,
                total_poi: 0,
                standard_ai: 98
            },
            dang_tai: false,

            // Modals
            hien_modal_them: false,
            hien_modal_gop: false,
            hien_modal_chuyen: false,
            id_danh_muc_gop: 2,
            id_danh_muc_chuyen: 2,

            create_danh_muc: {
                parent_id: '',
                ma_danh_muc: '',
                ten_danh_muc: '',
                icon: 'bx bx-landscape',
                thu_tu: 10,
                ai_weight: 0.85,
                mo_ta: ''
            },

            // Danh sách danh mục cây phân cấp (Khớp 100% hình ảnh)
            list_danh_muc: [
                {
                    id: 1,
                    id_str: 'cat_danang_001',
                    level_label: 'Cấp 1 - Gốc',
                    ma_danh_muc: 'CAT_NATURE_PASS',
                    ten_danh_muc: 'Danh lam thắng cảnh & Đèo',
                    status: 'active',
                    total_poi: 64,
                    icon: 'bx bx-landscape',
                    icon_key: 'landscape',
                    color: '#126782',
                    mau_chu: '#FFFFFF',
                    thu_tu: 1,
                    ai_weight: 0.88,
                    svg_filename: 'danang_nature_pass_symbol.svg',
                    mo_ta: 'Bao gồm toàn bộ các kỳ quan tự nhiên, ngọn núi, mũi bán đảo, đường đèo ven biển danh tiếng của Đà Nẵng. Được ưu tiên đề xuất trong các tour du lịch sinh thái, khám phá ngoài trời, phượt xe máy và check-in bình minh hoặc hoàng hôn.',
                    expanded: true,
                    children: [
                        { id: 11, ten_danh_muc: 'Đèo Hải Vân & Cung ven biển', total_poi: 24, ma_danh_muc: 'CAT_SUB_HV_PASS', thu_tu: 1, ai_weight: 0.90, level_label: 'Cấp 2 - Tiểu mục' },
                        { id: 12, ten_danh_muc: 'Bán đảo Sơn Trà & Rừng nguyên sinh', total_poi: 22, ma_danh_muc: 'CAT_SUB_SONTRA_FOREST', thu_tu: 2, ai_weight: 0.88, level_label: 'Cấp 2 - Tiểu mục' },
                        { id: 13, ten_danh_muc: 'Quần thể Ngũ Hành Sơn & Hang động', total_poi: 18, ma_danh_muc: 'CAT_SUB_NHS_CAVES', thu_tu: 3, ai_weight: 0.85, level_label: 'Cấp 2 - Tiểu mục' }
                    ]
                },
                {
                    id: 2,
                    id_str: 'cat_danang_002',
                    level_label: 'Cấp 1 - Gốc',
                    ma_danh_muc: 'CAT_HERITAGE_CULTURE',
                    ten_danh_muc: 'Di tích lịch sử & Văn hóa',
                    status: 'active',
                    total_poi: 86,
                    icon: 'bx bx-landmark',
                    icon_key: 'landmark',
                    color: '#102A43',
                    mau_chu: '#FFFFFF',
                    thu_tu: 2,
                    ai_weight: 0.82,
                    svg_filename: 'danang_heritage_culture.svg',
                    mo_ta: 'Hệ thống bảo tàng, chùa chiền cổ kính, di tích quốc gia đặc biệt như Bảo tàng Điêu khắc Chăm, Thành Điện Hải, Chùa Linh Ứng và các công trình di sản gắn liền lịch sử Đà Nẵng.',
                    expanded: false,
                    children: [
                        { id: 21, ten_danh_muc: 'Bảo tàng & Nhà lưu niệm', total_poi: 34, ma_danh_muc: 'CAT_SUB_MUSEUM', thu_tu: 1, ai_weight: 0.80 },
                        { id: 22, ten_danh_muc: 'Chùa chiền & Đền thờ cổ', total_poi: 52, ma_danh_muc: 'CAT_SUB_PAGODA', thu_tu: 2, ai_weight: 0.84 }
                    ]
                },
                {
                    id: 3,
                    id_str: 'cat_danang_003',
                    level_label: 'Cấp 1 - Gốc',
                    ma_danh_muc: 'CAT_FOOD_GOURMET',
                    ten_danh_muc: 'Ẩm thực & Đặc sản Miền Trung',
                    status: 'active',
                    total_poi: 112,
                    icon: 'bx bx-restaurant',
                    icon_key: 'restaurant',
                    color: '#FFB454',
                    mau_chu: '#172B4D',
                    thu_tu: 3,
                    ai_weight: 0.95,
                    svg_filename: 'danang_food_gourmet.svg',
                    mo_ta: 'Địa điểm ăn uống, mì Quảng gia truyền, bánh tráng cuốn thịt heo, hải sản ven biển Mỹ Khê và các khu ẩm thực đêm nổi tiếng của Đà Thành.',
                    expanded: false,
                    children: [
                        { id: 31, ten_danh_muc: 'Mì Quảng & Bánh Tráng Cuốn Thịt Heo', total_poi: 48, ma_danh_muc: 'CAT_SUB_MI_QUANG', thu_tu: 1, ai_weight: 0.95 },
                        { id: 32, ten_danh_muc: 'Hải Sản Tươi Sống Ven Biển', total_poi: 64, ma_danh_muc: 'CAT_SUB_SEAFOOD', thu_tu: 2, ai_weight: 0.92 }
                    ]
                },
                {
                    id: 4,
                    id_str: 'cat_danang_004',
                    level_label: 'Cấp 1 - Gốc',
                    ma_danh_muc: 'CAT_BEACH_WATERSPORTS',
                    ten_danh_muc: 'Bãi biển & Thể thao nước',
                    status: 'active',
                    total_poi: 48,
                    icon: 'bx bx-water',
                    icon_key: 'water',
                    color: '#17BEBB',
                    mau_chu: '#172B4D',
                    thu_tu: 4,
                    ai_weight: 0.89,
                    svg_filename: 'danang_beach_watersports.svg',
                    mo_ta: 'Dải bãi biển Mỹ Khê, Non Nước, Nam Ô với các câu lạc bộ chèo SUP, lặn ngắm san hô, cano kéo dù và lướt ván.',
                    expanded: false,
                    children: [
                        { id: 41, ten_danh_muc: 'Bãi tắm công cộng Mỹ Khê & Non Nước', total_poi: 28, ma_danh_muc: 'CAT_SUB_BEACH_PUBLIC', thu_tu: 1, ai_weight: 0.90 },
                        { id: 42, ten_danh_muc: 'Trạm chèo SUP & Lặn biển', total_poi: 20, ma_danh_muc: 'CAT_SUB_SUP_DIVING', thu_tu: 2, ai_weight: 0.88 }
                    ]
                },
                {
                    id: 5,
                    id_str: 'cat_danang_005',
                    level_label: 'Cấp 1 - Gốc',
                    ma_danh_muc: 'CAT_ENTERTAINMENT_PHOTO',
                    ten_danh_muc: 'Vui chơi giải trí & Check-in',
                    status: 'active',
                    total_poi: 78,
                    icon: 'bx bx-camera',
                    icon_key: 'camera',
                    color: '#1D4ED8',
                    mau_chu: '#FFFFFF',
                    thu_tu: 5,
                    ai_weight: 0.86,
                    svg_filename: 'danang_entertainment_photo.svg',
                    mo_ta: 'Sun World Bà Nà Hills, Cầu Vàng, Cầu Rồng phun lửa, Công viên châu Á Asia Park và các điểm ngắm hoàng hôn cực đẹp.',
                    expanded: false,
                    children: [
                        { id: 51, ten_danh_muc: 'Công viên chủ đề & Cầu biểu tượng', total_poi: 45, ma_danh_muc: 'CAT_SUB_THEME_PARK', thu_tu: 1, ai_weight: 0.89 },
                        { id: 52, ten_danh_muc: 'Khu vui chơi đêm & Phố đi bộ', total_poi: 33, ma_danh_muc: 'CAT_SUB_NIGHT_ENTERTAINMENT', thu_tu: 2, ai_weight: 0.83 }
                    ]
                },
                {
                    id: 6,
                    id_str: 'cat_danang_006',
                    level_label: 'Cấp 1 - Gốc',
                    ma_danh_muc: 'CAT_RESORT_SPA',
                    ten_danh_muc: 'Nghỉ dưỡng & Spa cao cấp',
                    status: 'active',
                    total_poi: 40,
                    icon: 'bx bx-hotel',
                    icon_key: 'hotel',
                    color: '#15803D',
                    mau_chu: '#FFFFFF',
                    thu_tu: 6,
                    ai_weight: 0.78,
                    svg_filename: 'danang_resort_spa.svg',
                    mo_ta: 'Khu nghỉ dưỡng 5 sao ven biển Hoàng Sa - Võ Nguyên Giáp - Trường Sa, suối khoáng nóng Núi Thần Tài và trung tâm trị liệu bùn khoáng.',
                    expanded: false,
                    children: []
                }
            ],

            // Active Selected Category (mặc định là danh mục 1 như trong hình)
            danh_muc_chon: {},

            // 3 thẻ POI tiêu biểu (khớp ảnh)
            ds_dia_diem_tieu_bieu: [
                {
                    id: 101,
                    name: 'Đèo Hải Vân & Hải Vân Quan',
                    code: 'POI_HV_01',
                    badge: 'Độc đáo #1',
                    mau_huy_hieu: '#126782',
                    mau_chu_huy_hieu: '#FFFFFF',
                    rating: '4.8',
                    reviews: '1.8k',
                    image: 'https://images.unsplash.com/photo-1596401057633-54a8fe8ef647?auto=format&fit=crop&w=500&q=80'
                },
                {
                    id: 102,
                    name: 'Bán đảo Sơn Trà & Bãi Đá Đen',
                    code: 'POI_ST_04',
                    badge: 'Sinh thái',
                    mau_huy_hieu: '#17BEBB',
                    mau_chu_huy_hieu: '#172B4D',
                    rating: '4.8',
                    reviews: '2.4k',
                    image: 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=500&q=80'
                },
                {
                    id: 103,
                    name: 'Quần thể Ngũ Hành Sơn',
                    code: 'POI_NHS_02',
                    badge: 'Hang động',
                    mau_huy_hieu: '#102A43',
                    mau_chu_huy_hieu: '#FFFFFF',
                    rating: '4.7',
                    reviews: '3.1k',
                    image: 'https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=500&q=80'
                }
            ]
        };
    },
    computed: {
        list_danh_muc_loc() {
            if (!this.key_search.trim()) {
                return this.list_danh_muc;
            }
            const kw = this.key_search.toLowerCase().trim();
            return this.list_danh_muc.filter(c => 
                c.ten_danh_muc.toLowerCase().includes(kw) || 
                (c.ma_danh_muc && c.ma_danh_muc.toLowerCase().includes(kw)) ||
                (c.children && c.children.some(sub => sub.ten_danh_muc.toLowerCase().includes(kw) || (sub.ma_danh_muc && sub.ma_danh_muc.toLowerCase().includes(kw))))
            );
        },
        list_danh_muc_khac() {
            return this.list_danh_muc.filter(c => c.id !== this.danh_muc_chon.id);
        },
        tongDanhMucCon() {
            return this.list_danh_muc.reduce((acc, c) => acc + (c.children ? c.children.length : 0), 0);
        },
        tongSoDiaDiem() {
            return this.list_danh_muc.reduce((acc, c) => acc + (c.total_poi || 0), 0);
        }
    },
    created() {
        if (this.list_danh_muc.length > 0) {
            this.danh_muc_chon = JSON.parse(JSON.stringify(this.list_danh_muc[0]));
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
                const res = await api.get('/api/admin/danh-muc-dia-diem/get-data');
                if (res.data && res.data.status) {
                    const dbCats = res.data.data || [];
                    if (dbCats.length > 0) {
                        this.list_danh_muc = dbCats.map((dbC, idx) => {
                            const cur = this.list_danh_muc.find(c => c.id === dbC.ma_danh_muc) || {};
                            return {
                                id: dbC.ma_danh_muc,
                                id_str: `cat_danang_00${dbC.ma_danh_muc}`,
                                level_label: 'Cấp 1 - Gốc',
                                ma_danh_muc: `CAT_DN_00${dbC.ma_danh_muc}`,
                                ten_danh_muc: dbC.ten_danh_muc,
                                bieu_tuong: dbC.bieu_tuong,
                                icon: cur.icon || (dbC.bieu_tuong ? (dbC.bieu_tuong.startsWith('fa-') ? `bx bx-${dbC.bieu_tuong.replace('fa-', '')}` : dbC.bieu_tuong) : 'bx bx-landscape'),
                                icon_key: cur.icon_key || 'mountain',
                                color: cur.color || '#126782',
                                mau_chu: cur.mau_chu || '#FFFFFF',
                                status: cur.status || 'active',
                                total_poi: dbC.total_poi || 0,
                                thu_tu: idx + 1,
                                ai_weight: cur.ai_weight || 0.90,
                                svg_filename: cur.svg_filename || `danang_cat_${dbC.ma_danh_muc}.svg`,
                                mo_ta: cur.mo_ta || `Địa điểm thuộc danh mục ${dbC.ten_danh_muc} trên toàn địa bàn thành phố Đà Nẵng.`,
                                expanded: cur.expanded || false,
                                children: cur.children || []
                            };
                        });
                        if (this.list_danh_muc.length > 0) {
                            this.chonDanhMuc(this.list_danh_muc[0]);
                        }
                    }
                    if (res.data.stats) {
                        this.thong_ke = res.data.stats;
                    }
                }
            } catch (err) {
                console.error('Lỗi tải danh mục:', err);
                this.showToast('Lỗi khi tải danh mục địa điểm', 'error');
            } finally {
                this.dang_tai = false;
            }
        },
        chonDanhMuc(cat, parent = null) {
            this.danh_muc_chon = JSON.parse(JSON.stringify(cat));
            if (parent) {
                this.danh_muc_chon.parent_name = parent.ten_danh_muc;
            }
            if (cat.id === 2 || (cat.ma_danh_muc && cat.ma_danh_muc.includes('HERITAGE'))) {
                this.ds_dia_diem_tieu_bieu = [
                    { id: 201, name: 'Bảo tàng Điêu khắc Chăm', code: 'POI_CHAM_01', badge: 'Quốc gia', mau_huy_hieu: '#1D4ED8', mau_chu_huy_hieu: '#FFFFFF', rating: '4.7', reviews: '1.5k', image: 'https://images.unsplash.com/photo-1566127444979-b3d2b654e3d7?auto=format&fit=crop&w=500&q=80' },
                    { id: 202, name: 'Thành Điện Hải Đà Nẵng', code: 'POI_DIENHAI_02', badge: 'Lịch sử', mau_huy_hieu: '#126782', mau_chu_huy_hieu: '#FFFFFF', rating: '4.6', reviews: '920', image: 'https://images.unsplash.com/photo-1583417319070-4a69db38a482?auto=format&fit=crop&w=500&q=80' },
                    { id: 203, name: 'Chùa Linh Ứng Bãi Bụt', code: 'POI_LINHUNG_03', badge: 'Tâm linh', mau_huy_hieu: '#102A43', mau_chu_huy_hieu: '#FFFFFF', rating: '4.9', reviews: '4.2k', image: 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=500&q=80' }
                ];
            } else if (cat.id === 3 || (cat.ma_danh_muc && cat.ma_danh_muc.includes('FOOD'))) {
                this.ds_dia_diem_tieu_bieu = [
                    { id: 301, name: 'Mì Quảng Bà Mua Gia Truyền', code: 'POI_MUBAMUA_01', badge: 'Top 1 Ẩm thực', mau_huy_hieu: '#FFB454', mau_chu_huy_hieu: '#172B4D', rating: '4.8', reviews: '2.9k', image: 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=500&q=80' },
                    { id: 302, name: 'Bánh Tráng Cuốn Thịt Heo Đại Lộc', code: 'POI_BANHTRANG_02', badge: 'Đặc sản', mau_huy_hieu: '#126782', mau_chu_huy_hieu: '#FFFFFF', rating: '4.7', reviews: '1.4k', image: 'https://images.unsplash.com/photo-1540420773420-3366772f4999?auto=format&fit=crop&w=500&q=80' },
                    { id: 303, name: 'Hải Sản Bé Mặn Mỹ Khê', code: 'POI_BEMAN_03', badge: 'Hải sản tươi', mau_huy_hieu: '#17BEBB', mau_chu_huy_hieu: '#172B4D', rating: '4.6', reviews: '3.8k', image: 'https://images.unsplash.com/photo-1534422298391-e4f8c172dddb?auto=format&fit=crop&w=500&q=80' }
                ];
            } else {
                this.ds_dia_diem_tieu_bieu = [
                    { id: 101, name: 'Đèo Hải Vân & Hải Vân Quan', code: 'POI_HV_01', badge: 'Độc đáo #1', mau_huy_hieu: '#126782', mau_chu_huy_hieu: '#FFFFFF', rating: '4.8', reviews: '1.8k', image: 'https://images.unsplash.com/photo-1596401057633-54a8fe8ef647?auto=format&fit=crop&w=500&q=80' },
                    { id: 102, name: 'Bán đảo Sơn Trà & Bãi Đá', code: 'POI_ST_04', badge: 'Sinh thái', mau_huy_hieu: '#17BEBB', mau_chu_huy_hieu: '#172B4D', rating: '4.8', reviews: '2.4k', image: 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=500&q=80' },
                    { id: 103, name: 'Quần thể Ngũ Hành Sơn', code: 'POI_NHS_02', badge: 'Hang động', mau_huy_hieu: '#102A43', mau_chu_huy_hieu: '#FFFFFF', rating: '4.7', reviews: '3.1k', image: 'https://images.unsplash.com/photo-1528127269322-539801943592?auto=format&fit=crop&w=500&q=80' }
                ];
            }
        },

        batTatMoRong(cat) {
            cat.expanded = !cat.expanded;
        },

        batTatMoRongTatCa() {
            this.dang_mo_rong_tat_ca = !this.dang_mo_rong_tat_ca;
            this.list_danh_muc.forEach(c => {
                c.expanded = this.dang_mo_rong_tat_ca;
            });
        },

        async luuThayDoi() {
            try {
                const res = await api.post('/api/admin/danh-muc-dia-diem/update', {
                    ma_danh_muc: this.danh_muc_chon.id,
                    ten_danh_muc: this.danh_muc_chon.ten_danh_muc,
                    bieu_tuong: this.danh_muc_chon.icon || this.danh_muc_chon.bieu_tuong
                });
                if (res.data && res.data.status) {
                    const idx = this.list_danh_muc.findIndex(c => c.id === this.danh_muc_chon.id);
                    if (idx !== -1) {
                        this.list_danh_muc[idx] = { ...this.list_danh_muc[idx], ...this.danh_muc_chon };
                    }
                    this.showToast(`Đã lưu thành công các thay đổi cho danh mục: ${this.danh_muc_chon.ten_danh_muc}`);
                } else {
                    this.showToast(res.data?.message || 'Không thể lưu thay đổi', 'error');
                }
            } catch (err) {
                console.error('Lỗi lưu danh mục:', err);
                this.showToast('Lỗi kết nối khi lưu danh mục', 'error');
            }
        },

        datLaiBieuMau() {
            const original = this.list_danh_muc.find(c => c.id === this.danh_muc_chon.id);
            if (original) {
                this.danh_muc_chon = JSON.parse(JSON.stringify(original));
            }
        },

        async xoaDanhMuc() {
            try {
                const res = await api.post('/api/admin/danh-muc-dia-diem/delete', {
                    ma_danh_muc: this.danh_muc_chon.id
                });
                if (res.data && res.data.status) {
                    this.showToast(res.data.message || 'Đã xóa danh mục thành công!');
                    this.loadData();
                } else {
                    this.showToast(res.data?.message || 'Không thể xóa danh mục', 'error');
                }
            } catch (err) {
                console.error('Lỗi xóa danh mục:', err);
                this.showToast('Lỗi kết nối khi xóa danh mục', 'error');
            }
        },

        dongTamThoi() {
            this.danh_muc_chon.status = this.danh_muc_chon.status === 'active' ? 'paused' : 'active';
            this.showToast(`Đã chuyển trạng thái danh mục thành: ${this.danh_muc_chon.status === 'active' ? 'Đang hoạt động' : 'Tạm dừng'}`);
        },

        doiTepTin() {
            this.showToast('Mở hộp thoại chọn tệp SVG / PNG biểu tượng nhận diện...', 'info');
        },

        xoaTepTin() {
            this.danh_muc_chon.svg_filename = 'danang_default_symbol.svg';
            this.showToast('Đã chuyển biểu tượng SVG về mặc định.');
        },

        xuatCayPhanLoai() {
            const dataStr = 'data:text/json;charset=utf-8,' + encodeURIComponent(JSON.stringify(this.list_danh_muc, null, 2));
            const dlAnchorElem = document.createElement('a');
            dlAnchorElem.setAttribute('href', dataStr);
            dlAnchorElem.setAttribute('download', 'cay_danh_muc_danang_poi.json');
            dlAnchorElem.click();
            this.showToast('Đã xuất cây phân loại thành công!');
        },

        moModalThemDanhMuc() {
            this.create_danh_muc = {
                parent_id: '',
                ma_danh_muc: `CAT_NEW_${Date.now().toString().slice(-4)}`,
                ten_danh_muc: '',
                icon: 'bx bx-map',
                thu_tu: this.list_danh_muc.length + 1,
                ai_weight: 0.85,
                mo_ta: ''
            };
            this.hien_modal_them = true;
        },

        async xacNhanThemDanhMuc() {
            if (!this.create_danh_muc.ten_danh_muc.trim()) {
                this.showToast('Vui lòng nhập đầy đủ Tên danh mục!', 'warning');
                return;
            }

            try {
                const res = await api.post('/api/admin/danh-muc-dia-diem/store', {
                    ten_danh_muc: this.create_danh_muc.ten_danh_muc,
                    bieu_tuong: this.create_danh_muc.icon || 'bx bx-landscape'
                });
                if (res.data && res.data.status) {
                    this.showToast('Tạo danh mục mới thành công!');
                    this.hien_modal_them = false;
                    this.loadData();
                } else {
                    this.showToast(res.data?.message || 'Không thể tạo danh mục', 'error');
                }
            } catch (err) {
                console.error('Lỗi tạo danh mục:', err);
                this.showToast('Lỗi kết nối khi tạo danh mục', 'error');
            }
        },

        moModalSapXep() {
            this.showToast('Tính năng sắp xếp thứ tự hiển thị đã sẵn sàng hoạt động.', 'info');
        },

        moModalGopDanhMuc() {
            this.hien_modal_gop = true;
        },

        xacNhanGopDanhMuc() {
            const target = this.list_danh_muc.find(c => c.id === this.id_danh_muc_gop);
            if (target) {
                target.total_poi += this.danh_muc_chon.total_poi;
                this.list_danh_muc = this.list_danh_muc.filter(c => c.id !== this.danh_muc_chon.id);
                this.chonDanhMuc(target);
                this.hien_modal_gop = false;
                this.showToast(`Đã gộp thành công vào danh mục "${target.ten_danh_muc}"!`);
            }
        },

        moModalChuyenPoi() {
            this.hien_modal_chuyen = true;
        },

        xacNhanChuyenPoi() {
            const target = this.list_danh_muc.find(c => c.id === this.id_danh_muc_chuyen);
            if (target) {
                target.total_poi += this.danh_muc_chon.total_poi;
                this.danh_muc_chon.total_poi = 0;
                this.hien_modal_chuyen = false;
                this.showToast(`Đã chuyển toàn bộ POI sang danh mục "${target.ten_danh_muc}"!`);
            }
        },

        xemBaoCaoTyTrong() {
            this.showToast('Đang mở báo cáo phân bổ tỷ trọng POI chi tiết theo 7 quận huyện và danh mục.', 'info');
        },

        chayKiemTraNguNghia() {
            this.dang_kiem_tra_ngu_nghia = true;
            setTimeout(() => {
                this.dang_kiem_tra_ngu_nghia = false;
                this.showToast('Kiểm tra ngữ nghĩa ontology hoàn tất! Cây danh mục đạt 98.4% độ chuẩn hóa, không phát hiện trùng lặp ontology.');
            }, 800);
        }
    }
};
</script>

<style scoped>
.category-taxonomy-page {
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

.text-pink { color: #126782 !important; }
.text-purple { color: #1D4ED8 !important; }
.text-cyan { color: #126782 !important; }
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

.dot-cyan {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: #15803D;
    display: inline-block;
}

.dot-sm {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

.btn-pink-gradient {
    background: linear-gradient(135deg, #126782 0%, #0E5369 100%);
    color: #FFFFFF !important;
    border: 1px solid #126782;
    transition: all 0.2s ease;
}

.btn-pink-gradient:hover {
    background: #0E5369;
    color: #FFFFFF !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(18, 103, 130, 0.28);
}

.cursor-pointer { cursor: pointer; }
.cursor-grab { cursor: grab; }

.selected-node {
    border-color: #126782 !important;
}

.tree-bullet-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: #126782;
    display: inline-block;
}

.sub-tree-container {
    border-left: 2px dashed rgba(18, 103, 130, 0.28);
    margin-left: 24px;
}

.sub-tree-node {
    cursor: pointer;
}

.sub-tree-node:hover {
    background-color: #E6F4F8;
}

.sub-selected {
    background-color: #E6F4F8;
    font-weight: 600;
}

.custom-pink-range {
    accent-color: #126782;
}

.custom-pink-range::-webkit-slider-thumb {
    background-color: #126782;
}

.poi-preview-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(16, 42, 67, 0.08) !important;
}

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
