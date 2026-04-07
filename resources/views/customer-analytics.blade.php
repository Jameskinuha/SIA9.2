<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Analytics</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FDFDFC] min-h-screen text-[#1b1b18]">
    <div class="max-w-6xl mx-auto p-6">
        <h1 class="text-3xl font-semibold mb-4">Top 10 Customers by Amount Spent</h1>
        <p class="mb-6 text-sm text-[#706f6c]">Total spending across all orders for each customer.</p>
        <div class="bg-white rounded-xl shadow p-6">
            <canvas id="customerAnalyticsChart" width="1000" height="500"></canvas>
            <div id="customerAnalyticsMessage" class="mt-4 text-sm text-[#b91c1c] hidden"></div>
        </div>
        <div class="mt-6">
            <a href="/product-revenue" class="inline-block px-4 py-2 rounded bg-[#1b1b18] text-white hover:bg-[#333333]">Back to product revenue</a>
        </div>
    </div>
</body>
</html>
