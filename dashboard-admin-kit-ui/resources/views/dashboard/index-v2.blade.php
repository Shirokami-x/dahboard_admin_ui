@extends('layouts.app-v2')

@section('title', 'Overview - Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="stats-row">
    <div class="stat-card-v2 colored blue">
        <div class="stat-label">Views</div>
        <div class="stat-value-large">7,265</div>
        <div class="stat-change-v2 positive">
            <i class="fas fa-arrow-up"></i>
            <span>+11.01%</span>
        </div>
    </div>

    <div class="stat-card-v2 colored dark">
        <div class="stat-label">Visits</div>
        <div class="stat-value-large">3,671</div>
        <div class="stat-change-v2 negative">
            <i class="fas fa-arrow-down"></i>
            <span>-0.03%</span>
        </div>
    </div>

    <div class="stat-card-v2 colored blue">
        <div class="stat-label">New Users</div>
        <div class="stat-value-large">156</div>
        <div class="stat-change-v2 positive">
            <i class="fas fa-arrow-up"></i>
            <span>+15.03%</span>
        </div>
    </div>

    <div class="stat-card-v2 colored dark">
        <div class="stat-label">Active Users</div>
        <div class="stat-value-large">2,318</div>
        <div class="stat-change-v2 positive">
            <i class="fas fa-arrow-up"></i>
            <span>+6.08%</span>
        </div>
    </div>
</div>

<!-- Main Chart -->
<div class="chart-section">
    <div class="section-header">
        <div class="chart-tabs-v2">
            <button class="chart-tab-v2 active">Users</button>
            <button class="chart-tab-v2">Projects</button>
            <button class="chart-tab-v2">Operating Status</button>
        </div>
        <select class="filter-select">
            <option>Week</option>
            <option>Month</option>
            <option>Year</option>
        </select>
    </div>
    <div class="chart-container-v2">
        <canvas id="mainChart"></canvas>
    </div>
</div>

<!-- Device & Location Traffic -->
<div class="grid-layout">
    <div class="chart-section">
        <div class="section-header">
            <h3 class="section-title blue">Device Traffic</h3>
            <button class="more-btn"><i class="fas fa-ellipsis-h"></i></button>
        </div>
        <div class="bar-list">
            <div class="bar-item">
                <div class="bar-header">
                    <span class="bar-name">Linux</span>
                    <span class="bar-percentage">22.3%</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: 22.3%; background: #93c5fd;"></div>
                </div>
            </div>
            <div class="bar-item">
                <div class="bar-header">
                    <span class="bar-name">Mac</span>
                    <span class="bar-percentage">18.5%</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: 18.5%; background: #93c5fd;"></div>
                </div>
            </div>
            <div class="bar-item">
                <div class="bar-header">
                    <span class="bar-name">iOS</span>
                    <span class="bar-percentage">15.2%</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: 15.2%; background: #93c5fd;"></div>
                </div>
            </div>
            <div class="bar-item">
                <div class="bar-header">
                    <span class="bar-name">Windows</span>
                    <span class="bar-percentage">24.5%</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: 24.5%; background: #3b82f6;"></div>
                </div>
            </div>
            <div class="bar-item">
                <div class="bar-header">
                    <span class="bar-name">Android</span>
                    <span class="bar-percentage">12.8%</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: 12.8%; background: #93c5fd;"></div>
                </div>
            </div>
            <div class="bar-item">
                <div class="bar-header">
                    <span class="bar-name">Other</span>
                    <span class="bar-percentage">6.7%</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: 6.7%; background: #93c5fd;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="chart-section">
        <div class="section-header">
            <h3 class="section-title green">Location Traffic</h3>
            <button class="more-btn"><i class="fas fa-ellipsis-h"></i></button>
        </div>
        <div class="bar-list">
            <div class="bar-item">
                <div class="bar-header">
                    <span class="bar-name">US</span>
                    <span class="bar-percentage">38.6%</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: 38.6%; background: #6ee7b7;"></div>
                </div>
            </div>
            <div class="bar-item">
                <div class="bar-header">
                    <span class="bar-name">Canada</span>
                    <span class="bar-percentage">22.5%</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: 22.5%; background: #6ee7b7;"></div>
                </div>
            </div>
            <div class="bar-item">
                <div class="bar-header">
                    <span class="bar-name">Mexico</span>
                    <span class="bar-percentage">18.3%</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: 18.3%; background: #6ee7b7;"></div>
                </div>
            </div>
            <div class="bar-item">
                <div class="bar-header">
                    <span class="bar-name">China</span>
                    <span class="bar-percentage">12.8%</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: 12.8%; background: #6ee7b7;"></div>
                </div>
            </div>
            <div class="bar-item">
                <div class="bar-header">
                    <span class="bar-name">Japan</span>
                    <span class="bar-percentage">5.2%</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: 5.2%; background: #6ee7b7;"></div>
                </div>
            </div>
            <div class="bar-item">
                <div class="bar-header">
                    <span class="bar-name">Australia</span>
                    <span class="bar-percentage">2.6%</span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: 2.6%; background: #6ee7b7;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Product Traffic -->
<div class="chart-section">
    <div class="section-header">
        <h3 class="section-title red">Product Traffic</h3>
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div style="display: flex; gap: 1rem;">
                <span style="font-size: 0.875rem; color: var(--text-secondary);">
                    <i class="fas fa-square" style="color: #94a3b8;"></i> All
                </span>
                <span style="font-size: 0.875rem; color: var(--text-secondary);">
                    <i class="fas fa-square" style="color: #ef4444;"></i> SnowUI
                </span>
                <span style="font-size: 0.875rem; color: var(--text-secondary);">
                    <i class="fas fa-square" style="color: #94a3b8;"></i> Dashboard
                </span>
            </div>
            <button class="more-btn"><i class="fas fa-ellipsis-h"></i></button>
        </div>
    </div>
    <div class="chart-container-v2">
        <canvas id="productChart"></canvas>
    </div>
</div>

<!-- Projects Table -->
<div class="chart-section">
    <div class="section-header">
        <h3 class="section-title">Projects</h3>
        <button class="more-btn"><i class="fas fa-ellipsis-h"></i></button>
    </div>
    <table class="projects-table">
        <thead>
            <tr>
                <th>Manager</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    <div class="project-user">
                        <img src="https://ui-avatars.com/api/?name=ByeWind&background=8b5cf6&color=fff" alt="ByeWind" class="project-avatar">
                        <span>ByeWind</span>
                    </div>
                </td>
                <td style="color: var(--text-secondary);">Jan 24, 2025</td>
                <td style="font-weight: 600;">$942.00</td>
                <td><span class="status-badge progress">In Progress</span></td>
            </tr>
            <tr>
                <td>
                    <div class="project-user">
                        <img src="https://ui-avatars.com/api/?name=Natali+Craig&background=10b981&color=fff" alt="Natali Craig" class="project-avatar">
                        <span>Natali Craig</span>
                    </div>
                </td>
                <td style="color: var(--text-secondary);">Mar 10, 2024</td>
                <td style="font-weight: 600;">$981.00</td>
                <td><span class="status-badge complete">Complete</span></td>
            </tr>
            <tr>
                <td>
                    <div class="project-user">
                        <img src="https://ui-avatars.com/api/?name=Drew+Cano&background=3b82f6&color=fff" alt="Drew Cano" class="project-avatar">
                        <span>Drew Cano</span>
                    </div>
                </td>
                <td style="color: var(--text-secondary);">Nov 10, 2024</td>
                <td style="font-weight: 600;">$409.00</td>
                <td><span class="status-badge pending">Pending</span></td>
            </tr>
            <tr>
                <td>
                    <div class="project-user">
                        <img src="https://ui-avatars.com/api/?name=Orlando+Diggs&background=f59e0b&color=fff" alt="Orlando Diggs" class="project-avatar">
                        <span>Orlando Diggs</span>
                    </div>
                </td>
                <td style="color: var(--text-secondary);">Dec 20, 2024</td>
                <td style="font-weight: 600;">$953.00</td>
                <td><span class="status-badge approved">Approved</span></td>
            </tr>
            <tr>
                <td>
                    <div class="project-user">
                        <img src="https://ui-avatars.com/api/?name=Andi+Lane&background=ec4899&color=fff" alt="Andi Lane" class="project-avatar">
                        <span>Andi Lane</span>
                    </div>
                </td>
                <td style="color: var(--text-secondary);">Jul 23, 2024</td>
                <td style="font-weight: 600;">$907.00</td>
                <td><span class="status-badge rejected">Rejected</span></td>
            </tr>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function getThemeColors() {
        const isDark = document.body.classList.contains('dark-theme');
        return {
            text: isDark ? '#f1f5f9' : '#2d3748',
            grid: isDark ? '#334155' : '#e2e8f0',
            background: isDark ? '#1e293b' : '#ffffff'
        };
    }

    let mainChart, productChart;

    function createCharts() {
        const colors = getThemeColors();
        
        // Main Line Chart
        const mainCtx = document.getElementById('mainChart');
        if (mainCtx) {
            if (mainChart) mainChart.destroy();
            mainChart = new Chart(mainCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                        data: [10000, 8000, 12000, 15000, 20000, 18000],
                        borderColor: '#a855f7',
                        backgroundColor: '#a855f720',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 3,
                        pointBackgroundColor: '#a855f7',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 3,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { color: colors.text },
                            grid: { color: colors.grid }
                        },
                        x: {
                            ticks: { color: colors.text },
                            grid: { color: colors.grid }
                        }
                    }
                }
            });
        }

        // Product Traffic Bar Chart
        const productCtx = document.getElementById('productChart');
        if (productCtx) {
            if (productChart) productChart.destroy();
            
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const data1 = [];
            const data2 = [];
            
            for (let i = 0; i < 12; i++) {
                data1.push(Math.floor(Math.random() * 30000) + 10000);
                data2.push(Math.floor(Math.random() * 20000) + 5000);
            }
            
            const isDark = document.body.classList.contains('dark-theme');
            
            productChart = new Chart(productCtx, {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Product 1',
                        data: data1,
                        backgroundColor: isDark ? '#94a3b8' : '#1f2937',
                        borderRadius: 4,
                        barThickness: 12
                    }, {
                        label: 'Product 2',
                        data: data2,
                        backgroundColor: '#ef4444',
                        borderRadius: 4,
                        barThickness: 12
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { color: colors.text },
                            grid: { color: colors.grid }
                        },
                        x: {
                            ticks: { color: colors.text },
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    }

    createCharts();

    const observer = new MutationObserver(() => createCharts());
    observer.observe(document.body, { attributes: true, attributeFilter: ['class'] });
</script>
@endsection
