<template>
  <div class="card p-3 p-md-4 shadow-sm rounded-4">
    <h6 class="mb-1 fw-bold">Energy Consumption Overview</h6>
    <p class="mb-3 text-muted small">Distribution of energy consumption across all live devices for today</p>

    <section class="chart-section text-center position-relative">
      <canvas ref="pieChartCanvas" width="400" height="400"></canvas>
      <div class="chart-total">
        <div id="totalValue">{{ totalKwh }}</div>
        <div class="total-label">Total kWh Consumption</div>
      </div>
    </section>

    <div class="device-status mt-2">
      <h6 class="fw-semibold">Device Status</h6>
      <div id="deviceStatusContainer">
        <div v-for="device in deviceStatus" :key="device.name" class="device-item">
          <div class="device-info">
            <span :class="['status-dot', { 'offline': !device.is_online }]"></span>
            <span>{{ device.name }}</span>
          </div>
          <div class="device-value">
            {{ device.kwh }} <span class="unit">kWh</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Chart } from 'chart.js/auto';
import axios from 'axios';

const pieChartCanvas = ref(null);
let chartInstance = null;
const totalKwh = ref('0.00');
const deviceStatus = ref([]);

const CHART_COLORS = {
  forest: '#176627',
  leaf: '#3fa24b',
  emeraldForest: '#42a84f',
  forestBreeze: '#68c770',
  softFern: '#92db94',
  celadon: '#9ce09e',
  tealForest: '#1e8c6f',
  jadeMoss: '#3bcf95',
  forestLake: '#1a7a68',
  aquaSpring: '#1fbd86ff'
};

async function fetchData() {
  try {
    const response = await axios.get('/api/energy-data');
    const data = response.data;

    totalKwh.value = data.total.toFixed(2);
    deviceStatus.value = data.deviceStatus;

    renderChart(data.chartData);
  } catch (error) {
    console.error('Error fetching energy data:', error);
  }
}

function renderChart(chartData) {
  const labels = Object.keys(chartData);
  const values = Object.values(chartData);
  const colors = Object.values(CHART_COLORS).slice(0, labels.length);

  if (chartInstance) {
    chartInstance.destroy();
  }

  const ctx = pieChartCanvas.value.getContext('2d');
  chartInstance = new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: labels,
      datasets: [{
        label: 'Daily Energy Consumption (kWh)',
        data: values,
        backgroundColor: colors,
        borderColor: '#fff',
        borderWidth: 2,
        cutout: '70%',
        hoverOffset: 7
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      aspectRatio: 1,
      layout: { padding: 10 },
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            color: '#176627',
            font: { size: 13, weight: '500' },
            usePointStyle: true,
            pointStyle: 'circle',
            padding: 8
          }
        },
        tooltip: {
          backgroundColor: '#176627',
          titleColor: '#fff',
          bodyColor: '#fff',
          cornerRadius: 8,
          padding: 10,
          displayColors: false,
          callbacks: {
            label: (context) => `Power Consumption – ${context.parsed.toFixed(2)} kWh`,
            title: (context) => `${context[0].label}`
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

onMounted(() => {
  fetchData();
});
</script>
