<template>
  <div class="activation-page-wrapper">
    <!-- Nút quay lại Đăng nhập -->
    <router-link to="/dang-nhap" class="back-home-pill" title="Quay lại Đăng nhập">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
      </svg>
      <span>Về Đăng Nhập</span>
    </router-link>

    <!-- Hộp Card Kích Hoạt Trắng Bo Tròn -->
    <div class="activation-card">
      <!-- Header Badges -->
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="badge-pill-pink">
          <span class="pulse-dot-pink"></span>
          <span>XÁC THỰC BẢO MẬT • PHIÊN BẢN 4.0</span>
        </div>
        <div class="badge-pill-blue">
          <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            <polyline points="9 12 11 14 15 10"></polyline>
          </svg>
          <span>Mã hoá đa tầng SSL 256-Bit</span>
        </div>
      </div>

      <!-- Icon Logo Gradient -->
      <div class="text-center">
        <div class="brand-icon-circle">
          <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            <polyline points="9 12 11 14 15 10"></polyline>
          </svg>
        </div>
      </div>

      <!-- Tiêu Đề Chính -->
      <div class="text-center mb-3">
        <h2 class="auth-heading fw-bold mb-1">
          Xác Thực <span class="text-gradient-pink">Tài Khoản</span>
        </h2>
        <p class="auth-subtitle text-muted mx-auto">
          Mã xác thực đã được gửi đến địa chỉ email của bạn. Vui lòng kiểm tra hộp thư (hoặc thư mục Spam) và nhập mã để kích hoạt tài khoản.
        </p>
      </div>

      <!-- Hiển thị Email nếu có -->
      <div v-if="email" class="email-badge-box text-center mb-4">
        <span class="font-12 text-muted">Email xác thực: </span>
        <span class="fw-bold text-dark font-13">{{ email }}</span>
      </div>

      <!-- Form Xác Thực Mã -->
      <form @submit.prevent="xacThucTaiKhoan()" class="auth-form">
        <!-- Input Mã Xác Thực -->
        <div class="mb-4 text-start">
          <label class="form-label-custom">MÃ XÁC THỰC</label>
          <div class="input-pill-box">
            <span class="input-icon">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 2l-2 2m-2-2l2 2m0 0l-7 7m7-7v4m0-4h-4"></path>
                <circle cx="7.5" cy="15.5" r="5.5"></circle>
              </svg>
            </span>
            <input
              v-model="ma_xac_thuc"
              type="text"
              class="form-control-pill"
              placeholder="Dán mã xác thực từ email vào đây..."
              required
            />
          </div>
          <small class="text-muted font-11 mt-1 d-block ps-2">
            * Nhập mã kích hoạt 6 chữ số hoặc mã UUID gửi qua email.
          </small>
        </div>

        <!-- Nút Xác Thực -->
        <button type="submit" class="btn-submit-pink w-100 mb-3" :disabled="loading || !ma_xac_thuc">
          <span v-if="loading" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
          <span>XÁC THỰC TÀI KHOẢN</span>
          <svg class="ms-2" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            <polyline points="9 12 11 14 15 10"></polyline>
          </svg>
        </button>

        <!-- Gửi lại mã & Quay lại -->
        <div class="text-center font-12 text-muted">
          <span>Chưa nhận được mã? </span>
          <a href="#" class="forgot-link fw-semibold" @click.prevent="guiLaiMa()">Gửi lại mã</a>
        </div>
      </form>

      <!-- Footer Khối Thẻ Card -->
      <div class="auth-card-footer pt-3 mt-4 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
        <router-link to="/dang-nhap" class="text-muted font-11 text-decoration-none">
          ← Quay lại đăng nhập
        </router-link>
        <div class="d-flex align-items-center gap-2 font-11 text-muted">
          <span class="text-success fw-bold">● Hệ thống Sẵn Sàng 99.9%</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '@/axios';

export default {
  name: "XacThucTaiKhoan",
  data() {
    return {
      loading: false,
      email: '',
      ma_xac_thuc: '',
    };
  },
  mounted() {
    if (this.$route && this.$route.query) {
      if (this.$route.query.email) {
        this.email = this.$route.query.email;
      }
      if (this.$route.query.ma) {
        this.ma_xac_thuc = this.$route.query.ma;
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
    xacThucTaiKhoan() {
      if (!this.ma_xac_thuc || !this.ma_xac_thuc.trim()) {
        this.showToast('Vui lòng nhập mã xác thực!', 'warning');
        return;
      }

      this.loading = true;

      api.post('/api/xac-thuc', {
        ma_xac_thuc: this.ma_xac_thuc.trim(),
        email: this.email ? this.email.trim() : null
      })
      .then((res) => {
        if (res.data.status == 1) {
          this.showToast(res.data.message || 'Xác thực tài khoản thành công! Bạn có thể đăng nhập ngay.', 'success');
          setTimeout(() => {
            this.$router.push('/dang-nhap');
          }, 1200);
        } else {
          this.showToast(res.data.message || 'Mã xác thực không hợp lệ hoặc đã hết hạn.', 'error');
        }
      })
      .catch((error) => {
        if (error.response && error.response.data && error.response.data.message) {
          this.showToast(error.response.data.message, 'error');
        } else {
          this.showToast('Có lỗi xảy ra. Vui lòng thử lại!', 'error');
        }
      })
      .finally(() => {
        this.loading = false;
      });
    },
    // Alias hỗ trợ
    handleVerifyOtp() {
      this.xacThucTaiKhoan();
    },
    guiLaiMa() {
      if (!this.email) {
        const inputEmail = prompt('Vui lòng nhập email nhận lại mã:', '');
        if (inputEmail && inputEmail.trim()) {
          this.email = inputEmail.trim();
        } else {
          return;
        }
      }

      this.showToast(`Đang gửi lại mã xác thực tới ${this.email}...`, 'info');
      api.post('/api/gui-lai-ma', { email: this.email })
        .then(res => {
          if (res.data.status == 1) {
            this.showToast(res.data.message || 'Đã gửi lại mã xác thực thành công!', 'success');
          } else {
            this.showToast(res.data.message || 'Không thể gửi lại mã!', 'error');
          }
        })
        .catch(() => {
          this.showToast('Có lỗi xảy ra khi gửi lại mã.', 'error');
        });
    }
  }
};
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap');

.activation-page-wrapper {
  min-height: 100vh;
  background: radial-gradient(circle at 10% 15%, #F7EEFA 0%, #FAF2F8 40%, #EFF4FE 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 16px;
  position: relative;
  font-family: 'Montserrat', sans-serif;
}

/* Nút Về Trang Chủ */
.back-home-pill {
  position: absolute;
  top: 24px;
  left: 24px;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 8px 18px;
  background: #FFFFFF;
  border: 1px solid rgba(220, 205, 240, 0.6);
  border-radius: 50px;
  color: #475569;
  font-size: 12px;
  font-weight: 600;
  text-decoration: none;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
  transition: all 0.2s ease;
}
.back-home-pill:hover {
  color: #DB2777;
  transform: translateX(-2px);
  box-shadow: 0 6px 18px rgba(219, 39, 119, 0.15);
}

/* Card Chính */
.activation-card {
  background: #FFFFFF;
  border-radius: 32px;
  box-shadow: 0 25px 65px rgba(135, 75, 185, 0.08), 0 4px 20px rgba(0, 0, 0, 0.02);
  border: 1px solid rgba(235, 225, 248, 0.85);
  max-width: 520px;
  width: 100%;
  padding: 38px 46px;
  position: relative;
  transition: all 0.3s ease;
}

@media (max-width: 576px) {
  .activation-card {
    padding: 26px 20px;
    border-radius: 24px;
  }
}

/* Badges Header */
.badge-pill-pink {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 14px;
  background: #FDF2F8;
  border: 1px solid #FCE7F3;
  border-radius: 50px;
  color: #DB2777;
  font-size: 10.5px;
  font-weight: 700;
  letter-spacing: 0.4px;
}

.pulse-dot-pink {
  width: 7px;
  height: 7px;
  background-color: #DB2777;
  border-radius: 50%;
  display: inline-block;
  box-shadow: 0 0 0 0 rgba(219, 39, 119, 0.4);
  animation: pulse-pink 2s infinite;
}

@keyframes pulse-pink {
  0% {
    transform: scale(0.95);
    box-shadow: 0 0 0 0 rgba(219, 39, 119, 0.5);
  }
  70% {
    transform: scale(1);
    box-shadow: 0 0 0 6px rgba(219, 39, 119, 0);
  }
  100% {
    transform: scale(0.95);
    box-shadow: 0 0 0 0 rgba(219, 39, 119, 0);
  }
}

.badge-pill-blue {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 14px;
  background: #E0F2FE;
  border: 1px solid #BAE6FD;
  border-radius: 50px;
  color: #0284C7;
  font-size: 11px;
  font-weight: 600;
}

/* Icon Logo Tròn Gradient */
.brand-icon-circle {
  width: 58px;
  height: 58px;
  border-radius: 50%;
  background: linear-gradient(135deg, #EC4899 0%, #D946EF 50%, #A855F7 100%);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin: 10px auto 14px;
  box-shadow: 0 10px 24px rgba(217, 70, 239, 0.35);
  transition: transform 0.3s ease;
}
.brand-icon-circle:hover {
  transform: rotate(-10deg) scale(1.05);
}

/* Heading & Typography */
.auth-heading {
  font-size: 26px;
  line-height: 1.35;
  letter-spacing: -0.3px;
  color: #1E293B;
}

.text-gradient-pink {
  background: linear-gradient(135deg, #DB2777 0%, #9333EA 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.auth-subtitle {
  font-size: 12.5px;
  line-height: 1.55;
  color: #64748B;
}

.email-badge-box {
  background: #F8FAFC;
  padding: 8px 16px;
  border-radius: 50px;
  border: 1px solid #E2E8F0;
  display: inline-block;
  margin: 0 auto;
}

/* Form Styles */
.form-label-custom {
  display: block;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.6px;
  color: #475569;
  margin-bottom: 6px;
}

.input-pill-box {
  display: flex;
  align-items: center;
  background: #F7F5F9;
  border: 1px solid #ECE7F2;
  border-radius: 50px;
  padding: 5px 18px;
  transition: all 0.2s ease;
}

.input-pill-box:focus-within {
  background: #FFFFFF;
  border-color: #DB2777;
  box-shadow: 0 0 0 3px rgba(219, 39, 119, 0.12);
}

.input-icon {
  color: #94A3B8;
  display: flex;
  align-items: center;
  margin-right: 10px;
}

.form-control-pill {
  flex: 1;
  border: none;
  background: transparent;
  padding: 9px 0;
  font-size: 13px;
  color: #1E293B;
  outline: none;
}

.form-control-pill::placeholder {
  color: #94A3B8;
  font-size: 12.5px;
}

.forgot-link {
  color: #DB2777;
  text-decoration: none;
  transition: all 0.2s ease;
}
.forgot-link:hover {
  color: #BE185D;
  text-decoration: underline;
}

/* Nút Submit Chính */
.btn-submit-pink {
  background: linear-gradient(135deg, #E11D48 0%, #DB2777 50%, #C026D3 100%);
  color: #FFFFFF;
  border: none;
  border-radius: 50px;
  padding: 13px 28px;
  font-size: 14px;
  font-weight: 700;
  box-shadow: 0 10px 24px rgba(219, 39, 119, 0.38);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.25s ease;
}

.btn-submit-pink:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 14px 30px rgba(219, 39, 119, 0.48);
}

.btn-submit-pink:disabled {
  opacity: 0.75;
  cursor: not-allowed;
}

/* Footer Card */
.auth-card-footer {
  border-top: 1px solid #F1EDF8 !important;
}

.font-10 { font-size: 10px; }
.font-11 { font-size: 11px; }
.font-12 { font-size: 12px; }
.font-13 { font-size: 13px; }
</style>
