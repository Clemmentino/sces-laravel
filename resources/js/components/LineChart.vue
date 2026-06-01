<template>
  <div class="line-graph-container p-3 p-md-4 shadow-sm rounded-4">
    <h6 class="mb-1 font-size-graph fw-bold">Max vs Actual Demand</h6>
    <p class="mb-3 text-muted small">Comparison of peak demand against actual usage over time</p>

    <!-- Loading Spinner -->
    <div v-if="isLoading" class="chart-loader">
      <div class="spinner"></div>
      <span class="loading-text">Loading chart data...</span>
    </div>

    <div v-show="!isLoading">
      <div class="chart-section">
        <canvas ref="lineChartCanvas"></canvas>
      </div>

      <div id="demandAnalysis" class="mt-3">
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
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, nextTick } from 'vue';
import { 
  Chart, 
  LineController, 
  LineElement, 
  PointElement, 
  LinearScale, 
  CategoryScale, 
  Tooltip, 
  Legend, 
  Filler 
} from 'chart.js';
import axios from 'axios';

// Register necessary components
Chart.register(LineController, LineElement, PointElement, LinearScale, CategoryScale, Tooltip, Legend, Filler);

const lineChartCanvas = ref(null);
let chartInstance = null;
const isLoading = ref(true);
const analysis = ref({
  peakTime: '--',
  lowTime: '--',
  variance: '--'
});

async function fetchData() {
  isLoading.value = true;
  try {
    const response = await axios.get('/api/consumption-data');
    const data = response.data;

    const hours = (data.chartData || []).map(d => d.hour);
    const consumption = (data.chartData || []).map(d => d.kwh);

    if (data.analysis) {
      analysis.value = {
        peakTime: `${data.analysis.peakTime} (${parseFloat(data.analysis.peakKwh).toLocaleString()} kWh)`,
        lowTime: `${data.analysis.lowTime} (${parseFloat(data.analysis.lowKwh).toLocaleString()} kWh)`,
        variance: `${parseFloat(data.analysis.variance).toLocaleString()} kWh (${data.analysis.variancePercent}%)`
      };
    }

    isLoading.value = false;
    await nextTick();
    renderChart(hours, consumption);
  } catch (error) {
    console.error('Error fetching consumption data:', error);
    isLoading.value = false;
  }
}

function renderChart(hours, consumption) {
  if (!lineChartCanvas.value) return;

  if (chartInstance) {
    chartInstance.destroy();
  }

  const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
  const textColor = isDark ? '#94a3b8' : '#666';
  const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';

  const ctx = lineChartCanvas.value.getContext('2d');
  chartInstance = new Chart(ctx, {
    type: 'line',
    data: {
      labels: hours,
      datasets: [{
        label: 'Power Consumption (kWh)',
        data: consumption,
        borderColor: '#228B22',
        backgroundColor: 'rgba(34, 139, 34, 0.1)',
        borderWidth: 2,
        fill: true,
        tension: 0.4,
        pointRadius: 4,
        pointBackgroundColor: '#228B22',
        pointBorderColor: isDark ? '#1e293b' : '#fff',
        pointBorderWidth: 2,
        pointHoverRadius: 6,
        pointHoverBackgroundColor: '#228B22',
        pointHoverBorderColor: isDark ? '#1e293b' : '#fff',
        pointHoverBorderWidth: 3
      }, {
        label: 'Threshold Limit (160 kWh)',
        data: Array(hours.length).fill(160),
        borderColor: '#dc3545',
        backgroundColor: 'rgba(220, 53, 69, 0.05)',
        borderWidth: 1.5,
        borderDash: [10, 7],
        fill: false,
        pointRadius: 0,
        tension: 0
      }]
    },
    options: getChartOptions(textColor, gridColor)
  });
}

function getChartOptions(textColor, gridColor) {
  return {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        labels: {
          font: { size: 13, weight: '600' },
          color: textColor,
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
        bodyFont: { size: 13 },
        displayColors: true,
        callbacks: {
          label: (context) => ` ${context.parsed.y.toFixed(2)} kWh`,
        }
      }
    },
    scales: {
      y: {
        min: 0,
        max: 180,
        grid: {
          display: true,
          color: gridColor,
          drawBorder: false
        },
        ticks: {
          callback: (val) => val.toLocaleString() + ' kWh',
          font: { size: 11 },
          color: textColor
        }
      },
      x: {
        grid: {
          display: false,
          drawBorder: false
        },
        ticks: {
          font: { size: 10 },
          color: textColor,
          maxRotation: 45,
          minRotation: 45
        }
      }
    }
  };
}

function handleThemeChange() {
    if (chartInstance) {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        const textColor = isDark ? '#94a3b8' : '#666';
        const gridColor = isDark ? 'rgba(255,255,255,0.05)' : 'rgba(0,0,0,0.05)';

        chartInstance.options.plugins.legend.labels.color = textColor;
        chartInstance.options.scales.y.ticks.color = textColor;
        chartInstance.options.scales.y.grid.color = gridColor;
        chartInstance.options.scales.x.ticks.color = textColor;
        chartInstance.data.datasets[0].pointBorderColor = isDark ? '#1e293b' : '#fff';
        chartInstance.data.datasets[0].pointHoverBorderColor = isDark ? '#1e293b' : '#fff';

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
.line-graph-container {
    background: var(--card-bg);
    color: var(--text-main);
    transition: background 0.3s ease, color 0.3s ease;
}

.chart-loader {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 300px;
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
  to { transform: rotate(360deg); }
}

.loading-text {
  color: var(--text-muted);
  font-size: 0.875rem;
  font-weight: 500;
}

.chart-section {
    height: 300px;
    width: 100%;
}

#demandAnalysis h6 {
    font-size: 0.875rem;
    font-weight: 700;
    color: var(--text-main);
    margin-bottom: 0.75rem;
}

.analysis-item {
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

.analysis-item:hover {
    background: var(--panel-hover);
    transform: translateX(2px);
}

.analysis-label {
    color: var(--text-main);
    font-weight: 500;
}

.analysis-value {
    color: #176627;
    font-weight: 600;
}

[data-theme="dark"] .analysis-value {
    color: #68c770;
}
</style>

