@extends('layouts.app')

@section('title', 'Overview - Dashboard')

@section('content')
<div class="dashboard-container">
    <!-- Page Header -->
    <div class="page-header">
        <h1>Overview</h1>
        <select class="time-filter">
            <option>Today</option>
            <option>This Week</option>
            <option>This Month</option>
            <option>This Year</option>
        </select>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <h3>Views</h3>
            </div>
            <div class="stat-value">7,265</div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>+11.01%</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <h3>Visits</h3>
            </div>
            <div class="stat-value">3,671</div>
            <div class="stat-change negative">
                <i class="fas fa-arrow-down"></i>
                <span>-0.03%</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <h3>New Users</h3>
            </div>
            <div class="stat-value">156</div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>+15.03%</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <h3>Active Users</h3>
            </div>
            <div class="stat-value">2,318</div>
            <div class="stat-change positive">
                <i class="fas fa-arrow-up"></i>
                <span>+6.08%</span>
            </div>
        </div>
    </div>

    <!-- Main Chart -->
    <div class="chart-card">
        <div class="chart-header">
            <div class="chart-tabs">
                <button class="chart-tab active">Total Users</button>
                <button class="chart-tab">Total Projects</button>
                <button class="chart-tab">Operating Status</button>
            </div>
            <div class="chart-legend">
                <span class="legend-item">
                    <span class="legend-dot" style="background: #1f2937;"></span>
                    This year
                </span>
                <span class="legend-item">
                    <span class="legend-dot" style="background: #d1d5db;"></span>
                    Last year
                </span>
            </div>
        </div>
        <div class="chart-container">
            <canvas id="mainChart"></canvas>
        </div>
    </div>

    <!-- Two Column Layout -->
    <div class="two-column-grid">
        <!-- Traffic by Device -->
        <div class="chart-card">
            <div class="chart-header">
                <h3>Traffic by Device</h3>
            </div>
            <div class="chart-container">
                <canvas id="deviceChart"></canvas>
            </div>
        </div>

        <!-- Traffic by Location -->
        <div class="chart-card">
            <div class="chart-header">
                <h3>Traffic by Location</h3>
            </div>
            <div class="chart-container">
                <canvas id="locationChart"></canvas>
            </div>
            <div class="location-stats">
                <div class="location-item">
                    <div class="location-dot" style="background: #3b82f6;"></div>
                    <span class="location-name">United States</span>
                    <span class="location-value">52.1%</span>
                </div>
                <div class="location-item">
                    <div class="location-dot" style="background: #60a5fa;"></div>
                    <span class="location-name">Canada</span>
                    <span class="location-value">22.8%</span>
                </div>
                <div class="location-item">
                    <div class="location-dot" style="background: #93c5fd;"></div>
                    <span class="location-name">Mexico</span>
                    <span class="location-value">13.9%</span>
                </div>
                <div class="location-item">
                    <div class="location-dot" style="background: #dbeafe;"></div>
                    <span class="location-name">Other</span>
                    <span class="location-value">11.2%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Traffic by Website -->
    <div class="chart-card">
        <div class="chart-header">
            <h3>Traffic by Website</h3>
        </div>
        <div class="traffic-list">
            <div class="traffic-item">
                <span class="traffic-name">Google</span>
                <div class="traffic-bar-container">
                    <div class="traffic-bar" style="width: 85%;"></div>
                </div>
            </div>
            <div class="traffic-item">
                <span class="traffic-name">YouTube</span>
                <div class="traffic-bar-container">
                    <div class="traffic-bar" style="width: 75%;"></div>
                </div>
            </div>
            <div class="traffic-item">
                <span class="traffic-name">Instagram</span>
                <div class="traffic-bar-container">
                    <div class="traffic-bar" style="width: 65%;"></div>
                </div>
            </div>
            <div class="traffic-item">
                <span class="traffic-name">Pinterest</span>
                <div class="traffic-bar-container">
                    <div class="traffic-bar" style="width: 55%;"></div>
                </div>
            </div>
            <div class="traffic-item">
                <span class="traffic-name">Facebook</span>
                <div class="traffic-bar-container">
                    <div class="traffic-bar" style="width: 45%;"></div>
                </div>
            </div>
            <div class="traffic-item">
                <span class="traffic-name">Twitter</span>
                <div class="traffic-bar-container">
                    <div class="traffic-bar" style="width: 35%;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Marketing & SEO -->
    <div class="chart-card">
        <div class="chart-header">
            <h3>Marketing & SEO</h3>
        </div>
        <div class="marketing-content">
            <div class="marketing-progress">
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 75%;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Get theme colors
    function getThemeColors() {
        const isDark = document.body.classList.contains('dark-theme');
        return {
            primary: isDark ? '#60a5fa' : '#1f2937',
            secondary: isDark ? '#94a3b8' : '#d1d5db',
            text: isDark ? '#f9fafb' : '#374151',
            grid: isDark ? '#334155' : '#e5e7eb',
            background: isDark ? '#1e293b' : '#ffffff'
        };
    }

    let mainChart, deviceChart, locationChart;

    function createCharts() {
        const colors = getThemeColors();
        
        // Main Line Chart
        const mainCtx = document.getElementById('mainChart');
        if (mainCtx) {
            if (mainChart) mainChart.destroy();
            mainChart = new Chart(mainCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
                    datasets: [{
                        label: 'This year',
                        data: [15000, 18000, 20000, 25000, 28000, 24000, 26000],
                        borderColor: colors.primary,
                        backgroundColor: colors.primary + '20',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 2
                    }, {
                        label: 'Last year',
                        data: [10000, 12000, 15000, 18000, 20000, 22000, 24000],
                        borderColor: colors.secondary,
                        backgroundColor: colors.secondary + '20',
                        tension: 0.4,
                        fill: true,
                        borderDash: [5, 5],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: colors.text,
                                callback: function(value) {
                                    return value / 1000 + 'K';
                                }
                            },
                            grid: {
                                color: colors.grid
                            }
                        },
                        x: {
                            ticks: {
                                color: colors.text
                            },
                            grid: {
                                color: colors.grid
                            }
                        }
                    }
                }
            });
        }

        // Device Bar Chart
        const deviceCtx = document.getElementById('deviceChart');
        if (deviceCtx) {
            if (deviceChart) deviceChart.destroy();
            deviceChart = new Chart(deviceCtx, {
                type: 'bar',
                data: {
                    labels: ['Linux', 'Mac', 'iOS', 'Windows', 'Android', 'Other'],
                    datasets: [{
                        data: [18000, 28000, 32000, 38000, 22000, 25000],
                        backgroundColor: ['#93c5fd', '#34d399', '#60a5fa', '#818cf8', '#a78bfa', '#4ade80']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: colors.text,
                                callback: function(value) {
                                    return value / 1000 + 'K';
                                }
                            },
                            grid: {
                                color: colors.grid
                            }
                        },
                        x: {
                            ticks: {
                                color: colors.text
                            },
                            grid: {
                                color: colors.grid
                            }
                        }
                    }
                }
            });
        }

        // Location Pie Chart
        const locationCtx = document.getElementById('locationChart');
        if (locationCtx) {
            if (locationChart) locationChart.destroy();
            locationChart = new Chart(locationCtx, {
                type: 'doughnut',
                data: {
                    labels: ['United States', 'Canada', 'Mexico', 'Other'],
                    datasets: [{
                        data: [52.1, 22.8, 13.9, 11.2],
                        backgroundColor: ['#3b82f6', '#60a5fa', '#93c5fd', '#dbeafe'],
                        borderWidth: 2,
                        borderColor: colors.background
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
    }

    // Create charts on load
    createCharts();

    // Listen for theme changes
    const observer = new MutationObserver(() => {
        createCharts();
    });
    observer.observe(document.body, { attributes: true, attributeFilter: ['class'] });
</script>
@endsection
