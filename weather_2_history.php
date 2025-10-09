<?php
include 'connect.php';

$eui = $_GET['eui'] ?? '';
$start = $_GET['start'] ?? '';
$end = $_GET['end'] ?? '';

$sql = "
  SELECT COALESCE(json_agg(row_to_json(result)), '[]'::json) AS data
  FROM (
    SELECT 
      i.eui, i.name, i.location_name, i.latitude, i.longitude,
      n.humidity, n.temperature, n.noise, n.pm, n.pm10, n.timestamp
    FROM public.weather_station2 AS n
    JOIN public.node_info1 AS i ON n.eui = i.eui
    WHERE i.eui = '$eui' 
      AND n.timestamp >= '$start 00:00:00'
      AND n.timestamp <= '$end 23:59:59'
      AND n.pm > 0
    ORDER BY n.timestamp ASC
  ) AS result;
";

$q = pg_query($con, $sql);
$row = pg_fetch_assoc($q);
pg_close($con);

header('Content-Type: application/json');
echo $row['data'];
?>