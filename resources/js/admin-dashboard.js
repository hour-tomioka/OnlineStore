/*
 * Admin dashboard charts.
 *
 * Loads the sales report JSON from /admin/reports/sales and draws two charts
 * with Chart.js. This file is its own Vite entry, so only the dashboard downloads it.
 */
import Chart from "chart.js/auto";

const TEAL = "#0f766e"; // TechNest brand colour

const report = document.getElementById("sales-report");
const status = report?.querySelector("[data-report-status]");

/**
 * Line chart: revenue per day.
 */
function drawRevenueChart(data) {
    new Chart(document.getElementById("revenue-chart"), {
        type: "line",
        data: {
            labels: data.labels,
            datasets: [
                {
                    label: "Revenue",
                    data: data.revenue,
                    borderColor: TEAL,
                    backgroundColor: "rgba(15, 118, 110, 0.1)",
                    fill: true,
                    tension: 0.3,
                },
            ],
        },
        options: {
            maintainAspectRatio: false, // fill the .chart-box height
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        // e.g. "$57.80 · 2 orders"
                        label: (item) => {
                            const orders = data.orders[item.dataIndex];

                            return `$${item.parsed.y.toFixed(2)} · ${orders} ${orders === 1 ? "order" : "orders"}`;
                        },
                    },
                },
            },
            scales: {
                y: { beginAtZero: true, ticks: { callback: (value) => `$${value}` } },
                x: { ticks: { maxTicksLimit: 10 } },
            },
        },
    });
}

/**
 * Horizontal bar chart: best-selling products.
 */
function drawTopProductsChart(data) {
    new Chart(document.getElementById("top-products-chart"), {
        type: "bar",
        data: {
            labels: data.top_products.map((product) => product.name),
            datasets: [
                {
                    label: "Units sold",
                    data: data.top_products.map((product) => product.units),
                    backgroundColor: TEAL,
                    borderRadius: 4,
                },
            ],
        },
        options: {
            indexAxis: "y", // "y" turns the bars sideways
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, ticks: { precision: 0 } } },
        },
    });
}

/**
 * Replace the spinner with a message.
 */
function showMessage(text, className) {
    status.innerHTML = "";

    const message = document.createElement("div");
    message.className = className;
    message.textContent = text;
    status.append(message);
}

async function loadReport() {
    try {
        const response = await fetch(report.dataset.url, {
            headers: { Accept: "application/json" },
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const data = await response.json();

        drawRevenueChart(data);
        drawTopProductsChart(data);

        if (data.top_products.length === 0) {
            showMessage("No sales in the last 30 days yet.", "text-muted small");
        } else {
            status.remove(); // charts are drawn: hide the spinner
        }
    } catch (error) {
        console.error("Sales report failed to load:", error);
        showMessage("Sorry, the sales report could not be loaded. Please refresh the page.", "alert alert-warning mb-0");
    }
}

if (report) {
    loadReport();
}
