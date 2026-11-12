
<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'

const mapContainer = ref(null)
let map = null

onMounted(() => {
  // Khởi tạo bản đồ Đà Nẵng
  map = L.map(mapContainer.value).setView(
    [16.0544, 108.2022],
    12
  )

  // Thêm bản đồ OpenStreetMap
  L.tileLayer(
    'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
      maxZoom: 19,
      attribution:
        '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }
  ).addTo(map)

  // Đánh dấu trung tâm Đà Nẵng
  L.circleMarker([16.0544, 108.2022], {
    radius: 9,
    color: '#126782',
    fillColor: '#17BEBB',
    fillOpacity: 1
  })
    .addTo(map)
    .bindPopup('Trung tâm Đà Nẵng')
})

onBeforeUnmount(() => {
  if (map) {
    map.remove()
    map = null
  }
})
</script>

<template>
  <div class="map-wrapper">
    <div ref="mapContainer" class="map-container"></div>
  </div>
</template>

<style scoped>
.map-wrapper {
  width: 100%;
  height: 75vh;
  min-height: 400px;
}

.map-container {
  width: 100%;
  height: 100%;
  border-radius: 12px;
}
</style>
