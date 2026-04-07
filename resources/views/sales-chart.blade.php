<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sales Chart</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FDFDFC] min-h-screen text-[#1b1b18]">
    <div class="max-w-5xl mx-auto p-6">
        <h1 class="text-3xl font-semibold mb-4">Product Performance: Demand Distribution</h1>
        <p class="mb-6 text-sm text-[#706f6c]">Monthly demand distribution (YYYY-MM) from the Northwind database.</p>
        <div class="bg-white rounded-xl shadow p-6">
            <canvas id="salesChart" width="800" height="400"></canvas>
            <div id="salesChartMessage" class="mt-4 text-sm text-[#b91c1c] hidden"></div>
        </div>
        <div class="mt-6">
            <a href="/" class="inline-block px-4 py-2 rounded bg-[#1b1b18] text-white hover:bg-[#333333]">Back to home</a>
        </div>
    </div>
</body>
</html>
