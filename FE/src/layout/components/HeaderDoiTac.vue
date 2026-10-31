<template>
    <header class="doitac-header">
        <div class="header-inner">
            <!-- Left: Toggle & Omnibar Search -->
            <div class="header-left">
                <button class="mobile-menu-toggle d-lg-none" type="button" @click="$emit('toggle-sidebar')" aria-label="Mở Menu">
                    <i class="bx bx-menu"></i>
                </button>
                <div class="omnibar-search">
                    <i class="bx bx-search search-icon"></i>
                    <input 
                        type="text" 
                        class="search-input" 
                        placeholder="Tìm kiếm mã tour, khách hàng, đơn đặt..." 
                        v-model="searchQuery"
                    />
                </div>
            </div>

            <!-- Right: Action Button, Bell, Partner Profile -->
            <div class="header-right">
                <!-- Pure Black Pill Button: + Tạo Tour Mới -->
                <router-link to="/doitac/tour-du-lich" class="btn btn-create-tour">
                    <i class="bx bx-plus me-1"></i> Tạo Tour Mới
                </router-link>

                <!-- Notifications Bell -->
                <div class="dropdown">
                    <button class="icon-action-btn position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thông báo">
                        <i class="bx bx-bell"></i>
                        <span class="notification-badge-dot"></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end notification-panel shadow-lg border-0">
                        <div class="panel-header">
                            <h6 class="mb-0 fw-bold">Thông Báo Đơn Đặt &amp; Chỗ Trống</h6>
                            <span class="badge bg-pure-black text-white font-11">3 mới</span>
                        </div>
                        <div class="panel-body">
                            <router-link to="/doitac/xu-ly-dat-tour" class="notif-item unread">
                                <div class="notif-icon bg-light text-dark">
                                    <i class="bx bx-receipt"></i>
                                </div>
                                <div class="notif-content">
                                    <div class="notif-title">Đơn đặt mới #HD-892410</div>
                                    <div class="notif-desc">Bà Nà Hills Siêu Sang 1N - 2 khách</div>
                                    <div class="notif-time">5 phút trước</div>
                                </div>
                            </router-link>
                            <router-link to="/doitac/lich-khoi-hanh" class="notif-item unread">
                                <div class="notif-icon bg-light text-dark">
                                    <i class="bx bx-time"></i>
                                </div>
                                <div class="notif-content">
                                    <div class="notif-title">Cảnh báo chỗ trống</div>
                                    <div class="notif-desc">Ca Nô Cù Lao Chàm còn trống 18/25 chỗ</div>
                                    <div class="notif-time">25 phút trước</div>
                                </div>
                            </router-link>
                            <router-link to="/doitac/danh-gia" class="notif-item">
                                <div class="notif-icon bg-light text-dark">
                                    <i class="bx bx-star"></i>
                                </div>
                                <div class="notif-content">
                                    <div class="notif-title">Đánh giá 5 sao mới</div>
                                    <div class="notif-desc">Trần Hoài Nam vừa để lại nhận xét tour Bà Nà Hills</div>
                                    <div class="notif-time">2 giờ trước</div>
                                </div>
                            </router-link>
                        </div>
                        <div class="panel-footer">
                            <router-link to="/doitac/xu-ly-dat-tour" class="view-all-link">Xem tất cả đơn đặt &rarr;</router-link>
                        </div>
                    </div>
                </div>

                <!-- Partner Profile Badge / Dropdown -->
                <div class="dropdown">
                    <a class="partner-profile-trigger" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="partner-avatar">
                            <span>DN</span>
                        </div>
                        <div class="partner-info-box d-none d-sm-flex">
                            <span class="partner-corp-name">Danang Explorer Travel Corp</span>
                            <span class="partner-code">#PARTNER-DN-089</span>
                        </div>
                        <i class="bx bx-chevron-down dropdown-arrow d-none d-sm-inline"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 py-2">
                        <li class="dropdown-header text-muted font-11 fw-bold text-uppercase">Tài khoản Doanh Nghiệp</li>
                        <li>
                            <router-link class="dropdown-item d-flex align-items-center gap-2 py-2" to="/doitac/ho-so-doanh-nghiep">
                                <i class="bx bx-buildings text-muted"></i> Hồ Sơ Doanh Nghiệp (KYC)
                            </router-link>
                        </li>
                        <li>
                            <router-link class="dropdown-item d-flex align-items-center gap-2 py-2" to="/doitac/tai-khoan">
                                <i class="bx bx-shield-quarter text-muted"></i> Tài Khoản &amp; Bảo Mật
                            </router-link>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger" href="javascript:;" @click="handleLogout">
                                <i class="bx bx-log-out text-danger"></i> Đăng Xuất An Toàn
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>
</template>

<script>
export default {
    name: 'HeaderDoiTac',
    data() {
        return {
            searchQuery: ''
        };
    },
    methods: {
        handleLogout() {
            if (confirm('Bạn có chắc chắn muốn đăng xuất tài khoản đối tác doanh nghiệp?')) {
                localStorage.removeItem('token_partner');
                this.$router.push('/login');
            }
        }
    }
};
</script>

<style scoped>
.doitac-header {
    height: 64px;
    background-color: #FFFFFF;
    border-bottom: 1px solid rgba(36, 36, 36, 0.08);
    position: sticky;
    top: 0;
    z-index: 1030;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
}

.header-inner {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 24px;
    gap: 16px;
}

/* Left: Omnibar Search */
.header-left {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1 1 auto;
    max-width: 480px;
}

.mobile-menu-toggle {
    background: none;
    border: none;
    color: #242424;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 6px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.omnibar-search {
    position: relative;
    display: flex;
    align-items: center;
    width: 100%;
}

.search-icon {
    position: absolute;
    left: 14px;
    color: #64748B;
    font-size: 1.15rem;
    pointer-events: none;
}

.search-input {
    width: 100%;
    height: 38px;
    background-color: #F4F5F7;
    border: 1px solid rgba(36, 36, 36, 0.12);
    border-radius: 999px;
    padding: 0 16px 0 38px;
    font-size: 0.82rem;
    color: #242424;
    transition: all 0.2s ease;
}

.search-input:focus {
    background-color: #FFFFFF;
    border-color: #242424;
    outline: none;
    box-shadow: 0 0 0 3px rgba(36, 36, 36, 0.1);
}

/* Right Area */
.header-right {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-shrink: 0;
}

.btn-create-tour {
    background: #242424;
    color: #E7E9EB;
    border: 1px solid #242424;
    font-size: 0.8rem;
    font-weight: 700;
    padding: 7px 18px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    text-decoration: none;
    box-shadow: 0 2px 6px rgba(36, 36, 36, 0.25);
    transition: all 0.2s;
}

.btn-create-tour:hover {
    background: #383838;
    color: #FFFFFF;
    transform: translateY(-1px);
}

.icon-action-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1px solid rgba(36, 36, 36, 0.12);
    background: #FFFFFF;
    color: #242424;
    font-size: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
}

.icon-action-btn:hover {
    background-color: #242424;
    border-color: #242424;
    color: #E7E9EB;
}

.notification-badge-dot {
    position: absolute;
    top: 6px;
    right: 7px;
    width: 8px;
    height: 8px;
    background: #242424;
    border-radius: 50%;
    border: 1.5px solid #FFFFFF;
}

/* Partner Profile */
.partner-profile-trigger {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    padding: 4px 8px;
    border-radius: 20px;
    border: 1px solid rgba(36, 36, 36, 0.08);
    transition: background 0.15s;
}

.partner-profile-trigger:hover {
    background-color: #F4F5F7;
}

.partner-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background-color: #242424;
    color: #E7E9EB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.8rem;
    border: 2px solid #FFFFFF;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
}

.partner-info-box {
    display: flex;
    flex-direction: column;
    text-align: left;
    line-height: 1.2;
}

.partner-corp-name {
    font-size: 0.82rem;
    font-weight: 700;
    color: #242424;
    white-space: nowrap;
}

.partner-code {
    font-size: 0.65rem;
    font-weight: 600;
    color: #64748B;
}

.dropdown-arrow {
    color: #64748B;
    font-size: 1rem;
}

/* Notification Panel */
.notification-panel {
    width: 340px;
    padding: 0;
    border-radius: 14px;
    overflow: hidden;
    margin-top: 8px !important;
    border: 1px solid rgba(36, 36, 36, 0.1) !important;
}

.panel-header {
    padding: 12px 16px;
    background: #F4F5F7;
    border-bottom: 1px solid rgba(36, 36, 36, 0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.panel-body {
    max-height: 280px;
    overflow-y: auto;
}

.notif-item {
    display: flex;
    padding: 12px 16px;
    gap: 12px;
    border-bottom: 1px solid rgba(36, 36, 36, 0.05);
    text-decoration: none;
    color: inherit;
    transition: background 0.15s;
}

.notif-item:hover {
    background: #F4F5F7;
}

.notif-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
    border: 1px solid rgba(36, 36, 36, 0.1);
}

.notif-title {
    font-size: 0.8rem;
    font-weight: 700;
    color: #242424;
}

.notif-desc {
    font-size: 0.73rem;
    color: #64748B;
    margin-top: 2px;
}

.notif-time {
    font-size: 0.68rem;
    color: #94A3B8;
    margin-top: 4px;
}

.panel-footer {
    padding: 10px;
    text-align: center;
    background: #F4F5F7;
    border-top: 1px solid rgba(36, 36, 36, 0.08);
}

.view-all-link {
    font-size: 0.78rem;
    font-weight: 700;
    color: #242424;
    text-decoration: none;
}

.view-all-link:hover {
    text-decoration: underline;
}
</style>
