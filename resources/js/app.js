import './bootstrap';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

async function renderChart(canvas, url, labelAccessor, datasetLabel, messageId) {
    const messageEl = document.getElementById(messageId);

    try {
        const response = await fetch(url);
        if (!response.ok) {
            throw new Error(`Request failed: ${response.status} ${response.statusText}`);
        }

        const rows = await response.json();
        console.log(url, rows);

        const labels = rows.map(labelAccessor);
        const values = rows.map((row) => Number(row.revenue ?? row.total_spent ?? row.total_revenue));

        if (labels.length === 0 || values.length === 0) {
            if (messageEl) {
                messageEl.textContent = 'No data was returned. Check the report endpoint for JSON output.';
                messageEl.classList.remove('hidden');
            }
            return;
        }

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: datasetLabel,
                        data: values,
                        backgroundColor: 'rgba(59, 130, 246, 0.6)',
                        borderColor: 'rgba(37, 99, 235, 1)',
                        borderWidth: 1,
                    },
                ],
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback(value) {
                                return '$' + Number(value).toLocaleString();
                            },
                        },
                    },
                },
            },
        });
    } catch (error) {
        console.error('Error loading chart data:', error);
        if (messageEl) {
            messageEl.textContent = `Unable to load chart data: ${error.message}`;
            messageEl.classList.remove('hidden');
        }
    }
}

document.addEventListener('DOMContentLoaded', async () => {
    const salesCanvas = document.getElementById('salesChart');
    const productCanvas = document.getElementById('productRevenueChart');

    if (salesCanvas) {
        await renderChart(
            salesCanvas,
            '/sales-report',
            (row) => row.month ?? row.period ?? row.year,
            'Total Revenue',
            'salesChartMessage'
        );
    }

    if (productCanvas) {
        await renderChart(
            productCanvas,
            '/product-revenue-report',
            (row) => row.productname,
            'Revenue',
            'productRevenueMessage'
        );
    }

    const customerCanvas = document.getElementById('customerAnalyticsChart');
    if (customerCanvas) {
        await renderChart(
            customerCanvas,
            '/customer-analytics-report',
            (row) => row.companyname,
            'Total Spent',
            'customerAnalyticsMessage'
        );
    }
});
