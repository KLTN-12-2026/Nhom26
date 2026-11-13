<template>
    <div class="danang-landing-wrapper client-landing-page">
        <!-- 1. HEADER / NAVBAR -->
        <header class="landing-header-bar">
            <div class="landing-nav-container">
                <!-- Left: Brand Logo -->
                <router-link to="/" class="nav-brand">
                    <div class="brand-icon-box">
                        <i class="bx bxs-paper-plane"></i>
                    </div>
                    <div class="brand-text">
                        <span class="brand-title">Da Nang <span class="highlight-pink">Smart Trip Planner</span></span>
                    </div>
                </router-link>

                <!-- Center: Navigation Menu -->
                <nav class="nav-menu d-none d-xl-flex">
                    <router-link to="/" class="nav-link-item active">
                        <i class="bx bx-home-alt"></i>
                        <span>Trang chủ</span>
                    </router-link>
                    <router-link to="/client/ai-travel-planner" class="nav-link-item">
                        <i class="bx bx-bot"></i>
                        <span>Lịch trình AI</span>
                        <span class="badge-mini-hot">Mới</span>
                    </router-link>
                    <a href="#kham-pha-dia-diem" class="nav-link-item">
                        <i class="bx bx-compass"></i>
                        <span>Điểm đến</span>
                    </a>
                    <a href="#danh-muc-tour" class="nav-link-item">
                        <i class="bx bx-map-pin"></i>
                        <span>Tour & Trải nghiệm</span>
                    </a>
                    <a href="#video-danang" class="nav-link-item">
                        <i class="bx bx-play-circle"></i>
                        <span>Video Đà Nẵng</span>
                    </a>
                    <a href="#ho-tro" class="nav-link-item" @click.prevent="openSupportModal">
                        <i class="bx bx-headphone"></i>
                        <span>Hỗ trợ 24/7</span>
                    </a>
                </nav>

                <!-- Right: CTA & User Profile -->
                <div class="nav-actions">
                    <router-link to="/client/ai-travel-planner" class="btn-create-itinerary-header">
                        <i class="bx bx-sparkles me-1 font-18"></i>
                        <span>Lập lịch trình ngay</span>
                    </router-link>

                    <router-link to="/login" class="btn-user-avatar" title="Đăng nhập tài khoản">
                        <i class="bx bx-user font-20"></i>
                    </router-link>
                </div>
            </div>
        </header>

        <!-- 2. HERO POSTER SECTION (THEO ĐÚNG MẪU HÌNH 2) -->
        <section class="landing-hero-poster">
            <div class="hero-poster-bg"></div>
            <div class="hero-poster-overlay"></div>

            <div class="landing-content-container hero-poster-content">
                <!-- Top Badge Pill -->
                <div class="hero-poster-badge">
                    <span class="sparkle-icon">✨</span>
                    <span class="badge-text">BƯỚC ĐỘT PHÁ CÔNG NGHỆ DU LỊCH ĐÀ NẴNG</span>
                </div>

                <!-- Main Hero Headings -->
                <h1 class="hero-poster-title">
                    KHÁM PHÁ ĐIỂM ĐẾN<br />
                    <span class="highlight-hero-text">TUYỆT VỜI & TẬN HƯỞNG</span>
                </h1>

                <p class="hero-poster-subtitle">
                    Lên kế hoạch cho chuyến đi mơ ước của bạn tại Đà Nẵng với sự trợ giúp hoàn hảo từ Da Nang Smart Trip Planner.
                </p>

                <!-- 2 Action Buttons -->
                <div class="hero-poster-buttons">
                    <button type="button" class="btn-poster-primary" @click="goToAiPlanner">
                        Bắt đầu hành trình
                    </button>
                    <a href="#kham-pha-dia-diem" class="btn-poster-secondary">
                        Khám phá ngay
                    </a>
                </div>

                <!-- Floating Glassmorphic Search / Capsule Bar -->
                <div class="hero-capsule-bar">
                    <!-- Field 1: Điểm đến -->
                    <div class="capsule-field">
                        <div class="capsule-icon">
                            <i class="bx bx-map-pin"></i>
                        </div>
                        <div class="capsule-info">
                            <span class="capsule-label">ĐIỂM ĐẾN</span>
                            <span class="capsule-value">Đà Nẵng</span>
                        </div>
                    </div>

                    <div class="capsule-divider"></div>

                    <!-- Field 2: Ngân sách -->
                    <div class="capsule-field">
                        <div class="capsule-icon">
                            <i class="bx bx-wallet"></i>
                        </div>
                        <div class="capsule-info">
                            <span class="capsule-label">NGÂN SÁCH</span>
                            <select class="capsule-select" v-model="plannerForm.budget">
                                <option value="Tiết kiệm (Dưới 3tr/người)">Tiết kiệm (&lt; 3.000.000đ)</option>
                                <option value="Tiêu chuẩn (3tr - 5tr/người)">Tiêu chuẩn (3.000.000đ - 5.000.000đ)</option>
                                <option value="Cao cấp (5tr - 10tr/người)">Cao cấp (5.000.000đ - 10.000.000đ)</option>
                                <option value="VIP Thượng lưu (> 10tr/người)">VIP Thượng lưu (&gt; 10.000.000đ)</option>
                            </select>
                        </div>
                        <span class="capsule-unit">VNĐ</span>
                    </div>

                    <div class="capsule-divider"></div>

                    <!-- Field 3: Số khách & Thời gian -->
                    <div class="capsule-field">
                        <div class="capsule-icon">
                            <i class="bx bx-group"></i>
                        </div>
                        <div class="capsule-info">
                            <span class="capsule-label">SỐ KHÁCH / THỜI GIAN</span>
                            <select class="capsule-select" v-model="plannerForm.duration">
                                <option value="1 Ngày">1 Ngày · 1 khách</option>
                                <option value="2 Ngày 1 Đêm">2N1Đ · 2 khách</option>
                                <option value="3 Ngày 2 Đêm">3N2Đ · Gia đình / Cặp đôi</option>
                                <option value="4 Ngày 3 Đêm">4N3Đ · Nhóm bạn</option>
                                <option value="5 Ngày 4 Đêm">5N4Đ · Nghỉ dưỡng</option>
                            </select>
                        </div>
                    </div>

                    <!-- Action Search Button -->
                    <button type="button" class="btn-capsule-search" @click="handleCapsuleSearch" title="Khám phá và Lập lịch trình ngay">
                        <i class="bx bx-search font-20"></i>
                    </button>
                </div>

                <!-- Suggestion Pill & Quick Stats Underneath Capsule -->
                <div class="hero-under-capsule-flex">
                    <div class="hero-suggestion-box" @click="selectPopularSuggestion('Đà Nẵng')">
                        <span class="suggestion-tag">GỢI Ý ĐIỂM ĐẾN PHỔ BIẾN</span>
                        <div class="suggestion-item">
                            <div class="suggestion-mini-icon">
                                <i class="bx bx-water"></i>
                            </div>
                            <div class="suggestion-text">
                                <strong>Đà Nẵng</strong>
                                <span>Thành phố của những cây cầu &amp; bãi biển quyến rũ</span>
                            </div>
                        </div>
                    </div>

                    <div class="hero-stats-capsules">
                        <div class="stat-pill">
                            <span class="stat-num">{{ stats.so_du_khach || '150K+' }}</span>
                            <span class="stat-lbl">DU KHÁCH</span>
                        </div>
                        <div class="stat-pill">
                            <span class="stat-num">4.9 ★</span>
                            <span class="stat-lbl">ĐÁNH GIÁ</span>
                        </div>
                        <div class="stat-pill">
                            <span class="stat-num">{{ stats.so_dia_diem || 10 }}+</span>
                            <span class="stat-lbl">ĐIỂM ĐẾN</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. SECTION: ĐẶC QUYỀN CÔNG NGHỆ LẬP TRÌNH AI -->
        <section class="section-features">
            <div class="landing-content-container">
                <div class="section-heading-flex">
                    <div>
                        <div class="section-tag-pill">TÍNH NĂNG ĐỘT PHÁ CỦA AI PLANNER</div>
                        <h2 class="section-title-large">Đặc Quyền Công Nghệ Lập Trình AI Thông Minh</h2>
                        <p class="section-desc-text">
                            Hệ thống AI Da Nang Smart Trip Planner phân tích thời tiết thực tế, khoảng cách di chuyển, sở thích và ngân sách để kiến tạo hành trình tối ưu nhất cho bạn.
                        </p>
                    </div>
                    <router-link to="/client/ai-travel-planner" class="section-header-link d-none d-md-inline-flex">
                        <span>Khám phá thuật toán AI</span>
                        <i class="bx bx-chevron-right ms-1"></i>
                    </router-link>
                </div>

                <!-- 4 Feature Cards -->
                <div class="row g-4 mt-2">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="feature-card-vip">
                            <div class="feature-icon-circle icon-pink">
                                <i class="bx bx-compass"></i>
                            </div>
                            <h3 class="feature-card-title">Thuật Toán Tối Ưu Tọa Độ</h3>
                            <p class="feature-card-desc">
                                Tự động sắp xếp thứ tự điểm tham quan theo cung đường ngắn nhất, tránh đi lòng vòng và tránh khung giờ tắc đường tại Đà Nẵng.
                            </p>
                            <router-link to="/client/ai-travel-planner" class="feature-card-link text-pink">
                                <span>Tìm hiểu thuật toán</span>
                                <i class="bx bx-right-arrow-alt ms-1"></i>
                            </router-link>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="feature-card-vip">
                            <div class="feature-icon-circle icon-purple">
                                <i class="bx bx-slider-alt"></i>
                            </div>
                            <h3 class="feature-card-title">Cá Nhân Hóa Toàn Diện</h3>
                            <p class="feature-card-desc">
                                Lịch trình chuẩn xác 100% theo phong cách riêng: từ tín đồ mê sống ảo, yêu biển, food tour đường phố đến du khách nghỉ dưỡng VIP.
                            </p>
                            <router-link to="/client/ai-travel-planner" class="feature-card-link text-purple">
                                <span>Xem độ chuẩn xác</span>
                                <i class="bx bx-right-arrow-alt ms-1"></i>
                            </router-link>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="feature-card-vip">
                            <div class="feature-icon-circle icon-cyan">
                                <i class="bx bx-shield-quarter"></i>
                            </div>
                            <h3 class="feature-card-title">Khảo Sát Thực Địa POI</h3>
                            <p class="feature-card-desc">
                                Thông tin giá vé, giờ mở cửa, menu và mẹo check-in được thẩm định liên tục từ cơ sở dữ liệu đối tác lữ hành Đà Nẵng chính thống.
                            </p>
                            <a href="#kham-pha-dia-diem" class="feature-card-link text-cyan">
                                <span>Xem {{ stats.so_dia_diem || 10 }} điểm xác thực</span>
                                <i class="bx bx-right-arrow-alt ms-1"></i>
                            </a>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="feature-card-vip">
                            <div class="feature-icon-circle icon-rose">
                                <i class="bx bx-bolt-circle"></i>
                            </div>
                            <h3 class="feature-card-title">Sửa Đổi Lịch Trình Trong 30s</h3>
                            <p class="feature-card-desc">
                                Thêm bớt điểm đến hoặc đổi lịch trình khi gặp mưa bão chỉ với một chạm. AI tự động tính toán lại lộ trình và ngân sách tức thì.
                            </p>
                            <router-link to="/client/ai-travel-planner" class="feature-card-link text-rose">
                                <span>Thử tính năng này</span>
                                <i class="bx bx-right-arrow-alt ms-1"></i>
                            </router-link>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. SECTION: ĐIỂM ĐẾN NỔI BẬT THÀNH PHỐ ĐÀ NẴNG (LẤY DỮ LIỆU THẬT TỪ DATABASE BE) -->
        <section class="section-destinations" id="kham-pha-dia-diem">
            <div class="landing-content-container">
                <div class="section-heading-flex">
                    <div>
                        <div class="section-tag-pill">TỌA ĐỘ CHECK-IN HOT NHẤT ĐÀ NẴNG</div>
                        <h2 class="section-title-large">Điểm Đến Nổi Bật Thành Phố Đà Nẵng</h2>
                        <p class="section-desc-text">
                            Tổng hợp những danh thắng kỳ vĩ, bãi biển và tọa độ di sản văn hóa đã được kiểm duyệt trong cơ sở dữ liệu hệ thống.
                        </p>
                    </div>

                    <!-- Category Tabs Filter (Lấy từ bảng danh_muc_dia_diems) -->
                    <div class="dest-tabs-wrapper">
                        <button 
                            v-for="cat in destCategoriesList" 
                            :key="cat.id" 
                            type="button" 
                            class="dest-tab-btn" 
                            :class="{ active: activeCategory === cat.id }"
                            @click="activeCategory = cat.id"
                        >
                            {{ cat.name }}
                        </button>
                    </div>
                </div>

                <!-- 8 Destination Cards Grid Từ BE -->
                <div class="row g-4 mt-2" v-if="filteredDestinations && filteredDestinations.length > 0">
                    <div 
                        v-for="item in filteredDestinations" 
                        :key="item.ma_dia_diem" 
                        class="col-12 col-md-6 col-lg-4 col-xl-3"
                    >
                        <div class="dest-card-vip">
                            <div class="dest-img-box">
                                <img :src="item.hinh_anh" :alt="item.ten_dia_diem" class="dest-img" loading="lazy" />
                                <div class="dest-top-badges">
                                    <span class="dest-badge badge-cat">{{ item.ten_danh_muc || 'Điểm đến Đà Nẵng' }}</span>
                                    <span class="dest-badge" :class="(!item.gia_tham_khao || item.gia_tham_khao == 0) ? 'badge-free' : 'badge-paid'">
                                        {{ formatVND(item.gia_tham_khao) }}
                                    </span>
                                </div>
                            </div>

                            <div class="dest-card-content">
                                <div class="dest-meta-row">
                                    <div class="dest-rating">
                                        <i class="bx bxs-star star-filled"></i>
                                        <span class="rating-val">4.9</span>
                                        <span class="reviews-count">(Đánh giá tốt)</span>
                                    </div>
                                    <div class="dest-location">
                                        <i class="bx bx-time me-1"></i>
                                        <span>{{ item.gio_mo_cua && item.gio_dong_cua ? (item.gio_mo_cua + ' - ' + item.gio_dong_cua) : 'Mở cả ngày' }}</span>
                                    </div>
                                </div>

                                <h4 class="dest-name" :title="item.ten_dia_diem">{{ item.ten_dia_diem }}</h4>
                                <div class="dest-address-text">
                                    <i class="bx bx-map-pin me-1 text-pink"></i>
                                    <span>{{ item.dia_chi || 'Đà Nẵng' }}</span>
                                </div>
                                <p class="dest-desc-short">{{ item.mo_ta || 'Tọa độ du lịch hấp dẫn hàng đầu Đà Nẵng với cảnh quan thiên nhiên và trải nghiệm đặc sắc.' }}</p>

                                <div class="dest-card-actions">
                                    <button type="button" class="btn-add-dest-trip" @click="addDestinationToTrip(item.ten_dia_diem)">
                                        <i class="bx bx-plus-circle me-1 font-16"></i>
                                        <span>Thêm vào lịch trình AI</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-5">
                    <p class="text-muted">Đang tải danh sách điểm đến từ hệ thống Da Nang Smart Trip Planner...</p>
                </div>
            </div>
        </section>

        <!-- 5. SECTION: TOUR TRẢI NGHIỆM TUYỂN CHỌN & BẢO CHỨNG AN TOÀN (LẤY DỮ LIỆU THẬT TỪ DATABASE BE) -->
        <section class="section-tours" id="danh-muc-tour">
            <div class="landing-content-container">
                <div class="section-heading-flex">
                    <div>
                        <div class="section-tag-pill">TRẢI NGHIỆM DU LỊCH ĐẲNG CẤP</div>
                        <h2 class="section-title-large">Tour Trải Nghiệm Tuyển Chọn &amp; Bảo Chứng An Toàn</h2>
                        <p class="section-desc-text">
                            Đồng hành cùng các đối tác lữ hành uy tín nhất Đà Nẵng với cam kết chất lượng 5 sao, lịch trình chuẩn và bảo hiểm toàn diện.
                        </p>
                    </div>
                    <router-link to="/client/danh-muc-tour" class="section-header-link">
                        <span>Xem tất cả {{ tours.length || 10 }} tour</span>
                        <i class="bx bx-chevron-right ms-1"></i>
                    </router-link>
                </div>

                <!-- Curated Tour Cards Grid Từ BE -->
                <div class="row g-4 mt-2" v-if="tours && tours.length > 0">
                    <div 
                        v-for="tour in tours" 
                        :key="tour.ma_tour" 
                        class="col-12 col-md-6 col-lg-4"
                    >
                        <div class="tour-card-vip">
                            <div class="tour-img-wrap">
                                <img :src="tour.hinh_anh" :alt="tour.ten_tour" class="tour-img" loading="lazy" />
                                <span class="tour-badge badge-bestseller">Tour Nổi Bật</span>
                                <div class="tour-days-tag">{{ tour.so_ngay || 1 }} Ngày</div>
                            </div>
                            <div class="tour-info-body">
                                <h4 class="tour-title" :title="tour.ten_tour">{{ tour.ten_tour }}</h4>
                                <ul class="tour-features-list">
                                    <li>
                                        <i class="bx bx-buildings text-pink me-1"></i> 
                                        <span>Đơn vị tổ chức: <strong>{{ tour.ten_doi_tac || 'Đối tác lữ hành Đà Nẵng' }}</strong></span>
                                    </li>
                                    <li>
                                        <i class="bx bx-map-pin text-pink me-1"></i> 
                                        <span>Tập trung: {{ tour.diem_tap_trung || 'Đà Nẵng' }}</span>
                                    </li>
                                    <li>
                                        <i class="bx bx-check-shield text-pink me-1"></i> 
                                        <span>{{ tour.noi_dung_bao_gom || 'Bao gồm hướng dẫn viên, bảo hiểm & xe đưa đón' }}</span>
                                    </li>
                                </ul>
                                <div class="tour-footer-box">
                                    <div class="tour-pricing">
                                        <span class="old-price" v-if="tour.gia_nguoi_lon">
                                            {{ formatVND(Number(tour.gia_nguoi_lon) * 1.15) }}
                                        </span>
                                        <div class="sale-price">{{ formatVND(tour.gia_nguoi_lon) }} <span class="unit">/ vé</span></div>
                                    </div>
                                    <router-link to="/client/danh-muc-tour" class="btn-book-tour btn-pink">
                                        Đặt Ngay
                                    </router-link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-5">
                    <p class="text-muted">Đang tải danh sách tour du lịch tuyển chọn từ hệ thống...</p>
                </div>
            </div>
        </section>

        <!-- 6. VIDEO SHOWCASE: VÌ SAO ĐÀ NẴNG LÀ THÀNH PHỐ ĐÁNG SỐNG NHẤT VIỆT NAM -->
        <section class="section-video-banner" id="video-danang">
            <div class="landing-content-container">
                <div class="video-card-banner">
                    <div class="row align-items-center g-4">
                        <!-- Left Content -->
                        <div class="col-12 col-xl-5">
                            <div class="video-tag-pill">
                                <i class="bx bx-play-circle me-1 font-16"></i> KHÁM PHÁ QUA THƯỚC PHIM
                            </div>
                            <h2 class="video-banner-title">
                                Đà Nẵng - Vì Sao Là<br />
                                <span class="highlight-video-gradient">Thành Phố Đáng Sống Nhất?</span>
                            </h2>
                            <p class="video-banner-desc">
                                Cùng chiêm ngưỡng những góc nhìn tuyệt đẹp về thiên nhiên, những cây cầu biểu tượng bên sông Hàn và phong cách sống văn minh, hiếu khách của người dân Đà thành.
                            </p>
                            
                            <div class="video-highlights-list">
                                <div class="video-highlight-item">
                                    <div class="highlight-icon">
                                        <i class="bx bx-check-shield"></i>
                                    </div>
                                    <div class="highlight-text">
                                        <strong>Đô thị kiểu mẫu &amp; an toàn:</strong> Không gian sống trong lành, người dân thân thiện, mến khách bậc nhất.
                                    </div>
                                </div>
                                <div class="video-highlight-item">
                                    <div class="highlight-icon">
                                        <i class="bx bx-water"></i>
                                    </div>
                                    <div class="highlight-text">
                                        <strong>Cảnh quan biển &amp; núi kỳ vĩ:</strong> Biển Mỹ Khê ngập tràn nắng ấm, bán đảo Sơn Trà và Ngũ Hành Sơn hùng vĩ.
                                    </div>
                                </div>
                                <div class="video-highlight-item">
                                    <div class="highlight-icon">
                                        <i class="bx bx-sparkles"></i>
                                    </div>
                                    <div class="highlight-text">
                                        <strong>Trợ lý Da Nang Smart Trip Planner:</strong> Tự động cá nhân hóa lộ trình khám phá từng góc phố đẹp nhất theo sở thích bạn.
                                    </div>
                                </div>
                            </div>

                            <div class="video-banner-actions">
                                <router-link to="/client/ai-travel-planner" class="btn-video-primary">
                                    <i class="bx bx-bot font-20 me-1"></i>
                                    <span>Lên Lịch Trình Khám Phá Ngay</span>
                                    <i class="bx bx-right-arrow-alt font-20 ms-1"></i>
                                </router-link>
                                <a href="#kham-pha-dia-diem" class="btn-video-secondary">
                                    <i class="bx bx-compass me-1"></i>
                                    <span>Xem Điểm Đến</span>
                                </a>
                            </div>
                        </div>

                        <!-- Right Video Player -->
                        <div class="col-12 col-xl-7">
                            <div class="video-player-wrapper">
                                <div class="video-player-frame">
                                    <iframe 
                                        src="https://www.youtube.com/embed/hWx-wpo04Kk?rel=0&modestbranding=1" 
                                        title="ĐÀ NẴNG - VÌ SAO LẠI LÀ THÀNH PHỐ ĐÁNG SỐNG NHẤT VIỆT NAM? | CÂU CHUYỆN KIẾN THỨC"
                                        frameborder="0" 
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                        allowfullscreen
                                        class="youtube-iframe"
                                    ></iframe>
                                </div>
                                <div class="video-player-caption">
                                    <div class="video-badge-live">
                                        <span class="live-dot"></span>
                                        <span>VIDEO 4K TOÀN CẢNH ĐÀ NẴNG</span>
                                    </div>
                                    <a 
                                        href="https://youtu.be/hWx-wpo04Kk?si=rOBcaQuPOR-c93pj" 
                                        target="_blank" 
                                        rel="noopener noreferrer" 
                                        class="video-source-link"
                                    >
                                        <i class="bx bxl-youtube me-1 font-18 text-danger"></i>
                                        <span>Xem trên YouTube</span>
                                        <i class="bx bx-link-external ms-1 font-14"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 7. SECTION: ĐÁNH GIÁ TỪ DU KHÁCH (LẤY DỮ LIỆU THẬT TỪ BẢNG danh_gias BE) -->
        <section class="section-testimonials">
            <div class="landing-content-container">
                <div class="section-header-center">
                    <div class="section-tag-pill">ĐÁNH GIÁ TỪ DU KHÁCH THỰC TẾ</div>
                    <h2 class="section-title-large">Hơn 150.000 Du Khách Hài Lòng Tuyệt Đối</h2>
                    <p class="section-desc-text">
                        Những chia sẻ chân thật từ cộng đồng xê dịch sau khi trải nghiệm hệ thống lên lịch trình tự động cùng Da Nang Smart Trip Planner.
                    </p>
                </div>

                <div class="row g-4 mt-3" v-if="danhGias && danhGias.length > 0">
                    <div 
                        v-for="dg in danhGias" 
                        :key="dg.ma_danh_gia" 
                        class="col-12 col-md-6 col-lg-4"
                    >
                        <div class="testimonial-card-vip">
                            <div class="review-stars">
                                <i v-for="star in (dg.so_sao || 5)" :key="'star-' + star" class="bx bxs-star"></i>
                            </div>
                            <p class="review-text">"{{ dg.noi_dung }}"</p>
                            <div class="review-user-info">
                                <div class="user-avatar-circle circle-pink">
                                    <img v-if="dg.anh_dai_dien" :src="dg.anh_dai_dien" class="avatar-img-circle" :alt="dg.ho_va_ten" />
                                    <span v-else>{{ getInitials(dg.ho_va_ten) }}</span>
                                </div>
                                <div>
                                    <h5 class="user-name">{{ dg.ho_va_ten || 'Du khách Đà Nẵng' }}</h5>
                                    <span class="user-role">{{ dg.ten_dia_diem || dg.ten_tour || 'Trải nghiệm du lịch thực tế' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 8. SECTION: AUTO SLIDER HÌNH ẢNH ĐÀ NẴNG (100% CHIỀU RỘNG CHẠM VIỀN TỪ CƠ SỞ DỮ LIỆU) -->
        <section class="section-edge-slider">
            <!-- Header for Slider -->
            <div class="landing-content-container text-center mb-4">
                <div class="section-tag-pill">THƯ VIỆN THẮNG CẢNH ĐÀ NẴNG</div>
                <h2 class="section-title-large">Khám Phá Toàn Cảnh Đà Nẵng Tuyệt Đẹp</h2>
                <p class="section-desc-text">
                    Hình ảnh chân thực các danh thắng, bãi biển và công trình biểu tượng được lấy trực tiếp từ cơ sở dữ liệu hệ thống.
                </p>
            </div>

            <!-- Edge-to-Edge Slider Container (100% chiều rộng chạm cả 2 mép màn hình) -->
            <div 
                class="pure-edge-slider"
                @mouseenter="pauseAutoSlider" 
                @mouseleave="resumeAutoSlider"
            >
                <div class="slider-viewport-full">
                    <div 
                        class="slider-track-full" 
                        :style="{ transform: `translateX(-${currentAutoSlide * 100}%)` }"
                    >
                        <div 
                            v-for="(img, idx) in activeSliderList" 
                            :key="'slide-' + idx"
                            class="slider-slide-full"
                        >
                            <img :src="img.hinh_anh || img.url" :alt="img.ten_dia_diem || ('Thắng cảnh Đà Nẵng ' + (idx + 1))" class="slide-full-img" />
                            
                            <!-- Sleek Gradient Bottom Overlay Info -->
                            <div class="slide-full-caption">
                                <div class="caption-content">
                                    <span class="caption-tag">
                                        <i class="bx bx-map-pin me-1"></i> {{ img.dia_chi || 'Thành phố Đà Nẵng' }}
                                    </span>
                                    <h3 class="caption-name">{{ img.ten_dia_diem || 'Điểm Đến Tuyệt Đẹp Đà Nẵng' }}</h3>
                                    <div class="caption-price-pill" v-if="img.gia_tham_khao !== undefined">
                                        <span>Giá tham khảo: <strong>{{ formatVND(img.gia_tham_khao) }}</strong></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Prev & Next Controls -->
                    <button 
                        type="button" 
                        class="edge-nav-btn prev-btn" 
                        @click="prevAutoSlide" 
                        aria-label="Hình trước"
                        title="Hình trước"
                    >
                        <i class="bx bx-chevron-left"></i>
                    </button>
                    <button 
                        type="button" 
                        class="edge-nav-btn next-btn" 
                        @click="nextAutoSlide" 
                        aria-label="Hình tiếp theo"
                        title="Hình tiếp theo"
                    >
                        <i class="bx bx-chevron-right"></i>
                    </button>

                    <!-- Indicator Dots -->
                    <div class="edge-dots-container">
                        <button 
                            v-for="(_, idx) in activeSliderList" 
                            :key="'dot-' + idx"
                            type="button"
                            class="edge-slider-dot"
                            :class="{ active: currentAutoSlide === idx }"
                            @click="goToAutoSlide(idx)"
                            :aria-label="'Chuyển đến hình ' + (idx + 1)"
                        ></button>
                    </div>
                </div>
            </div>
        </section>

        <!-- 9. MODERN FOOTER -->
        <footer class="landing-footer-vip" id="ho-tro">
            <div class="landing-content-container">
                <div class="row g-4 pb-4">
                    <!-- Brand Column -->
                    <div class="col-12 col-lg-4">
                        <div class="footer-brand-logo mb-3">
                            <div class="brand-icon-box">
                                <i class="bx bxs-paper-plane"></i>
                            </div>
                            <span class="footer-brand-title">Da Nang <span class="highlight-pink">Smart Trip Planner</span></span>
                        </div>
                        <p class="footer-about-text">
                            Nền tảng du lịch thông minh số 1 tại Đà Nẵng, ứng dụng công nghệ trí tuệ nhân tạo để mang đến trải nghiệm du lịch trọn vẹn, tối ưu chi phí và đậm đà bản sắc địa phương.
                        </p>
                    </div>

                    <!-- Column 1: Khám phá -->
                    <div class="col-6 col-md-3 col-lg-2">
                        <h6 class="footer-heading">KHÁM PHÁ ĐÀ NẴNG</h6>
                        <ul class="footer-links">
                            <li><a href="#kham-pha-dia-diem">Bán đảo Sơn Trà</a></li>
                            <li><a href="#kham-pha-dia-diem">Bà Nà Hills &amp; Cầu Vàng</a></li>
                            <li><a href="#kham-pha-dia-diem">Bãi biển Mỹ Khê</a></li>
                            <li><a href="#kham-pha-dia-diem">Cầu Rồng sông Hàn</a></li>
                            <li><a href="#kham-pha-dia-diem">Ẩm thực đường phố</a></li>
                            <li><a href="#video-danang">Video khám phá Đà Nẵng</a></li>
                        </ul>
                    </div>

                    <!-- Column 2: Dịch vụ -->
                    <div class="col-6 col-md-3 col-lg-2">
                        <h6 class="footer-heading">DỊCH VỤ DU LỊCH</h6>
                        <ul class="footer-links">
                            <li><router-link to="/client/ai-travel-planner">Lập lịch trình AI</router-link></li>
                            <li><router-link to="/client/danh-muc-tour">Tour Du thuyền Sông Hàn</router-link></li>
                            <li><router-link to="/client/danh-muc-tour">Chèo SUP Bán Đảo</router-link></li>
                            <li><router-link to="/client/danh-muc-tour">Vé tham quan Bà Nà</router-link></li>
                            <li><router-link to="/client/danh-muc-tour">Săn voucher du lịch</router-link></li>
                            <li><router-link to="/login">Dành cho Đối tác (B2B)</router-link></li>
                        </ul>
                    </div>

                    <!-- Column 3: Hỗ trợ du khách -->
                    <div class="col-6 col-md-3 col-lg-2">
                        <h6 class="footer-heading">HỖ TRỢ DU KHÁCH</h6>
                        <ul class="footer-links">
                            <li><router-link to="/client/ai-travel-planner">Hướng dẫn sử dụng AI</router-link></li>
                            <li><a href="javascript:;" @click="openPolicyModal('Chính sách bảo mật')">Chính sách bảo mật</a></li>
                            <li><a href="javascript:;" @click="openPolicyModal('Điều khoản dịch vụ')">Điều khoản dịch vụ</a></li>
                            <li><a href="javascript:;" @click="openPolicyModal('Câu hỏi thường gặp')">Câu hỏi thường gặp (FAQ)</a></li>
                            <li><a href="javascript:;" @click="openSupportModal">Trung tâm trợ giúp</a></li>
                        </ul>
                    </div>

                    <!-- Column 4: Hotline 24/7 -->
                    <div class="col-6 col-md-3 col-lg-2">
                        <h6 class="footer-heading">TỔNG ĐÀI HỖ TRỢ 24/7</h6>
                        <div class="hotline-box">
                            <span class="hotline-label">Đường dây nóng du khách:</span>
                            <a href="tel:1900686892" class="hotline-number">1900 6868 92</a>
                        </div>
                        <div class="footer-contact-small">
                            <div class="contact-line">
                                <i class="bx bx-envelope me-1"></i>
                                <span>hotro@smartdanang.vn</span>
                            </div>
                            <div class="contact-line">
                                <i class="bx bx-map-pin me-1"></i>
                                <span>254 Nguyễn Văn Linh, Đà Nẵng</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Bottom Bar -->
                <div class="footer-bottom-flex">
                    <div class="footer-copyright">
                        &copy; 2026 <strong>Da Nang Smart Trip Planner</strong>. Bản quyền thuộc về hệ thống Đà Nẵng Smart Travel.
                    </div>
                    <div class="footer-legal-links">
                        <a href="javascript:;">Quy chế hoạt động</a>
                        <span class="dot-sep">&bull;</span>
                        <a href="javascript:;">Chính sách quyền riêng tư</a>
                        <span class="dot-sep">&bull;</span>
                        <a href="javascript:;">Điều khoản sử dụng</a>
                    </div>
                </div>
            </div>
        </footer>

        <!-- INTERACTIVE AI MODAL: TẠO LỊCH TRÌNH NHANH -->
        <div class="modal fade" id="aiGeneratingModal" tabindex="-1" aria-hidden="true" ref="aiModal">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow-lg p-3">
                    <div class="modal-body text-center p-4">
                        <div class="ai-loader-pulse mb-3">
                            <i class="bx bx-bot font-34 text-pink"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Trợ Lý AI Đang Phân Tích Lịch Trình</h5>
                        <p class="text-muted small mb-4">
                            Đang áp dụng thuật toán tối ưu lộ trình cho chuyến đi <strong>"{{ plannerForm.duration }}"</strong> với ngân sách <strong>"{{ plannerForm.budget }}"</strong>.
                        </p>
                        
                        <div class="ai-steps-box text-start bg-light rounded-3 p-3 mb-4">
                            <div class="d-flex align-items-center mb-2 small" :class="aiStep >= 1 ? 'text-pink fw-bold' : 'text-muted'">
                                <i class="bx" :class="aiStep >= 1 ? 'bx-check-circle text-pink' : 'bx-loader-circle bx-spin'"></i>
                                <span class="ms-2">1. Khảo sát tọa độ địa điểm &amp; thời gian di chuyển tránh kẹt xe</span>
                            </div>
                            <div class="d-flex align-items-center mb-2 small" :class="aiStep >= 2 ? 'text-pink fw-bold' : 'text-muted'">
                                <i class="bx" :class="aiStep >= 2 ? 'bx-check-circle text-pink' : 'bx-loader-circle bx-spin'"></i>
                                <span class="ms-2">2. Cân bằng ngân sách và thời gian tham quan tối ưu</span>
                            </div>
                            <div class="d-flex align-items-center small" :class="aiStep >= 3 ? 'text-pink fw-bold' : 'text-muted'">
                                <i class="bx" :class="aiStep >= 3 ? 'bx-check-circle text-pink' : 'bx-loader-circle bx-spin'"></i>
                                <span class="ms-2">3. Xuất chi tiết từng khung giờ và dự toán chi phí thông minh</span>
                            </div>
                        </div>

                        <button 
                            type="button" 
                            class="btn btn-pink-solid rounded-pill px-4 py-2 w-100 fw-bold"
                            :disabled="aiStep < 3"
                            @click="goToAiPlanner"
                        >
                            {{ aiStep < 3 ? 'Đang khởi tạo thuật toán AI...' : 'Xem Lịch Trình Chi Tiết Ngay ➔' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- FLOATING TOAST NOTIFICATION -->
        <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
            <div id="itineraryToast" class="toast align-items-center text-white coastal-toast border-0 rounded-3 shadow" role="alert" aria-live="assertive" aria-atomic="true" ref="toastRef">
                <div class="d-flex">
                    <div class="toast-body d-flex align-items-center">
                        <i class="bx bx-check-circle text-gold font-20 me-2"></i>
                        <span>{{ toastMessage }}</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import api from '@/axios';

export default {
    name: 'ClientTrangChuLandingPage',
    data() {
        return {
            plannerForm: {
                destination: 'Đà Nẵng',
                duration: '3 Ngày 2 Đêm',
                style: 'Nghỉ dưỡng sang trọng & Check-in',
                budget: 'Tiêu chuẩn (3tr - 5tr/người)'
            },
            quickPrompt: '',
            activeCategory: 'all',

            // Dữ liệu lấy thực tế từ Backend Database
            diaDiems: [],
            tours: [],
            danhMucs: [],
            danhGias: [],
            sliderDiaDiems: [],
            stats: {
                so_du_khach: '150.000+',
                so_dia_diem: 10,
                so_tour: 10,
                so_danh_gia: 10,
                ty_le_hai_long: '98.6%'
            },

            // Slider state
            currentAutoSlide: 0,
            sliderTimer: null,
            isSliderPaused: false,

            // Modal & Toast
            aiStep: 1,
            toastMessage: '',
            modalInstance: null,
            toastInstance: null
        };
    },
    computed: {
        destCategoriesList() {
            const list = [{ id: 'all', name: 'Tất cả điểm' }];
            if (this.danhMucs && this.danhMucs.length > 0) {
                this.danhMucs.slice(0, 7).forEach(dm => {
                    list.push({
                        id: dm.ma_danh_muc,
                        name: dm.ten_danh_muc
                    });
                });
            }
            return list;
        },
        filteredDestinations() {
            if (this.activeCategory === 'all') {
                return this.diaDiems;
            }
            return this.diaDiems.filter(d => d.ma_danh_muc == this.activeCategory);
        },
        activeSliderList() {
            if (this.sliderDiaDiems && this.sliderDiaDiems.length > 0) {
                return this.sliderDiaDiems;
            }
            return this.diaDiems;
        }
    },
    mounted() {
        if (window.bootstrap) {
            if (this.$refs.aiModal) {
                this.modalInstance = new window.bootstrap.Modal(this.$refs.aiModal);
            }
            if (this.$refs.toastRef) {
                this.toastInstance = new window.bootstrap.Toast(this.$refs.toastRef);
            }
        }

        // Tải toàn bộ dữ liệu thật từ Backend API
        this.fetchTrangChuData();

        // Bắt đầu chạy slider tự động
        this.startAutoSlider();
    },
    beforeUnmount() {
        this.stopAutoSlider();
    },
    methods: {
        fetchTrangChuData() {
            api.get('/api/trang-chu/get-data')
                .then(res => {
                    if (res.data && res.data.status) {
                        const d = res.data.data;
                        this.diaDiems = d.dia_diem_noi_bat || [];
                        this.tours = d.tour_noi_bat || [];
                        this.danhMucs = d.danh_muc || [];
                        this.danhGias = d.danh_gia || [];
                        this.sliderDiaDiems = d.slider_dia_diem || [];
                        if (d.thong_ke) {
                            this.stats = d.thong_ke;
                        }
                    }
                })
                .catch(err => {
                    console.error('Lỗi khi tải dữ liệu trang chủ:', err);
                });
        },
        formatVND(value) {
            if (value === null || value === undefined || value === '' || Number(value) === 0) {
                return 'Miễn phí vé';
            }
            return Number(value).toLocaleString('vi-VN') + 'đ';
        },
        getInitials(name) {
            if (!name) return 'KH';
            const parts = name.trim().split(' ');
            if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase();
            return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
        },

        // Slider controls
        startAutoSlider() {
            this.stopAutoSlider();
            this.sliderTimer = setInterval(() => {
                if (!this.isSliderPaused && this.activeSliderList.length > 0) {
                    this.nextAutoSlide();
                }
            }, 3500);
        },
        stopAutoSlider() {
            if (this.sliderTimer) {
                clearInterval(this.sliderTimer);
                this.sliderTimer = null;
            }
        },
        nextAutoSlide() {
            const total = this.activeSliderList.length;
            if (total > 0) {
                this.currentAutoSlide = (this.currentAutoSlide + 1) % total;
            }
        },
        prevAutoSlide() {
            const total = this.activeSliderList.length;
            if (total > 0) {
                this.currentAutoSlide = (this.currentAutoSlide - 1 + total) % total;
            }
        },
        goToAutoSlide(index) {
            this.currentAutoSlide = index;
        },
        pauseAutoSlider() {
            this.isSliderPaused = true;
        },
        resumeAutoSlider() {
            this.isSliderPaused = false;
        },

        handleCapsuleSearch() {
            this.handleGenerateAI();
        },
        selectPopularSuggestion(name) {
            this.plannerForm.destination = name;
            this.showToast(`Đã chọn điểm đến: ${name}. Khởi tạo hành trình ngay!`);
            this.handleGenerateAI();
        },
        handleGenerateAI() {
            this.aiStep = 1;
            if (this.modalInstance) {
                this.modalInstance.show();
                setTimeout(() => { this.aiStep = 2; }, 600);
                setTimeout(() => { this.aiStep = 3; }, 1200);
            } else {
                this.goToAiPlanner();
            }
        },
        goToAiPlanner() {
            if (this.modalInstance) {
                this.modalInstance.hide();
            }
            this.$router.push({
                path: '/client/ai-travel-planner',
                query: {
                    destination: this.plannerForm.destination,
                    duration: this.plannerForm.duration,
                    style: this.plannerForm.style,
                    budget: this.plannerForm.budget
                }
            });
        },
        addDestinationToTrip(destName) {
            this.showToast(`Đã thêm "${destName}" vào danh sách gợi ý AI của bạn!`);
        },
        showToast(msg) {
            this.toastMessage = msg;
            if (this.toastInstance) {
                this.toastInstance.show();
            } else {
                alert(msg);
            }
        },
        openSupportModal() {
            alert("Hotline hỗ trợ du khách Da Nang Smart Trip Planner 24/7:\n📞 1900 6868 92 hoặc (0236) 3868 999\n✉️ Email: hotro@smartdanang.vn\n🏢 Địa chỉ: 254 Nguyễn Văn Linh, Q. Hải Châu, TP. Đà Nẵng");
        },
        openPolicyModal(title) {
            alert(`${title}: Chúng tôi cam kết bảo vệ dữ liệu du khách và cung cấp dịch vụ du lịch minh bạch, uy tín nhất tại Đà Nẵng.`);
        }
    }
}
</script>

<style>
@import "../../../assets/css/client-coastal-theme.css";
</style>

<style scoped>
/* ==========================================================================
   RESET & CONTAINER STYLING (COASTAL DA NANG PALETTE)
   ========================================================================== */
.danang-landing-wrapper {
    min-height: 100vh;
    background-color: #F5FAFC;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    color: #17324D;
    overflow-x: hidden;
}

.landing-content-container {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 20px;
}

.highlight-pink {
    color: #17BEBB;
}

.landing-header-bar .highlight-pink {
    color: #126782;
}

.text-pink {
    color: #126782 !important;
}

.text-purple {
    color: #17324D !important;
}

.text-cyan {
    color: #0E8F96 !important;
}

.text-rose {
    color: #126782 !important;
}

.coastal-toast {
    background-color: #17324D !important;
    border: 1px solid #17BEBB !important;
}

/* ==========================================================================
   1. HEADER / NAVBAR
   ========================================================================== */
.landing-header-bar {
    position: sticky;
    top: 0;
    z-index: 1050;
    background: rgba(255, 255, 255, 0.96);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid #D2E5EE;
    height: 74px;
    display: flex;
    align-items: center;
}

.landing-nav-container {
    max-width: 1240px;
    width: 100%;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.nav-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
}

.brand-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, #126782 0%, #17BEBB 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #FFFFFF;
    font-size: 22px;
    box-shadow: 0 4px 14px rgba(18, 103, 130, 0.3);
}

.brand-text {
    display: flex;
    flex-direction: column;
}

.brand-title {
    font-size: 19px;
    font-weight: 800;
    color: #17324D;
    letter-spacing: -0.3px;
    line-height: 1.2;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 28px;
}

.nav-link-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 14.5px;
    font-weight: 600;
    color: #3C5972;
    text-decoration: none;
    transition: all 0.2s ease;
    padding: 6px 0;
    position: relative;
}

.nav-link-item i {
    font-size: 18px;
    color: #5F7A91;
    transition: color 0.2s ease;
}

.nav-link-item:hover,
.nav-link-item.active {
    color: #126782;
}

.nav-link-item:hover i,
.nav-link-item.active i {
    color: #17BEBB;
}

.nav-link-item.active::after {
    content: '';
    position: absolute;
    bottom: -6px;
    left: 0;
    width: 100%;
    height: 2.5px;
    background: linear-gradient(90deg, #126782, #17BEBB);
    border-radius: 2px;
}

.badge-mini-hot {
    background: #FFB454;
    color: #17324D;
    font-size: 10px;
    padding: 1px 6px;
    border-radius: 10px;
    font-weight: 800;
}

.nav-actions {
    display: flex;
    align-items: center;
    gap: 14px;
}

.btn-create-itinerary-header {
    background: linear-gradient(135deg, #126782 0%, #17BEBB 100%);
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 700;
    padding: 9px 20px;
    border-radius: 30px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    box-shadow: 0 4px 14px rgba(18, 103, 130, 0.35);
    transition: all 0.2s ease;
}

.btn-create-itinerary-header:hover {
    background: linear-gradient(135deg, #17324D 0%, #126782 100%);
    color: #FFFFFF;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(23, 50, 77, 0.4);
}

.btn-user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #F5FAFC;
    border: 1px solid #D2E5EE;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #17324D;
    text-decoration: none;
    transition: all 0.2s ease;
}

.btn-user-avatar:hover {
    background: #E7F5F9;
    color: #126782;
    border-color: #17BEBB;
}

/* ==========================================================================
   2. HERO POSTER SECTION (THEO ĐÚNG MẪU HÌNH 2)
   ========================================================================== */
.landing-hero-poster {
    position: relative;
    min-height: 640px;
    padding: 70px 0 85px 0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #FFFFFF;
    overflow: hidden;
    background: #17324D;
}

.hero-poster-bg {
    position: absolute;
    inset: 0;
    background-image: url('https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=1920&auto=format&fit=crop&q=85');
    background-size: cover;
    background-position: center 30%;
    background-repeat: no-repeat;
    transform: scale(1.02);
}

.hero-poster-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(23, 50, 77, 0.5) 0%, rgba(23, 50, 77, 0.72) 55%, rgba(15, 35, 55, 0.94) 100%);
    backdrop-filter: blur(1.5px);
}

.hero-poster-content {
    position: relative;
    z-index: 3;
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
}

.hero-poster-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(245, 250, 252, 0.12);
    border: 1px solid rgba(255, 180, 84, 0.6);
    padding: 6px 18px;
    border-radius: 30px;
    backdrop-filter: blur(8px);
    margin-bottom: 22px;
}

.hero-poster-badge .badge-text {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
    color: #FFB454;
}

.hero-poster-title {
    font-size: 48px;
    font-weight: 900;
    line-height: 1.15;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: #FFFFFF;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
    margin-bottom: 16px;
}

.highlight-hero-text {
    background: linear-gradient(135deg, #FFFFFF 0%, #E7F5F9 50%, #FFB454 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.hero-poster-subtitle {
    font-size: 16.5px;
    line-height: 1.6;
    color: rgba(245, 250, 252, 0.92);
    max-width: 760px;
    margin: 0 auto 32px auto;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

.hero-poster-buttons {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    margin-bottom: 42px;
    flex-wrap: wrap;
}

.btn-poster-primary {
    background: #FFFFFF;
    color: #17324D;
    border: none;
    font-size: 15px;
    font-weight: 700;
    padding: 13px 32px;
    border-radius: 999px;
    cursor: pointer;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
    transition: all 0.25s ease;
}

.btn-poster-primary:hover {
    transform: translateY(-2px);
    background: #F5FAFC;
    box-shadow: 0 10px 25px rgba(255, 255, 255, 0.25);
    color: #126782;
}

.btn-poster-secondary {
    background: rgba(255, 255, 255, 0.16);
    color: #FFFFFF;
    border: 1px solid rgba(255, 255, 255, 0.4);
    font-size: 15px;
    font-weight: 700;
    padding: 13px 32px;
    border-radius: 999px;
    text-decoration: none;
    backdrop-filter: blur(10px);
    transition: all 0.25s ease;
}

.btn-poster-secondary:hover {
    background: rgba(255, 255, 255, 0.28);
    border-color: #FFFFFF;
    color: #FFFFFF;
    transform: translateY(-2px);
}

/* Floating Glassmorphic Capsule Bar (Hình 2) */
.hero-capsule-bar {
    width: 100%;
    max-width: 860px;
    background: rgba(23, 50, 77, 0.68);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    border: 1px solid rgba(255, 255, 255, 0.24);
    border-radius: 999px;
    padding: 8px 12px 8px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    margin-bottom: 24px;
}

.capsule-field {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1;
    cursor: pointer;
    padding: 6px 12px;
    border-radius: 20px;
    transition: background 0.2s ease;
}

.capsule-field:hover {
    background: rgba(255, 255, 255, 0.08);
}

.capsule-icon {
    font-size: 22px;
    color: #17BEBB;
    display: flex;
    align-items: center;
}

.capsule-info {
    display: flex;
    flex-direction: column;
    text-align: left;
    flex: 1;
}

.capsule-label {
    font-size: 11px;
    font-weight: 700;
    color: #17BEBB;
    letter-spacing: 0.6px;
    margin-bottom: 2px;
}

.capsule-value {
    font-size: 14.5px;
    font-weight: 700;
    color: #FFFFFF;
}

.capsule-select {
    background: transparent;
    border: none;
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 700;
    outline: none;
    cursor: pointer;
    width: 100%;
    padding: 0;
}

.capsule-select option {
    background: #17324D;
    color: #FFFFFF;
}

.capsule-unit {
    font-size: 11.5px;
    font-weight: 800;
    color: #17BEBB;
    margin-left: 4px;
}

.capsule-divider {
    width: 1px;
    height: 34px;
    background: rgba(255, 255, 255, 0.18);
    margin: 0 6px;
}

.btn-capsule-search {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: linear-gradient(135deg, #126782 0%, #17BEBB 100%);
    border: none;
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(23, 190, 187, 0.45);
    transition: all 0.25s ease;
    flex-shrink: 0;
}

.btn-capsule-search:hover {
    transform: scale(1.08);
    box-shadow: 0 6px 20px rgba(23, 190, 187, 0.6);
}

.hero-under-capsule-flex {
    width: 100%;
    max-width: 860px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    padding: 0 10px;
}

.hero-suggestion-box {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 16px;
    padding: 12px 18px;
    color: #17324D;
    text-align: left;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.8);
    display: flex;
    flex-direction: column;
    gap: 4px;
    cursor: pointer;
    transition: transform 0.2s ease;
}

.hero-suggestion-box:hover {
    transform: translateY(-2px);
}

.suggestion-tag {
    font-size: 10.5px;
    font-weight: 800;
    color: #5F7A91;
    letter-spacing: 0.5px;
}

.suggestion-item {
    display: flex;
    align-items: center;
    gap: 10px;
}

.suggestion-mini-icon {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: #E7F5F9;
    color: #126782;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.suggestion-text {
    display: flex;
    flex-direction: column;
}

.suggestion-text strong {
    font-size: 13.5px;
    font-weight: 800;
    color: #17324D;
}

.suggestion-text span {
    font-size: 11.5px;
    color: #5F7A91;
}

.hero-stats-capsules {
    display: flex;
    align-items: center;
    gap: 20px;
}

.stat-pill {
    display: flex;
    flex-direction: column;
    align-items: center;
    color: #FFFFFF;
}

.stat-pill .stat-num {
    font-size: 20px;
    font-weight: 900;
    color: #FFFFFF;
    line-height: 1.2;
}

.stat-pill .stat-lbl {
    font-size: 10.5px;
    font-weight: 700;
    color: rgba(245, 250, 252, 0.7);
    letter-spacing: 0.6px;
}

/* ==========================================================================
   3. SECTION: TÍNH NĂNG ĐẶC QUYỀN AI
   ========================================================================== */
.section-features {
    padding: 70px 0;
    background: #FFFFFF;
}

.section-heading-flex {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 28px;
    gap: 20px;
}

.section-tag-pill {
    display: inline-block;
    background: #E7F5F9;
    color: #126782;
    border: 1px solid #D2E5EE;
    font-size: 11px;
    font-weight: 800;
    padding: 4px 12px;
    border-radius: 20px;
    letter-spacing: 0.8px;
    margin-bottom: 10px;
}

.section-title-large {
    font-size: 32px;
    font-weight: 800;
    color: #17324D;
    line-height: 1.25;
    margin-bottom: 10px;
}

.section-desc-text {
    font-size: 14.5px;
    line-height: 1.6;
    color: #5F7A91;
    max-width: 680px;
    margin: 0;
}

.section-header-link {
    display: inline-flex;
    align-items: center;
    color: #126782;
    font-weight: 700;
    font-size: 14px;
    text-decoration: none;
    transition: all 0.2s ease;
    white-space: nowrap;
}

.section-header-link:hover {
    color: #17BEBB;
    transform: translateX(3px);
}

.feature-card-vip {
    background: #F5FAFC;
    border: 1px solid #D2E5EE;
    border-radius: 20px;
    padding: 28px 24px;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
}

.feature-card-vip:hover {
    background: #FFFFFF;
    transform: translateY(-5px);
    box-shadow: 0 14px 34px rgba(18, 103, 130, 0.12);
    border-color: #17BEBB;
}

.feature-icon-circle {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin-bottom: 18px;
}

.icon-pink { background: #E7F5F9; color: #126782; }
.icon-purple { background: #17324D; color: #FFB454; }
.icon-cyan { background: #E3F7F6; color: #0E8F96; }
.icon-rose { background: #E7F5F9; color: #126782; }

.feature-card-title {
    font-size: 17px;
    font-weight: 800;
    color: #17324D;
    margin-bottom: 10px;
}

.feature-card-desc {
    font-size: 13.5px;
    line-height: 1.6;
    color: #5F7A91;
    margin-bottom: 18px;
    flex: 1;
}

.feature-card-link {
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    transition: transform 0.2s ease;
}

.feature-card-link:hover {
    transform: translateX(4px);
}

/* ==========================================================================
   4. SECTION: ĐIỂM ĐẾN NỔI BẬT ĐÀ NẴNG
   ========================================================================== */
.section-destinations {
    padding: 70px 0;
    background: #F5FAFC;
}

.dest-tabs-wrapper {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.dest-tab-btn {
    background: #FFFFFF;
    border: 1px solid #D2E5EE;
    color: #3C5972;
    font-size: 13px;
    font-weight: 700;
    padding: 8px 16px;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.dest-tab-btn:hover {
    border-color: #17BEBB;
    color: #126782;
    background: #E7F5F9;
}

.dest-tab-btn.active {
    background: linear-gradient(135deg, #126782 0%, #17BEBB 100%);
    border-color: #126782;
    color: #FFFFFF;
    box-shadow: 0 4px 12px rgba(18, 103, 130, 0.32);
}

.dest-card-vip {
    background: #FFFFFF;
    border: 1px solid #D2E5EE;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 18px rgba(23, 50, 77, 0.04);
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
}

.dest-card-vip:hover {
    transform: translateY(-5px);
    box-shadow: 0 14px 30px rgba(18, 103, 130, 0.12);
    border-color: #17BEBB;
}

.dest-img-box {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.dest-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.dest-card-vip:hover .dest-img {
    transform: scale(1.05);
}

.dest-top-badges {
    position: absolute;
    top: 12px;
    left: 12px;
    right: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
}

.dest-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 16px;
    backdrop-filter: blur(8px);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 60%;
}

.badge-cat {
    background: rgba(23, 50, 77, 0.88);
    color: #F5FAFC;
}

.badge-free {
    background: rgba(18, 103, 130, 0.92);
    color: #FFFFFF;
}

.badge-paid {
    background: #FFB454;
    color: #17324D;
    font-weight: 800;
}

.dest-card-content {
    padding: 18px 20px 20px 20px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.dest-meta-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
    font-size: 12.5px;
}

.dest-rating {
    display: flex;
    align-items: center;
    gap: 4px;
}

.star-filled {
    color: #FFB454;
}

.rating-val {
    font-weight: 800;
    color: #17324D;
}

.reviews-count {
    color: #5F7A91;
    font-size: 11.5px;
}

.dest-location {
    color: #5F7A91;
    font-weight: 600;
    display: flex;
    align-items: center;
    font-size: 12px;
}

.dest-name {
    font-size: 16.5px;
    font-weight: 800;
    color: #17324D;
    margin-bottom: 6px;
    line-height: 1.35;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.dest-address-text {
    font-size: 12px;
    color: #5F7A91;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.dest-desc-short {
    font-size: 13px;
    color: #5F7A91;
    line-height: 1.5;
    margin-bottom: 16px;
    flex: 1;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.dest-card-actions {
    display: flex;
}

.btn-add-dest-trip {
    width: 100%;
    background: #F5FAFC;
    color: #126782;
    border: 1px solid #D2E5EE;
    font-size: 13px;
    font-weight: 700;
    padding: 8px 14px;
    border-radius: 20px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.btn-add-dest-trip:hover {
    background: #126782;
    color: #FFFFFF;
    border-color: #126782;
}

/* ==========================================================================
   5. SECTION: TOUR DU LỊCH ĐÀ NẴNG
   ========================================================================== */
.section-tours {
    padding: 70px 0;
    background: #FFFFFF;
}

.tour-card-vip {
    background: #FFFFFF;
    border: 1px solid #D2E5EE;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 18px rgba(23, 50, 77, 0.04);
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
}

.tour-card-vip:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 36px rgba(18, 103, 130, 0.12);
    border-color: #17BEBB;
}

.tour-img-wrap {
    position: relative;
    height: 210px;
    overflow: hidden;
}

.tour-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.tour-card-vip:hover .tour-img {
    transform: scale(1.05);
}

.tour-badge {
    position: absolute;
    top: 12px;
    left: 12px;
    font-size: 11.5px;
    font-weight: 800;
    padding: 4px 12px;
    border-radius: 20px;
    backdrop-filter: blur(8px);
}

.badge-bestseller {
    background: #FFB454;
    color: #17324D;
}

.tour-days-tag {
    position: absolute;
    bottom: 12px;
    right: 12px;
    background: rgba(23, 50, 77, 0.85);
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 800;
    padding: 3px 10px;
    border-radius: 12px;
    backdrop-filter: blur(8px);
}

.tour-info-body {
    padding: 22px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.tour-title {
    font-size: 16.5px;
    font-weight: 800;
    color: #17324D;
    margin-bottom: 12px;
    line-height: 1.35;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.tour-features-list {
    list-style: none;
    padding: 0;
    margin: 0 0 20px 0;
    display: flex;
    flex-direction: column;
    gap: 8px;
    font-size: 13px;
    color: #5F7A91;
    flex: 1;
}

.tour-features-list li {
    display: flex;
    align-items: flex-start;
}

.tour-features-list li span {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.tour-footer-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 16px;
    border-top: 1px solid #E3EFF4;
}

.tour-pricing .old-price {
    font-size: 12px;
    color: #A0B3C2;
    text-decoration: line-through;
    display: block;
}

.tour-pricing .sale-price {
    font-size: 19px;
    font-weight: 900;
    color: #126782;
    line-height: 1.1;
}

.tour-pricing .unit {
    font-size: 11.5px;
    font-weight: 600;
    color: #5F7A91;
}

.btn-book-tour {
    padding: 8px 18px;
    border-radius: 20px;
    font-size: 13.5px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    transition: all 0.2s ease;
}

.btn-pink {
    background: linear-gradient(135deg, #126782 0%, #17BEBB 100%);
    color: #FFFFFF;
}

.btn-pink:hover {
    background: linear-gradient(135deg, #17324D 0%, #126782 100%);
    color: #FFFFFF;
    transform: translateY(-2px);
}

/* ==========================================================================
   6. VIDEO BANNER
   ========================================================================== */
.section-video-banner {
    padding: 70px 0;
    background: #17324D;
    color: #FFFFFF;
}

.video-card-banner {
    position: relative;
    background: radial-gradient(circle at 10% 20%, #1a3c5d 0%, #17324D 70%, #0F2337 100%);
    border-radius: 28px;
    padding: 40px;
    border: 1px solid rgba(23, 190, 187, 0.3);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
}

.video-tag-pill {
    display: inline-flex;
    align-items: center;
    background: rgba(23, 190, 187, 0.2);
    border: 1px solid #17BEBB;
    color: #17BEBB;
    font-size: 11.5px;
    font-weight: 800;
    padding: 4px 14px;
    border-radius: 20px;
    letter-spacing: 0.8px;
    margin-bottom: 14px;
}

.video-banner-title {
    font-size: 34px;
    font-weight: 900;
    line-height: 1.2;
    color: #FFFFFF;
    margin-bottom: 14px;
}

.highlight-video-gradient {
    background: linear-gradient(135deg, #17BEBB 0%, #F5FAFC 50%, #FFB454 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.video-banner-desc {
    font-size: 14.5px;
    line-height: 1.6;
    color: rgba(245, 250, 252, 0.85);
    margin-bottom: 24px;
}

.video-highlights-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 28px;
}

.video-highlight-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.highlight-icon {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: rgba(23, 190, 187, 0.2);
    color: #17BEBB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
    margin-top: 2px;
}

.highlight-text {
    font-size: 13px;
    line-height: 1.5;
    color: rgba(245, 250, 252, 0.88);
}

.highlight-text strong {
    color: #FFFFFF;
}

.video-banner-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.btn-video-primary {
    display: inline-flex;
    align-items: center;
    background: linear-gradient(135deg, #126782 0%, #17BEBB 100%);
    color: #FFFFFF;
    font-size: 14px;
    font-weight: 700;
    padding: 11px 22px;
    border-radius: 30px;
    text-decoration: none;
    transition: all 0.25s ease;
    box-shadow: 0 4px 16px rgba(18, 103, 130, 0.45);
}

.btn-video-primary:hover {
    background: linear-gradient(135deg, #FFB454 0%, #FFA229 100%);
    color: #17324D;
    transform: translateY(-2px);
}

.btn-video-secondary {
    display: inline-flex;
    align-items: center;
    background: rgba(245, 250, 252, 0.12);
    border: 1px solid rgba(245, 250, 252, 0.28);
    color: #F5FAFC;
    font-size: 14px;
    font-weight: 700;
    padding: 11px 22px;
    border-radius: 30px;
    text-decoration: none;
    transition: all 0.25s ease;
    backdrop-filter: blur(6px);
}

.btn-video-secondary:hover {
    background: rgba(23, 190, 187, 0.24);
    border-color: #17BEBB;
    color: #FFFFFF;
    transform: translateY(-2px);
}

.video-player-wrapper {
    position: relative;
    border-radius: 22px;
    padding: 8px;
    background: linear-gradient(135deg, rgba(23, 190, 187, 0.55), rgba(255, 180, 84, 0.45));
    box-shadow: 0 20px 50px rgba(23, 50, 77, 0.45);
}

.video-player-frame {
    position: relative;
    width: 100%;
    aspect-ratio: 16 / 9;
    border-radius: 16px;
    overflow: hidden;
    background: #17324D;
}

.youtube-iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: none;
    display: block;
}

.video-player-caption {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 14px 6px 14px;
    gap: 12px;
    flex-wrap: wrap;
}

.video-badge-live {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.8px;
    color: #F5FAFC;
}

.video-badge-live .live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #FFB454;
    box-shadow: 0 0 10px #FFB454;
    animation: livePulse 2s infinite ease-in-out;
}

@keyframes livePulse {
    0%, 100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.3); opacity: 0.6; }
}

.video-source-link {
    display: inline-flex;
    align-items: center;
    font-size: 12px;
    font-weight: 700;
    color: #F5FAFC;
    text-decoration: none;
    transition: color 0.2s ease;
}

.video-source-link:hover {
    color: #FFB454;
    text-decoration: underline;
}

/* ==========================================================================
   7. TESTIMONIALS SECTION (ĐÁNH GIÁ THỰC TẾ)
   ========================================================================== */
.section-testimonials {
    padding: 70px 0;
    background: #F5FAFC;
}

.section-header-center {
    text-align: center;
    max-width: 720px;
    margin: 0 auto 36px auto;
}

.testimonial-card-vip {
    background: #FFFFFF;
    border: 1px solid #D2E5EE;
    border-radius: 20px;
    padding: 26px 24px;
    box-shadow: 0 4px 20px rgba(23, 50, 77, 0.04);
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
}

.testimonial-card-vip:hover {
    transform: translateY(-5px);
    box-shadow: 0 16px 36px rgba(18, 103, 130, 0.12);
    border-color: #17BEBB;
}

.review-stars {
    color: #FFB454;
    font-size: 18px;
    margin-bottom: 12px;
    display: flex;
    gap: 2px;
}

.review-text {
    font-size: 13.5px;
    line-height: 1.65;
    color: #3C5972;
    margin-bottom: 20px;
    flex: 1;
    font-style: italic;
}

.review-user-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.user-avatar-circle {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    font-weight: 800;
    overflow: hidden;
}

.avatar-img-circle {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.circle-pink {
    background: #E7F5F9;
    color: #126782;
    border: 2px solid #17BEBB;
}

.user-name {
    font-size: 14.5px;
    font-weight: 800;
    color: #17324D;
    margin-bottom: 2px;
}

.user-role {
    font-size: 12px;
    color: #5F7A91;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* ==========================================================================
   8. AUTO SLIDER HÌNH ẢNH ĐÀ NẴNG (100% CHIỀU RỘNG CHẠM VIỀN ĐÚNG YÊU CẦU)
   ========================================================================== */
.section-edge-slider {
    padding: 60px 0 0 0;
    background: #F5FAFC;
    overflow: hidden;
}

/* 100% Edge-to-edge container chạm cả 2 mép màn hình */
.pure-edge-slider {
    width: 100vw;
    position: relative;
    left: 50%;
    right: 50%;
    margin-left: -50vw;
    margin-right: -50vw;
    background: #17324D;
    box-shadow: 0 -4px 30px rgba(0, 0, 0, 0.08);
}

.slider-viewport-full {
    position: relative;
    width: 100%;
    height: 540px;
    overflow: hidden;
    background: #17324D;
}

.slider-track-full {
    display: flex;
    width: 100%;
    height: 100%;
    transition: transform 0.65s cubic-bezier(0.25, 1, 0.5, 1);
}

.slider-slide-full {
    flex: 0 0 100%;
    width: 100%;
    height: 100%;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #17324D;
    overflow: hidden;
}

.slide-full-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
    user-select: none;
    -webkit-user-drag: none;
    transition: transform 0.8s ease;
}

.pure-edge-slider:hover .slide-full-img {
    transform: scale(1.03);
}

/* Overlay gradient và thông tin địa điểm thật dưới chân slide */
.slide-full-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 70px 40px 30px 40px;
    background: linear-gradient(180deg, transparent 0%, rgba(23, 50, 77, 0.8) 60%, rgba(15, 35, 55, 0.98) 100%);
    color: #FFFFFF;
    display: flex;
    align-items: flex-end;
}

.caption-content {
    max-width: 1200px;
    margin: 0 auto;
    width: 100%;
}

.caption-tag {
    display: inline-flex;
    align-items: center;
    background: rgba(23, 190, 187, 0.25);
    border: 1px solid #17BEBB;
    color: #17BEBB;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 20px;
    margin-bottom: 8px;
    backdrop-filter: blur(8px);
}

.caption-name {
    font-size: 28px;
    font-weight: 900;
    color: #FFFFFF;
    margin-bottom: 8px;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
}

.caption-price-pill {
    font-size: 13px;
    color: #FFB454;
}

.caption-price-pill strong {
    color: #FFFFFF;
    font-size: 14.5px;
}

/* Nav Controls Prev / Next */
.edge-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: rgba(245, 250, 252, 0.85);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.95);
    color: #17324D;
    font-size: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 5;
    box-shadow: 0 6px 20px rgba(23, 50, 77, 0.35);
    transition: all 0.25s ease;
    opacity: 0;
}

.pure-edge-slider:hover .edge-nav-btn {
    opacity: 1;
}

.edge-nav-btn.prev-btn {
    left: 24px;
}

.edge-nav-btn.next-btn {
    right: 24px;
}

.edge-nav-btn:hover {
    background: #126782;
    color: #FFFFFF;
    border-color: #17BEBB;
    transform: translateY(-50%) scale(1.08);
}

/* Indicator Dots */
.edge-dots-container {
    position: absolute;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 5;
    background: rgba(23, 50, 77, 0.65);
    backdrop-filter: blur(8px);
    padding: 6px 16px;
    border-radius: 20px;
    border: 1px solid rgba(245, 250, 252, 0.25);
}

.edge-slider-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: rgba(245, 250, 252, 0.5);
    border: none;
    padding: 0;
    cursor: pointer;
    transition: all 0.3s ease;
}

.edge-slider-dot.active {
    width: 28px;
    border-radius: 10px;
    background: #FFB454;
    box-shadow: 0 0 10px rgba(255, 180, 84, 0.8);
}

/* ==========================================================================
   9. FOOTER
   ========================================================================== */
.landing-footer-vip {
    background: linear-gradient(180deg, #17324D 0%, #10253A 100%);
    color: rgba(245, 250, 252, 0.76);
    padding: 60px 0 30px 0;
    border-top: 3px solid #17BEBB;
}

.footer-brand-logo {
    display: flex;
    align-items: center;
    gap: 12px;
}

.footer-brand-title {
    font-size: 19px;
    font-weight: 800;
    color: #FFFFFF;
}

.footer-about-text {
    font-size: 13.5px;
    line-height: 1.65;
    color: rgba(245, 250, 252, 0.76);
    margin-bottom: 20px;
}

.footer-heading {
    font-size: 13px;
    font-weight: 800;
    color: #FFFFFF;
    letter-spacing: 0.8px;
    margin-bottom: 18px;
    text-transform: uppercase;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.footer-links a {
    font-size: 13.5px;
    color: rgba(245, 250, 252, 0.74);
    text-decoration: none;
    transition: color 0.2s ease;
}

.footer-links a:hover {
    color: #17BEBB;
}

.hotline-box {
    margin-bottom: 14px;
}

.hotline-label {
    display: block;
    font-size: 11.5px;
    color: rgba(245, 250, 252, 0.72);
    margin-bottom: 4px;
}

.hotline-number {
    font-size: 20px;
    font-weight: 900;
    color: #FFB454;
    text-decoration: none;
    letter-spacing: 0.5px;
}

.hotline-number:hover {
    color: #17BEBB;
}

.footer-contact-small {
    display: flex;
    flex-direction: column;
    gap: 6px;
    font-size: 12.5px;
}

.contact-line {
    display: flex;
    align-items: center;
    color: rgba(245, 250, 252, 0.84);
}

.footer-bottom-flex {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-top: 30px;
    border-top: 1px solid rgba(245, 250, 252, 0.14);
    margin-top: 20px;
    font-size: 12.5px;
    flex-wrap: wrap;
    gap: 12px;
}

.footer-copyright {
    color: rgba(245, 250, 252, 0.72);
}

.footer-copyright strong {
    color: #FFFFFF;
}

.footer-legal-links {
    display: flex;
    align-items: center;
    gap: 8px;
}

.footer-legal-links a {
    color: rgba(245, 250, 252, 0.74);
    text-decoration: none;
}

.footer-legal-links a:hover {
    color: #17BEBB;
}

.dot-sep {
    color: rgba(245, 250, 252, 0.4);
}

/* Modal styling */
.ai-loader-pulse {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: #E7F5F9;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    animation: pulseGlow 1.5s infinite;
}

@keyframes pulseGlow {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(23, 190, 187, 0.45); }
    70% { transform: scale(1.05); box-shadow: 0 0 0 14px rgba(23, 190, 187, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(23, 190, 187, 0); }
}

.btn-pink-solid {
    background: linear-gradient(135deg, #126782 0%, #17BEBB 100%);
    color: #FFFFFF;
    border: none;
    box-shadow: 0 4px 14px rgba(18, 103, 130, 0.38);
}

.btn-pink-solid:disabled {
    background: #CFE3EC;
    color: #5F7A91;
    box-shadow: none;
}

/* ==========================================================================
   RESPONSIVE DESIGN (MOBILE & TABLET)
   ========================================================================== */
@media (max-width: 991.98px) {
    .hero-poster-title {
        font-size: 32px;
    }

    .hero-capsule-bar {
        flex-direction: column;
        border-radius: 24px;
        padding: 16px;
        gap: 12px;
    }

    .capsule-divider {
        display: none;
    }

    .capsule-field {
        width: 100%;
    }

    .btn-capsule-search {
        width: 100%;
        border-radius: 30px;
        height: 44px;
    }

    .hero-under-capsule-flex {
        flex-direction: column;
        align-items: center;
    }

    .hero-suggestion-box {
        width: 100%;
    }

    .slider-viewport-full {
        height: 320px;
    }

    .caption-name {
        font-size: 20px;
    }

    .slide-full-caption {
        padding: 40px 20px 20px 20px;
    }

    .edge-nav-btn {
        width: 40px;
        height: 40px;
        font-size: 22px;
        opacity: 1;
    }

    .edge-nav-btn.prev-btn { left: 10px; }
    .edge-nav-btn.next-btn { right: 10px; }
}
</style>
