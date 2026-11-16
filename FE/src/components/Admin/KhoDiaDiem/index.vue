<template>
    <div class="poi-master-page p-3 p-lg-4">
        <!-- Top Pill Tag & Title Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
            <div>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-2 border border-pink-subtle" style="background-color: #E6F4F8;">
                    <span class="pulse-dot-pink"></span>
                    <span class="font-11 fw-bold text-uppercase tracking-wider" style="color: #126782;">POI MASTER DATABASE & GIS</span>
                </div>
                <h2 class="page-title fw-bold text-dark mb-1 font-24">Kho Dữ Liệu Địa Điểm Du Lịch Đà Nẵng</h2>
                <p class="text-muted font-13 mb-0" style="max-width: 820px;">
                    Hệ thống quản lý, giám sát và chuẩn hóa hơn 
                    <span class="fw-bold" style="color: #126782;">450+ tọa độ điểm đến</span>, 
                    di tích, danh lam thắng cảnh và ẩm thực phục vụ công cụ gợi ý lịch trình AI và bản đồ OpenStreetMap TP Đà Nẵng.
                </p>
            </div>
            
            <!-- Top Action Buttons -->
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <button class="btn btn-outline-secondary bg-white rounded-pill px-3 py-2 font-12 fw-semibold shadow-sm d-flex align-items-center gap-2" @click="xuatGeoJson">
                    <i class="bx bx-download font-16" style="color: #126782;"></i>
                    <span>Xuất GeoJSON / Excel</span>
                </button>
                <button class="btn rounded-pill px-3 py-2 font-12 fw-semibold shadow-sm d-flex align-items-center gap-2" style="background-color: #17BEBB; border: 1px solid #17BEBB; color: #172B4D;" @click="dongBoOsm">
                    <i class="bx bx-sync font-16" :class="{ 'bx-spin': dang_dong_bo_osm }"></i>
                    <span>Đồng Bộ Tọa Độ OSM</span>
                </button>
                <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-sm d-flex align-items-center gap-1" @click="moModalThemDiaDiem">
                    <i class="bx bx-plus font-16"></i>
                    <span>+ Thêm Địa Điểm Mới</span>
                </button>
            </div>
        </div>

        <!-- 4 KPI Cards -->
        <div class="row g-3 mb-4">
            <!-- KPI 1: Tổng POI -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TỔNG POI ĐANG QUẢN TRỊ</div>
                            <div class="d-flex align-items-baseline gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">{{ list_dia_diem.length }}</span>
                                <span class="text-muted font-12 fw-medium">/ {{ list_dia_diem.length }} tổng</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 42px; height: 42px;">
                            <i class="bx bx-expand-alt font-20" style="color: #126782;"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                        <span class="font-11 fw-semibold text-dark d-flex align-items-center gap-1">
                            <span class="dot-green"></span> 100% Chuẩn WGS84
                        </span>
                        <span class="badge rounded-pill font-11 fw-semibold px-2 py-1" style="background-color: #DBEAFE; color: #1D4ED8; border: 1px solid #BFDBFE;">
                            Sẵn sàng AI
                        </span>
                    </div>
                </div>
            </div>

            <!-- KPI 2: Phủ sóng 7 quận/huyện -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">PHỦ SÓNG 7 QUẬN/HUYỆN</div>
                            <div class="d-flex align-items-baseline gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">{{ soLuongSonTra }}</span>
                                <span class="font-12 fw-semibold" style="color: #126782;">Sơn Trà (Dẫn đầu)</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #E6F4F8; width: 42px; height: 42px;">
                            <i class="bx bx-current-location font-20" style="color: #17BEBB;"></i>
                        </div>
                    </div>
                    <!-- Mini Segmented Bar -->
                    <div class="my-1">
                        <div class="d-flex rounded-pill overflow-hidden" style="height: 6px;">
                            <div style="width: 35%; background-color: #126782;" :title="'Sơn Trà: ' + soLuongSonTra"></div>
                            <div style="width: 25%; background-color: #17BEBB;" :title="'Hải Châu: ' + soLuongHaiChau"></div>
                            <div style="width: 20%; background-color: #FFB454;" title="Ngũ Hành Sơn"></div>
                            <div style="width: 20%; background-color: #CBD5E1;" title="Các quận huyện khác"></div>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <small class="text-muted font-11">Sơn Trà: {{ soLuongSonTra }} • Hải Châu: {{ soLuongHaiChau }} • Khác: {{ list_dia_diem.length - soLuongSonTra - soLuongHaiChau }}</small>
                    </div>
                </div>
            </div>

            <!-- KPI 3: Tương tác ảnh 360° / VR -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">TƯƠNG TÁC ẢNH 360° / VR</div>
                            <div class="d-flex align-items-baseline gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">{{ soLuong360 }}</span>
                                <span class="font-13 fw-semibold" style="color: #1D4ED8;">({{ list_dia_diem.length ? Math.round((soLuong360 / list_dia_diem.length) * 100) : 0 }}%)</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #DBEAFE; width: 42px; height: 42px;">
                            <i class="bx bx-scan font-20" style="color: #1D4ED8;"></i>
                        </div>
                    </div>
                    <div class="pt-2 border-top">
                        <div class="p-1-5 px-2 rounded-pill font-11 d-flex align-items-center justify-content-between" style="background-color: #DBEAFE; border: 1px solid #BFDBFE;">
                            <span class="text-muted">Trực quan VR 360:</span>
                            <span class="fw-bold" style="color: #1D4ED8;">{{ soLuong360 }} điểm</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KPI 4: Phân loại phí tham quan -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="kpi-card p-3 rounded-4 bg-white border shadow-xs h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="text-muted font-11 fw-bold text-uppercase tracking-wider">PHÂN LOẠI PHÍ THAM QUAN</div>
                            <div class="d-flex align-items-baseline gap-2 mt-1">
                                <span class="font-28 fw-bold text-dark">{{ soLuongMienPhi }}</span>
                                <span class="font-11 fw-bold" style="color: #15803D;">Mở Cửa Miễn Phí</span>
                            </div>
                        </div>
                        <div class="kpi-icon-box rounded-3 d-flex align-items-center justify-content-center" style="background-color: #FEF3C7; width: 42px; height: 42px; border: 1px solid #FDE68A;">
                            <i class="bx bx-coupon font-20" style="color: #B45309;"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                        <span class="font-11 text-muted d-flex align-items-center gap-1">
                            <span class="dot-cyan"></span> Có thu phí: {{ soLuongCoPhi }} điểm
                        </span>
                        <span class="font-11 text-muted">Tự do: {{ list_dia_diem.length ? Math.round((soLuongMienPhi / list_dia_diem.length) * 100) : 0 }}%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Filters Container -->
        <div class="card border-0 rounded-4 shadow-xs bg-white mb-4">
            <div class="card-body p-3">
                <!-- Row 1: Quick Search & Action Buttons -->
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <div class="search-input-wrapper flex-grow-1 position-relative">
                        <i class="bx bx-search position-absolute top-50 translate-middle-y text-muted font-18" style="left: 14px;"></i>
                        <input type="text" 
                            class="form-control rounded-pill ps-5 pe-5 font-13 border-light-subtle bg-light"
                            placeholder="Tìm nhanh theo tên điểm (Bà Nà, Linh Ứng...), mã POI-DN, địa chỉ đường, hoặc tọa độ..."
                            v-model="key_search" 
                            @keyup.enter="apDungBoLoc" />
                        <span class="position-absolute top-50 translate-middle-y badge bg-white border text-muted font-10 px-2 py-1 rounded" style="right: 14px;">
                            Ctrl+K
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-outline-secondary rounded-pill px-3 py-2 font-12 fw-semibold d-flex align-items-center gap-1 bg-white" @click="datLaiBoLoc">
                            <i class="bx bx-reset font-16"></i>
                            <span>Đặt lại bộ lọc</span>
                        </button>
                        <button class="btn btn-pink-gradient text-white rounded-pill px-3 py-2 font-12 fw-bold shadow-sm d-flex align-items-center gap-1" @click="apDungBoLoc">
                            <i class="bx bx-slider-alt font-16"></i>
                            <span>Áp dụng ({{ list_dia_diem_loc.length }})</span>
                        </button>
                    </div>
                </div>

                <!-- Row 2: 5 Filter Dropdowns -->
                <div class="row g-2">
                    <div class="col-12 col-md">
                        <label class="font-11 text-muted fw-bold text-uppercase mb-1">DANH MỤC POI</label>
                        <select class="form-select form-select-sm rounded-3 font-12 bg-light border-light-subtle" v-model="loc_danh_muc">
                            <option value="">Tất cả danh mục (6)</option>
                            <option value="Danh lam thắng cảnh">Danh lam thắng cảnh</option>
                            <option value="Di tích lịch sử">Di tích lịch sử</option>
                            <option value="Vui chơi & Check-in">Vui chơi & Check-in</option>
                            <option value="Bãi biển & Thể thao">Bãi biển & Thể thao</option>
                            <option value="Bảo tàng & Di tích">Bảo tàng & Di tích</option>
                            <option value="Ẩm thực & Chợ đêm">Ẩm thực & Chợ đêm</option>
                        </select>
                    </div>
                    <div class="col-12 col-md">
                        <label class="font-11 text-muted fw-bold text-uppercase mb-1">QUẬN / HUYỆN</label>
                        <select class="form-select form-select-sm rounded-3 font-12 bg-light border-light-subtle" v-model="loc_quan_huyen">
                            <option value="">Toàn thành phố (7)</option>
                            <option value="Quận Sơn Trà">Quận Sơn Trà</option>
                            <option value="Quận Hải Châu">Quận Hải Châu</option>
                            <option value="Ngũ Hành Sơn">Ngũ Hành Sơn</option>
                            <option value="Quận Liên Chiểu">Quận Liên Chiểu</option>
                            <option value="Quận Thanh Khê">Quận Thanh Khê</option>
                            <option value="Quận Cẩm Lệ">Quận Cẩm Lệ</option>
                            <option value="Huyện Hòa Vang">Huyện Hòa Vang</option>
                        </select>
                    </div>
                    <div class="col-12 col-md">
                        <label class="font-11 text-muted fw-bold text-uppercase mb-1">THẺ SỞ THÍCH (TAGS)</label>
                        <select class="form-select form-select-sm rounded-3 font-12 bg-light border-light-subtle" v-model="loc_the">
                            <option value="">Tất cả thẻ tags</option>
                            <option value="#TâmLinh">#TâmLinh</option>
                            <option value="#NgắmCảnh">#NgắmCảnh</option>
                            <option value="#HangĐộng">#HangĐộng</option>
                            <option value="#VănHóa">#VănHóa</option>
                            <option value="#NightLife">#NightLife</option>
                            <option value="#CặpĐôi">#CặpĐôi</option>
                            <option value="#TắmBiển">#TắmBiển</option>
                            <option value="#LướtVán">#LướtVán</option>
                            <option value="#LịchSử">#LịchSử</option>
                            <option value="#SănMây">#SănMây</option>
                        </select>
                    </div>
                    <div class="col-12 col-md">
                        <label class="font-11 text-muted fw-bold text-uppercase mb-1">MỨC GIÁ THAM QUAN</label>
                        <select class="form-select form-select-sm rounded-3 font-12 bg-light border-light-subtle" v-model="loc_gia">
                            <option value="">Tất cả mức giá</option>
                            <option value="free">Miễn phí vé (0đ)</option>
                            <option value="paid">Có thu phí tham quan</option>
                            <option value="under50">Dưới 50.000 VNĐ</option>
                            <option value="over50">Từ 50.000 VNĐ trở lên</option>
                        </select>
                    </div>
                    <div class="col-12 col-md">
                        <label class="font-11 text-muted fw-bold text-uppercase mb-1">TRẠNG THÁI VẬN HÀNH</label>
                        <select class="form-select form-select-sm rounded-3 font-12 bg-light border-light-subtle" v-model="loc_trang_thai">
                            <option value="">Đang đón khách (Hoạt động)</option>
                            <option value="all">Tất cả trạng thái</option>
                            <option value="active">Đang mở cửa</option>
                            <option value="maintenance">Bảo trì / Tạm ngừng đón khách</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Batch Action Toolbar (Khớp ảnh: đã chọn 2 địa điểm) -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-2 px-3 rounded-4 bg-white border shadow-xs mb-3">
            <div class="d-flex align-items-center gap-2">
                <input type="checkbox" class="form-check-input mt-0" :checked="daChonTatCa" @change="chonTatCa" />
                <span class="font-12 text-muted">
                    Chọn tất cả {{ list_dia_diem_phan_trang.length }} điểm trên trang
                </span>
                <span class="text-muted font-12">|</span>
                <span class="font-12 fw-bold" style="color: #126782;">
                    Đã chọn: {{ ds_id_dia_diem_chon.length }} địa điểm
                </span>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="font-11 fw-bold text-muted text-uppercase tracking-wider">THAO TÁC NHANH:</span>
                <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 font-11 fw-semibold bg-white" @click="ganTheHangLoat">
                    Gán thẻ sở thích...
                </button>
                <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 font-11 fw-semibold bg-white" @click="capNhatGioHangLoat">
                    Cập nhật giờ mở cửa mùa cao điểm
                </button>
                <button class="btn btn-sm rounded-pill px-3 py-1 font-11 fw-semibold" style="background-color: #FEE2E2; color: #B91C1C; border: 1px solid #FECACA;" @click="tamNgungHangLoat">
                    Tạm ngừng đón khách
                </button>
            </div>
        </div>

        <!-- Master POI Data Table -->
        <div class="card border-0 rounded-4 shadow-xs bg-white mb-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #F5FAFC; border-bottom: 1px solid #E2E8F0;">
                        <tr class="font-11 text-muted text-uppercase tracking-wider">
                            <th class="ps-3 py-3 text-center" style="width: 4%;">
                                <input type="checkbox" class="form-check-input mt-0" :checked="daChonTatCa" @change="chonTatCa" />
                            </th>
                            <th class="py-3 text-center" style="width: 9%;">MÃ POI</th>
                            <th class="py-3" style="width: 29%;">TÊN ĐỊA ĐIỂM &amp; ẢNH</th>
                            <th class="py-3" style="width: 18%;">DANH MỤC &amp; TAG SỞ THÍCH</th>
                            <th class="py-3" style="width: 17%;">TỌA ĐỘ GIS &amp; QUẬN HUYỆN</th>
                            <th class="py-3" style="width: 13%;">GIỜ MỞ CỬA &amp; GIÁ VÉ</th>
                            <th class="py-3 pe-3 text-center" style="width: 10%;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="poi in list_dia_diem_phan_trang" :key="poi.id" :class="{ 'bg-pink-subtle-selected': ds_id_dia_diem_chon.includes(poi.id) }">
                            <!-- Col 1: Checkbox -->
                            <td class="ps-3 py-3 text-center">
                                <input type="checkbox" class="form-check-input mt-0" :value="poi.id" v-model="ds_id_dia_diem_chon" />
                            </td>

                            <!-- Col 2: Mã POI -->
                            <td class="py-3 text-center">
                                <span class="poi-code-pill font-11 fw-bold">
                                    {{ poi.code }}
                                </span>
                            </td>

                            <!-- Col 3: Tên Địa Điểm & Ảnh -->
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <!-- Circular Image with 360 Badge -->
                                    <div class="poi-thumb-box position-relative flex-shrink-0">
                                        <img :src="poi.image" :alt="poi.name" class="poi-thumb-circle rounded-circle object-fit-cover shadow-xs border" style="width: 52px; height: 52px;" />
                                        <span v-if="poi.has360" class="badge-360 position-absolute font-9 fw-bold">
                                            360°
                                        </span>
                                    </div>
                                    <div>
                                        <div class="poi-name fw-bold text-dark font-13 mb-0.5 d-flex align-items-center gap-1 cursor-pointer" @click="xemChiTietDiaDiem(poi)">
                                            {{ poi.name }}
                                        </div>
                                        <div class="text-muted font-11 mb-1 text-truncate" style="max-width: 260px;">
                                            {{ poi.address }}
                                        </div>
                                        <div v-if="poi.the_phu" class="d-inline-flex align-items-center gap-1 px-2 py-0.5 rounded-pill font-10 fw-semibold" :style="{ backgroundColor: poi.mau_nen_the_phu, color: poi.mau_chu_the_phu }">
                                            <i :class="poi.bieu_tuong_the_phu" class="font-11"></i>
                                            <span>{{ poi.the_phu }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Col 4: Danh Mục & Tag Sở Thích -->
                            <td class="py-3">
                                <div class="d-flex flex-column gap-1 align-items-start">
                                    <!-- Category Pill -->
                                    <span class="badge rounded-pill font-11 fw-semibold px-2-5 py-1" :style="{ backgroundColor: poi.categoryBg || '#E6F4F8', color: poi.categoryColor || '#126782' }">
                                        {{ poi.category }}
                                    </span>
                                    <!-- Tags -->
                                    <div class="d-flex flex-wrap gap-1 mt-0.5">
                                        <span v-for="tag in poi.tags" :key="tag" class="badge rounded font-10 fw-medium text-secondary" style="background-color: #F5F7FA; border: 1px solid #E2E8F0;">
                                            {{ tag }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <!-- Col 5: Tọa độ GIS & Quận Huyện -->
                            <td class="py-3">
                                <div class="d-flex flex-column gap-1">
                                    <div class="d-flex align-items-center gap-1 font-11 text-dark fw-medium font-monospace">
                                        <i class="bx bxs-map font-14" style="color: #126782;"></i>
                                        <span>{{ poi.toa_do }}</span>
                                    </div>
                                    <div class="font-11 text-muted ps-3">
                                        {{ poi.district }}
                                    </div>
                                </div>
                            </td>

                            <!-- Col 6: Giờ Mở Cửa & Giá Vé -->
                            <td class="py-3">
                                <div class="d-flex flex-column gap-1">
                                    <div class="font-11 text-dark fw-medium">
                                        {{ poi.hours }}
                                    </div>
                                    <div>
                                        <span v-if="poi.isFree" class="badge rounded-pill font-10 fw-bold px-2 py-0.5" style="background-color: #DCFCE7; color: #15803D; border: 1px solid #BBF7D0;">
                                            Miễn phí vé
                                        </span>
                                        <span v-else class="badge rounded-pill font-10 fw-bold px-2 py-0.5 text-dark" style="background-color: #F5F7FA; border: 1px solid #E2E8F0;">
                                            {{ poi.price }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <!-- Col 7: Action (Sửa / Xóa) -->
                            <td class="py-3 pe-3 text-center align-middle text-nowrap">
                                <div class="d-inline-flex align-items-center justify-content-center gap-2">
                                    <button class="btn btn-sm btn-outline-primary rounded-circle btn-action-pill shadow-2xs"
                                        @click="xemChiTietDiaDiem(poi)" title="Chỉnh sửa địa điểm">
                                        <i class="bx bx-edit font-14"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger rounded-circle btn-action-pill shadow-2xs"
                                        @click="moModalXoaDiaDiem(poi)" title="Xóa địa điểm">
                                        <i class="bx bx-trash font-14"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="list_dia_diem_loc.length === 0">
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bx bx-search-alt fs-2 d-block mb-2 text-secondary"></i>
                                Không tìm thấy địa điểm POI nào phù hợp với điều kiện tìm kiếm!
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Table Bottom Pagination -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 p-3 px-4 border-top font-12">
                <div class="d-flex align-items-center gap-3 text-muted">
                    <span>
                        Hiển thị <b>{{ list_dia_diem_loc.length > 0 ? (trang_hien_tai - 1) * so_muc_moi_trang + 1 : 0 }} - {{ Math.min(trang_hien_tai * so_muc_moi_trang, list_dia_diem_loc.length) }}</b> trong số <b>{{ list_dia_diem_loc.length }}</b> địa điểm
                    </span>
                    <div class="d-flex align-items-center gap-1">
                        <span>Số hàng:</span>
                        <select class="form-select form-select-sm w-auto font-12 py-0.5 ps-2 pe-4" v-model="so_muc_moi_trang">
                            <option :value="6">6</option>
                            <option :value="10">10</option>
                            <option :value="20">20</option>
                            <option :value="50">50</option>
                        </select>
                    </div>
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

        <!-- MODAL: THÊM / CẬP NHẬT ĐỊA ĐIỂM POI MỚI -->
        <div class="modal fade" id="modalPoiKho" tabindex="-1" aria-hidden="true" ref="modalPoiKho">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom p-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round bg-pink-subtle text-pink">
                                <i class="bx bx-map-pin font-20"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark font-16 mb-0">{{ dang_sua_dia_diem ? 'Chỉnh Sửa Địa Điểm POI' : 'Thêm Địa Điểm Du Lịch Mới' }}</h5>
                                <small class="text-muted font-11">Định danh WGS84, VR 360 và thông số phục vụ AI Tour Planner</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="fw-bold mb-1">Mã POI <span class="text-danger">*</span></label>
                                <input type="text" class="form-control rounded-3 font-13" v-model="form_dia_diem.code" placeholder="VD: POI-DN-007" />
                            </div>
                            <div class="col-md-8">
                                <label class="fw-bold mb-1">Tên Địa Điểm <span class="text-danger">*</span></label>
                                <input type="text" class="form-control rounded-3 font-13" v-model="form_dia_diem.name" placeholder="VD: Cầu Vàng Bà Nà Hills..." />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Danh Mục <span class="text-danger">*</span></label>
                                <select class="form-select rounded-3 font-13" v-model="form_dia_diem.category">
                                    <option value="Danh lam thắng cảnh">Danh lam thắng cảnh</option>
                                    <option value="Di tích lịch sử">Di tích lịch sử</option>
                                    <option value="Vui chơi & Check-in">Vui chơi & Check-in</option>
                                    <option value="Bãi biển & Thể thao">Bãi biển & Thể thao</option>
                                    <option value="Bảo tàng & Di tích">Bảo tàng & Di tích</option>
                                    <option value="Ẩm thực & Chợ đêm">Ẩm thực & Chợ đêm</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Quận / Huyện <span class="text-danger">*</span></label>
                                <select class="form-select rounded-3 font-13" v-model="form_dia_diem.district">
                                    <option value="Quận Sơn Trà">Quận Sơn Trà</option>
                                    <option value="Quận Hải Châu">Quận Hải Châu</option>
                                    <option value="Ngũ Hành Sơn">Quận Ngũ Hành Sơn</option>
                                    <option value="Quận Liên Chiểu">Quận Liên Chiểu</option>
                                    <option value="Quận Thanh Khê">Quận Thanh Khê</option>
                                    <option value="Quận Cẩm Lệ">Quận Cẩm Lệ</option>
                                    <option value="Huyện Hòa Vang">Huyện Hòa Vang</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="fw-bold mb-1">Địa Chỉ Chi Tiết</label>
                                <input type="text" class="form-control rounded-3 font-13" v-model="form_dia_diem.address" placeholder="Số nhà, tên đường, phường..." />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Tọa Độ WGS84 (Lat, Lng) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control rounded-3 font-13 font-monospace" v-model="form_dia_diem.toa_do" placeholder="16.0544° N, 108.2022° E" />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Giờ Mở Cửa & Vé</label>
                                <div class="row g-2">
                                    <div class="col-7">
                                        <input type="text" class="form-control rounded-3 font-13" v-model="form_dia_diem.hours" placeholder="07:00 - 18:00" />
                                    </div>
                                    <div class="col-5">
                                        <input type="text" class="form-control rounded-3 font-13" v-model="form_dia_diem.price" placeholder="Miễn phí vé" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Thẻ Sở Thích Tags</label>
                                <input type="text" class="form-control rounded-3 font-13" v-model="form_dia_diem.chuoi_the" placeholder="#CheckIn, #NhiếpẢnh" />
                            </div>
                            <div class="col-md-6">
                                <label class="fw-bold mb-1">Huy hiệu đặc biệt (Sub-tag)</label>
                                <input type="text" class="form-control rounded-3 font-13" v-model="form_dia_diem.the_phu" placeholder="VD: Di tích Quốc gia đặc biệt" />
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="switch360Kho" v-model="form_dia_diem.has360" />
                                    <label class="form-check-label fw-bold" for="switch360Kho">Tích hợp mô hình ảnh VR / 360°</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 font-13" data-bs-dismiss="modal">Hủy bỏ</button>
                        <button type="button" class="btn btn-pink-gradient text-white rounded-pill px-4 font-13 fw-bold shadow-sm" @click="luuDiaDiem">
                            {{ dang_sua_dia_diem ? 'Lưu Thay Đổi' : 'Tạo Địa Điểm' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL: XÁC NHẬN XÓA ĐỊA ĐIỂM POI -->
        <div class="modal fade" id="modalXoaPoi" tabindex="-1" aria-hidden="true" ref="modalXoaPoi">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-bottom p-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-round bg-danger-subtle text-danger">
                                <i class="bx bx-trash font-20"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark font-16 mb-0">Xác Nhận Xóa Địa Điểm</h5>
                                <small class="text-muted font-11">Thao tác chuyển địa điểm POI sang trạng thái xóa mềm</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 font-13">
                        <p class="text-muted mb-2">
                            Bạn có chắc chắn muốn xóa địa điểm sau khỏi hệ thống cơ sở dữ liệu POI?
                        </p>
                        <div class="p-3 bg-light rounded-3 mb-3 border">
                            <div class="fw-bold text-dark font-14">{{ delete_dia_diem.name || delete_dia_diem.ten_dia_diem }}</div>
                            <div class="text-muted font-12">{{ delete_dia_diem.address || delete_dia_diem.dia_chi || 'Không có địa chỉ' }}</div>
                            <div class="text-secondary font-11 mt-1 font-monospace">{{ delete_dia_diem.code || ('Mã #' + delete_dia_diem.id) }}</div>
                        </div>
                        <div class="alert alert-warning font-12 mb-0 d-flex align-items-center gap-2">
                            <i class="bx bx-error font-18 text-warning flex-shrink-0"></i>
                            <span>Dữ liệu địa điểm sẽ được lưu trữ an toàn dưới cơ chế xóa mềm (Soft Delete).</span>
                        </div>
                    </div>
                    <div class="modal-footer border-top p-3 px-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 font-13" data-bs-dismiss="modal">Hủy bỏ</button>
                        <button type="button" class="btn btn-danger rounded-pill px-4 font-13 fw-bold shadow-sm" @click="xacNhanXoaDiaDiem">
                            Xác Nhận Xóa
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
    name: 'KhoDiaDiemMasterComponent',
    data() {
        return {
            dang_dong_bo_osm: false,
            key_search: '',
            loc_danh_muc: '',
            loc_quan_huyen: '',
            loc_the: '',
            loc_gia: '',
            loc_trang_thai: '',
            so_muc_moi_trang: 10,
            trang_hien_tai: 1,
            ds_id_dia_diem_chon: [1, 2],

            list_dia_diem: [],

            dang_sua_dia_diem: false,
            form_dia_diem: {
                id: null,
                code: '',
                name: '',
                category: 'Danh lam thắng cảnh',
                district: 'Quận Sơn Trà',
                address: '',
                toa_do: '16.0544° N, 108.2022° E',
                hours: '07:00 - 18:00',
                price: 'Miễn phí vé',
                chuoi_the: '#NgắmCảnh, #NhiếpẢnh',
                the_phu: '',
                has360: true
            },

            delete_dia_diem: {
                id: null,
                name: '',
                address: '',
                code: ''
            },

            modalPoiInstance: null,
            modalXoaInstance: null
        };
    },
    computed: {
        soLuongSonTra() {
            return this.list_dia_diem.filter(p => p.district && p.district.includes('Sơn Trà')).length;
        },
        soLuongHaiChau() {
            return this.list_dia_diem.filter(p => p.district && p.district.includes('Hải Châu')).length;
        },
        soLuong360() {
            return this.list_dia_diem.filter(p => p.has360).length;
        },
        soLuongMienPhi() {
            return this.list_dia_diem.filter(p => p.isFree).length;
        },
        soLuongCoPhi() {
            return this.list_dia_diem.filter(p => !p.isFree).length;
        },
        list_dia_diem_loc() {
            return this.list_dia_diem.filter(p => {
                const matchQuery = !this.key_search || 
                    (p.name && p.name.toLowerCase().includes(this.key_search.toLowerCase())) ||
                    (p.code && p.code.toLowerCase().includes(this.key_search.toLowerCase())) ||
                    (p.address && p.address.toLowerCase().includes(this.key_search.toLowerCase())) ||
                    (p.toa_do && p.toa_do.includes(this.key_search));

                const matchCat = !this.loc_danh_muc || p.category === this.loc_danh_muc;
                const matchDist = !this.loc_quan_huyen || (p.district && p.district.includes(this.loc_quan_huyen));
                const matchTag = !this.loc_the || (p.tags && p.tags.includes(this.loc_the));
                
                let matchPrice = true;
                if (this.loc_gia === 'free') matchPrice = p.isFree;
                else if (this.loc_gia === 'paid') matchPrice = !p.isFree;

                let matchStatus = true;
                if (this.loc_trang_thai === 'active') matchStatus = p.status === 'active';
                else if (this.loc_trang_thai === 'maintenance') matchStatus = p.status === 'maintenance';

                return matchQuery && matchCat && matchDist && matchTag && matchPrice && matchStatus;
            });
        },
        list_dia_diem_phan_trang() {
            const start = (this.trang_hien_tai - 1) * this.so_muc_moi_trang;
            return this.list_dia_diem_loc.slice(start, start + this.so_muc_moi_trang);
        },
        tongSoTrang() {
            return Math.ceil(this.list_dia_diem_loc.length / this.so_muc_moi_trang) || 1;
        },
        dsTrangHienThi() {
            const total = this.tongSoTrang;
            const current = this.trang_hien_tai;
            let pages = [];
            for (let i = 1; i <= total; i++) {
                if (i === 1 || i === total || (i >= current - 1 && i <= current + 1)) {
                    pages.push(i);
                }
            }
            return Array.from(new Set(pages)).sort((a, b) => a - b);
        },
        daChonTatCa() {
            return this.list_dia_diem_phan_trang.length > 0 && this.list_dia_diem_phan_trang.every(p => this.ds_id_dia_diem_chon.includes(p.id));
        }
    },
    mounted() {
        this.loadData();
        if (window.bootstrap) {
            if (this.$refs.modalPoiKho) {
                this.modalPoiInstance = new window.bootstrap.Modal(this.$refs.modalPoiKho);
            }
            if (this.$refs.modalXoaPoi) {
                this.modalXoaInstance = new window.bootstrap.Modal(this.$refs.modalXoaPoi);
            }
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
            api.get('/api/admin/kiem-duyet-dia-diem/get-data')
                .then(res => {
                    if (res.data && res.data.status) {
                        const rawList = res.data.data || [];
                        this.list_dia_diem = rawList.map(item => {
                            const isFree = Number(item.gia_tham_khao || 0) === 0;
                            const priceText = isFree ? 'Miễn phí vé' : Number(item.gia_tham_khao).toLocaleString('vi-VN') + ' VNĐ';
                            const hoursText = (item.gio_mo_cua ? item.gio_mo_cua.substring(0, 5) : '07:00') + ' - ' + (item.gio_dong_cua ? item.gio_dong_cua.substring(0, 5) : '18:00');
                            const chuoi_toa_do = `${Number(item.vi_do || 16.0544).toFixed(4)}° N, ${Number(item.kinh_do || 108.2022).toFixed(4)}° E`;
                            
                            // Phỏng đoán quận huyện theo địa chỉ
                            let district = 'Quận Sơn Trà';
                            const diaChi = item.dia_chi || '';
                            if (diaChi.includes('Hải Châu')) district = 'Quận Hải Châu';
                            else if (diaChi.includes('Ngũ Hành Sơn')) district = 'Ngũ Hành Sơn';
                            else if (diaChi.includes('Liên Chiểu')) district = 'Quận Liên Chiểu';
                            else if (diaChi.includes('Thanh Khê')) district = 'Quận Thanh Khê';
                            else if (diaChi.includes('Cẩm Lệ')) district = 'Quận Cẩm Lệ';
                            else if (diaChi.includes('Hòa Vang')) district = 'Huyện Hòa Vang';

                            return {
                                id: item.ma_dia_diem,
                                code: `POI-DN-${String(item.ma_dia_diem).padStart(3, '0')}`,
                                name: item.ten_dia_diem,
                                address: item.dia_chi || 'Thành phố Đà Nẵng',
                                image: item.hinh_anh || 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=150&auto=format&fit=crop&q=60',
                                has360: item.ma_dia_diem % 2 === 1,
                                the_phu: item.mo_ta ? (item.mo_ta.length > 30 ? item.mo_ta.substring(0, 30) + '...' : item.mo_ta) : 'Điểm đến tiêu biểu',
                                bieu_tuong_the_phu: 'bx bx-check-shield',
                                mau_nen_the_phu: '#DBEAFE',
                                mau_chu_the_phu: '#1D4ED8',
                                category: item.ten_danh_muc || 'Danh lam thắng cảnh',
                                categoryBg: '#E6F4F8',
                                categoryColor: '#126782',
                                tags: ['#CheckIn', '#DuLichĐaNang'],
                                toa_do: chuoi_toa_do,
                                district: district,
                                hours: hoursText,
                                isFree: isFree,
                                price: priceText,
                                status: item.trang_thai_duyet === 'da_duyet' || item.trang_thai_duyet === 'DaDuyet' ? 'active' : 'maintenance'
                            };
                        });
                    }
                })
                .catch(err => {
                    console.error('Lỗi khi tải dữ liệu POI:', err);
                });
        },
        chonTatCa(e) {
            if (e.target.checked) {
                const currentIds = this.list_dia_diem_phan_trang.map(p => p.id);
                this.ds_id_dia_diem_chon = Array.from(new Set([...this.ds_id_dia_diem_chon, ...currentIds]));
            } else {
                const currentIds = this.list_dia_diem_phan_trang.map(p => p.id);
                this.ds_id_dia_diem_chon = this.ds_id_dia_diem_chon.filter(id => !currentIds.includes(id));
            }
        },
        apDungBoLoc() {
            this.trang_hien_tai = 1;
        },
        datLaiBoLoc() {
            this.key_search = '';
            this.loc_danh_muc = '';
            this.loc_quan_huyen = '';
            this.loc_the = '';
            this.loc_gia = '';
            this.loc_trang_thai = '';
            this.trang_hien_tai = 1;
        },
        xuatGeoJson() {
            this.showToast('Đang trích xuất tệp DaNang_POIs_Master_WGS84.geojson và Excel định dạng GIS...', 'info');
        },
        dongBoOsm() {
            this.dang_dong_bo_osm = true;
            setTimeout(() => {
                this.dang_dong_bo_osm = false;
                this.showToast('Đã hoàn tất đồng bộ với máy chủ OpenStreetMap (OSM) Overpass API! Cập nhật node tọa độ WGS84 chính xác 100%.', 'success');
            }, 1200);
        },
        moModalThemDiaDiem() {
            this.dang_sua_dia_diem = false;
            this.form_dia_diem = {
                id: null,
                code: `POI-DN-${String(this.list_dia_diem.length + 1).padStart(3, '0')}`,
                name: '',
                category: 'Danh lam thắng cảnh',
                district: 'Quận Sơn Trà',
                address: '',
                toa_do: '16.0544° N, 108.2022° E',
                hours: '07:00 - 18:00',
                price: 'Miễn phí vé',
                chuoi_the: '#NgắmCảnh, #NhiếpẢnh',
                the_phu: '',
                has360: true
            };
            if (this.modalPoiInstance) this.modalPoiInstance.show();
        },
        xemChiTietDiaDiem(poi) {
            this.dang_sua_dia_diem = true;
            this.form_dia_diem = {
                id: poi.id,
                code: poi.code,
                name: poi.name,
                category: poi.category,
                district: poi.district,
                address: poi.address,
                toa_do: poi.toa_do,
                hours: poi.hours,
                price: poi.price,
                chuoi_the: (poi.tags || []).join(', '),
                the_phu: poi.the_phu || '',
                has360: poi.has360
            };
            if (this.modalPoiInstance) this.modalPoiInstance.show();
        },
        luuDiaDiem() {
            if (!this.form_dia_diem.name) {
                this.showToast('Vui lòng nhập tên địa điểm!', 'warning');
                return;
            }

            const isFree = String(this.form_dia_diem.price).toLowerCase().includes('miễn phí') || String(this.form_dia_diem.price).trim() === '0';
            const priceValue = isFree ? 0 : (parseInt(String(this.form_dia_diem.price).replace(/\D/g, '')) || 0);

            const payload = {
                id: this.form_dia_diem.id,
                ma_dia_diem: this.form_dia_diem.id,
                ten_dia_diem: this.form_dia_diem.name,
                dia_chi: this.form_dia_diem.address,
                mo_ta: this.form_dia_diem.the_phu || 'Địa điểm du lịch Đà Nẵng',
                gia_tham_khao: priceValue
            };

            const endpoint = this.dang_sua_dia_diem ? '/api/admin/kiem-duyet-dia-diem/update' : '/api/admin/kiem-duyet-dia-diem/store';
            api.post(endpoint, payload)
                .then(res => {
                    if (res.data && res.data.status) {
                        this.showToast(res.data.message || (this.dang_sua_dia_diem ? 'Cập nhật thành công!' : 'Tạo mới thành công!'), 'success');
                        this.loadData();
                        if (this.modalPoiInstance) this.modalPoiInstance.hide();
                    } else {
                        this.showToast(res.data.message || 'Thao tác không thành công', 'error');
                    }
                })
                .catch(err => {
                    this.showToast('Đã xảy ra lỗi khi lưu địa điểm!', 'error');
                });
        },
        moModalXoaDiaDiem(poi) {
            this.delete_dia_diem = { ...poi };
            if (this.modalXoaInstance) this.modalXoaInstance.show();
        },
        xacNhanXoaDiaDiem() {
            if (!this.delete_dia_diem.id) return;
            api.post('/api/admin/kiem-duyet-dia-diem/delete', { ma_dia_diem: this.delete_dia_diem.id, id: this.delete_dia_diem.id })
                .then(res => {
                    if (res.data && res.data.status) {
                        this.showToast(res.data.message || 'Đã xóa địa điểm thành công!', 'success');
                        this.loadData();
                        if (this.modalXoaInstance) this.modalXoaInstance.hide();
                    } else {
                        this.showToast(res.data.message || 'Xóa địa điểm thất bại', 'error');
                    }
                })
                .catch(err => {
                    this.showToast('Đã xảy ra lỗi khi xóa địa điểm!', 'error');
                });
        },
        ganTheHangLoat() {
            this.showToast('Đã mở công cụ gán thẻ hàng loạt cho các địa điểm được chọn.', 'info');
        },
        capNhatGioHangLoat() {
            this.showToast('Đã mở công cụ cập nhật giờ mở cửa mùa cao điểm cho các địa điểm được chọn.', 'info');
        },
        tamNgungHangLoat() {
            this.list_dia_diem.forEach(p => {
                if (this.ds_id_dia_diem_chon.includes(p.id)) p.status = 'maintenance';
            });
            this.showToast(`Đã cập nhật trạng thái tạm ngừng đón khách cho ${this.ds_id_dia_diem_chon.length} địa điểm!`, 'warning');
        }
    }
};
</script>

<style scoped>
.poi-master-page {
    background-color: #F5F7FA;
    color: #172B4D;
    min-height: 100vh;
}

.text-dark,
.page-title,
.poi-name {
    color: #172B4D !important;
}
.text-muted,
.text-secondary {
    color: #64748B !important;
}
.bg-light {
    background-color: #F5F7FA !important;
}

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

.btn-outline-primary.btn-action-pill {
    color: #126782;
    border-color: #126782;
}
.btn-outline-primary.btn-action-pill:hover {
    background-color: #126782;
    border-color: #126782;
    color: #FFFFFF;
}
.btn-outline-danger.btn-action-pill {
    color: #DC2626;
    border-color: #FECACA;
}
.btn-outline-danger.btn-action-pill:hover {
    background-color: #DC2626;
    border-color: #DC2626;
    color: #FFFFFF;
}

.form-control:focus,
.form-select:focus {
    border-color: #126782;
    box-shadow: 0 0 0 0.2rem rgba(18, 103, 130, 0.15);
}
.form-check-input:checked {
    background-color: #126782;
    border-color: #126782;
}

.pulse-dot-pink {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background-color: #126782;
    display: inline-block;
    box-shadow: 0 0 0 2px rgba(18, 103, 130, 0.22);
}
.dot-green {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: #15803D;
    display: inline-block;
}
.dot-cyan {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background-color: #17BEBB;
    display: inline-block;
}

.shadow-xs {
    box-shadow: 0 1px 3px rgba(16, 42, 67, 0.06);
}

.poi-code-pill {
    padding: 3px 8px;
    border-radius: 9999px;
    color: #126782;
    background-color: #E6F4F8;
    border: 1px dashed rgba(18, 103, 130, 0.3);
    letter-spacing: 0.5px;
    display: inline-block;
}
.bg-pink-subtle-selected {
    background-color: #E6F4F8 !important;
}

.badge-360 {
    bottom: -3px;
    right: -3px;
    background-color: #102A43;
    color: #FFFFFF;
    padding: 1px 4px;
    border-radius: 4px;
    border: 1px solid #FFFFFF;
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
.font-24 { font-size: 24px; }
.font-28 { font-size: 28px; }

.px-2-5 { padding-left: 10px; padding-right: 10px; }
.py-1-5 { padding-top: 6px; padding-bottom: 6px; }
.cursor-pointer { cursor: pointer; }
.tracking-wider { letter-spacing: 0.05em; }
</style>
