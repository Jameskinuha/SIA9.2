<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
Illuminate\Support\Facades\Facade::setFacadeApplication($app);
$rows = Illuminate\Support\Facades\DB::select("SELECT DATE_FORMAT(o.OrderDate, '%Y-%m') AS month, SUM(od.UnitPrice * od.Quantity * (1 - od.Discount)) AS total_revenue FROM orders o JOIN order_details od ON od.OrderID = o.OrderID GROUP BY DATE_FORMAT(o.OrderDate, '%Y-%m') ORDER BY DATE_FORMAT(o.OrderDate, '%Y-%m')");
var_dump($rows);
