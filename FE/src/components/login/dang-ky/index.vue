<template>
  <div class="auth-page-wrapper">
    <!-- Nút quay lại Trang chủ -->
    <router-link to="/" class="back-home-pill" title="Quay lại Trang chủ">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
      </svg>
      <span>Về Trang Chủ</span>
    </router-link>

    <!-- Hộp Card Đăng Ký Trắng Bo Tròn -->
    <div class="auth-card">
      <!-- Header Badges: Phiên bản & Mã hoá SSL -->
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="badge-pill-cyan">
          <span class="pulse-dot-cyan"></span>
          <span>DA NANG SMARTTRIP AI • PHIÊN BẢN DU KHÁCH 4.0</span>
        </div>
        <div class="badge-pill-navy">
          <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
            <polyline points="9 12 11 14 15 10"></polyline>
          </svg>
          <span>Mã hoá đa tầng SSL 256-Bit</span>
        </div>
      </div>

      <!-- Icon Logo Máy Bay Giấy Gradient -->
      <div class="text-center">
        <div class="brand-icon-circle">
          <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="22" y1="2" x2="11" y2="13"></line>
            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
          </svg>
        </div>
      </div>

      <!-- Tiêu Đề Chính -->
      <div class="text-center mb-3">
        <h2 class="auth-heading fw-bold mb-1">
          Đăng Ký Tài Khoản <span class="text-gradient-ocean">SmartTrip</span><br>
          <span class="text-gradient-teal">AI Đà Nẵng</span>
        </h2>
        <p class="auth-subtitle mx-auto">
          Khởi tạo tài khoản để trải nghiệm trợ lý du lịch AI cá nhân hóa và khám phá Đà Nẵng theo cách thông minh nhất.
        </p>
      </div>

      <!-- Tab Capsule: Đăng Nhập (Link) / Đăng Ký Mới (Active) -->
      <div class="tab-capsule-wrapper mb-4 text-center">
        <div class="tab-capsule">
          <router-link to="/dang-nhap" class="tab-btn">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
              <polyline points="10 17 15 12 10 7"></polyline>
              <line x1="15" y1="12" x2="3" y2="12"></line>
            </svg>
            <span>Đăng Nhập</span>
          </router-link>
          <div class="tab-btn active">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="8.5" cy="7" r="4"></circle>
              <line x1="20" y1="8" x2="20" y2="14"></line>
              <line x1="23" y1="11" x2="17" y2="11"></line>
            </svg>
            <span>Đăng Ký Mới</span>
          </div>
        </div>
      </div>

      <!-- Form Đăng Ký -->
      <form @submit.prevent="dangkyTaiKhoan()" class="auth-form">
        <!-- Field 1: Họ và tên -->
        <div class="mb-3 text-start">
          <label class="form-label-custom">HỌ VÀ TÊN</label>
          <div class="input-pill-box">
            <span class="input-icon">
              <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                <circle cx="12" cy="7" r="4"></circle>
              </svg>
            </span>
            <input
              type="text"
              v-model="dangKy.ho_va_ten"
              class="form-control-pill"
              placeholder="Ví dụ: Nguyễn Văn A"
              required
            />
          </div>
        </div>

        <!-- Hàng 2 Cột: Số điện thoại & Email -->
        <div class="row g-2 mb-3">
          <!-- Field 2: Số điện thoại -->
          <div class="col-md-6 text-start">
            <label class="form-label-custom">SỐ ĐIỆN THOẠI</label>
            <div class="input-pill-box">
              <span class="input-icon">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
              </span>
              <input
                type="tel"
                v-model="dangKy.so_dien_thoai"
                class="form-control-pill"
                placeholder="0905 xxx xxx"
              />
            </div>
          </div>

          <!-- Field 3: Địa chỉ Email -->
          <div class="col-md-6 text-start">
            <label class="form-label-custom">ĐỊA CHỈ EMAIL</label>
            <div class="input-pill-box">
              <span class="input-icon">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="4"></circle>
                  <path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"></path>
                </svg>
              </span>
              <input
                type="email"
                v-model="dangKy.email"
                class="form-control-pill"
                placeholder="dukhach@danangtrip.vn"
                required
              />
            </div>
          </div>
        </div>

        <!-- Hàng 2 Cột: Mật khẩu & Xác nhận mật khẩu -->
        <div class="row g-2 mb-3">
          <!-- Field 4: Mật khẩu -->
          <div class="col-md-6 text-start">
            <label class="form-label-custom">MẬT KHẨU</label>
            <div class="input-pill-box">
              <span class="input-icon">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                  <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
              </span>
              <input
                :type="showPassword ? 'text' : 'password'"
                v-model="dangKy.mat_khau"
                class="form-control-pill"
                placeholder="Tối thiểu 6 ký tự"
                required
              />
              <button
                type="button"
                class="btn-eye-toggle"
                @click="showPassword = !showPassword"
                title="Ẩn / Hiện mật khẩu"
              >
                <svg v-if="!showPassword" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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

          <!-- Field 5: Xác nhận mật khẩu -->
          <div class="col-md-6 text-start">
            <label class="form-label-custom">XÁC NHẬN</label>
            <div class="input-pill-box">
              <span class="input-icon">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                  <path d="M9 12l2 2 4-4"></path>
                </svg>
              </span>
              <input
                :type="showConfirmPassword ? 'text' : 'password'"
                v-model="dangKy.xac_nhan_mk"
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
        </div>

        <!-- Điều khoản & Chính sách dịch vụ -->
        <div class="mb-4 text-start font-12">
          <label class="d-flex align-items-center gap-2 cursor-pointer mb-0 select-none text-muted-custom">
            <input type="checkbox" v-model="agreeTerms" class="custom-checkbox" />
            <span>
              Tôi đồng ý với <a href="#" class="accent-link fw-semibold" @click.prevent="showToast('Chính sách điều khoản đang được áp dụng theo quy định của nền tảng.', 'info')">Điều khoản</a> &amp;
              <a href="#" class="accent-link fw-semibold" @click.prevent="showToast('Cam kết bảo vệ dữ liệu cá nhân theo chuẩn mã hoá 256-Bit.', 'info')">Chính sách bảo mật</a>
            </span>
          </label>
        </div>

        <!-- Nút Đăng Ký Chính -->
        <button type="submit" class="btn-submit-ocean w-100" :disabled="loading">
          <span v-if="loading" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
          <span>ĐĂNG KÝ TÀI KHOẢN KHÁM PHÁ</span>
          <svg class="ms-2" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
          </svg>
        </button>
      </form>

      <!-- Phân Cách: HOẶC KẾT NỐI TỨC THÌ -->
      <div class="divider-box my-4">
        <span>HOẶC KẾT NỐI TỨC THÌ</span>
      </div>

      <!-- 3 Nút Social Login -->
      <div class="row g-2 mb-4">
        <!-- Google -->
        <div class="col-4">
          <button type="button" class="btn-social w-100" @click="handleSocialLogin('Google')">
            <svg viewBox="0 0 24 24" width="18" height="18">
              <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.66v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.15z"/>
              <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.27v3.15C3.25 21.27 7.31 24 12 24z"/>
              <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.27C.46 8.2.0 10.04.0 12c0 1.96.46 3.8 1.27 5.42l4.01-3.15z"/>
              <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.73 1.27 6.58l4.01 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
            </svg>
            <span>Google</span>
          </button>
        </div>

        <!-- Facebook -->
        <div class="col-4">
          <button type="button" class="btn-social w-100" @click="handleSocialLogin('Facebook')">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="#1877F2">
              <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
            </svg>
            <span>Facebook</span>
          </button>
        </div>

        <!-- Apple -->
        <div class="col-4">
          <button type="button" class="btn-social w-100" @click="handleSocialLogin('Apple')">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="#17324D">
              <path d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M15.97 6.84c.66-.82 1.11-1.96.99-3.1-.96.04-2.12.64-2.8 1.45-.6.7-1.13 1.85-1 2.96 1.07.08 2.16-.54 2.81-1.31z"/>
            </svg>
            <span>Apple</span>
          </button>
        </div>
      </div>

      <!-- Footer Khối Thẻ Card: An Ninh & Trạng Thái Hệ Thống -->
      <div class="auth-card-footer pt-3 mt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2 text-start">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#126782" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
          </svg>
          <div>
            <div class="fw-bold font-11" style="color: #17324D;">Trung Tâm Xác Thực & An Ninh Dữ Liệu</div>
            <div class="font-10 text-muted-custom">Mã OTP 8 chữ số được gửi bảo mật qua email và mã hoá SSL 256-Bit.</div>
          </div>
        </div>
        <div class="d-flex align-items-center gap-2 font-11 text-muted-custom">
          <span class="text-teal-status fw-bold">● Hệ thống Sẵn Sàng 99.9%</span>
          <span>•</span>
          <span>Đà Nẵng Smart City Gov API Ready</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import api from '@/axios';

export default {
  name: 'DangKy',
  data() {
    return {
      loading: false,
      showPassword: false,
      showConfirmPassword: false,
      agreeTerms: true,
      dangKy: {
        ho_va_ten: '',
        so_dien_thoai: '',
        email: '',
        mat_khau: '',
        xac_nhan_mk: ''
      }
    };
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
    dangkyTaiKhoan() {
      if (!this.dangKy.ho_va_ten || !this.dangKy.email || !this.dangKy.mat_khau) {
        this.showToast('Vui lòng điền đầy đủ họ tên, email và mật khẩu!', 'warning');
        return;
      }
      if (this.dangKy.mat_khau.length < 6) {
        this.showToast('Mật khẩu phải có tối thiểu 6 ký tự!', 'warning');
        return;
      }
      if (this.dangKy.mat_khau !== this.dangKy.xac_nhan_mk) {
        this.showToast('Mật khẩu xác nhận không trùng khớp! Vui lòng kiểm tra lại.', 'warning');
        return;
      }
      if (!this.agreeTerms) {
        this.showToast('Vui lòng đồng ý với Điều khoản và Chính sách bảo mật!', 'warning');
        return;
      }

      this.loading = true;

      api.post('/api/dang-ky', this.dangKy)
        .then(response => {
          if (response.data.status) {
            this.showToast(response.data.message || 'Đăng ký tài khoản thành công! Mã xác thực 8 số đã gửi về email.', 'success');
            setTimeout(() => {
              this.$router.push({
                path: '/kich-hoat',
                query: {
                  email: this.dangKy.email.trim(),
                  ma: response.data.ma_xac_thuc || ''
                }
              });
            }, 1000);
          } else {
            this.showToast(response.data.message || 'Đăng ký thất bại!', 'error');
          }
        })
        .catch(error => {
          if (error.response && error.response.data) {
            const errors = error.response.data.errors;
            if (errors) {
              const firstKey = Object.keys(errors)[0];
              this.showToast(errors[firstKey][0], 'error');
            } else {
              this.showToast(error.response.data.message || 'Đã có lỗi xảy ra, vui lòng thử lại sau!', 'error');
            }
          } else {
            this.showToast('Đã có lỗi xảy ra, vui lòng thử lại sau!', 'error');
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },
    handleSignUp() {
      this.dangkyTaiKhoan();
    },
    handleSocialLogin(provider) {
      this.showToast(`Đang kết nối xác thực an toàn qua ${provider}...`, 'info');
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
  max-width: 680px;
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
  .back-home-pill {
    top: 12px;
    left: 12px;
    padding: 6px 12px;
    font-size: 11px;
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

.text-gradient-teal {
  color: #17BEBB;
}

.auth-subtitle {
  font-size: 12.5px;
  line-height: 1.55;
  color: #556B82;
  max-width: 480px;
}

/* Tab Capsule Switcher */
.tab-capsule {
  display: inline-flex;
  background: #F5FAFC;
  border: 1px solid rgba(18, 103, 130, 0.15);
  border-radius: 50px;
  padding: 4px;
  gap: 4px;
  box-shadow: inset 0 1px 3px rgba(18, 103, 130, 0.05);
}

.tab-btn {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 9px 24px;
  border-radius: 50px;
  font-size: 13px;
  font-weight: 600;
  color: #556B82;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.25s ease;
}

.tab-btn.active {
  background: linear-gradient(135deg, #17324D 0%, #126782 55%, #17BEBB 100%);
  color: #FFFFFF;
  box-shadow: 0 4px 14px rgba(18, 103, 130, 0.32);
}

.tab-btn:not(.active):hover {
  color: #126782;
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

.form-control-pill::placeholder {
  color: #8C9EA8;
  font-size: 12.5px;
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

/* Tiện ích */
.custom-checkbox {
  width: 15px;
  height: 15px;
  accent-color: #126782;
  border-radius: 4px;
  cursor: pointer;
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

/* Divider */
.divider-box {
  position: relative;
  text-align: center;
}
.divider-box::before {
  content: '';
  position: absolute;
  top: 50%;
  left: 0;
  right: 0;
  height: 1px;
  background: rgba(18, 103, 130, 0.12);
}
.divider-box span {
  position: relative;
  background: #FFFFFF;
  padding: 0 14px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.6px;
  color: #8C9EA8;
}

/* Social Buttons */
.btn-social {
  background: #F5FAFC;
  border: 1px solid rgba(18, 103, 130, 0.16);
  border-radius: 50px;
  padding: 9px 12px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  font-size: 12.5px;
  font-weight: 600;
  color: #17324D;
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-social:hover {
  background: #FFFFFF;
  border-color: #17BEBB;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(23, 190, 187, 0.15);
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

.font-10 {
  font-size: 10px;
}
.font-11 {
  font-size: 11px;
}
.font-12 {
  font-size: 12px;
}
</style>
