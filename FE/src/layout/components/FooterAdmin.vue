<template>
    <footer class="admin-footer">
        <div class="footer-inner">
            <div class="footer-left">
                <span class="status-dot-pure-black"></span>
                <span class="sync-info-text">
                    SmartTrip AI Admin Portal TP. Đà Nẵng: <strong>856 Đối tác</strong> • <strong>1.240 Tour hoạt động</strong> • WAF Shield Active
                </span>
            </div>
            <div class="footer-right">
                <span class="security-badge">
                    <i class="bx bx-shield-quarter text-pure-black me-1"></i> An Ninh Mạng Quốc Gia &amp; GDPR
                </span>
                <span class="link-divider">|</span>
                <span class="time-stamp">
                    <i class="bx bx-time-five me-1"></i> Hệ thống vận hành: <strong>{{ currentTime }}</strong>
                </span>
            </div>
        </div>
    </footer>
</template>

<script>
export default {
    name: 'FooterAdmin',
    data() {
        return {
            currentTime: '14:32:05',
            timer: null
        };
    },
    mounted() {
        this.updateTime();
        this.timer = setInterval(this.updateTime, 1000);
    },
    beforeUnmount() {
        if (this.timer) {
            clearInterval(this.timer);
        }
    },
    methods: {
        updateTime() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            this.currentTime = `${hours}:${minutes}:${seconds}`;
        }
    }
};
</script>

<style scoped>
.admin-footer {
    background-color: #FFFFFF;
    border-top: 1px solid rgba(36, 36, 36, 0.08);
    padding: 12px 24px;
    font-size: 0.75rem;
    color: #64748B;
    margin-top: auto;
}

.footer-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.footer-left {
    display: flex;
    align-items: center;
    gap: 8px;
}

.status-dot-pure-black {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background-color: #242424;
    box-shadow: 0 0 0 3px rgba(36, 36, 36, 0.15);
    display: inline-block;
    flex-shrink: 0;
}

.sync-info-text strong {
    color: #242424;
}

.footer-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.security-badge {
    display: flex;
    align-items: center;
    color: #475569;
    font-weight: 500;
}

.text-pure-black {
    color: #242424 !important;
}

.link-divider {
    color: #CBD5E1;
}

.time-stamp {
    color: #64748B;
    display: flex;
    align-items: center;
}

.time-stamp strong {
    color: #242424;
    font-family: monospace;
    font-size: 0.8rem;
    margin-left: 2px;
}

@media (max-width: 767.98px) {
    .admin-footer {
        padding: 12px 14px;
    }
    .footer-inner {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
}
</style>
