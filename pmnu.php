<?php 
include 'connect.php'; // เชื่อมต่อฐานข้อมูล

// กำหนด SQL query เพื่อดึงข้อมูลในรูปแบบ JSON จาก PostgreSQL
$sql = "
    SELECT json_agg(row_to_json(result))
    FROM (
        SELECT DISTINCT ON (i.name) 
            n.eui, n.wind_direct, n.wind_speed, n.temperature, n.humidity, 
            n.pm, n.rain, n.rainacc, n.date_time, n.rssi, n.snr, 
            i.name, i.location_name, i.latitude, i.longitude
        FROM weather_station1 n, node_info i
        WHERE n.eui = i.eui and i.name IN ('NU-01', 'NU-02', 'NU-03', 'NU-04', 'NU-05') and n.pm > 0
        ORDER BY i.name, n.date_time DESC
    ) AS result;
";

// ทำการ query ฐานข้อมูล
$query = pg_query($con, $sql);

if (!$query) {
    echo json_encode(["error" => "การดึงข้อมูลจากฐานข้อมูลล้มเหลว"]);
    exit;
}

// ดึงผลลัพธ์ในรูปแบบ JSON
$row = pg_fetch_assoc($query);
$jsonResult = $row['json_agg']; // PostgreSQL คืนค่าในรูปแบบ JSON array

// ปิดการเชื่อมต่อฐานข้อมูล
pg_close($con);

// คืนค่าผลลัพธ์ในรูปแบบ JSON
header('Content-Type: application/json');
echo $jsonResult;
?>
