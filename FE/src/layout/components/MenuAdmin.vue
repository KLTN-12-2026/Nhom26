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
            <router-link to="/admin/thong-ke" class="brand-box text-decoration-none" title="Trang chủ Quản trị viên">
                <!-- Stylized Minimalist Logo (White) -->
                <div class="brand-logo-circle">
                    <svg viewBox="0 0 32 32" fill="none" class="brand-logo-svg">
                        <path d="M9 22L15 10" stroke="#E7E9EB" stroke-width="3" stroke-linecap="round" />
                        <path d="M16 22L22 10" stroke="#E7E9EB" stroke-width="3" stroke-linecap="round" />
                        <circle cx="23" cy="8" r="2.5" fill="#E7E9EB" />
                    </svg>
                </div>

                <!-- Brand Name (Visible only when Expanded) -->
                <div class="brand-text" v-show="isExpanded">
                    <div class="brand-name">SmartTrip <span class="brand-accent">AI</span></div>
                    <div class="brand-desc">ĐÀ NẴNG PORTAL</div>
                </div>
            </router-link>

            <!-- Toggle Button ">" at top beside logo -->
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
        <div class="capsule-scrollable">
            <nav class="capsule-nav">
                <!-- GROUP 1: TỔNG QUAN -->
                <div class="capsule-section-title" v-show="isExpanded">TỔNG QUAN</div>
                <div class="nav-item-wrapper">
                    <router-link to="/admin/thong-ke" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-bar-chart-alt-2"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Thống Kê &amp; Báo Cáo</span>
                        <!-- Floating Pill Tooltip in Collapsed Mode -->
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Thống Kê &amp; Báo Cáo</span>
                    </router-link>
                </div>

                <!-- GROUP 2: TÀI KHOẢN & PHÂN QUYỀN -->
                <div class="capsule-section-title" v-show="isExpanded">TÀI KHOẢN &amp; PHÂN QUYỀN</div>
                <div class="nav-item-wrapper">
                    <router-link to="/admin/tai-khoan-admin" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-user-pin"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Quản Lý Quản Trị Viên</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Quản Lý Quản Trị Viên</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper">
                    <router-link to="/admin/phan-quyen" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-shield-quarter"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Phân Quyền &amp; Chức Vụ</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Phân Quyền &amp; Chức Vụ</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper">
                    <router-link to="/admin/chuc-nang" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-layer"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Chức Năng Hệ Thống</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Chức Năng Hệ Thống</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper">
                    <router-link to="/admin/nguoi-dung" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-group"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Tài Khoản Người Dùng</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Tài Khoản Người Dùng</span>
                    </router-link>
                </div>

                <!-- GROUP 3: ĐỐI TÁC & KIỂM DUYỆT -->
                <div class="capsule-section-title" v-show="isExpanded">ĐỐI TÁC &amp; KIỂM DUYỆT</div>
                <div class="nav-item-wrapper">
                    <router-link to="/admin/doi-tac" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-building-house"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Xét Duyệt Đối Tác</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Xét Duyệt Đối Tác</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper">
                    <router-link to="/admin/tour" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-flag"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Kiểm Duyệt Tour Du Lịch</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Kiểm Duyệt Tour Du Lịch</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper">
                    <router-link to="/admin/de-xuat-dia-diem" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-map-pin"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Địa Điểm Đề Xuất (POI)</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Địa Điểm Đề Xuất (POI)</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper">
                    <router-link to="/admin/danh-gia" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-message-square-detail"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Đánh Giá &amp; Bình Luận</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Đánh Giá &amp; Bình Luận</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper">
                    <router-link to="/admin/bao-cao-vi-pham" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-error-circle"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Báo Cáo Vi Phạm</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Báo Cáo Vi Phạm</span>
                    </router-link>
                </div>

                <!-- GROUP 4: KHO DỮ LIỆU ĐÀ NẴNG -->
                <div class="capsule-section-title" v-show="isExpanded">KHO DỮ LIỆU ĐÀ NẴNG</div>
                <div class="nav-item-wrapper">
                    <router-link to="/admin/kho-dia-diem" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-map-alt"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Kho Địa Điểm</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Kho Địa Điểm</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper">
                    <router-link to="/admin/danh-muc-dia-diem" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-category-alt"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Danh Mục Địa Điểm</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Danh Mục Địa Điểm</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper">
                    <router-link to="/admin/tag" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-purchase-tag-alt"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Thẻ Sở Thích (Tags)</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Thẻ Sở Thích (Tags)</span>
                    </router-link>
                </div>

                <div class="nav-item-wrapper">
                    <router-link to="/admin/voucher" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-gift"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Voucher Sàn</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Voucher Sàn</span>
                    </router-link>
                </div>

                <!-- GROUP 5: CẤU HÌNH & HỆ THỐNG -->
                <div class="capsule-section-title" v-show="isExpanded">CẤU HÌNH &amp; HỆ THỐNG</div>
                <div class="nav-item-wrapper">
                    <router-link to="/admin/thuat-toan-ai" class="capsule-nav-link" active-class="active" @click="handleItemClick">
                        <span class="nav-icon-circle">
                            <i class="bx bx-chip"></i>
                        </span>
                        <span class="nav-label" v-show="isExpanded">Tham Số Thuật Toán AI</span>
                        <span class="nav-floating-tooltip" v-if="!isExpanded">Tham Số Thuật Toán AI</span>
                    </router-link>
                </div>
            </nav>
        </div>

        <!-- 3. Bottom Footer: Logout Button -->
        <div class="capsule-footer">
            <div class="nav-item-wrapper w-100">
                <a href="javascript:;" class="capsule-nav-link logout-link" @click="handleLogout">
                    <span class="nav-icon-circle">
                        <i class="bx bx-log-out"></i>
                    </span>
                    <span class="nav-label" v-show="isExpanded">Đăng Xuất An Toàn</span>
                    <span class="nav-floating-tooltip" v-if="!isExpanded">Đăng Xuất An Toàn</span>
                </a>
            </div>
        </div>
    </aside>
</template>

<script>
export default {
    name: 'MenuAdmin',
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
    methods: {
        toggleExpand() {
            this.$emit('toggle-expand');
        },
        closeSidebar() {
            this.$emit('close');
        },
        handleItemClick() {
            if (window.innerWidth < 992) {
                this.closeSidebar();
            }
        },
        handleLogout() {
            if (confirm('Bạn có chắc chắn muốn đăng xuất tài khoản Quản trị viên Admin Portal?')) {
                localStorage.removeItem('xs');
                localStorage.removeItem('token_admin');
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

/* Active Link State (Pure White pill circle + Pure Black icon) */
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

/* Floating Pill Tooltip in Collapsed Mode */
.nav-floating-tooltip {
    position: absolute;
    left: calc(100% + 12px);
    top: 50%;
    transform: translateY(-50%) translateX(0);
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
    transition: all 0.15s ease;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
    border: 1px solid rgba(231, 233, 235, 0.2);
    z-index: 1060;
}

.nav-item-wrapper:hover .nav-floating-tooltip {
    opacity: 1;
    visibility: visible;
    transform: translateY(-50%) translateX(4px);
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
