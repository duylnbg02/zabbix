<?php
/**
 * Script PHP tạo Dashboard trên Zabbix (Hỗ trợ Zabbix 6.4 / 7.0+)
 */

// 1. Cấu hình thông tin Zabbix
$zabbixUrl = 'http://localhost/zabbix/api_jsonrpc.php'; 
$authToken = '040dfa09b6153dba7995945dce3dbc1441c90658ceb3eac0d464551d28db5f3c'; // BẠN NHỚ SỬA DÒNG NÀY NHÉ

// 2. Định nghĩa các Item ID cần hiển thị 
$cpuItemId  = "42269";
$ramItemId  = "42270";
$netItemId  = "42237";
$diskItemId = "42228";

// 3. Xây dựng cấu trúc dữ liệu Dashboard
$dashboardPayload = [
    "jsonrpc" => "2.0",
    "method" => "dashboard.create",
    "params" => [
        "name" => "System Monitor Dashboard cudyuh",
        "display_period" => 30,
        "auto_start" => 1,
        "pages" => [
            [
                "widgets" => [
                    [
                        "type" => "svggraph",
                        "name" => "CPU Usage",
                        "x" => 0, "y" => 0, "width" => 12, "height" => 5,
                        "fields" => [
                            ["type" => 4, "name" => "itemid", "value" => $cpuItemId]
                        ]
                    ],
                    [
                        "type" => "svggraph",
                        "name" => "RAM Usage",
                        "x" => 12, "y" => 0, "width" => 12, "height" => 5,
                        "fields" => [
                            ["type" => 4, "name" => "itemid", "value" => $ramItemId]
                        ]
                    ],
                    [
                        "type" => "svggraph",
                        "name" => "Network Traffic",
                        "x" => 0, "y" => 5, "width" => 12, "height" => 5,
                        "fields" => [
                            ["type" => 4, "name" => "itemid", "value" => $netItemId]
                        ]
                    ],
                    [
                        "type" => "svggraph",
                        "name" => "Disk I/O",
                        "x" => 12, "y"=> 5, "width" => 12, "height" => 5,
                        "fields" => [
                            ["type" => 4, "name" => "itemid", "value" => $diskItemId]
                        ]
                    ]
                ]
            ]
        ]
    ],
    "id" => 1
];

// 4. Gọi API bằng cURL
$ch = curl_init($zabbixUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json-rpc',
    'Authorization: Bearer ' . $authToken
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dashboardPayload));

$response = curl_exec($ch);

if(curl_errno($ch)){
    echo "Lỗi kết nối API: " . curl_error($ch) . "\n";
} else {
    $responseData = json_decode($response, true);
    if (isset($responseData['error'])) {
        echo "Tạo Dashboard thất bại: " . json_encode($responseData['error']) . "\n";
    } else {
        echo "-> Tạo Dashboard thành công! ID: " . $responseData['result']['dashboardids'][0] . "\n";
    }
}

curl_close($ch);
?>

