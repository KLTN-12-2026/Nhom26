<template>
    <aside 
        class="capsule-sidebar" 
        :class="{ 
            'capsule-expanded': isExpanded, 
            'capsule-mobile-open': isOpen 
        }"
    >
        <!-- 1. Top Header: Logo & Toggle Button -->
        <div class="capsule-header">
            <router-link to="/client/home" class="brand-box text-decoration-none" title="Trang chủ khách hàng">
                <!-- Stylized Minimalist Logo (Pure White #E7E9EB) -->
                <div class="brand-logo-circle">
                    <svg viewBox="0 0 32 32" fill="none" class="brand-logo-svg">
                        <path d="M8 22L14 10" stroke="#E7E9EB" stroke-width="3" stroke-linecap="round" />
                        <path d="M15 22L21 10" stroke="#E7E9EB" stroke-width="3" stroke-linecap="round" />
                        <circle cx="23" cy="8" r="2.5" fill="#E7E9EB" />
                    </svg>
                </div>

                <!-- Brand Name (Visible only when Expanded) -->
                <div class="brand-text" v-show="isExpanded">
                    <div class="brand-name">SmartTrip <span class="brand-accent">AI</span></div>
                    <div class="brand-desc">KHÁCH HÀNG PORTAL</div>
                </div>
            </router-link>

            <!-- Toggle Button ">" beside logo -->
            <button 
                class="capsule-toggle-tab" 
                type="button" 
                @click="toggleExpand" 
                :title="isExpanded ? 'Thu gọn menu (<)' : 'Mở rộng menu (>)'"
            >
                <i class="bx" :class="isExpanded ? 'bx-chevron-left' : 'bx-chevron-right'"></i>
            </button>
        </div>

        <!-- 2. Scrollable Navigation Menu -->
        <div class="capsule-scrollable" @scroll="hideTooltip">
            <nav class="capsule-nav">
                <!-- GROUP 0: TỔNG QUAN -->
                <div class="capsule-section-title" v-show="isExpanded">TỔNG QUAN</div>
                <div class="nav-item-wrapper" @mouseenter="showTooltip($event, 'Trang Chủ Du Lịch')" @mouseleave="hideTooltip">
                    <router-link to="/client/home" class="capsule-nav-link" active-class="active" @click="handleItemClick" :title="!isExpanded ? 'Trang Chủ Du Lịch' : ''">
                        <span class="nav-icon-circle">
                            <i class="bx bx-home-alt"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Trang Chủ Du Lịch</span>
                    </router-link>
                </div>

                <!-- GROUP 1: LẬP KẾ HOẠCH AI (TRỌNG TÂM) -->
                <div class="capsule-section-title" v-show="isExpanded">LẬP KẾ HOẠCH AI</div>
                
                <div class="nav-item-wrapper" @mouseenter="showTooltip($event, 'AI Travel Planner')" @mouseleave="hideTooltip">
                    <router-link to="/client/ai-travel-planner" class="capsule-nav-link" active-class="active" @click="handleItemClick" :title="!isExpanded ? 'AI Travel Planner' : ''">
                        <span class="nav-icon-circle">
                            <i class="bx bx-bot"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">AI Travel Planner</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper" @mouseenter="showTooltip($event, 'Lịch Trình Tối Ưu')" @mouseleave="hideTooltip">
                    <router-link to="/client/lich-trinh-toi-uu" class="capsule-nav-link" active-class="active" @click="handleItemClick" :title="!isExpanded ? 'Lịch Trình Tối Ưu' : ''">
                        <span class="nav-icon-circle">
                            <i class="bx bx-directions"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Lịch Trình Tối Ưu</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper" @mouseenter="showTooltip($event, 'Lịch Sử Kế Hoạch')" @mouseleave="hideTooltip">
                    <router-link to="/client/lich-su-ke-hoach" class="capsule-nav-link" active-class="active" @click="handleItemClick" :title="!isExpanded ? 'Lịch Sử Kế Hoạch' : ''">
                        <span class="nav-icon-circle">
                            <i class="bx bx-history"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Lịch Sử Kế Hoạch</span>
                    </router-link>
                </div>

                <!-- GROUP 2: KHÁM PHÁ & BẢN ĐỒ -->
                <div class="capsule-section-title" v-show="isExpanded">KHÁM PHÁ &amp; BẢN ĐỒ</div>

                <div class="nav-item-wrapper" @mouseenter="showTooltip($event, 'Khám Phá Địa Điểm OSM')" @mouseleave="hideTooltip">
                    <router-link to="/client/kham-pha-dia-diem" class="capsule-nav-link" active-class="active" @click="handleItemClick" :title="!isExpanded ? 'Khám Phá Địa Điểm OSM' : ''">
                        <span class="nav-icon-circle">
                            <i class="bx bx-compass"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Khám Phá Địa Điểm OSM</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper" @mouseenter="showTooltip($event, 'Chi Tiết & Đánh Giá')" @mouseleave="hideTooltip">
                    <router-link to="/client/chi-tiet-danh-gia" class="capsule-nav-link" active-class="active" @click="handleItemClick" :title="!isExpanded ? 'Chi Tiết & Đánh Giá' : ''">
                        <span class="nav-icon-circle">
                            <i class="bx bx-map-pin"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Chi Tiết &amp; Đánh Giá</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper" @mouseenter="showTooltip($event, 'Danh Mục Tour & So Sánh')" @mouseleave="hideTooltip">
                    <router-link to="/client/danh-muc-tour" class="capsule-nav-link" active-class="active" @click="handleItemClick" :title="!isExpanded ? 'Danh Mục Tour & So Sánh' : ''">
                        <span class="nav-icon-circle">
                            <i class="bx bx-layer"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Danh Mục Tour &amp; So Sánh</span>
                    </router-link>
                </div>

                <!-- GROUP 3: TRẢI NGHIỆM & GIAO DỊCH -->
                <div class="capsule-section-title" v-show="isExpanded">TRẢI NGHIỆM &amp; GIAO DỊCH</div>

                <div class="nav-item-wrapper" @mouseenter="showTooltip($event, 'Đơn Đặt & Thanh Toán')" @mouseleave="hideTooltip">
                    <router-link to="/client/don-dat-thanh-toan" class="capsule-nav-link" active-class="active" @click="handleItemClick" :title="!isExpanded ? 'Đơn Đặt & Thanh Toán' : ''">
                        <span class="nav-icon-circle">
                            <i class="bx bx-credit-card"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Đơn Đặt &amp; Thanh Toán</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper" @mouseenter="showTooltip($event, 'Điểm Đến Yêu Thích')" @mouseleave="hideTooltip">
                    <router-link to="/client/diem-den-yeu-thich" class="capsule-nav-link" active-class="active" @click="handleItemClick" :title="!isExpanded ? 'Điểm Đến Yêu Thích' : ''">
                        <span class="nav-icon-circle">
                            <i class="bx bx-heart"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Điểm Đến Yêu Thích</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper" @mouseenter="showTooltip($event, 'Quản Lý Đơn Đặt Tour')" @mouseleave="hideTooltip">
                    <router-link to="/client/quan-ly-don-dat-tour" class="capsule-nav-link" active-class="active" @click="handleItemClick" :title="!isExpanded ? 'Quản Lý Đơn Đặt Tour' : ''">
                        <span class="nav-icon-circle">
                            <i class="bx bx-receipt"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Quản Lý Đơn Đặt Tour</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper" @mouseenter="showTooltip($event, 'Báo Cáo Sự Cố')" @mouseleave="hideTooltip">
                    <router-link to="/client/bao-cao-su-co" class="capsule-nav-link" active-class="active" @click="handleItemClick" :title="!isExpanded ? 'Báo Cáo Sự Cố' : ''">
                        <span class="nav-icon-circle">
                            <i class="bx bx-error-alt"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Báo Cáo Sự Cố</span>
                    </router-link>
                </div>

                <!-- GROUP 4: CÁ NHÂN -->
                <div class="capsule-section-title" v-show="isExpanded">CÁ NHÂN</div>

                <div class="nav-item-wrapper" @mouseenter="showTooltip($event, 'Hồ Sơ & Sở Thích')" @mouseleave="hideTooltip">
                    <router-link to="/client/ho-so-so-thich" class="capsule-nav-link" active-class="active" @click="handleItemClick" :title="!isExpanded ? 'Hồ Sơ & Sở Thích' : ''">
                        <span class="nav-icon-circle">
                            <i class="bx bx-user-pin"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Hồ Sơ &amp; Sở Thích</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper" @mouseenter="showTooltip($event, 'Bảo Mật Tài Khoản')" @mouseleave="hideTooltip">
                    <router-link to="/client/bao-mat-tai-khoan" class="capsule-nav-link" active-class="active" @click="handleItemClick" :title="!isExpanded ? 'Bảo Mật Tài Khoản' : ''">
                        <span class="nav-icon-circle">
                            <i class="bx bx-shield-quarter"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Bảo Mật Tài Khoản</span>
                    </router-link>
                </div>
            </nav>
        </div>

        <!-- 3. Bottom Footer: Logout Button -->
        <div class="capsule-footer">
            <div class="nav-item-wrapper w-100" @mouseenter="showTooltip($event, 'Đăng Xuất Khách Hàng')" @mouseleave="hideTooltip">
                <a href="javascript:;" class="capsule-nav-link logout-link" @click="handleLogout" :title="!isExpanded ? 'Đăng Xuất Khách Hàng' : ''">
                    <span class="nav-icon-circle">
                        <i class="bx bx-log-out"></i>
                    </span>
                    <span class="nav-label" v-show="isExpanded">Đăng Xuất Khách Hàng</span>
                </a>
            </div>
        </div>

        <!-- Floating Pill Tooltip in Collapsed Mode (Outside scrollable container to prevent overflow clipping) -->
        <div 
            class="capsule-floating-tooltip" 
            :class="{ 'show': activeTooltip.show }"
            :style="{ top: activeTooltip.top + 'px' }"
            v-if="!isExpanded"
        >
            {{ activeTooltip.text }}
        </div>
    </aside>
</template>

<script>
export default {
    name: 'MenuClient',
    props: {
        isOpen: {
            type: Boolean,
            default: false
        },
        isExpanded: {
            type: Boolean,
            default: false
        }
    },
    data() {
        return {
            activeTooltip: {
                show: false,
                text: '',
                top: 0
            }
        };
    },
    methods: {
        showTooltip(event, text) {
            if (this.isExpanded) return;
            const sidebarEl = this.$el;
            if (!sidebarEl) return;
            const sidebarRect = sidebarEl.getBoundingClientRect();
            const targetRect = event.currentTarget.getBoundingClientRect();
            this.activeTooltip = {
                show: true,
                text: text,
                top: (targetRect.top - sidebarRect.top) + (targetRect.height / 2)
            };
        },
        hideTooltip() {
            this.activeTooltip.show = false;
        },
        toggleExpand() {
            this.hideTooltip();
            this.$emit('toggle-expand');
        },
        closeSidebar() {
            this.hideTooltip();
            this.$emit('close');
        },
        handleItemClick() {
            this.hideTooltip();
            if (window.innerWidth < 992) {
                this.closeSidebar();
            }
        },
        handleLogout() {
            this.hideTooltip();
            if (confirm('Bạn có chắc chắn muốn đăng xuất tài khoản Khách Hàng?')) {
                localStorage.removeItem('xs');
                localStorage.removeItem('token_client');
                localStorage.removeItem('nguoi_dung_token');
                localStorage.removeItem('nguoi_dung');
                this.$router.push('/login');
            }
        }
    }
};
</script>

<style scoped>
/* Main Capsule Sidebar: Pure Black (#242424) */
.capsule-sidebar {
    position: fixed;
    top: 16px;
    bottom: 16px;
    left: 16px;
    width: 68px;
    background-color: #242424;
    border-radius: 38px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
    display: flex;
    flex-direction: column;
    z-index: 1040;
    transition: width 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                border-radius 0.3s cubic-bezier(0.16, 1, 0.3, 1),
                transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    border: 1px solid rgba(231, 233, 235, 0.1);
    color: #E7E9EB;
}

/* Expanded state: expands to 260px */
.capsule-sidebar.capsule-expanded {
    width: 260px;
    border-radius: 26px;
}

/* Header Area */
.capsule-header {
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 14px;
    position: relative;
    border-bottom: 1px solid rgba(231, 233, 235, 0.08);
    flex-shrink: 0;
}

.brand-box {
    display: flex;
    align-items: center;
    gap: 12px;
    overflow: hidden;
}

.brand-logo-circle {
    width: 38px;
    height: 38px;
    min-width: 38px;
    border-radius: 50%;
    background-color: rgba(231, 233, 235, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
}

.brand-logo-svg {
    width: 22px;
    height: 22px;
}

.brand-text {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.15;
}

.brand-name {
    font-size: 0.96rem;
    font-weight: 800;
    color: #E7E9EB;
    letter-spacing: -0.2px;
}

.brand-accent {
    color: #FFFFFF;
    background: rgba(231, 233, 235, 0.2);
    padding: 1px 5px;
    border-radius: 4px;
    font-size: 0.72rem;
    font-weight: 800;
}

.brand-desc {
    font-size: 0.58rem;
    font-weight: 700;
    color: rgba(231, 233, 235, 0.6);
    letter-spacing: 0.8px;
    margin-top: 2px;
}

/* Capsule Toggle Tab Button (">" tab sticking out on right edge) */
.capsule-toggle-tab {
    position: absolute;
    right: -13px;
    top: 50%;
    transform: translateY(-50%);
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background-color: #242424;
    border: 1px solid rgba(231, 233, 235, 0.35);
    color: #E7E9EB;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 15px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
    transition: all 0.2s ease;
    z-index: 1050;
}

.capsule-toggle-tab:hover {
    background-color: #E7E9EB;
    color: #242424;
    transform: translateY(-50%) scale(1.1);
}

/* Scrollable Menu Area */
.capsule-scrollable {
    flex: 1 1 auto;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 12px 10px;
}

.capsule-scrollable::-webkit-scrollbar {
    width: 3px;
}
.capsule-scrollable::-webkit-scrollbar-thumb {
    background-color: rgba(231, 233, 235, 0.2);
    border-radius: 3px;
}

.capsule-nav {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

/* Section Header (when expanded) */
.capsule-section-title {
    font-size: 0.62rem;
    font-weight: 800;
    color: rgba(231, 233, 235, 0.45);
    letter-spacing: 0.6px;
    text-transform: uppercase;
    padding: 12px 10px 4px;
    white-space: nowrap;
}

/* Nav Item Wrapper */
.nav-item-wrapper {
    position: relative;
    display: flex;
    justify-content: center;
}

/* Navigation Links */
.capsule-nav-link {
    width: 100%;
    height: 44px;
    display: flex;
    align-items: center;
    text-decoration: none;
    color: rgba(231, 233, 235, 0.7);
    border-radius: 22px;
    padding: 0 4px;
    transition: all 0.15s ease;
    position: relative;
}

.capsule-nav-link:hover {
    color: #FFFFFF;
}

.capsule-nav-link:hover .nav-icon-circle {
    color: #FFFFFF;
    background-color: rgba(231, 233, 235, 0.15);
}

/* Icon Circle */
.nav-icon-circle {
    width: 40px;
    height: 40px;
    min-width: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}

/* Active Link State: Pure White pill circle + Pure Black icon */
.capsule-nav-link.active,
.capsule-nav-link.router-link-exact-active {
    color: #FFFFFF;
}

.capsule-nav-link.active .nav-icon-circle,
.capsule-nav-link.router-link-exact-active .nav-icon-circle {
    background-color: #E7E9EB;
    color: #242424;
    box-shadow: 0 3px 10px rgba(231, 233, 235, 0.35);
}

/* Nav Label (Expanded Mode) */
.nav-label {
    font-size: 0.8rem;
    font-weight: 600;
    margin-left: 10px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: #E7E9EB;
}

.capsule-nav-link.active .nav-label,
.capsule-nav-link.router-link-exact-active .nav-label {
    color: #FFFFFF;
    font-weight: 700;
}

/* Floating Pill Tooltip in Collapsed Mode (Fixed at sidebar level, outside scroll container) */
.capsule-floating-tooltip {
    position: absolute;
    left: calc(100% + 14px);
    transform: translateY(-50%) translateX(-4px);
    background-color: #242424;
    color: #E7E9EB;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
    pointer-events: none;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.15s ease, transform 0.15s cubic-bezier(0.16, 1, 0.3, 1);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.45);
    border: 1px solid rgba(231, 233, 235, 0.25);
    z-index: 1060;
}

.capsule-floating-tooltip.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(-50%) translateX(0);
}

.capsule-floating-tooltip::before {
    content: '';
    position: absolute;
    right: 100%;
    top: 50%;
    transform: translateY(-50%);
    border-width: 5px;
    border-style: solid;
    border-color: transparent #242424 transparent transparent;
}

/* Footer Logout */
.capsule-footer {
    padding: 10px;
    border-top: 1px solid rgba(231, 233, 235, 0.08);
    flex-shrink: 0;
    display: flex;
    justify-content: center;
}

.logout-link {
    color: rgba(231, 233, 235, 0.6);
}

.logout-link:hover {
    color: #FFFFFF;
}

.logout-link:hover .nav-icon-circle {
    background-color: rgba(239, 68, 68, 0.25);
    color: #EF4444;
}

/* Responsive Mobile Behavior */
@media (max-width: 991.98px) {
    .capsule-sidebar {
        top: 0;
        bottom: 0;
        left: 0;
        border-radius: 0;
        transform: translateX(-100%);
        width: 260px;
    }

    .capsule-sidebar.capsule-mobile-open {
        transform: translateX(0);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);
    }
}
</style>
