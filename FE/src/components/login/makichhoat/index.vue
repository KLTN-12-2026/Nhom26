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
        <div class="badge-pill-cyan">
          <span class="pulse-dot-cyan"></span>
          <span>XÁC THỰC BẢO MẬT</span>
        </div>
        <div class="badge-pill-navy">
          <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            <polyline points="9 12 11 14 15 10"></polyline>
          </svg>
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
          Xác Thực <span class="text-gradient-ocean">Tài Khoản</span>
        </h2>
        <p class="auth-subtitle mx-auto">
          Mã xác thực gồm <strong>8 chữ số</strong> đã được gửi đến địa chỉ email của bạn. Vui lòng kiểm tra hộp thư (hoặc thư mục Spam) và nhập mã để kích hoạt tài khoản.
        </p>
      </div>

      <!-- Hiển thị Email nếu có -->
      <div v-if="email" class="email-badge-box text-center mb-4">
        <span class="font-12 text-muted-custom">Hộp thư nhận mã: </span>
        <span class="fw-bold font-13" style="color: #126782;">{{ email }}</span>
      </div>

      <!-- Form Xác Thực Mã -->
      <form @submit.prevent="xacThucTaiKhoan()" class="auth-form">
        <!-- Input Email Xác Thực -->
        <div class="mb-3 text-start">
          <label class="form-label-custom">ĐỊA CHỈ EMAIL TÀI KHOẢN</label>
          <div class="input-pill-box">
            <span class="input-icon">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="4"></circle>
                <path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"></path>
              </svg>
            </span>
            <input
              v-model="email"
              type="email"
              class="form-control-pill"
              placeholder="nhap-email-cua-ban@gmail.com"
              required
            />
          </div>
          <small class="font-11 mt-1 d-block ps-2 text-muted-custom">
            * Email đã đăng ký để hệ thống đối chiếu mã xác thực bảo mật.
          </small>
        </div>

        <!-- Input Mã Xác Thực 8 Số -->
        <div class="mb-4 text-start">
          <label class="form-label-custom">MÃ XÁC THỰC (8 CHỮ SỐ TỪ GMAIL)</label>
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
              maxlength="8"
              class="form-control-pill otp-input-text"
              placeholder="Nhập 8 chữ số nhận được trong email..."
              autocomplete="off"
              required
            />
          </div>
          <small class="font-11 mt-2 d-block ps-2" style="color: #FFB454; font-weight: 600;">
            * Mở hộp thư Gmail (kể cả mục Spam/Quảng cáo) trên thiết bị của bạn để lấy mã 8 chữ số.
          </small>
        </div>

        <!-- Nút Xác Thực -->
        <button type="submit" class="btn-submit-ocean w-100 mb-3" :disabled="loading || !ma_xac_thuc || !email">
          <span v-if="loading" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
          <span>XÁC THỰC TÀI KHOẢN NGAY</span>
          <svg class="ms-2" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 11 12 14 22 4"></polyline>
            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
          </svg>
        </button>

        <!-- Gửi lại mã & Quay lại -->
        <div class="text-center font-12 text-muted-custom">
          <span>Chưa nhận được email? </span>
          <a href="#" class="accent-link fw-semibold" @click.prevent="guiLaiMa()">Gửi lại mã 8 số mới</a>
        </div>
      </form>

      <!-- Footer Khối Thẻ Card -->
      <div class="auth-card-footer pt-3 mt-4 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
        <router-link to="/dang-nhap" class="font-11 text-decoration-none" style="color: #126782; font-weight: 600;">
          ← Quay lại đăng nhập
        </router-link>
        <div class="d-flex align-items-center gap-2 font-11 text-muted-custom">
          <span class="text-teal-status fw-bold">●</span>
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
    if (this.$route && this.$route.query && this.$route.query.email) {
      this.email = this.$route.query.email;
    }
    // Tuyệt đối không tự động điền mã, người dùng bắt buộc phải mở Gmail trên thiết bị của mình để xem mã OTP 8 số
    this.ma_xac_thuc = '';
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
      if (!this.email || !this.email.trim()) {
        this.showToast('Vui lòng nhập địa chỉ email tài khoản!', 'warning');
        return;
      }
      if (!this.ma_xac_thuc || !this.ma_xac_thuc.trim()) {
        this.showToast('Vui lòng nhập mã xác thực 8 chữ số nhận từ email!', 'warning');
        return;
      }
      if (this.ma_xac_thuc.trim().length !== 8) {
        this.showToast('Mã xác thực phải bao gồm đúng 8 chữ số!', 'warning');
        return;
      }

      this.loading = true;

      api.post('/api/xac-thuc', {
        email: this.email.trim(),
        ma_xac_thuc: this.ma_xac_thuc.trim()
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
    handleVerifyOtp() {
      this.xacThucTaiKhoan();
    },
    guiLaiMa() {
      if (!this.email || !this.email.trim()) {
        this.showToast('Vui lòng nhập địa chỉ email trước khi yêu cầu gửi lại mã!', 'warning');
        return;
      }

      this.showToast(`Đang gửi lại mã xác thực 8 số tới ${this.email}...`, 'info');
      api.post('/api/gui-lai-ma', { email: this.email.trim() })
        .then(res => {
          if (res.data.status == 1) {
            this.showToast(res.data.message || 'Đã gửi lại mã xác thực 8 số thành công! Vui lòng mở hộp thư email để kiểm tra.', 'success');
            this.ma_xac_thuc = '';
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

/* ==========================================================================
   PALETTE:
   #126782 (Deep Oceanic Blue / Primary)
   #17BEBB (Turquoise / Teal / Secondary)
   #FFB454 (Warm Sunset Amber / Accent)
   #F5FAFC (Soft Mint Ice / Light Background)
   #17324D (Deep Navy / Text / Contrast)
   ========================================================================== */

.activation-page-wrapper {
  min-height: 100vh;
  background: radial-gradient(circle at 12% 18%, #F5FAFC 0%, #E6F3F7 45%, #D6ECF2 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 40px 16px;
  position: relative;
  font-family: 'Montserrat', sans-serif;
}

/* Nút Về Đăng Nhập */
.back-home-pill {
  position: absolute;
  top: 24px;
  left: 24px;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 8px 18px;
  background: #FFFFFF;
  border: 1px solid rgba(18, 103, 130, 0.2);
  border-radius: 50px;
  color: #126782;
  font-size: 12px;
  font-weight: 600;
  text-decoration: none;
  box-shadow: 0 4px 14px rgba(18, 103, 130, 0.08);
  transition: all 0.25s ease;
}
.back-home-pill:hover {
  background: #126782;
  color: #FFFFFF;
  transform: translateX(-2px);
  box-shadow: 0 6px 18px rgba(18, 103, 130, 0.22);
}

/* Card Kích Hoạt */
.activation-card {
  background: #FFFFFF;
  border-radius: 32px;
  box-shadow: 0 25px 60px rgba(23, 50, 77, 0.1), 0 4px 20px rgba(18, 103, 130, 0.04);
  border: 1px solid rgba(18, 103, 130, 0.15);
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
.badge-pill-cyan {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 14px;
  background: #F5FAFC;
  border: 1px solid rgba(23, 190, 187, 0.35);
  border-radius: 50px;
  color: #126782;
  font-size: 10.5px;
  font-weight: 700;
  letter-spacing: 0.4px;
}

.pulse-dot-cyan {
  width: 7px;
  height: 7px;
  background-color: #17BEBB;
  border-radius: 50%;
  display: inline-block;
  box-shadow: 0 0 0 0 rgba(23, 190, 187, 0.5);
  animation: pulse-cyan 2s infinite;
}

@keyframes pulse-cyan {
  0% {
    transform: scale(0.95);
    box-shadow: 0 0 0 0 rgba(23, 190, 187, 0.6);
  }
  70% {
    transform: scale(1);
    box-shadow: 0 0 0 6px rgba(23, 190, 187, 0);
  }
  100% {
    transform: scale(0.95);
    box-shadow: 0 0 0 0 rgba(23, 190, 187, 0);
  }
}

.badge-pill-navy {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 14px;
  background: rgba(23, 50, 77, 0.05);
  border: 1px solid rgba(23, 50, 77, 0.15);
  border-radius: 50px;
  color: #17324D;
  font-size: 11px;
  font-weight: 600;
}

/* Icon Logo Tròn Gradient */
.brand-icon-circle {
  width: 58px;
  height: 58px;
  border-radius: 50%;
  background: linear-gradient(135deg, #17324D 0%, #126782 55%, #17BEBB 100%);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  margin: 10px auto 14px;
  box-shadow: 0 10px 24px rgba(18, 103, 130, 0.3);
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
  color: #17324D;
}

.text-gradient-ocean {
  background: linear-gradient(135deg, #126782 0%, #17BEBB 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.auth-subtitle {
  font-size: 12.5px;
  line-height: 1.55;
  color: #556B82;
}

.email-badge-box {
  background: #F5FAFC;
  padding: 8px 18px;
  border-radius: 50px;
  border: 1px solid rgba(18, 103, 130, 0.18);
  display: inline-block;
  margin: 0 auto;
}

/* Form Styles */
.form-label-custom {
  display: block;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.6px;
  color: #17324D;
  margin-bottom: 6px;
}

.input-pill-box {
  display: flex;
  align-items: center;
  background: #F5FAFC;
  border: 1.5px solid rgba(18, 103, 130, 0.16);
  border-radius: 50px;
  padding: 5px 18px;
  transition: all 0.2s ease;
}

.input-pill-box:focus-within {
  background: #FFFFFF;
  border-color: #17BEBB;
  box-shadow: 0 0 0 3px rgba(23, 190, 187, 0.2);
}

.input-icon {
  color: #126782;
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
  color: #17324D;
  outline: none;
}

.otp-input-text {
  font-family: 'Courier New', Courier, monospace;
  font-size: 17px;
  font-weight: 700;
  letter-spacing: 4px;
}

.form-control-pill::placeholder {
  color: #8C9EA8;
  font-size: 12.5px;
  letter-spacing: 0;
}

.accent-link {
  color: #126782;
  text-decoration: none;
  transition: all 0.2s ease;
}
.accent-link:hover {
  color: #17BEBB;
  text-decoration: underline;
}

/* Nút Submit Chính */
.btn-submit-ocean {
  background: linear-gradient(135deg, #17324D 0%, #126782 50%, #17BEBB 100%);
  color: #FFFFFF;
  border: none;
  border-radius: 50px;
  padding: 13px 28px;
  font-size: 14px;
  font-weight: 700;
  box-shadow: 0 10px 24px rgba(18, 103, 130, 0.32);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.25s ease;
}

.btn-submit-ocean:hover:not(:disabled) {
  transform: translateY(-1px);
  background: linear-gradient(135deg, #126782 0%, #17BEBB 65%, #FFB454 100%);
  box-shadow: 0 14px 30px rgba(23, 190, 187, 0.38);
}

.btn-submit-ocean:disabled {
  opacity: 0.75;
  cursor: not-allowed;
}

/* Footer Card */
.auth-card-footer {
  border-top: 1px solid rgba(18, 103, 130, 0.1) !important;
}

.text-muted-custom {
  color: #556B82;
}

.text-teal-status {
  color: #17BEBB;
}

.font-10 { font-size: 10px; }
.font-11 { font-size: 11px; }
.font-12 { font-size: 12px; }
.font-13 { font-size: 13px; }
</style>
