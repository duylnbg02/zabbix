<?php

$zabbixUrl = 'http://localhost/zabbix/api_jsonrpc.php'; 
$authToken = 'f2377c7d143b9c6e8b7ae25ebfa79d606bc83226760f265359b0c862694e16fc';

//Item ID 
$cpuItemId  = "42269";
$ramItemId  = "42270";
$netItemId  = "42237";
$diskItemId = "42228";

//Dashboard
$dashboardPayload = [
    "jsonrpc" => "2.0",
    "method" => "dashboard.create",
    "params" => [
        "name" => "HuaLongDashboard",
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

//Gọi API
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