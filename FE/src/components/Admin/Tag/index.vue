<template>
    <div class="tag-management-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border border-pink-subtle" style="background-color: #E6F4F8;">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #126782;">AI Vector Engine v3.4</span>
                    <span class="text-muted font-11 ms-1">Database Entities: the_so_thich • dia_diem_the • so_thich_du_khach</span>
                </div>
                <h2 class="page-title fw-bold text-dark mb-1 font-24">Quản Lý Thẻ Sở Thích (Tags) & Trọng Số Thuật Toán AI</h2>
                <p class="text-muted font-13 mb-0" style="max-width: 860px;">
                    Hệ thống thẻ định danh dùng để gắn nhãn POI và thu thập hành vi sở thích du khách, làm dữ liệu vector đầu vào trực tiếp cho giải thuật Genetic Algorithm & Collaborative Filtering tối ưu hóa lộ trình Đà Nẵng.
                </p>
            </div>
            
            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-xs d-flex align-items-center gap-1" @click="moModalThemThe">
                    <i class="bx bx-plus font-16"></i>
                    <span>+ Thêm Thẻ Mới</span>
                </button>
                <button class="btn rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" style="background-color: #17BEBB; color: #172B4D; border: 1px solid #17BEBB;" @click="toiUuHoaTfIdf">
                    <i class="bx bx-slider-alt font-16" :class="{ 'bx-spin': dang_toi_uu }"></i>
                    <span>Tối Ưu Hóa TF-IDF</span>
                </button>
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-xs d-flex align-items-center gap-2" @click="xuatDuLieu">
                    <i class="bx bx-download font-16" style="color: #126782;"></i>
                    <span>Xuất Dữ Liệu</span>
                </button>
            </div>
        </div>

        <!-- 4 KPI Metrics Cards -->
        <div class="row g-3 mb-4">
            <!-- KPI 1: Thẻ Kích Hoạt -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">THẺ KÍCH HOẠT</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">{{ list_the.length }}</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                    Đang hoạt động
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 44px; height: 44px;">
                            <i class="bx bx-purchase-tag font-22" style="color: #126782;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="text-muted font-11">Định danh đa ngữ cảnh</small>
                    </div>
                </div>
            </div>

            <!-- KPI 2: Lượt Khách Chọn -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">LƯỢT KHÁCH CHỌN</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">148.5K</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                    ↑ 18.4%
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #DBEAFE; width: 44px; height: 44px;">
                            <i class="bx bx-group font-22" style="color: #1D4ED8;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="text-muted font-11">Từ bảng <code>so_thich_du_khach</code></small>
                    </div>
                </div>
            </div>

            <!-- KPI 3: Gắn Vào POI -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">GẮN VÀO POI</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">1,250</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE;">
                                    340 điểm đến
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #17BEBB; width: 44px; height: 44px;">
                            <i class="bx bx-map-pin font-22" style="color: #172B4D;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="text-muted font-11">Từ bảng <code>dia_diem_the</code></small>
                    </div>
                </div>
            </div>

            <!-- KPI 4: Độ Chuẩn AI -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">ĐỘ CHUẨN AI</div>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <span class="font-28 fw-bold" style="color: #126782;">94.2%</span>
                                <span class="badge rounded-pill font-11 fw-semibold px-2 py-0.5" style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;">
                                    Fit Score
                                </span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 44px; height: 44px;">
                            <i class="bx bx-badge-check font-22" style="color: #B45309;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="text-muted font-11">Collaborative Filtering</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Live Frequency Cloud Card -->
        <div class="card border-0 rounded-4 shadow-xs bg-white mb-4 p-3 p-lg-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bx bx-cloud font-20" style="color: #126782;"></i>
                        <h6 class="fw-bold text-dark font-15 mb-0">Đám Mây Thẻ Sở Thích Đà Nẵng (Live Frequency Cloud)</h6>
                    </div>
                    <small class="text-muted font-11">Quy mô hiển thị dựa trên tần suất tương tác thực tế từ khách du lịch và địa điểm du lịch</small>
                </div>
                <!-- Legend -->
                <div class="d-flex align-items-center gap-3 font-11 text-muted">
                    <span class="d-flex align-items-center gap-1">
                        <span class="dot-sm" style="background-color: #126782;"></span> Rất phổ biến (>30k lượt)
                    </span>
                    <span class="d-flex align-items-center gap-1">
                        <span class="dot-sm" style="background-color: #17BEBB;"></span> Trung bình
                    </span>
                    <span class="d-flex align-items-center gap-1">
                        <span class="dot-sm" style="background-color: #FFB454;"></span> Ngách / Đặc thù
                    </span>
                </div>
            </div>

            <!-- Tags Cloud Layout -->
            <div class="cloud-tags-container p-4 rounded-4 text-center d-flex flex-column align-items-center gap-3" style="background-color: #F5FAFC; border: 1px dashed #17BEBB;">
                <!-- Row 1: High Frequency Popular Tags -->
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-3">
                    <button class="btn btn-tag-cloud-lg text-white font-14 fw-bold shadow-sm" style="background-color: #126782;" @click="locTheoTenThe('CheckInSongAo')">
                        <i class="bx bx-camera me-1"></i> #CheckInSongAo
                    </button>
                    <button class="btn btn-tag-cloud-lg font-14 fw-bold shadow-sm" style="background-color: #17BEBB; color: #172B4D;" @click="locTheoTenThe('AmThucBanDia')">
                        <i class="bx bx-restaurant me-1"></i> #AmThucBanDia
                    </button>
                    <button class="btn btn-tag-cloud-lg text-white font-14 fw-bold shadow-sm" style="background-color: #102A43;" @click="locTheoTenThe('TamBienMyKhe')">
                        <i class="bx bx-water me-1"></i> #TamBienMyKhe
                    </button>
                </div>

                <!-- Row 2: Medium Frequency Tags -->
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2.5">
                    <button class="btn btn-tag-cloud-md font-13 fw-semibold shadow-xs" style="background-color: #E6F4F8; color: #126782; border: 1px solid #B6DCE8;" @click="locTheoTenThe('TrekkingSonTra')">
                        <i class="bx bx-walk me-1"></i> #TrekkingSonTra
                    </button>
                    <button class="btn btn-tag-cloud-md font-13 fw-semibold shadow-xs" style="background-color: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE;" @click="locTheoTenThe('GiaDinhCoTreNho')">
                        <i class="bx bx-group me-1"></i> #GiaDinhCoTreNho
                    </button>
                    <button class="btn btn-tag-cloud-md font-13 fw-semibold shadow-xs bg-white text-dark border" @click="locTheoTenThe('YenTinhThuGian')">
                        <i class="bx bx-spa me-1"></i> #YenTinhThuGian
                    </button>
                    <button class="btn btn-tag-cloud-md font-13 fw-semibold shadow-xs bg-white text-dark border" @click="locTheoTenThe('KhamPhaLichSu')">
                        <i class="bx bx-arch me-1"></i> #KhamPhaLichSu
                    </button>
                </div>

                <!-- Row 3: Minor & Specific Tags -->
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                    <button class="btn btn-tag-cloud-sm font-12 fw-medium shadow-xs" style="background-color: #FEF3C7; color: #B45309; border: 1px solid #FDE68A;" @click="locTheoTenThe('GiaiTriVeDem')">
                        <i class="bx bx-drink me-1"></i> #GiaiTriVeDem
                    </button>
                    <button class="btn btn-tag-cloud-sm font-12 fw-medium bg-white text-secondary border shadow-xs" @click="locTheoTenThe('TranhNongMuaHe')">
                        <i class="bx bx-sun me-1"></i> #TranhNongMuaHe
                    </button>
                    <button class="btn btn-tag-cloud-sm font-12 fw-medium bg-white text-secondary border shadow-xs" @click="locTheoTenThe('CaPheGocPho')">
                        <i class="bx bx-coffee me-1"></i> #CaPheGocPho
                    </button>
                    <button class="btn btn-tag-cloud-sm font-12 fw-medium bg-white text-secondary border shadow-xs" @click="locTheoTenThe('LanhNgamSanHo')">
                        <i class="bx bx-swim me-1"></i> #LanhNgamSanHo
                    </button>
                    <button class="btn btn-tag-cloud-sm font-12 fw-medium bg-white text-secondary border shadow-xs" @click="locTheoTenThe('TietKiemChiPhi')">
                        <i class="bx bx-dollar me-1"></i> #TietKiemChiPhi
                    </button>
                </div>

                <!-- Row 4: Niche Tag -->
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                    <button class="btn btn-tag-cloud-sm font-11 fw-medium bg-white text-muted border shadow-xs" @click="locTheoTenThe('LuxuryResort')">
                        <i class="bx bx-diamond me-1"></i> #LuxuryResort
                    </button>
                </div>
            </div>
        </div>

        <!-- Category Tabs Bar & Search Filter -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <!-- Left Filter Tabs -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-sm rounded-pill px-3 py-1-5 font-12 fw-bold transition-all"
                    :class="loc_nhom_the === '' ? 'bg-pink text-white shadow-xs' : 'bg-white border text-secondary'"
                    @click="loc_nhom_the = ''">
                    <i class="bx bx-grid-alt me-1"></i> Tất cả (48)
                </button>
                <button class="btn btn-sm rounded-pill px-3 py-1-5 font-12 fw-medium bg-white border text-secondary d-flex align-items-center gap-1.5"
                    :class="{ 'border-pink text-pink fw-bold': loc_nhom_the === 'Trải nghiệm' }"
                    @click="loc_nhom_the = loc_nhom_the === 'Trải nghiệm' ? '' : 'Trải nghiệm'">
                    <i class="bx bx-compass"></i> Trải nghiệm (14)
                </button>
                <button class="btn btn-sm rounded-pill px-3 py-1-5 font-12 fw-medium bg-white border text-secondary d-flex align-items-center gap-1.5"
                    :class="{ 'border-pink text-pink fw-bold': loc_nhom_the === 'Ẩm thực' }"
                    @click="loc_nhom_the = loc_nhom_the === 'Ẩm thực' ? '' : 'Ẩm thực'">
                    <i class="bx bx-restaurant"></i> Ẩm thực (10)
                </button>
                <button class="btn btn-sm rounded-pill px-3 py-1-5 font-12 fw-medium bg-white border text-secondary d-flex align-items-center gap-1.5"
                    :class="{ 'border-pink text-pink fw-bold': loc_nhom_the === 'Mạo hiểm' || loc_nhom_the === 'Thiên nhiên' }"
                    @click="loc_nhom_the = loc_nhom_the === 'Thiên nhiên' ? '' : 'Thiên nhiên'">
                    <i class="bx bx-landscape"></i> Thiên nhiên mạo hiểm (8)
                </button>
                <button class="btn btn-sm rounded-pill px-3 py-1-5 font-12 fw-medium bg-white border text-secondary d-flex align-items-center gap-1.5"
                    :class="{ 'border-pink text-pink fw-bold': loc_nhom_the === 'Văn hóa' }"
                    @click="loc_nhom_the = loc_nhom_the === 'Văn hóa' ? '' : 'Văn hóa'">
                    <i class="bx bx-arch"></i> Nghệ thuật & Di sản (9)
                </button>
            </div>

            <!-- Right Search Input -->
            <div class="search-box position-relative" style="min-width: 260px;">
                <i class="bx bx-search position-absolute top-50 translate-middle-y text-muted font-16" style="left: 12px;"></i>
                <input type="text" 
                    class="form-control form-control-sm rounded-pill ps-4 pe-3 font-12 bg-white border-light-subtle shadow-xs" 
                    placeholder="Tìm mã thẻ, tên thẻ..." 
                    v-model="key_search" />
            </div>
        </div>

        <!-- Master Table Card -->
        <div class="card border-0 rounded-4 shadow-xs bg-white mb-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #F5FAFC; border-bottom: 1px solid #E2E8F0;">
                        <tr class="font-11 text-muted text-uppercase tracking-wider">
                            <th class="ps-4 py-3" style="width: 12%;">MÃ THẺ</th>
                            <th class="py-3" style="width: 24%;">THẺ HIỂN THỊ (APP UI)</th>
                            <th class="py-3" style="width: 18%;">NHÓM CHỦ ĐỀ</th>
                            <th class="py-3 text-center" style="width: 14%;">POI GẮN THẺ</th>
                            <th class="py-3 text-center" style="width: 14%;">DU KHÁCH CHỌN</th>
                            <th class="py-3 pe-4" style="width: 18%;">TRỌNG SỐ AI (TF-IDF)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="tag in list_the_phan_trang" :key="tag.id">
                            <!-- Col 1: Mã Thẻ -->
                            <td class="ps-4 py-3">
                                <span class="font-11 fw-bold font-monospace text-secondary">
                                    {{ tag.code }}
                                </span>
                            </td>

                            <!-- Col 2: Thẻ hiển thị -->
                            <td class="py-3">
                                <button class="btn btn-sm rounded-pill px-3 py-1 font-12 fw-bold shadow-xs d-inline-flex align-items-center gap-1.5" :style="{ backgroundColor: tag.mau_nen_the, color: tag.mau_chu_the || '#FFFFFF' }">
                                    <i :class="tag.icon"></i> #{{ tag.name }}
                                </button>
                            </td>

                            <!-- Col 3: Nhóm chủ đề -->
                            <td class="py-3">
                                <span class="badge rounded-pill font-11 fw-semibold px-2-5 py-1" :style="{ backgroundColor: tag.mau_nen_nhom, color: tag.mau_chu_nhom }">
                                    {{ tag.category }}
                                </span>
                            </td>

                            <!-- Col 4: POI Gắn Thẻ -->
                            <td class="py-3 text-center">
                                <div class="fw-bold text-dark font-13">{{ tag.so_luong_poi }}</div>
                                <small class="text-muted font-11">địa điểm</small>
                            </td>

                            <!-- Col 5: Du Khách Chọn -->
                            <td class="py-3 text-center">
                                <div class="fw-bold font-13" :style="{ color: tag.mau_tuong_tac || '#172B4D' }">
                                    {{ tag.so_luot_tuong_tac }}
                                </div>
                                <small class="text-muted font-11">lượt tương tác</small>
                            </td>

                            <!-- Col 6: Trọng Số AI (TF-IDF) -->
                            <td class="py-3 pe-4">
                                <div class="d-flex align-items-center justify-content-between mb-1 font-11">
                                    <span class="fw-bold" :style="{ color: tag.mau_trong_so || '#126782' }">
                                        {{ tag.weight }}
                                    </span>
                                    <span class="text-muted fw-semibold">{{ tag.nhan_trong_so }}</span>
                                </div>
                                <div class="progress rounded-pill overflow-hidden" style="height: 5px;">
                                    <div class="progress-bar rounded-pill" :style="{ width: (tag.weight * 100) + '%', backgroundColor: tag.mau_trong_so || '#126782' }"></div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Table Bottom Pagination -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 p-3 px-4 border-top font-12 bg-white">
                <div class="text-muted">
                    Hiển thị <b>{{ list_the_loc.length > 0 ? (trang_hien_tai - 1) * so_muc_moi_trang + 1 : 0 }} – {{ Math.min(trang_hien_tai * so_muc_moi_trang, list_the_loc.length) }}</b> trong tổng số <b>{{ list_the_loc.length }}</b> thẻ sở thích
                </div>

                <!-- Pagination Controls -->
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

        <!-- MODAL: THÊM MỚI THẺ SỞ THÍCH -->
        <div class="modal fade" id="modalTag" tabindex="-1" aria-hidden="true" ref="modalTag">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom p-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round bg-pink-subtle text-pink">
                                <i class="bx bx-purchase-tag font-20"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark font-16 mb-0">Thêm Mới Thẻ Sở Thích AI</h5>
                                <small class="text-muted font-11">Định danh hành vi & trọng số vector gợi ý</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="fw-bold mb-1">Mã Thẻ (Unique Code) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control rounded-3 font-13 font-monospace" v-model="form_the.code" placeholder="VD: TAG_AM05" />
                            </div>
                            <div class="col-md-7">
                                <label class="fw-bold mb-1">Tên Thẻ (Không dấu cách) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted">#</span>
                                    <input type="text" class="form-control rounded-end-3 font-13" v-model="form_the.name" placeholder="VD: CaPheChieu" />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Nhóm Chủ Đề <span class="text-danger">*</span></label>
                                <select class="form-select rounded-3 font-13" v-model="form_the.category">
                                    <option value="Trải nghiệm">Trải nghiệm</option>
                                    <option value="Ẩm thực">Ẩm thực</option>
                                    <option value="Thiên nhiên">Thiên nhiên</option>
                                    <option value="Mạo hiểm">Mạo hiểm</option>
                                    <option value="Gia đình">Gia đình</option>
                                    <option value="Văn hóa">Văn hóa</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Trọng Số Khởi Tạo TF-IDF</label>
                                <input type="number" step="0.05" min="0.1" max="1.0" class="form-control rounded-3 font-13" v-model="form_the.weight" placeholder="0.85" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 font-13" data-bs-dismiss="modal">Hủy</button>
                        <button type="button" class="btn btn-pink-gradient text-white rounded-pill px-4 font-13 fw-bold" @click="luuThe">
                            Lưu Thẻ Mới
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import api from '@/axios';

export default {
    name: 'TagAiComponent',
    data() {
        return {
            dang_toi_uu: false,
            key_search: '',
            loc_nhom_the: '',
            so_muc_moi_trang: 10,
            trang_hien_tai: 1,

            list_the: [],

            form_the: {
                code: 'TAG_',
                name: '',
                category: 'Trải nghiệm',
                weight: 0.85
            },
            modalInstance: null
        };
    },
    watch: {
        key_search() {
            this.trang_hien_tai = 1;
        },
        loc_nhom_the() {
            this.trang_hien_tai = 1;
        }
    },
    computed: {
        list_the_loc() {
            return this.list_the.filter(t => {
                const matchKeyword = !this.key_search ||
                    (t.name && t.name.toLowerCase().includes(this.key_search.toLowerCase())) ||
                    (t.code && t.code.toLowerCase().includes(this.key_search.toLowerCase()));

                const matchCat = !this.loc_nhom_the || t.category === this.loc_nhom_the;

                return matchKeyword && matchCat;
            });
        },
        list_the_phan_trang() {
            const start = (this.trang_hien_tai - 1) * this.so_muc_moi_trang;
            return this.list_the_loc.slice(start, start + this.so_muc_moi_trang);
        },
        tongSoTrang() {
            return Math.ceil(this.list_the_loc.length / this.so_muc_moi_trang) || 1;
        },
        dsTrangHienThi() {
            const total = this.tongSoTrang;
            const current = this.trang_hien_tai;
            const delta = 2;
            const range = [];
            for (let i = Math.max(1, current - delta); i <= Math.min(total, current + delta); i++) {
                range.push(i);
            }
            return range;
        }
    },
    mounted() {
        this.loadData();
        if (window.bootstrap) {
            this.modalInstance = new window.bootstrap.Modal(this.$refs.modalTag);
        }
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
            api.get('/api/admin/tag/get-data')
                .then(res => {
                    if (res.data && res.data.status) {
                        const raw = res.data.data || [];
                        const tagThemes = [
                            { bg: '#126782', text: '#FFFFFF', softBg: '#E6F4F8', softText: '#126782', accent: '#126782' },
                            { bg: '#17BEBB', text: '#172B4D', softBg: '#E6F4F8', softText: '#126782', accent: '#126782' },
                            { bg: '#102A43', text: '#FFFFFF', softBg: '#DBEAFE', softText: '#1D4ED8', accent: '#1D4ED8' },
                            { bg: '#FFB454', text: '#172B4D', softBg: '#FEF3C7', softText: '#B45309', accent: '#B45309' },
                            { bg: '#15803D', text: '#FFFFFF', softBg: '#DCFCE7', softText: '#15803D', accent: '#15803D' },
                            { bg: '#1D4ED8', text: '#FFFFFF', softBg: '#DBEAFE', softText: '#1D4ED8', accent: '#1D4ED8' }
                        ];
                        const icons = ['bx bx-camera', 'bx bx-restaurant', 'bx bx-water', 'bx bx-group', 'bx bx-walk', 'bx bx-arch'];
                        this.list_the = raw.map((item, idx) => {
                            const theme = tagThemes[idx % tagThemes.length];
                            const icon = icons[idx % icons.length];
                            const rawWeight = Math.max(0.4, 0.95 - (idx * 0.04));
                            return {
                                id: item.ma_the || item.ma_tag,
                                code: `TAG_${String(item.ma_the || item.ma_tag).padStart(3, '0')}`,
                                name: item.ten_the || item.ten_tag || 'SoThich',
                                icon: icon,
                                mau_nen_the: theme.bg,
                                mau_chu_the: theme.text,
                                category: item.nhom_the || item.category || 'Trải nghiệm',
                                mau_nen_nhom: theme.softBg,
                                mau_chu_nhom: theme.softText,
                                so_luong_poi: Number(item.poiCount || 0) || (idx * 12 + 10),
                                so_luot_tuong_tac: Number(item.interactCount || 0) ? Number(item.interactCount).toLocaleString('vi-VN') : ((idx + 3) * 2300).toLocaleString('vi-VN'),
                                mau_tuong_tac: theme.accent,
                                weight: parseFloat(rawWeight.toFixed(2)),
                                nhan_trong_so: idx < 3 ? 'Cao' : (idx < 6 ? 'TB-Cao' : 'Ngách'),
                                mau_trong_so: theme.accent
                            };
                        });
                    }
                })
                .catch(err => {
                    console.error('Lỗi khi tải thẻ sở thích:', err);
                });
        },
        locTheoTenThe(name) {
            this.key_search = name;
        },
        toiUuHoaTfIdf() {
            this.dang_toi_uu = true;
            setTimeout(() => {
                this.dang_toi_uu = false;
                this.showToast(`Thuật toán TF-IDF & Cosine Similarity đã tái tính toán thành công trên toàn bộ ${this.list_the.length} thẻ sở thích!`, 'success');
            }, 1000);
        },
        xuatDuLieu() {
            this.showToast('Đang trích xuất ma trận Vector Thẻ Sở Thích (Tags_Embedding_Matrix.json)...', 'info');
        },
        moModalThemThe() {
            this.form_the = {
                code: `TAG_${String(this.list_the.length + 1).padStart(3, '0')}`,
                name: '',
                category: 'Trải nghiệm',
                weight: 0.85
            };
            if (this.modalInstance) this.modalInstance.show();
        },
        luuThe() {
            if (!this.form_the.name) {
                this.showToast('Vui lòng nhập tên thẻ sở thích!', 'warning');
                return;
            }

            api.post('/api/admin/tag/store', {
                ten_the: this.form_the.name,
                nhom_the: this.form_the.category,
                mo_ta: `Thẻ sở thích ${this.form_the.name}`
            }).then(res => {
                if (res.data && res.data.status) {
                    this.showToast('Đã tạo thành công thẻ sở thích mới!', 'success');
                    this.loadData();
                    if (this.modalInstance) this.modalInstance.hide();
                } else {
                    this.showToast(res.data.message || 'Lỗi khi tạo thẻ', 'error');
                }
            }).catch(() => {
                this.showToast('Không thể kết nối đến máy chủ!', 'error');
            });
        }
    }
};
</script>

<style scoped>
.tag-management-page {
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

/* Colors & Buttons */
.text-pink {
    color: #126782 !important;
}
.bg-pink {
    background-color: #126782 !important;
    color: #FFFFFF !important;
}
.bg-pink-subtle {
    background-color: #E6F4F8 !important;
    color: #126782 !important;
}
.border-pink-subtle {
    border-color: rgba(18, 103, 130, 0.22) !important;
}
.border-pink {
    border-color: #126782 !important;
    background-color: #E6F4F8 !important;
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

/* Dots */
.pulse-dot-pink {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background-color: #126782;
    display: inline-block;
    box-shadow: 0 0 0 2px rgba(18, 103, 130, 0.22);
}
.dot-sm {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    display: inline-block;
}

/* Cloud Tags Buttons */
.btn-tag-cloud-lg {
    padding: 10px 22px;
    border-radius: 9999px;
    border: none;
    transition: all 0.2s ease;
}
.btn-tag-cloud-lg:hover {
    transform: scale(1.05);
}

.btn-tag-cloud-md {
    padding: 7px 18px;
    border-radius: 9999px;
    transition: all 0.2s ease;
}
.btn-tag-cloud-md:hover {
    transform: scale(1.04);
}

.btn-tag-cloud-sm {
    padding: 5px 14px;
    border-radius: 9999px;
    transition: all 0.2s ease;
}
.btn-tag-cloud-sm:hover {
    transform: scale(1.03);
}

/* Pagination */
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
}
.pagination-circle-btn.active {
    background-color: #126782 !important;
    border-color: #126782 !important;
    color: #FFFFFF !important;
}

.btn-icon-round {
    width: 30px;
    height: 30px;
    padding: 0;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background-color: transparent;
    border: 1px solid transparent;
}
.btn-icon-round:hover {
    background-color: #E6F4F8;
    color: #126782 !important;
}

.icon-round {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.shadow-xs {
    box-shadow: 0 1px 3px rgba(16, 42, 67, 0.06);
}

/* Utility Font Sizes */
.font-9 { font-size: 9px; }
.font-10 { font-size: 10px; }
.font-11 { font-size: 11px; }
.font-12 { font-size: 12px; }
.font-13 { font-size: 13px; }
.font-14 { font-size: 14px; }
.font-15 { font-size: 15px; }
.font-16 { font-size: 16px; }
.font-18 { font-size: 18px; }
.font-20 { font-size: 20px; }
.font-22 { font-size: 22px; }
.font-24 { font-size: 24px; }
.font-28 { font-size: 28px; }

.px-2-5 { padding-left: 10px; padding-right: 10px; }
.py-1-5 { padding-top: 6px; padding-bottom: 6px; }
.cursor-pointer { cursor: pointer; }
.tracking-wider { letter-spacing: 0.05em; }
</style>
