<template>
  <div class="auth-page-wrapper">
    <!-- Nút quay lại Đăng nhập -->
    <router-link to="/dang-nhap" class="back-home-pill" title="Quay lại Đăng nhập">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
      </svg>
      <span>Về Đăng Nhập</span>
    </router-link>

    <!-- Hộp Card Quên Mật Khẩu Trắng Bo Tròn -->
    <div class="auth-card">
      <!-- Header Badges -->
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="badge-pill-cyan">
          <span class="pulse-dot-cyan"></span>
          <span>BẢO MẬT TÀI KHOẢN • PHIÊN BẢN 4.0</span>
        </div>
        <div class="badge-pill-navy">
          <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            <polyline points="9 12 11 14 15 10"></polyline>
          </svg>
          <span>Mã hoá đa tầng SSL 256-Bit</span>
        </div>
      </div>

      <!-- Icon Biểu Tượng Khóa Bảo Mật Gradient -->
      <div class="text-center">
        <div class="brand-icon-circle">
          <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
          </svg>
        </div>
      </div>

      <!-- Tiêu Đề Chính -->
      <div class="text-center mb-3">
        <h2 class="auth-heading fw-bold mb-1">
          Quên <span class="text-gradient-ocean">Mật Khẩu</span>
        </h2>
        <p class="auth-subtitle mx-auto">
          Nhập địa chỉ email đăng ký để nhận mã xác thực <strong>8 chữ số</strong> và thiết lập lại mật khẩu mới cho tài khoản của bạn.
        </p>
      </div>

      <!-- Form Quên Mật Khẩu -->
      <form @submit.prevent="handleResetPassword()" class="auth-form">
        <!-- Field 1: Email + Nút Gửi OTP 8 số -->
        <div class="mb-3 text-start">
          <label class="form-label-custom">ĐỊA CHỈ EMAIL LIÊN KẾT</label>
          <div class="input-pill-box">
            <span class="input-icon">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="4"></circle>
                <path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"></path>
              </svg>
            </span>
            <input
              type="email"
              v-model="formData.email"
              class="form-control-pill"
              placeholder="nhapemail@domain.com"
              required
            />
            <button
              type="button"
              class="btn-send-otp"
              :disabled="sendingOtp || countdown > 0 || !formData.email"
              @click="handleSendOtp()"
            >
              <span v-if="sendingOtp" class="spinner-border spinner-border-sm me-1" role="status"></span>
              <span v-if="countdown > 0">Gửi lại ({{ countdown }}s)</span>
              <span v-else>Gửi OTP 8 số</span>
            </button>
          </div>
          <small v-if="otpSent" class="font-11 mt-1 d-block ps-2" style="color: #17BEBB; font-weight: 600;">
            ✓ Đã gửi mã xác thực 8 số đến email của bạn. Vui lòng kiểm tra hộp thư!
          </small>
        </div>

        <!-- Field 2: Mã Xác Thực 8 Số -->
        <div class="mb-3 text-start">
          <label class="form-label-custom">MÃ XÁC THỰC TỪ EMAIL (8 CHỮ SỐ)</label>
          <div class="input-pill-box">
            <span class="input-icon">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 2l-2 2m-2-2l2 2m0 0l-7 7m7-7v4m0-4h-4"></path>
                <circle cx="7.5" cy="15.5" r="5.5"></circle>
              </svg>
            </span>
            <input
              type="text"
              maxlength="12"
              v-model="formData.ma_xac_thuc"
              class="form-control-pill otp-input-text"
              placeholder="Nhập mã 8 số..."
              required
            />
          </div>
        </div>

        <!-- Hàng 2 Cột: Mật khẩu mới & Xác nhận -->
        <div class="row g-2 mb-4">
          <!-- Field 3: Mật khẩu mới -->
          <div class="col-md-6 text-start">
            <label class="form-label-custom">MẬT KHẨU MỚI</label>
            <div class="input-pill-box">
              <span class="input-icon">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
              </span>
              <input
                :type="showNewPassword ? 'text' : 'password'"
                v-model="formData.newPassword"
                class="form-control-pill"
                placeholder="Tối thiểu 6 ký tự"
                required
              />
              <button
                type="button"
                class="btn-eye-toggle"
                @click="showNewPassword = !showNewPassword"
                title="Ẩn / Hiện mật khẩu"
              >
                <svg v-if="!showNewPassword" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                  <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <svg v-else viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                  <line x1="1" y1="1" x2="23" y2="23"></line>
                </svg>
              </button>
            </div>
          </div>

          <!-- Field 4: Xác nhận mật khẩu mới -->
          <div class="col-md-6 text-start">
            <label class="form-label-custom">XÁC NHẬN MẬT KHẨU</label>
            <div class="input-pill-box">
              <span class="input-icon">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                  <path d="M9 12l2 2 4-4"></path>
                </svg>
              </span>
              <input
                :type="showConfirmPassword ? 'text' : 'password'"
                v-model="formData.confirmNewPassword"
                class="form-control-pill"
                placeholder="Nhập lại mật khẩu"
                required
              />
              <button
                type="button"
                class="btn-eye-toggle"
                @click="showConfirmPassword = !showConfirmPassword"
                title="Ẩn / Hiện mật khẩu xác nhận"
              >
                <svg v-if="!showConfirmPassword" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8z"></path>
                  <circle cx="12" cy="12" r="3"></circle>
                </svg>
                <svg v-else viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                  <line x1="1" y1="1" x2="23" y2="23"></line>
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Nút Đặt Lại Mật Khẩu -->
        <button type="submit" class="btn-submit-ocean w-100 mb-3" :disabled="loading">
          <span v-if="loading" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
          <span>XÁC NHẬN ĐẶT LẠI MẬT KHẨU</span>
          <svg class="ms-2" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 11 12 14 22 4"></polyline>
            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
          </svg>
        </button>

        <!-- Liên kết quay về đăng nhập -->
        <div class="text-center font-12 text-muted-custom">
          <span>Đã nhớ lại mật khẩu? </span>
          <router-link to="/dang-nhap" class="accent-link fw-semibold">Đăng nhập ngay</router-link>
        </div>
      </form>

      <!-- Footer Khối Thẻ Card -->
      <div class="auth-card-footer pt-3 mt-4 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
        <router-link to="/dang-nhap" class="font-11 text-decoration-none" style="color: #126782; font-weight: 600;">
          ← Quay lại đăng nhập
        </router-link>
        <div class="d-flex align-items-center gap-2 font-11 text-muted-custom">
          <span class="text-teal-status fw-bold">● Hệ thống Sẵn Sàng 99.9%</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '@/axios';

export default {
  name: 'QuenMatKhau',
  data() {
    return {
      formData: {
        email: '',
        ma_xac_thuc: '',
        newPassword: '',
        confirmNewPassword: ''
      },
      loading: false,
      sendingOtp: false,
      otpSent: false,
      countdown: 0,
      timer: null,
      showNewPassword: false,
      showConfirmPassword: false
    };
  },
  beforeUnmount() {
    if (this.timer) clearInterval(this.timer);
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
    handleSendOtp() {
      if (!this.formData.email || !this.formData.email.trim()) {
        this.showToast('Vui lòng nhập địa chỉ email trước!', 'warning');
        return;
      }

      this.sendingOtp = true;
      api.post('/api/quen-mat-khau', {
        email: this.formData.email.trim()
      })
      .then(res => {
        if (res.data.status == 1) {
          this.otpSent = true;
          this.showToast(res.data.message || 'Mã xác thực 8 số đã gửi về email của bạn! Vui lòng mở hộp thư kiểm tra.', 'success');
          // Tuyệt đối không tự động điền mã, người dùng bắt buộc kiểm tra Gmail để lấy mã
          this.formData.ma_xac_thuc = '';
          this.startCountdown(60);
        } else {
          this.showToast(res.data.message || 'Không tìm thấy tài khoản với email này.', 'error');
        }
      })
      .catch(error => {
        if (error.response && error.response.data && error.response.data.message) {
          this.showToast(error.response.data.message, 'error');
        } else {
          this.showToast('Có lỗi xảy ra khi gửi mã OTP!', 'error');
        }
      })
      .finally(() => {
        this.sendingOtp = false;
      });
    },
    startCountdown(seconds) {
      this.countdown = seconds;
      if (this.timer) clearInterval(this.timer);
      this.timer = setInterval(() => {
        if (this.countdown > 0) {
          this.countdown--;
        } else {
          clearInterval(this.timer);
        }
      }, 1000);
    },
    handleResetPassword() {
      if (!this.formData.email) {
        this.showToast('Vui lòng nhập địa chỉ email!', 'warning');
        return;
      }
      if (!this.formData.ma_xac_thuc || !this.formData.ma_xac_thuc.trim()) {
        this.showToast('Vui lòng nhập mã xác thực 8 chữ số nhận từ email!', 'warning');
        return;
      }
      if (!this.formData.newPassword) {
        this.showToast('Vui lòng nhập mật khẩu mới!', 'warning');
        return;
      }
      if (this.formData.newPassword.length < 6) {
        this.showToast('Mật khẩu mới phải có tối thiểu 6 ký tự!', 'warning');
        return;
      }
      if (this.formData.newPassword !== this.formData.confirmNewPassword) {
        this.showToast('Mật khẩu mới và xác nhận mật khẩu không khớp!', 'warning');
        return;
      }

      this.loading = true;

      api.post('/api/dat-mat-khau-moi', {
        email: this.formData.email.trim(),
        ma_xac_thuc: this.formData.ma_xac_thuc.trim(),
        mat_khau_moi: this.formData.newPassword
      })
      .then(res => {
        if (res.data.status == 1) {
          this.showToast(res.data.message || 'Đặt lại mật khẩu thành công! Đang chuyển hướng về Đăng nhập...', 'success');
          setTimeout(() => {
            this.$router.push('/dang-nhap');
          }, 1200);
        } else {
          this.showToast(res.data.message || 'Mã xác thực không chính xác hoặc đã hết hạn.', 'error');
        }
      })
      .catch(error => {
        if (error.response && error.response.data && error.response.data.message) {
          this.showToast(error.response.data.message, 'error');
        } else {
          this.showToast('Có lỗi xảy ra khi cập nhật mật khẩu!', 'error');
        }
      })
      .finally(() => {
        this.loading = false;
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

.auth-page-wrapper {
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

/* Card Chính */
.auth-card {
  background: #FFFFFF;
  border-radius: 32px;
  box-shadow: 0 25px 60px rgba(23, 50, 77, 0.1), 0 4px 20px rgba(18, 103, 130, 0.04);
  border: 1px solid rgba(18, 103, 130, 0.15);
  max-width: 580px;
  width: 100%;
  padding: 38px 46px;
  position: relative;
  transition: all 0.3s ease;
}

@media (max-width: 576px) {
  .auth-card {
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
  max-width: 480px;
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

/* Nút Gửi OTP mini bên trong input */
.btn-send-otp {
  background: linear-gradient(135deg, #126782 0%, #17BEBB 100%);
  color: #FFFFFF;
  border: none;
  border-radius: 50px;
  padding: 6px 14px;
  font-size: 11px;
  font-weight: 700;
  cursor: pointer;
  white-space: nowrap;
  transition: all 0.2s ease;
  box-shadow: 0 2px 8px rgba(18, 103, 130, 0.25);
}
.btn-send-otp:hover:not(:disabled) {
  background: #17324D;
  transform: translateY(-1px);
}
.btn-send-otp:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-eye-toggle {
  background: none;
  border: none;
  color: #8C9EA8;
  cursor: pointer;
  padding: 0;
  display: flex;
  align-items: center;
  transition: color 0.2s ease;
}
.btn-eye-toggle:hover {
  color: #126782;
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
</style>
