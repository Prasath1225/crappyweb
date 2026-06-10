import './bootstrap';
import * as bootstrap from 'bootstrap';
import Chart from 'chart.js/auto';

window.bootstrap = bootstrap;
window.Chart = Chart;

// Initialize all tooltips
document.addEventListener('DOMContentLoaded', () => {
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(el => new bootstrap.Tooltip(el));

    // Auto-dismiss alerts after 5s
    document.querySelectorAll('.alert-dismissible.auto-dismiss').forEach(alert => {
        setTimeout(() => {
            const a = bootstrap.Alert.getOrCreateInstance(alert);
            if (a) a.close();
        }, 5000);
    });

    // Category progress charts
    document.querySelectorAll('.progress-chart').forEach(canvas => {
        const solved = parseInt(canvas.dataset.solved, 10);
        const total  = parseInt(canvas.dataset.total, 10);
        const remaining = total - solved;

        new Chart(canvas, {
            type: 'doughnut',
            data: {
                datasets: [{
                    data: [solved, remaining],
                    backgroundColor: ['#198754', '#e9ecef'],
                    borderWidth: 0,
                }],
            },
            options: {
                responsive: false,
                cutout: '70%',
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
            },
        });
    });
});
