<template>
  <div class="line-graph-container p-3 p-md-4 shadow-sm rounded-4">
    <h6 class="mb-1 font-size-graph fw-bold">Max vs Actual Demand</h6>
    <p class="mb-3 text-muted small">Comparison of peak demand against actual usage over time</p>

    <!-- Loading Spinner -->
    <div v-if="isLoading" class="chart-loader">
      <div class="spinner"></div>
      <span class="loading-text">Loading chart data...</span>
    </div>

    <canvas v-show="!isLoading" ref="lineChartCanvas" style="max-width: 100%; height: auto;"></canvas>

    <div v-show="!isLoading" id="demandAnalysis" class="mt-3">
      <h6 class="fw-semibold">Demand Analysis</h6>
      <div class="analysis-item">
        <span class="analysis-label">Peak Time</span>
        <span class="analysis-value">{{ analysis.peakTime }}</span>
      </div>
      <div class="analysis-item">
        <span class="analysis-label">Low Demand Time</span>
        <span class="analysis-value">{{ analysis.lowTime }}</span>
      </div>
      <div class="analysis-item">
        <span class="analysis-label">Demand Variance</span>
        <span class="analysis-value">{{ analysis.variance }}</span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { Chart } from 'chart.js/auto';
import axios from 'axios';

const lineChartCanvas = ref(null);
let chartInstance = null;
const isLoading = ref(true);  // Added
const analysis = ref({
  peakTime: '--',
  lowTime: '--',
  variance: '--'
});

onMounted(() => {
  createChart();
  fetchData();
});

onBeforeUnmount(() => {
  if (chartInstance) {
    chartInstance.destroy();
  }
});

function createChart() {
  if (chartInstance) {
    chartInstance.destroy();
  }

  const ctx = lineChartCanvas.value.getContext('2d');
  chartInstance = new Chart(ctx, {
    type: 'line',
    data: {
      labels: [],
      datasets: [{
        label: 'Power Consumption (kWh)',
        data: [],
        borderColor: '#228B22',
        backgroundColor: 'rgba(34, 139, 34, 0.1)',
        borderWidth: 1,
        fill: true,
        tension: 0.4,
        pointRadius: 4,
        pointBackgroundColor: '#228B22',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointHoverRadius: 6,
        pointHoverBackgroundColor: '#228B22',
        pointHoverBorderColor: '#fff',
        pointHoverBorderWidth: 3
      }, {
        label: 'Threshold Limit (130 kWh)',
        data: [],
        borderColor: '#dc3545',
        backgroundColor: 'rgba(220, 53, 69, 0.05)',
        borderWidth: 1,
        borderDash: [10, 5],
        fill: false,
        pointRadius: 0,
        tension: 0
      }]
    },
    options: getChartOptions()
  });
}

async function fetchData() {
  isLoading.value = true;  // Added
  try {
    const response = await axios.get('/api/consumption-data');
    const data = response.data;

    const hours = data.chartData.map(d => d.hour);
    const consumption = data.chartData.map(d => d.kwh);

    analysis.value = {
      peakTime: `${data.analysis.peakTime} (${data.analysis.peakKwh.toLocaleString()} kWh)`,
      lowTime: `${data.analysis.lowTime} (${data.analysis.lowKwh.toLocaleString()} kWh)`,
      variance: `${data.analysis.variance.toLocaleString()} kWh (${data.analysis.variancePercent}%)`
    };

    updateChart(hours, consumption);
  } catch (error) {
    console.error('Error fetching consumption data:', error);
  } finally {
    isLoading.value = false;  // Added
  }
}

function updateChart(hours, consumption) {
  if (!chartInstance) return;
  chartInstance.data.labels = hours;
  chartInstance.data.datasets[0].data = consumption;
  chartInstance.data.datasets[1].data = Array(hours.length).fill(130);
  chartInstance.update();
}

function getChartOptions() {
  return {
    responsive: true,
    maintainAspectRatio: false,
    animation: {
      duration: window.innerWidth < 768 ? 0 : 1350
    },
    animations: {
      x: {
        duration: 0
      },
      y: {
        easing: 'easeOutCubic',
        from: (ctx) => {
          if (ctx.type !== 'data') return;
          return ctx.chart.scales.y.getBasePixel();
        }
      }
    },
    plugins: {
      legend: {
        labels: {
          font: { size: 13, weight: '600' },
          color: '#333',
          usePointStyle: true,
          boxWidth: 8,
          boxHeight: 8,
          padding: 12
        }
      },
      tooltip: {
        backgroundColor: '#176627',
        padding: 12,
        titleFont: { size: 14, weight: 'bold' },
        bodyFont: { size: 13 }
      }
    },
    scales: {
      y: {
        min: 0,
        max: 180,
        grid: {
          display: false,
          drawBorder: false
        },
        ticks: {
          callback: (val) => val.toLocaleString() + ' kWh',
          font: { size: 12 },
          color: '#666'
        }
      },
      x: {
        grid: {
          display: false,
          drawBorder: false
        },
        ticks: {
          font: { size: 10 },
          color: '#666',
          maxRotation: 45,
          minRotation: 45
        }
      }
    }
  };
}
</script>

<style scoped>
.chart-loader {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 200px;
  gap: 12px;
}

.spinner {
  width: 40px;
  height: 40px;
  border: 3px solid rgba(34, 139, 34, 0.2);
  border-top-color: #228B22;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.loading-text {
  color: #666;
  font-size: 0.875rem;
  font-weight: 500;
}
</style>
