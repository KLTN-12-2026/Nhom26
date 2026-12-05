<template>
    <div class="partner-proposal-page">
        <header class="page-header">
            <div>
                <span class="eyebrow">ĐỒNG HÀNH CÙNG SMARTTRIP</span>
                <h1>Đề xuất địa điểm</h1>
                <p>Chia sẻ điểm đến mới cùng tọa độ chính xác để Ban Quản Trị thẩm định.</p>
            </div>
            <button class="btn btn-outline-primary" type="button" :disabled="dangTai" @click="taiDuLieu">
                {{ dangTai ? 'Đang tải...' : 'Tải lại danh sách' }}
            </button>
        </header>

        <div class="row g-4">
            <div class="col-12 col-xl-7">
                <form class="proposal-card" @submit.prevent="guiDeXuat">
                    <h2>Thông tin địa điểm</h2>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="ten-dia-diem">Tên địa điểm <span class="text-danger">*</span></label>
                            <input id="ten-dia-diem" v-model.trim="bieuMau.ten_dia_diem" class="form-control" maxlength="255" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="danh-muc">Danh mục <span class="text-danger">*</span></label>
                            <select id="danh-muc" v-model.number="bieuMau.ma_danh_muc" class="form-select" required>
                                <option disabled value="">Chọn danh mục</option>
                                <option v-for="danhMuc in danhSachDanhMuc" :key="danhMuc.ma_danh_muc" :value="danhMuc.ma_danh_muc">
                                    {{ danhMuc.ten_danh_muc }}
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="quan-huyen">Quận / huyện (tùy chọn)</label>
                            <select id="quan-huyen" v-model="bieuMau.ma_huyen_cu" class="form-select">
                                <option value="">Không chọn</option>
                                <option v-for="quanHuyen in dsQuanHuyen" :key="quanHuyen.ma_huyen" :value="quanHuyen.ma_huyen">
                                    {{ quanHuyen.ten_huyen }}
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phuong-xa">Phường / xã <span class="text-danger">*</span></label>
                            <select id="phuong-xa" v-model="bieuMau.ma_xa" class="form-select" required>
                                <option disabled value="">Chọn phường / xã</option>
                                <option v-for="xaPhuong in dsXaPhuong" :key="xaPhuong.ma_xa" :value="xaPhuong.ma_xa">
                                    {{ xaPhuong.ten_xa }}
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="dia-chi">Địa chỉ chi tiết <span class="text-danger">*</span></label>
                            <input id="dia-chi" v-model.trim="bieuMau.dia_chi" class="form-control" maxlength="255" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="mo-ta">Mô tả</label>
                            <textarea id="mo-ta" v-model.trim="bieuMau.mo_ta" class="form-control" rows="3" maxlength="10000"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="hinh-anh">Đường dẫn ảnh (tùy chọn)</label>
                            <input id="hinh-anh" v-model.trim="bieuMau.hinh_anh" class="form-control" type="url" maxlength="2000" placeholder="https://...">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label" for="gio-mo-cua">Giờ mở cửa</label>
                            <input id="gio-mo-cua" v-model="bieuMau.gio_mo_cua" class="form-control" type="time">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label" for="gio-dong-cua">Giờ đóng cửa</label>
                            <input id="gio-dong-cua" v-model="bieuMau.gio_dong_cua" class="form-control" type="time">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label" for="gia-tham-khao">Giá tham khảo</label>
                            <input id="gia-tham-khao" v-model.number="bieuMau.gia_tham_khao" class="form-control" type="number" min="0" step="1000">
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label" for="thoi-luong">Thời lượng (phút)</label>
                            <input id="thoi-luong" v-model.number="bieuMau.thoi_luong_tham_quan" class="form-control" type="number" min="1" max="1440">
                        </div>
                    </div>

                    <section class="map-section">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <div>
                                <h2 class="mb-1">Vị trí trên bản đồ</h2>
                                <p class="text-muted mb-0">Nhấp bản đồ hoặc kéo ghim để chọn tọa độ.</p>
                            </div>
                            <button class="btn btn-outline-primary btn-sm" type="button" @click="layGpsHienTai">
                                Dùng GPS hiện tại
                            </button>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label" for="vi-do">Vĩ độ</label>
                                <input id="vi-do" v-model.number="bieuMau.vi_do" class="form-control" type="number" step="any" min="-90" max="90" required @change="capNhatToaDoThuCong">
                            </div>
                            <div class="col-6">
                                <label class="form-label" for="kinh-do">Kinh độ</label>
                                <input id="kinh-do" v-model.number="bieuMau.kinh_do" class="form-control" type="number" step="any" min="-180" max="180" required @change="capNhatToaDoThuCong">
                            </div>
                        </div>
                        <div ref="mapContainer" class="map-container" role="application" aria-label="Bản đồ chọn vị trí địa điểm"></div>
                        <small class="text-muted d-block mt-2">
                            Tọa độ: {{ bieuMau.vi_do }}, {{ bieuMau.kinh_do }}
                        </small>
                    </section>

                    <fieldset v-if="tatCaThe.length" class="tag-section">
                        <legend class="form-label">Thẻ sở thích (tùy chọn)</legend>
                        <label v-for="the in tatCaThe" :key="the.id" class="tag-choice">
                            <input v-model="theDaChon" type="checkbox" :value="the.id">
                            <span>{{ the.name }}</span>
                        </label>
                    </fieldset>

                    <label class="commitment">
                        <input v-model="bieuMau.cam_ket" type="checkbox" required>
                        <span>Tôi cam kết thông tin và vị trí đề xuất là chính xác.</span>
                    </label>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button class="btn btn-light" type="button" :disabled="dangGui" @click="lamMoiBieuMau">Làm mới</button>
                        <button class="btn btn-primary" type="submit" :disabled="dangGui">
                            {{ dangGui ? 'Đang gửi...' : 'Gửi đề xuất' }}
                        </button>
                    </div>
                </form>
            </div>

            <aside class="col-12 col-xl-5">
                <section class="proposal-card history-card">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h2 class="mb-1">Đề xuất của bạn</h2>
                            <p class="text-muted mb-0">Theo dõi trạng thái các địa điểm đã gửi.</p>
                        </div>
                        <span class="count-badge">{{ danhSachDeXuat.length }}</span>
                    </div>
                    <div v-if="dangTai" class="empty-state">Đang tải dữ liệu...</div>
                    <div v-else-if="danhSachDeXuat.length === 0" class="empty-state">
                        Chưa có đề xuất nào.
                    </div>
                    <article v-for="diaDiem in danhSachDeXuat" :key="diaDiem.ma_dia_diem" class="history-item">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <h3>{{ diaDiem.ten_dia_diem }}</h3>
                                <p>{{ diaDiem.dia_chi }}</p>
                            </div>
                            <span class="status-badge" :class="`status-${diaDiem.trang_thai_duyet}`">
                                {{ tenTrangThai(diaDiem.trang_thai_duyet) }}
                            </span>
                        </div>
                        <small class="text-muted">{{ dinhDangNgay(diaDiem.created_at) }}</small>
                        <div class="d-flex gap-2 mt-3">
                            <button class="btn btn-sm btn-outline-primary" type="button" @click="xemViTriTrenBanDo(diaDiem)">
                                Xem vị trí
                            </button>
                            <button
                                v-if="diaDiem.trang_thai_duyet !== 'da_duyet'"
                                class="btn btn-sm btn-outline-danger"
                                type="button"
                                :disabled="dangXoa === diaDiem.ma_dia_diem"
                                @click="xoaDeXuat(diaDiem)"
                            >
                                {{ dangXoa === diaDiem.ma_dia_diem ? 'Đang rút...' : 'Rút đề xuất' }}
                            </button>
                        </div>
                    </article>
                </section>
            </aside>
        </div>
    </div>
</template>

<script>
import api from '@/axios';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const TOA_DO_MAC_DINH = [16.0544, 108.2022];

export default {
    name: 'DeXuatDiaDiem',
    data() {
        return {
            dangTai: false,
            dangGui: false,
            dangXoa: null,
            danhSachDeXuat: [],
            danhSachDanhMuc: [],
            dsQuanHuyen: [],
            dsXaPhuong: [],
            tatCaThe: [],
            theDaChon: [],
            banDoLeaflet: null,
            diemDanhDauLeaflet: null,
            bieuMau: {
                ten_dia_diem: '',
                ma_danh_muc: '',
                ma_huyen_cu: '',
                ma_xa: '',
                dia_chi: '',
                vi_do: TOA_DO_MAC_DINH[0],
                kinh_do: TOA_DO_MAC_DINH[1],
                hinh_anh: '',
                mo_ta: '',
                gio_mo_cua: '',
                gio_dong_cua: '',
                gia_tham_khao: 0,
                thoi_luong_tham_quan: 60,
                cam_ket: false
            }
        };
    },
    mounted() {
        this.khoiTaoBanDoLeaflet();
        this.taiDuLieu();
    },
    beforeUnmount() {
        if (this.banDoLeaflet) {
            this.banDoLeaflet.remove();
            this.banDoLeaflet = null;
        }
    },
    methods: {
        hienThongBao(thongBao, loai) {
            if (loai === 'success') this.$toast.success(thongBao);
            else this.$toast.error(thongBao);
        },
        khoiTaoBanDoLeaflet() {
            this.$nextTick(() => {
                if (!this.$refs.mapContainer) return;

                this.banDoLeaflet = L.map(this.$refs.mapContainer).setView(TOA_DO_MAC_DINH, 13);
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(this.banDoLeaflet);

                this.diemDanhDauLeaflet = L.marker(TOA_DO_MAC_DINH, { draggable: true }).addTo(this.banDoLeaflet);
                this.diemDanhDauLeaflet.on('dragend', () => {
                    this.capNhatToaDoTuGhim();
                });
                this.banDoLeaflet.on('click', (suKien) => {
                    this.capNhatGhim(suKien.latlng.lat, suKien.latlng.lng, false);
                });
                window.setTimeout(() => this.banDoLeaflet?.invalidateSize(), 0);
            });
        },
        capNhatToaDoTuGhim() {
            const viTri = this.diemDanhDauLeaflet.getLatLng();
            this.bieuMau.vi_do = Number(viTri.lat.toFixed(6));
            this.bieuMau.kinh_do = Number(viTri.lng.toFixed(6));
        },
        capNhatGhim(viDo, kinhDo, diChuyenBanDo = true) {
            if (!Number.isFinite(viDo) || !Number.isFinite(kinhDo) || Math.abs(viDo) > 90 || Math.abs(kinhDo) > 180) {
                this.hienThongBao('Vui lòng nhập tọa độ hợp lệ.', 'error');
                return;
            }
            this.bieuMau.vi_do = Number(viDo.toFixed(6));
            this.bieuMau.kinh_do = Number(kinhDo.toFixed(6));
            this.diemDanhDauLeaflet?.setLatLng([viDo, kinhDo]);
            if (diChuyenBanDo) this.banDoLeaflet?.panTo([viDo, kinhDo]);
        },
        capNhatToaDoThuCong() {
            this.capNhatGhim(Number(this.bieuMau.vi_do), Number(this.bieuMau.kinh_do));
        },
        layGpsHienTai() {
            if (!navigator.geolocation) {
                this.hienThongBao('Thiết bị không hỗ trợ lấy vị trí GPS.', 'error');
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (viTri) => {
                    this.capNhatGhim(viTri.coords.latitude, viTri.coords.longitude);
                },
                () => this.hienThongBao('Không thể lấy vị trí GPS. Vui lòng kiểm tra quyền truy cập vị trí.', 'error'),
                { enableHighAccuracy: true, timeout: 10000 }
            );
        },
        async taiDuLieu() {
            this.dangTai = true;
            try {
                const res = await api.get('/api/doi-tac/de-xuat-dia-diem/get-data');
                if (res.data.status !== 1) {
                    this.hienThongBao(res.data.message || 'Không thể tải dữ liệu đề xuất.', 'error');
                    return;
                }
                this.danhSachDeXuat = res.data.data || [];
                this.danhSachDanhMuc = res.data.danh_mucs || [];
                this.dsQuanHuyen = res.data.quan_huyens || [];
                this.dsXaPhuong = res.data.xa_phuongs || [];
                this.tatCaThe = res.data.tags || [];
            } catch (loi) {
                console.error('Lỗi tải dữ liệu đề xuất địa điểm:', loi);
                this.hienThongBao(loi.response?.data?.message || 'Không thể tải dữ liệu đề xuất.', 'error');
            } finally {
                this.dangTai = false;
            }
        },
        async guiDeXuat() {
            if (!this.bieuMau.cam_ket) {
                this.hienThongBao('Vui lòng xác nhận thông tin trước khi gửi.', 'error');
                return;
            }

            this.dangGui = true;
            const duLieuGui = {
                ten_dia_diem: this.bieuMau.ten_dia_diem,
                ma_danh_muc: this.bieuMau.ma_danh_muc,
                ma_huyen_cu: this.bieuMau.ma_huyen_cu || null,
                ma_xa: this.bieuMau.ma_xa,
                dia_chi: this.bieuMau.dia_chi,
                vi_do: Number(this.bieuMau.vi_do),
                kinh_do: Number(this.bieuMau.kinh_do),
                hinh_anh: this.bieuMau.hinh_anh || null,
                mo_ta: this.bieuMau.mo_ta || null,
                gio_mo_cua: this.bieuMau.gio_mo_cua || null,
                gio_dong_cua: this.bieuMau.gio_dong_cua || null,
                gia_tham_khao: Number(this.bieuMau.gia_tham_khao) || 0,
                thoi_luong_tham_quan: Number(this.bieuMau.thoi_luong_tham_quan) || 60,
                tags: this.theDaChon
            };

            try {
                const res = await api.post('/api/doi-tac/de-xuat-dia-diem/store', duLieuGui);
                if (res.data.status !== 1) {
                    this.hienThongBao(res.data.message || 'Không thể gửi đề xuất.', 'error');
                    return;
                }
                this.hienThongBao(res.data.message || 'Đã gửi đề xuất địa điểm.', 'success');
                this.lamMoiBieuMau();
                await this.taiDuLieu();
            } catch (loi) {
                console.error('Lỗi gửi đề xuất địa điểm:', loi);
                const errors = loi.response?.data?.errors;
                const firstError = errors ? Object.values(errors)[0]?.[0] : null;
                this.hienThongBao(firstError || loi.response?.data?.message || 'Không thể gửi đề xuất địa điểm.', 'error');
            } finally {
                this.dangGui = false;
            }
        },
        async xoaDeXuat(diaDiem) {
            this.dangXoa = diaDiem.ma_dia_diem;
            try {
                const res = await api.post('/api/doi-tac/de-xuat-dia-diem/delete', {
                    ma_dia_diem: diaDiem.ma_dia_diem
                });
                if (res.data.status !== 1) {
                    this.hienThongBao(res.data.message || 'Không thể rút đề xuất này.', 'error');
                    return;
                }
                this.hienThongBao(res.data.message || 'Đã rút đề xuất.', 'success');
                await this.taiDuLieu();
            } catch (loi) {
                console.error('Lỗi rút đề xuất địa điểm:', loi);
                this.hienThongBao(loi.response?.data?.message || 'Không thể rút đề xuất.', 'error');
            } finally {
                this.dangXoa = null;
            }
        },
        xemViTriTrenBanDo(diaDiem) {
            this.capNhatGhim(Number(diaDiem.vi_do), Number(diaDiem.kinh_do));
            this.banDoLeaflet?.setZoom(15);
            this.$refs.mapContainer?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        },
        lamMoiBieuMau() {
            this.bieuMau = {
                ten_dia_diem: '',
                ma_danh_muc: '',
                ma_huyen_cu: '',
                ma_xa: '',
                dia_chi: '',
                vi_do: TOA_DO_MAC_DINH[0],
                kinh_do: TOA_DO_MAC_DINH[1],
                hinh_anh: '',
                mo_ta: '',
                gio_mo_cua: '',
                gio_dong_cua: '',
                gia_tham_khao: 0,
                thoi_luong_tham_quan: 60,
                cam_ket: false
            };
            this.theDaChon = [];
            this.capNhatGhim(...TOA_DO_MAC_DINH);
        },
        tenTrangThai(trangThai) {
            return {
                cho_duyet: 'Chờ duyệt',
                can_bo_sung: 'Cần bổ sung',
                tu_choi: 'Từ chối',
                da_duyet: 'Đã duyệt'
            }[trangThai] || trangThai;
        },
        dinhDangNgay(ngay) {
            if (!ngay) return '';
            return new Date(ngay).toLocaleString('vi-VN');
        }
    }
};
</script>

<style scoped>
.partner-proposal-page {
    padding: 1.25rem;
    color: #17324d;
}

.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.page-header h1 {
    margin: 0.3rem 0;
    font-size: 1.65rem;
    font-weight: 750;
}

.page-header p,
.map-section p,
.history-card p {
    color: #64748b;
    font-size: 0.9rem;
}

.eyebrow {
    color: #0f766e;
    font-size: 0.72rem;
    font-weight: 800;
    letter-spacing: 0.08em;
}

.proposal-card {
    padding: 1.25rem;
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    background: #fff;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
}

.proposal-card h2 {
    margin-bottom: 1.1rem;
    font-size: 1.08rem;
    font-weight: 700;
}

.map-section {
    margin-top: 1.5rem;
    padding-top: 1.25rem;
    border-top: 1px solid #e2e8f0;
}

.map-container {
    z-index: 0;
    height: 340px;
    overflow: hidden;
    border: 1px solid #cbd5e1;
    border-radius: 0.75rem;
}

.tag-section {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin: 1.25rem 0 0;
    padding: 0;
    border: 0;
}

.tag-section legend {
    float: none;
    width: 100%;
}

.tag-choice {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.35rem 0.65rem;
    border: 1px solid #cbd5e1;
    border-radius: 999px;
    color: #334155;
    font-size: 0.82rem;
}

.commitment {
    display: flex;
    gap: 0.55rem;
    align-items: flex-start;
    margin-top: 1.25rem;
    color: #475569;
    font-size: 0.88rem;
}

.history-card {
    position: sticky;
    top: 1rem;
}

.count-badge {
    display: inline-grid;
    min-width: 2rem;
    height: 2rem;
    place-items: center;
    border-radius: 999px;
    background: #e6f4f8;
    color: #126782;
    font-weight: 700;
}

.history-item {
    padding: 1rem 0;
    border-top: 1px solid #e2e8f0;
}

.history-item h3 {
    margin: 0 0 0.25rem;
    font-size: 0.95rem;
    font-weight: 700;
}

.history-item p {
    margin: 0;
    font-size: 0.82rem;
}

.status-badge {
    padding: 0.25rem 0.55rem;
    border-radius: 999px;
    background: #fef3c7;
    color: #92400e;
    font-size: 0.7rem;
    font-weight: 700;
    white-space: nowrap;
}

.status-da_duyet {
    background: #dcfce7;
    color: #166534;
}

.status-can_bo_sung {
    background: #ffedd5;
    color: #9a3412;
}

.status-tu_choi {
    background: #fee2e2;
    color: #991b1b;
}

.empty-state {
    padding: 2rem 1rem;
    border-radius: 0.75rem;
    background: #f8fafc;
    color: #64748b;
    text-align: center;
}

@media (max-width: 767.98px) {
    .partner-proposal-page {
        padding: 0.75rem;
    }

    .page-header {
        flex-direction: column;
    }

    .map-container {
        height: 280px;
    }
}
</style>
