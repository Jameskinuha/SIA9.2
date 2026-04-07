<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/jobs', function () {
    return view('jobs', [
        'supabaseUrl' => env('SUPABASE_URL', 'https://YOUR_PROJECT_ID.supabase.co'),
        'supabaseKey' => env('SUPABASE_KEY', 'YOUR_ANON_PUBLIC_KEY'),
    ]);
});

Route::get('/jobs/{id}', function ($id) {
    return view('job-detail', [
        'supabaseUrl' => env('SUPABASE_URL', 'https://YOUR_PROJECT_ID.supabase.co'),
        'supabaseKey' => env('SUPABASE_KEY', 'YOUR_ANON_PUBLIC_KEY'),
        'jobId' => $id,
    ]);
});

Route::get('/sales-report', function () {
    $rows = DB::select("
        SELECT
          DATE_FORMAT(o.OrderDate, '%Y-%m') AS month,
          SUM(od.UnitPrice * od.Quantity * (1 - od.Discount)) AS total_revenue
        FROM orders o
        JOIN order_details od ON od.OrderID = o.OrderID
        GROUP BY DATE_FORMAT(o.OrderDate, '%Y-%m')
        ORDER BY DATE_FORMAT(o.OrderDate, '%Y-%m')
    ");

    return response()->json($rows);
});

Route::get('/product-revenue-report', function () {
    $rows = DB::select("
        SELECT
          p.ProductName AS productname,
          SUM(od.UnitPrice * od.Quantity * (1 - od.Discount)) AS revenue
        FROM order_details od
        JOIN products p ON od.ProductID = p.ProductID
        GROUP BY p.ProductName
        ORDER BY revenue DESC
    ");

    return response()->json($rows);
});

Route::get('/sales-chart', function () {
    return view('sales-chart');
});

Route::get('/product-revenue', function () {
    return view('product-revenue');
});

Route::get('/customer-analytics-report', function () {
    $rows = DB::select("
        SELECT
          c.CompanyName AS companyname,
          SUM(od.UnitPrice * od.Quantity * (1 - od.Discount)) AS total_spent
        FROM orders o
        JOIN customers c ON o.CustomerID = c.CustomerID
        JOIN order_details od ON o.OrderID = od.OrderID
        GROUP BY c.CompanyName
        ORDER BY total_spent DESC
        LIMIT 10
    ");

    return response()->json($rows);
});

Route::get('/customer-analytics', function () {
    return view('customer-analytics');
});

Route::get('/order-calendar', function () {
    return view('order-calendar');
});

// Direct MySQL route (no cache) for performance comparison
Route::get('/orders-calendar-data-no-cache', function () {
    $startTime = microtime(true);

    $rows = DB::select("
        SELECT
          o.OrderID AS order_id,
          c.CompanyName AS customer_name,
          DATE(o.OrderDate) AS order_date,
          SUM(od.UnitPrice * od.Quantity * (1 - od.Discount)) AS total_order_value
        FROM orders o
        JOIN customers c ON o.CustomerID = c.CustomerID
        JOIN order_details od ON o.OrderID = od.OrderID
        GROUP BY o.OrderID, c.CompanyName, DATE(o.OrderDate)
        ORDER BY o.OrderDate DESC
    ");

    $endTime = microtime(true);
    $executionTime = round(($endTime - $startTime) * 1000, 2); // milliseconds

    return response()->json([
        'data' => $rows,
        'cached' => false,
        'execution_time_ms' => $executionTime,
    ]);
});

// Redis cached route
Route::get('/orders-calendar-data', function () {
    $startTime = microtime(true);
    $cacheKey = 'orders_calendar_data';
    $cacheTTL = 60; // 60 seconds

    // Try to get from Redis cache
    $rows = Cache::remember($cacheKey, $cacheTTL, function () {
        return DB::select("
            SELECT
              o.OrderID AS order_id,
              c.CompanyName AS customer_name,
              DATE(o.OrderDate) AS order_date,
              SUM(od.UnitPrice * od.Quantity * (1 - od.Discount)) AS total_order_value
            FROM orders o
            JOIN customers c ON o.CustomerID = c.CustomerID
            JOIN order_details od ON o.OrderID = od.OrderID
            GROUP BY o.OrderID, c.CompanyName, DATE(o.OrderDate)
            ORDER BY o.OrderDate DESC
        ");
    });

    $endTime = microtime(true);
    $executionTime = round(($endTime - $startTime) * 1000, 2); // milliseconds

    return response()->json([
        'data' => $rows,
        'cached' => true,
        'execution_time_ms' => $executionTime,
    ]);
});

// Refresh cache route
Route::post('/cache-refresh-calendar', function () {
    Cache::forget('orders_calendar_data');
    return response()->json([
        'message' => 'Calendar cache cleared successfully',
    ]);
});
