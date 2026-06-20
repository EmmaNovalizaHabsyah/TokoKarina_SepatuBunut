document.addEventListener('DOMContentLoaded', () => {
    const chartCanvas = document.getElementById('salesChart');
    if (chartCanvas && window.Chart) {
        const labels = JSON.parse(chartCanvas.dataset.labels || '[]');
        const values = JSON.parse(chartCanvas.dataset.values || '[]');

        new Chart(chartCanvas, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Penjualan',
                        data: values,
                        borderColor: '#6b4226',
                        backgroundColor: 'rgba(200, 155, 60, 0.18)',
                        fill: true,
                        tension: 0.35,
                        pointBackgroundColor: '#c89b3c',
                    },
                ],
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false,
                    },
                },
            },
        });
    }
});
