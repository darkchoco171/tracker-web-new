// Dashboard Real-time Charts
class DashboardRealTime {
    constructor() {
        this.isLogin = false;
        this.taskStats = {};
        this.pomodoroStats = {};
        this.reminderStats = {};
        this.charts = {};
        this.refreshInterval = null;
        this.init();
    }

    init() {
        // Check if user is logged in
        this.isLogin = document.body.dataset.userLoggedIn === 'true';
        
        if (!this.isLogin) {
            console.log('User not logged in, skipping real-time updates');
            return;
        }

        // Initialize charts
        this.initCharts();
        
        // Start auto-refresh
        this.startAutoRefresh();
        
        // Add manual refresh button
        this.addRefreshButton();
    }

    initCharts() {
        // Pie Chart - Task Progress
        const pieCtx = document.getElementById('pie-chart');
        if (pieCtx) {
            this.charts.pie = new Chart(pieCtx.getContext('2d')).Pie([
                {value: 0, color: '#28a745', highlight: '#34ce57', label: 'Selesai'},
                {value: 0, color: '#ffc107', highlight: '#ffdb4d', label: 'Pending'}
            ], {responsive: true});
        }

        // Donut Chart - Task Status
        const donutCtx = document.getElementById('doughnut-chart');
        if (donutCtx) {
            this.charts.donut = new Chart(donutCtx.getContext('2d')).Doughnut([
                {value: 0, color: '#28a745', highlight: '#34ce57', label: 'Selesai'},
                {value: 0, color: '#ffc107', highlight: '#ffdb4d', label: 'Pending'}
            ], {responsive: true});
        }

        // Bar Chart - Activity Overview
        const barCtx = document.getElementById('bar-chart');
        if (barCtx) {
            this.charts.bar = new Chart(barCtx.getContext('2d')).Bar({
                labels: ['Tugas', 'Pomodoro', 'Reminder'],
                datasets: [{
                    label: 'Total',
                    fillColor: '#007bff',
                    strokeColor: '#007bff',
                    highlightFill: '#0056b3',
                    highlightStroke: '#007bff',
                    data: [0, 0, 0]
                }]
            }, {responsive: true, scaleBeginAtZero: true});
        }

        // Line Chart - Reminder Status
        const lineCtx = document.getElementById('line-chart');
        if (lineCtx) {
            this.charts.line = new Chart(lineCtx.getContext('2d')).Line({
                labels: ['Terkirim', 'Pending'],
                datasets: [{
                    label: 'Reminder Status',
                    fillColor: 'rgba(220, 53, 69, 0.2)',
                    strokeColor: '#dc3545',
                    pointColor: '#dc3545',
                    pointStrokeColor: '#fff',
                    pointHighlightFill: '#fff',
                    pointHighlightStroke: '#dc3545',
                    data: [0, 0]
                }]
            }, {responsive: true, scaleBeginAtZero: true});
        }
    }

    async updateChartData() {
        try {
            const response = await fetch('/dashboard/chart-data');
            const data = await response.json();
            
            console.log('Chart data updated:', data);
            
            // Update pie chart
            if (this.charts.pie && data.pieChart) {
                this.charts.pie.data = data.pieChart.data;
                this.charts.pie.update();
            }
            
            // Update donut chart
            if (this.charts.donut && data.donutChart) {
                this.charts.donut.data = data.donutChart.data;
                this.charts.donut.update();
            }
            
            // Update bar chart
            if (this.charts.bar && data.barChart) {
                this.charts.bar.data.datasets[0].data = data.barChart.data;
                this.charts.bar.update();
            }
            
            // Update line chart
            if (this.charts.line && data.lineChart) {
                this.charts.line.data.datasets[0].data = data.lineChart.data;
                this.charts.line.update();
            }
            
            // Update stats cards
            await this.updateStatsCards();
            
        } catch (error) {
            console.error('Error updating chart data:', error);
        }
    }

    async updateStatsCards() {
        try {
            const response = await fetch('/dashboard/stats');
            const data = await response.json();
            
            // Update task stats cards
            const taskCards = document.querySelectorAll('.card-title');
            if (taskCards[0]) {
                taskCards[0].textContent = data.taskStats.completed || 0;
            }
            if (taskCards[1]) {
                taskCards[1].textContent = data.taskStats.pending || 0;
            }
            
            // Update completion rate
            const completionRateElements = document.querySelectorAll('.card-text');
            completionRateElements.forEach(element => {
                if (element.textContent.includes('completion rate')) {
                    element.textContent = `${data.taskStats.completion_rate || 0}% completion rate`;
                }
            });
            
            // Update pomodoro stats
            if (taskCards[2]) {
                taskCards[2].textContent = `${data.pomodoroStats.total_duration || 0}m`;
            }
            
            // Update reminder stats
            if (taskCards[3]) {
                taskCards[3].textContent = data.reminderStats.pending || 0;
            }
            
        } catch (error) {
            console.error('Error updating stats cards:', error);
        }
    }

    startAutoRefresh() {
        // Auto-refresh setiap 30 detik
        this.refreshInterval = setInterval(() => {
            this.updateChartData();
        }, 30000);
    }

    addRefreshButton() {
        const refreshButton = document.createElement('button');
        refreshButton.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Refresh Charts';
        refreshButton.className = 'btn btn-outline-primary btn-sm mb-3';
        refreshButton.onclick = () => this.updateChartData();
        
        // Tambahkan button ke halaman
        const chartSection = document.querySelector('.dashboard-card-chart');
        if (chartSection) {
            chartSection.insertBefore(refreshButton, chartSection.firstChild);
        }
    }

    stopAutoRefresh() {
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
            this.refreshInterval = null;
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    new DashboardRealTime();
}); 