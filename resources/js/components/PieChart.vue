<template>
  <div class="pie-chart-container p-3 p-md-4 shadow-sm rounded-4">
    <h6 class="mb-1 fw-bold">Energy Consumption Overview</h6>
    <p class="mb-3 text-muted small">Distribution of energy consumption across all categories for today</p>

    <div v-if="isLoading" class="chart-loader">
      <div class="spinner"></div>
      <span class="loading-text">Loading energy data...</span>
    </div>

    <div v-show="!isLoading">
      <section class="chart-section text-center position-relative">
        <div class="canvas-wrapper">
          <canvas ref="pieChartCanvas"></canvas>
        </div>
        <div class="chart-total">
          <div id="totalValue">{{ totalKwh }}</div>
          <div class="total-label">Total kWh</div>
        </div>
      </section>

      <div class="energy-analysis mt-4">
        <h6 class="fw-semibold">Category Breakdown</h6>
        <div id="categoryAnalysisContainer">
          <div v-for="category in categoryDetails" :key="category.name" class="analysis-item">
            <div class="category-info">
              <span class="category-dot" :style="{ backgroundColor: category.color }"></span>
              <span class="category-name">{{ category.name }}</span>
            </div>
            <div class="category-stats">
              <span class="category-percent">{{ category.percent }}%</span>
              <span class="category-value">{{ category.kwh }} kWh</span>
            </div>
          </div>
          <div v-if="categoryDetails.length === 0" class="text-center py-2 text-muted small">
            No energy data available for today.
          </div>
        </div>
      </div>

      <div class="device-status mt-4">
        <h6 class="fw-semibold">Top Consuming Devices</h6>
        <div id="deviceStatusContainer">
          <div v-for="device in deviceStatus" :key="device.name" class="device-item">
            <div class="device-info">
              <span :class="['status-dot', { 'offline': !device.is_online }]"></span>
              <div class="d-flex flex-column">
                <span class="device-name-text">{{ device.name }}</span>
                <span class="device-category-text">{{ device.category }}</span>
              </div>
            </div>
            <div class="device-value">
              {{ device.kwh }} <span class="unit">kWh</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, nextTick } from 'vue';
import { 
  Chart, 
  DoughnutController, 
  ArcElement, 
  Tooltip, 
  Legend,
  Colors
} from 'chart.js';
import axios from 'axios';

// Register necessary components
Chart.register(DoughnutController, ArcElement, Tooltip, Legend, Colors);

const pieChartCanvas = ref(null);
let chartInstance = null;
const totalKwh = ref('0.00');
const deviceStatus = ref([]);
const categoryDetails = ref([]);
const isLoading = ref(true);

const CHART_COLORS = [
  '#176627', // Forest
  '#3fa24b', // Leaf
  '#228B22', // ForestGreen
  '#32CD32', // LimeGreen
  '#68c770', // ForestBreeze
  '#1e8c6f', // TealForest
  '#3bcf95', // JadeMoss
];

async function fetchData() {
  isLoading.value = true;
  try {
    const response = await axios.get('/api/energy-data');
    const data = response.data;

    const total = parseFloat(data.total || 0);
    totalKwh.value = total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    deviceStatus.value = data.deviceStatus || [];

    // Calculate category details
    const chartData = data.chartData || {};
    const labels = Object.keys(chartData);
    const logTotal = Object.values(chartData).reduce((a, b) => a + b, 0);

    categoryDetails.value = labels.map((name, index) => {
      const kwh = chartData[name];
      const percent = logTotal > 0 ? ((kwh / logTotal) * 100).toFixed(1) : '0.0';
      return {
        name,
        kwh: kwh.toFixed(2),
        percent,
        color: CHART_COLORS[index % CHART_COLORS.length]
      };
    }).sort((a, b) => parseFloat(b.kwh) - parseFloat(a.kwh));

    isLoading.value = false;

    // Use nextTick to ensure the canvas is visible before rendering
    await nextTick();
    renderChart(chartData);
  } catch (error) {
    console.error('Error fetching energy data:', error);
    isLoading.value = false;
  }
}

function renderChart(chartData) {
  if (!chartData || Object.keys(chartData).length === 0 || !pieChartCanvas.value) return;

  const labels = Object.keys(chartData);
  const values = Object.values(chartData);
  const colors = CHART_COLORS.slice(0, labels.length);

  if (chartInstance) {
    chartInstance.destroy();
  }

  const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
  const textColor = isDark ? '#f8fafc' : '#333';

  const ctx = pieChartCanvas.value.getContext('2d');
  chartInstance = new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: labels,
      datasets: [{
        label: 'Daily Energy Consumption (kWh)',
        data: values,
        backgroundColor: colors,
        borderColor: isDark ? '#1e293b' : '#fff',
        borderWidth: 2,
        cutout: '75%',
        hoverOffset: 10
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      aspectRatio: 1,
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          backgroundColor: '#176627',
          padding: 12,
          titleFont: { size: 14, weight: 'bold' },
          bodyFont: { size: 13 },
          displayColors: true,
          callbacks: {
            label: (context) => ` ${context.parsed.toFixed(2)} kWh`,
          }
        }
      },
      animation: {
        duration: 1500,
        easing: 'easeInOutQuart'
      }
    }
  });
}

function handleThemeChange() {
    if (chartInstance) {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        chartInstance.data.datasets[0].borderColor = isDark ? '#1e293b' : '#fff';
        chartInstance.update();
    }
}

onMounted(() => {
  fetchData();
  window.addEventListener('themeChanged', handleThemeChange);
});

onBeforeUnmount(() => {
  if (chartInstance) {
    chartInstance.destroy();
  }
  window.removeEventListener('themeChanged', handleThemeChange);
});
</script>

<style scoped>
.pie-chart-container {
    background: var(--card-bg);
    color: var(--text-main);
    transition: background 0.3s ease, color 0.3s ease;
}

.chart-loader {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 350px;
  gap: 12px;
}

.spinner {
  width: 40px;
  height: 40px;
  border: 3px solid rgba(34, 139, 34, 0.2);
  border-top-color: #176627;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.loading-text {
  color: var(--text-muted);
  font-size: 0.875rem;
  font-weight: 500;
}

.chart-section {
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    position: relative;
    padding: 20px 0;
}

.canvas-wrapper {
    width: 100%;
    max-width: 260px;
    min-height: 260px;
    margin: 0 auto;
}

.chart-total {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    pointer-events: none;
    width: 100%;
    z-index: 1;
}

#totalValue {
    font-size: 2.2rem;
    font-weight: 800;
    color: var(--text-main);
    line-height: 1;
}

.total-label {
    font-size: 0.75rem;
    color: var(--text-muted);
    margin-top: 6px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

.energy-analysis h6, .device-status h6 {
    font-size: 0.875rem;
    font-weight: 700;
    color: var(--text-main);
    margin-bottom: 1rem;
}

.analysis-item, .device-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--panel-bg);
    border-radius: 10px;
    padding: 0.75rem 1rem;
    margin-bottom: 0.6rem;
    font-size: 0.875rem;
    transition: all 0.2s ease;
}

.analysis-item:hover, .device-item:hover {
    background: var(--panel-hover);
    transform: translateX(2px);
}

.category-info, .device-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.category-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.category-name {
    font-weight: 600;
    color: var(--text-main);
}

.device-name-text {
    font-weight: 600;
    color: var(--text-main);
}

.device-category-text {
    font-size: 0.75rem;
    color: var(--text-muted);
}

.category-stats {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.category-percent {
    background: var(--panel-hover);
    color: var(--text-muted);
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 700;
}

.category-value, .device-value {
    color: #176627;
    font-weight: 700;
}

[data-theme="dark"] .category-value,
[data-theme="dark"] .device-value {
    color: #68c770;
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: #22c55e;
}

.status-dot.offline {
    background-color: #ef4444;
}

@media (max-width: 768px) {
    #totalValue { font-size: 1.8rem; }
    .canvas-wrapper { max-width: 220px; min-height: 220px; }
    .category-stats { gap: 0.5rem; }
    .category-value { font-size: 0.8rem; }
}
</style>

