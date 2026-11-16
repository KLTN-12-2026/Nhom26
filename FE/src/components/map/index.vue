
<script setup>
import {
    ref,
    computed,
    onMounted,
    onBeforeUnmount,
    nextTick,
    watch
} from 'vue'

import L from 'leaflet'
import 'leaflet/dist/leaflet.css'
import api from '../../axios'

// ==========================================
// 1. STATE
// ==========================================

const mapContainer = ref(null)

const places = ref([])
const categoriesList = ref([])
const areasList = ref([])
const isLoading = ref(false)
const errorMessage = ref('')

const searchQuery = ref('')
const selectedArea = ref('all')
const selectedCategory = ref('all')
const selectedPlace = ref(null)

let map = null
let markersLayer = null
let markersById = new Map()

// Màu marker theo mã danh mục
const markerColors = [
    '#126782',
    '#17BEBB',
    '#F59E0B',
    '#8B5CF6',
    '#EF4444',
    '#0EA5E9',
    '#22C55E',
    '#EC4899',
    '#D97706',
    '#2563EB'
]

function getCategoryColor(id) {
    return markerColors[
        Math.abs(Number(id) || 0) % markerColors.length
    ]
}

// ==========================================
// 2. DANH MỤC & QUẬN HUYỆN
// ==========================================

const categories = computed(() => {
    if (categoriesList.value && categoriesList.value.length > 0) {
        return categoriesList.value
    }

    // Tự động tổng hợp từ danh sách địa điểm nếu chưa tải xong danh_muc
    const map = new Map()
    places.value.forEach(place => {
        const id = place.ma_danh_muc
        if (id && !map.has(String(id))) {
            map.set(String(id), {
                ma_danh_muc: id,
                ten_danh_muc: place.ten_danh_muc || `Danh mục ${id}`,
                bieu_tuong: place.bieu_tuong || 'fa-map-pin'
            })
        }
    })

    return Array.from(map.values()).sort((a, b) => Number(a.ma_danh_muc) - Number(b.ma_danh_muc))
})

const areas = computed(() => {
    if (areasList.value && areasList.value.length > 0) {
        return areasList.value
    }

    // Tự động trích xuất quận huyện từ danh sách địa điểm
    const map = new Map()
    places.value.forEach(place => {
        if (place.ten_huyen && !map.has(place.ten_huyen)) {
            map.set(place.ten_huyen, {
                ma_huyen: place.ma_huyen || place.ten_huyen,
                ten_huyen: place.ten_huyen
            })
        }
    })

    if (map.size > 0) {
        return Array.from(map.values())
    }

    // Mặc định các quận huyện trọng điểm du lịch Đà Nẵng & Hội An
    return [
        { ma_huyen: '490', ten_huyen: 'Quận Hải Châu' },
        { ma_huyen: '491', ten_huyen: 'Quận Thanh Khê' },
        { ma_huyen: '492', ten_huyen: 'Quận Sơn Trà' },
        { ma_huyen: '493', ten_huyen: 'Quận Ngũ Hành Sơn' },
        { ma_huyen: '494', ten_huyen: 'Quận Liên Chiểu' },
        { ma_huyen: '495', ten_huyen: 'Quận Cẩm Lệ' },
        { ma_huyen: '497', ten_huyen: 'Huyện Hòa Vang' },
        { ma_huyen: '503', ten_huyen: 'Thành phố Hội An' }
    ]
})

// ==========================================
// 3. TÌM KIẾM VÀ LỌC
// ==========================================

const filteredPlaces = computed(() => {
    const keyword = searchQuery.value.trim().toLocaleLowerCase('vi')

    return places.value.filter(place => {
        const matchesSearch = !keyword || [
            place.ten_dia_diem,
            place.mo_ta,
            place.dia_chi,
            place.ten_danh_muc,
            place.ten_huyen,
            place.ten_xa
        ].some(value =>
            String(value || '')
                .toLocaleLowerCase('vi')
                .includes(keyword)
        )

        const matchesCategory =
            selectedCategory.value === 'all' ||
            String(place.ma_danh_muc) === String(selectedCategory.value)

        let matchesArea = true
        if (selectedArea.value && selectedArea.value !== 'all') {
            const areaVal = String(selectedArea.value).trim().toLocaleLowerCase('vi')
            const foundAreaObj = areas.value.find(
                a => String(a.ma_huyen).trim().toLocaleLowerCase('vi') === areaVal ||
                     a.ten_huyen?.trim().toLocaleLowerCase('vi') === areaVal
            )
            const targetName = foundAreaObj?.ten_huyen?.toLocaleLowerCase('vi') || areaVal
            const rawTargetName = targetName.replace(/^(quận|huyện|thành phố|tp\.?)\s+/i, '')

            matchesArea = (place.ma_huyen && String(place.ma_huyen).trim().toLocaleLowerCase('vi') === areaVal) ||
                          (place.ten_huyen && place.ten_huyen.toLocaleLowerCase('vi') === targetName) ||
                          (place.ten_huyen && place.ten_huyen.toLocaleLowerCase('vi').replace(/^(quận|huyện|thành phố|tp\.?)\s+/i, '') === rawTargetName) ||
                          (place.dia_chi && place.dia_chi.toLocaleLowerCase('vi').includes(rawTargetName))
        }

        return matchesSearch && matchesCategory && matchesArea
    })
})

const totalPlaces = computed(() => places.value.length)
const filteredCount = computed(() => filteredPlaces.value.length)
const hasActiveFilters = computed(() => {
    return Boolean(
        searchQuery.value.trim() ||
        selectedCategory.value !== 'all' ||
        selectedArea.value !== 'all'
    )
})

// ==========================================
// 4. ĐỊNH DẠNG DỮ LIỆU & HÌNH ẢNH
// ==========================================

function getImageUrl(url) {
    if (!url) return ''
    if (/^(https?:|\/\/|data:)/i.test(url)) return url
    const apiBase = import.meta.env.VITE_API_BASE_URL || 'http://127.0.0.1:8000'
    const cleanBase = apiBase.replace(/\/+$/, '')
    const cleanPath = String(url).replace(/^\/+/, '')
    return `${cleanBase}/${cleanPath}`
}

function formatPrice(price) {
    const value = Number(price || 0)

    if (value === 0) return 'Miễn phí'

    return value.toLocaleString('vi-VN') + ' đ'
}

function formatTime(time) {
    return time ? String(time).slice(0, 5) : '--:--'
}

// ==========================================
// 5. POPUP TRÊN BẢN ĐỒ
// ==========================================

function createPopupContent(place) {
    const wrapper = document.createElement('div')
    wrapper.className = 'place-popup'

    const imgUrl = getImageUrl(place.hinh_anh)
    if (imgUrl) {
        const image = document.createElement('img')
        image.src = imgUrl
        image.alt = place.ten_dia_diem || 'Địa điểm'
        image.className = 'popup-image'
        image.loading = 'lazy'
        image.onerror = () => image.remove()
        wrapper.appendChild(image)
    }

    const title = document.createElement('h3')
    title.textContent = place.ten_dia_diem
    wrapper.appendChild(title)

    if (place.ten_danh_muc) {
        const catBadge = document.createElement('span')
        catBadge.className = 'popup-category-badge'
        catBadge.textContent = place.ten_danh_muc
        wrapper.appendChild(catBadge)
    }

    if (place.ten_huyen) {
        const distBadge = document.createElement('span')
        distBadge.className = 'popup-district-badge'
        distBadge.textContent = place.ten_huyen
        wrapper.appendChild(distBadge)
    }

    const address = document.createElement('p')
    address.textContent = place.dia_chi || 'Chưa có địa chỉ'
    wrapper.appendChild(address)

    const price = document.createElement('p')
    price.textContent = 'Giá: ' + formatPrice(place.gia_tham_khao)
    wrapper.appendChild(price)

    const hours = document.createElement('p')
    hours.textContent =
        `Giờ mở cửa: ${formatTime(place.gio_mo_cua)} - ${formatTime(place.gio_dong_cua)}`
    wrapper.appendChild(hours)

    return wrapper
}

// ==========================================
// 6. KHỞI TẠO BẢN ĐỒ
// ==========================================

function initMap() {
    if (!mapContainer.value || map) return

    map = L.map(mapContainer.value, {
        zoomControl: true
    }).setView([16.0544, 108.2022], 11)

    L.tileLayer(
        'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            maxZoom: 19,
            attribution:
                '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }
    ).addTo(map)

    markersLayer = L.layerGroup().addTo(map)
}

// ==========================================
// 7. HIỂN THỊ MARKER (CHỐNG CHỒNG LẤN TỌA ĐỘ)
// ==========================================

function renderMarkers() {
    if (!map || !markersLayer) return

    markersLayer.clearLayers()
    markersById.clear()

    // Đếm số lượng marker tại các vị trí gần nhau/trùng nhau
    const coordCounts = new Map()
    filteredPlaces.value.forEach(place => {
        const key = `${Number(place.vi_do).toFixed(5)},${Number(place.kinh_do).toFixed(5)}`
        coordCounts.set(key, (coordCounts.get(key) || 0) + 1)
    })

    const coordIndex = new Map()

    filteredPlaces.value.forEach(place => {
        let lat = Number(place.vi_do)
        let lng = Number(place.kinh_do)
        const key = `${lat.toFixed(5)},${lng.toFixed(5)}`
        const totalAtCoord = coordCounts.get(key) || 1

        // Xử lý chống đè marker nếu trùng tọa độ
        if (totalAtCoord > 1) {
            const idx = coordIndex.get(key) || 0
            coordIndex.set(key, idx + 1)
            const angle = (idx * (2 * Math.PI)) / totalAtCoord
            const offsetDist = 0.00035 // ~35 mét dãn đều theo vòng tròn
            lat += offsetDist * Math.cos(angle)
            lng += offsetDist * Math.sin(angle)
        }

        const marker = L.circleMarker(
            [lat, lng],
            {
                radius: 9,
                color: getCategoryColor(place.ma_danh_muc),
                weight: 2,
                fillColor: getCategoryColor(place.ma_danh_muc),
                fillOpacity: 0.9
            }
        )

        marker.bindPopup(
            createPopupContent(place),
            {
                maxWidth: 280,
                minWidth: 210
            }
        )

        marker.on('click', () => {
            selectedPlace.value = place
        })

        marker.addTo(markersLayer)

        markersById.set(
            String(place.ma_dia_diem),
            marker
        )
    })
}

// ==========================================
// 8. TỰ ĐỘNG CĂN BẢN ĐỒ
// ==========================================

function fitMapToPlaces(list = filteredPlaces.value) {
    if (!map || !list.length) return

    const bounds = list.map(place => [
        Number(place.vi_do),
        Number(place.kinh_do)
    ])

    if (bounds.length > 1) {
        map.fitBounds(bounds, {
            padding: [40, 40],
            maxZoom: 12
        })
    } else {
        map.setView(bounds[0], 14)
    }
}

// ==========================================
// 9. CHỌN ĐỊA ĐIỂM TỪ DANH SÁCH
// ==========================================

function selectPlace(place) {
    selectedPlace.value = place

    const marker = markersById.get(
        String(place.ma_dia_diem)
    )

    if (!marker || !map) return

    const lat = Number(place.vi_do)
    const lng = Number(place.kinh_do)

    map.flyTo(
        [lat, lng],
        Math.max(map.getZoom(), 14),
        {
            duration: 0.7
        }
    )

    marker.openPopup()
}

function clearFilters() {
    searchQuery.value = ''
    selectedArea.value = 'all'
    selectedCategory.value = 'all'
    selectedPlace.value = null
}

// ==========================================
// 10. LẤY DỮ LIỆU LARAVEL
// ==========================================

async function loadPlaces() {
    if (isLoading.value) return

    isLoading.value = true
    errorMessage.value = ''

    try {
        const response = await api.get('/api/ban-do/get-data')

        const result = response.data

        if (!result.success || !Array.isArray(result.data)) {
            throw new Error('Dữ liệu API không hợp lệ.')
        }

        if (Array.isArray(result.danh_muc)) {
            categoriesList.value = result.danh_muc
        }

        if (Array.isArray(result.quan_huyen)) {
            areasList.value = result.quan_huyen
        }

        places.value = result.data.filter(place => {
            if (
                place.vi_do === null ||
                place.kinh_do === null ||
                place.vi_do === '' ||
                place.kinh_do === ''
            ) return false

            const lat = Number(place.vi_do)
            const lng = Number(place.kinh_do)

            return (
                Number.isFinite(lat) &&
                Number.isFinite(lng) &&
                lat >= -90 &&
                lat <= 90 &&
                lng >= -180 &&
                lng <= 180
            )
        })

        selectedPlace.value = null

        await nextTick()

        renderMarkers()
        fitMapToPlaces(places.value)

        if (map) {
            map.invalidateSize()
        }

        console.log('Địa điểm đã tải:', places.value)

    } catch (error) {
        console.error('Lỗi tải địa điểm:', error)

        errorMessage.value =
            error.response?.data?.message ||
            error.message ||
            'Không thể kết nối đến máy chủ.'

    } finally {
        isLoading.value = false
    }
}

// Tự cập nhật marker khi tìm kiếm hoặc lọc
watch(filteredPlaces, () => {
    renderMarkers()

    if (
        selectedPlace.value &&
        !filteredPlaces.value.some(
            place => place.ma_dia_diem === selectedPlace.value.ma_dia_diem
        )
    ) {
        selectedPlace.value = null
    }
})

// ==========================================
// 11. VÒNG ĐỜI COMPONENT & REALTIME SYNC
// ==========================================

let broadcastChannel = null

function handleExternalUpdate(event) {
    if (event?.key === 'diadiem_updated' || event?.action === 'reload' || event?.type === 'diadiem-updated') {
        loadPlaces()
    }
}

onMounted(async () => {
    await nextTick()

    initMap()
    await loadPlaces()

    // Lắng nghe cập nhật từ các tab/trang quản trị khác
    try {
        if (typeof window !== 'undefined' && 'BroadcastChannel' in window) {
            broadcastChannel = new BroadcastChannel('diadiem_channel')
            broadcastChannel.onmessage = (event) => {
                if (event.data?.action === 'reload' || event.data?.type === 'place_updated') {
                    loadPlaces()
                }
            }
        }
    } catch (e) {
        console.warn('BroadcastChannel not supported', e)
    }

    if (typeof window !== 'undefined') {
        window.addEventListener('storage', handleExternalUpdate)
        window.addEventListener('diadiem-updated', handleExternalUpdate)
    }
})

onBeforeUnmount(() => {
    if (broadcastChannel) {
        broadcastChannel.close()
        broadcastChannel = null
    }

    if (typeof window !== 'undefined') {
        window.removeEventListener('storage', handleExternalUpdate)
        window.removeEventListener('diadiem-updated', handleExternalUpdate)
    }

    if (map) {
        map.remove()
        map = null
        markersLayer = null
        markersById.clear()
    }
})
</script>

<template>
    <div class="travel-map-page">

        <!-- HEADER -->
        <header class="map-header">
            <div class="header-title">
                <div class="header-icon">✦</div>

                <div>
                    <h1>Bản đồ du lịch Đà Nẵng</h1>
                    <p>Khám phá và lựa chọn điểm đến yêu thích</p>
                </div>
            </div>

            <div class="header-actions">
                <span class="total-badge">
                    {{ filteredCount }} địa điểm
                </span>

                <button
                    class="refresh-button"
                    @click="loadPlaces"
                    :disabled="isLoading"
                >
                    ↻ {{ isLoading ? 'Đang tải...' : 'Làm mới' }}
                </button>
            </div>
        </header>

        <!-- ERROR -->
        <div v-if="errorMessage" class="error-message">
            {{ errorMessage }}
        </div>

        <!-- MAIN LAYOUT -->
        <div class="map-layout">

            <!-- SIDEBAR -->
            <aside class="map-sidebar">

                <div class="sidebar-heading">
                    <h2>Khám phá địa điểm</h2>
                    <span class="sidebar-count">{{ filteredCount }} kết quả</span>
                </div>

                <!-- PLACE LIST -->
                <div class="place-list">

                    <div
                        v-if="isLoading"
                        class="empty-state"
                    >
                        Đang tải danh sách địa điểm...
                    </div>

                    <div
                        v-else-if="filteredPlaces.length === 0"
                        class="empty-state"
                    >
                        Không tìm thấy địa điểm phù hợp.
                    </div>

                    <button
                        v-for="place in filteredPlaces"
                        :key="place.ma_dia_diem"
                        type="button"
                        class="place-card"
                        :class="{
                            active: selectedPlace?.ma_dia_diem === place.ma_dia_diem
                        }"
                        @click="selectPlace(place)"
                    >

                        <div class="place-thumbnail">
                            <img
                                v-if="place.hinh_anh"
                                :src="getImageUrl(place.hinh_anh)"
                                :alt="place.ten_dia_diem"
                                loading="lazy"
                                @error="$event.target.style.display = 'none'"
                            />

                            <span v-else>📍</span>
                        </div>

                        <div class="place-card-info">

                            <strong>{{ place.ten_dia_diem }}</strong>

                            <div class="place-badges-row">
                                <span v-if="place.ten_danh_muc" class="place-category-badge">
                                    {{ place.ten_danh_muc }}
                                </span>
                                <span v-if="place.ten_huyen" class="place-district-badge">
                                    {{ place.ten_huyen }}
                                </span>
                            </div>

                            <span class="place-address">
                                {{ place.dia_chi }}
                            </span>

                            <span class="place-price">
                                {{ formatPrice(place.gia_tham_khao) }}
                            </span>

                        </div>

                        <span
                            class="category-dot"
                            :style="{
                                background: getCategoryColor(place.ma_danh_muc)
                            }"
                        ></span>

                    </button>

                </div>

                <!-- SELECTED PLACE DETAIL -->
                <div
                    v-if="selectedPlace"
                    class="selected-detail"
                >
                    <div class="detail-heading">
                        <strong>Thông tin địa điểm</strong>

                        <button
                            @click="selectedPlace = null"
                            aria-label="Đóng thông tin"
                        >
                            ×
                        </button>
                    </div>

                    <img
                        v-if="selectedPlace.hinh_anh"
                        :src="getImageUrl(selectedPlace.hinh_anh)"
                        :alt="selectedPlace.ten_dia_diem"
                        class="detail-image"
                        @error="$event.target.style.display = 'none'"
                    />

                    <h3>{{ selectedPlace.ten_dia_diem }}</h3>

                    <p>{{ selectedPlace.mo_ta }}</p>

                    <div v-if="selectedPlace.ten_danh_muc" class="detail-row">
                        <span>Danh mục</span>
                        <strong>{{ selectedPlace.ten_danh_muc }}</strong>
                    </div>

                    <div v-if="selectedPlace.ten_huyen" class="detail-row">
                        <span>Khu vực</span>
                        <strong>{{ selectedPlace.ten_huyen }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Địa chỉ</span>
                        <strong>{{ selectedPlace.dia_chi }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Giá tham khảo</span>
                        <strong>{{ formatPrice(selectedPlace.gia_tham_khao) }}</strong>
                    </div>

                    <div class="detail-row">
                        <span>Thời lượng</span>
                        <strong>{{ selectedPlace.thoi_luong_tham_quan }} phút</strong>
                    </div>

                    <div class="detail-row">
                        <span>Giờ hoạt động</span>
                        <strong>
                            {{ formatTime(selectedPlace.gio_mo_cua) }}
                            -
                            {{ formatTime(selectedPlace.gio_dong_cua) }}
                        </strong>
                    </div>
                </div>

            </aside>

            <!-- MAP -->
            <main class="map-main">

                <!-- THANH BỘ LỌC NẰM NGANG TRÊN BẢN ĐỒ -->
                <div class="map-filter-bar">
                    <!-- TÌM KIẾM -->
                    <div class="filter-search-box">
                        <span class="search-icon">⌕</span>
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Tìm tên địa điểm, mô tả..."
                        />
                        <button
                            v-if="searchQuery"
                            type="button"
                            class="clear-text-btn"
                            @click="searchQuery = ''"
                            title="Xóa tìm kiếm"
                        >
                            ×
                        </button>
                    </div>

                    <!-- DANH MỤC -->
                    <div class="filter-select-wrapper">
                        <select v-model="selectedCategory" class="filter-select">
                            <option value="all">Tất cả danh mục ({{ places.length }})</option>
                            <option
                                v-for="cat in categories"
                                :key="cat.ma_danh_muc"
                                :value="String(cat.ma_danh_muc)"
                            >
                                {{ cat.ten_danh_muc }}
                            </option>
                        </select>
                    </div>

                    <!-- QUẬN HUYỆN -->
                    <div class="filter-select-wrapper">
                        <select v-model="selectedArea" class="filter-select">
                            <option value="all">Tất cả khu vực / quận huyện</option>
                            <option
                                v-for="area in areas"
                                :key="area.ma_huyen || area.ten_huyen"
                                :value="String(area.ma_huyen || area.ten_huyen)"
                            >
                                {{ area.ten_huyen }}
                            </option>
                        </select>
                    </div>

                    <!-- XÓA BỘ LỌC -->
                    <button
                        type="button"
                        class="clear-filter-btn"
                        @click="clearFilters"
                        :class="{ active: hasActiveFilters }"
                        title="Xóa bộ lọc về mặc định"
                    >
                        ↺ Xóa bộ lọc
                    </button>
                </div>

                <div
                    ref="mapContainer"
                    class="map-container"
                ></div>

                <div class="map-footer">
                    <span>
                        {{ filteredCount }} địa điểm đang hiển thị
                    </span>

                    <span class="map-status">
                        <i></i>
                        OpenStreetMap
                    </span>
                </div>

            </main>

        </div>
    </div>
</template>

<style scoped>
.travel-map-page {
    height: calc(100vh - 16px);
    min-height: 620px;
    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 16px;
    box-sizing: border-box;
    background: #f5fafb;
    color: #243746;
    font-family: inherit;
}

/* HEADER */

.map-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    flex-shrink: 0;
}

.header-title {
    display: flex;
    align-items: center;
    gap: 12px;
}

.header-icon {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    background: #126782;
    color: white;
    border-radius: 12px;
    font-size: 23px;
}

.header-title h1 {
    margin: 0;
    font-size: 21px;
    font-weight: 700;
    color: #126782;
}

.header-title p {
    margin: 5px 0 0;
    font-size: 13px;
    color: #78909c;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.total-badge {
    background: #e0f5f3;
    color: #087e79;
    padding: 9px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.refresh-button {
    background: #126782;
    color: white;
    border: none;
    border-radius: 9px;
    padding: 10px 15px;
    cursor: pointer;
}

.refresh-button:hover {
    background: #17a9a5;
}

.refresh-button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* MAIN */

.map-layout {
    flex: 1;
    min-height: 0;
    display: grid;
    grid-template-columns: 340px minmax(0, 1fr);
    gap: 14px;
}

/* SIDEBAR */

.map-sidebar {
    display: flex;
    flex-direction: column;
    min-height: 0;
    background: white;
    border: 1px solid #e4edf0;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 3px 15px rgba(18, 103, 130, 0.04);
}

.sidebar-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 16px;
    border-bottom: 1px solid #edf2f4;
    background: #fbfdfd;
}

.sidebar-heading h2 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #126782;
}

.sidebar-count {
    font-size: 11px;
    font-weight: 600;
    color: #0b938a;
    background: #e6f7f6;
    padding: 3px 10px;
    border-radius: 12px;
}

/* PLACE LIST */

.place-list {
    flex: 1;
    min-height: 100px;
    overflow-y: auto;
    padding: 9px;
}

.place-card {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px;
    margin-bottom: 7px;
    background: white;
    border: 1px solid #edf2f4;
    border-radius: 10px;
    text-align: left;
    cursor: pointer;
    transition: 0.2s;
}

.place-card:hover,
.place-card.active {
    border-color: #17bebb;
    background: #f0fbfa;
}

.place-thumbnail {
    width: 65px;
    height: 65px;
    flex-shrink: 0;
    overflow: hidden;
    border-radius: 8px;
    background: #e3f2f2;
    display: grid;
    place-items: center;
}

.place-thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.place-card-info {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.place-card-info strong {
    font-size: 12px;
    color: #245265;
    line-height: 1.4;
}

.place-badges-row {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
    align-items: center;
}

.place-category-badge {
    display: inline-block;
    align-self: flex-start;
    font-size: 10px;
    font-weight: 600;
    color: #126782;
    background: #e6f4f8;
    padding: 2px 8px;
    border-radius: 12px;
    border: 1px solid rgba(18, 103, 130, 0.2);
}

.place-district-badge {
    display: inline-block;
    align-self: flex-start;
    font-size: 10px;
    font-weight: 500;
    color: #4b6b7a;
    background: #edf3f5;
    padding: 2px 7px;
    border-radius: 12px;
    border: 1px solid rgba(75, 107, 122, 0.2);
}

.place-address {
    font-size: 10px;
    color: #81929b;
    line-height: 1.4;
}

.place-price {
    font-size: 11px;
    font-weight: 600;
    color: #0b938a;
}

.category-dot {
    width: 9px;
    height: 9px;
    flex-shrink: 0;
    border-radius: 50%;
}

.empty-state {
    padding: 25px 12px;
    text-align: center;
    color: #8b9ba3;
    font-size: 12px;
}

/* SELECTED DETAIL */

.selected-detail {
    padding: 13px;
    border-top: 1px solid #e8eff1;
    max-height: 43%;
    overflow-y: auto;
    background: #f9fcfc;
}

.detail-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.detail-heading strong {
    color: #126782;
    font-size: 13px;
}

.detail-heading button {
    border: none;
    background: transparent;
    color: #78909c;
    font-size: 22px;
    cursor: pointer;
}

.detail-image {
    width: 100%;
    height: 125px;
    object-fit: cover;
    border-radius: 8px;
}

.selected-detail h3 {
    font-size: 14px;
    color: #126782;
    margin: 10px 0 6px;
}

.selected-detail > p {
    font-size: 11px;
    line-height: 1.6;
    color: #64748b;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    padding: 6px 0;
    border-top: 1px solid #e8eff1;
    font-size: 10px;
}

.detail-row span {
    color: #78909c;
}

.detail-row strong {
    color: #334155;
    text-align: right;
}

/* MAP */

.map-main {
    min-width: 0;
    min-height: 0;
    display: flex;
    flex-direction: column;
    background: white;
    border: 1px solid #e4edf0;
    border-radius: 14px;
    padding: 12px;
    overflow: hidden;
}

/* THANH LỌC NẰM NGANG TRÊN BẢN ĐỒ */
.map-filter-bar {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 2px 2px 12px;
    flex-wrap: wrap;
}

.filter-search-box {
    flex: 1 1 230px;
    min-width: 190px;
    display: flex;
    align-items: center;
    gap: 8px;
    background: #f8fbfb;
    border: 1px solid #dce8eb;
    border-radius: 9px;
    padding: 0 11px;
    height: 38px;
    transition: all 0.2s ease;
}

.filter-search-box:focus-within {
    border-color: #17bebb;
    background: white;
    box-shadow: 0 0 0 3px rgba(23, 190, 187, 0.12);
}

.filter-search-box .search-icon {
    color: #126782;
    font-size: 20px;
    line-height: 1;
}

.filter-search-box input {
    border: none;
    outline: none;
    background: transparent;
    width: 100%;
    min-width: 0;
    font-size: 12px;
    color: #334155;
}

.filter-search-box input::placeholder {
    color: #94a3b8;
}

.clear-text-btn {
    border: none;
    background: #e2e8f0;
    color: #64748b;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-size: 13px;
    cursor: pointer;
    line-height: 1;
    padding: 0;
    transition: 0.15s;
}

.clear-text-btn:hover {
    background: #cbd5e1;
    color: #1e293b;
}

.filter-select-wrapper {
    flex: 0 1 210px;
    min-width: 165px;
}

.filter-select {
    width: 100%;
    height: 38px;
    padding: 0 10px;
    background: #f8fbfb;
    border: 1px solid #dce8eb;
    border-radius: 9px;
    outline: none;
    font-size: 12px;
    color: #334155;
    cursor: pointer;
    transition: all 0.2s ease;
}

.filter-select:focus {
    border-color: #17bebb;
    background: white;
    box-shadow: 0 0 0 3px rgba(23, 190, 187, 0.12);
}

.clear-filter-btn {
    height: 38px;
    padding: 0 13px;
    background: #f8fbfb;
    border: 1px solid #dce8eb;
    border-radius: 9px;
    color: #64748b;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    transition: all 0.2s ease;
}

.clear-filter-btn:hover {
    background: #fee2e2;
    border-color: #fecaca;
    color: #b91c1c;
}

.clear-filter-btn.active {
    background: #fef2f2;
    border-color: #fca5a5;
    color: #dc2626;
    font-weight: 600;
}

.map-status {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #087e79 !important;
    background: #e5f7f5;
    padding: 7px 10px;
    border-radius: 20px;
}

.map-status i {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #17bebb;
}

.map-container {
    flex: 1;
    min-height: 300px;
    width: 100%;
    border-radius: 10px;
    overflow: hidden;
    z-index: 0;
}

.map-footer {
    display: flex;
    justify-content: space-between;
    padding: 10px 3px 1px;
    font-size: 10px;
    color: #91a2aa;
}

.error-message {
    background: #fff1f0;
    border: 1px solid #fecaca;
    color: #b91c1c;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 13px;
}

/* LEAFLET POPUP */

:deep(.place-popup) {
    min-width: 200px;
    max-width: 260px;
}

:deep(.popup-image) {
    width: 100%;
    height: 125px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 8px;
}

:deep(.place-popup h3) {
    font-size: 14px;
    color: #126782;
    margin: 0 0 5px;
}

:deep(.popup-category-badge) {
    display: inline-block;
    font-size: 10px;
    font-weight: 600;
    color: #126782;
    background: #e6f4f8;
    padding: 2px 7px;
    border-radius: 10px;
    border: 1px solid rgba(18, 103, 130, 0.2);
    margin-bottom: 6px;
    margin-right: 4px;
}

:deep(.popup-district-badge) {
    display: inline-block;
    font-size: 10px;
    font-weight: 500;
    color: #4b6b7a;
    background: #edf3f5;
    padding: 2px 7px;
    border-radius: 10px;
    border: 1px solid rgba(75, 107, 122, 0.2);
    margin-bottom: 6px;
}

:deep(.place-popup p) {
    font-size: 11px;
    color: #64748b;
    margin: 5px 0;
    line-height: 1.5;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .travel-map-page {
        height: auto;
        min-height: 100vh;
    }

    .map-layout {
        grid-template-columns: 1fr;
        grid-template-rows: minmax(400px, 48vh) minmax(480px, 1fr);
    }

    .map-sidebar {
        min-height: 400px;
    }

    .map-main {
        min-height: 500px;
    }
}

@media (max-width: 600px) {
    .travel-map-page {
        padding: 10px;
    }

    .map-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .header-title h1 {
        font-size: 17px;
    }

    .header-actions {
        width: 100%;
        justify-content: space-between;
    }

    .map-layout {
        grid-template-rows: 430px 500px;
    }
}
</style>
