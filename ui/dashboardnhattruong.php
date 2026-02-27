<?php
$API_URL = 'http://localhost/zabbix/api_jsonrpc.php';
$TOKEN   = '6bcd7389bdbe5ce24b74b0a3967318996e87e7cf5d4c9d23eb298a7997536151';
$ITEMS   = ['cpu'=>"42269", 'ram'=>"42270", 'net'=>"69233", 'disk'=>"69265"];

function createWidget($type, $name, $itemId, $x, $y, $fields = []) {
    $base = ["type" => $type, "name" => $name, "x" => $x, "y" => $y, "width" => 12, "height" => 5];
    $base["fields"] = array_merge([["type" => 4, "name" => "itemid", "value" => $itemId]], $fields);
    return $base;
}

$widgets = [
    createWidget("gauge", "RAM Server", $ITEMS['ram'], 0, 0, [
        ["type"=>0,"name"=>"show.0","value"=>1], ["type"=>0,"name"=>"show.1","value"=>2],
        ["type"=>0,"name"=>"show.2","value"=>3], ["type"=>0,"name"=>"show.3","value"=>4],
        ["type"=>0,"name"=>"show.4","value"=>5], ["type"=>0,"name"=>"angle","value"=>270],
        ["type"=>0,"name"=>"th_show_arc","value"=>1], ["type"=>0,"name"=>"th_show_labels","value"=>1],
        ["type"=>1,"name"=>"thresholds.0.color","value"=>"2196F3"], ["type"=>1,"name"=>"thresholds.0.threshold","value"=>"0"],
        ["type"=>1,"name"=>"thresholds.1.color","value"=>"4CAF50"], ["type"=>1,"name"=>"thresholds.1.threshold","value"=>"20"],
        ["type"=>1,"name"=>"thresholds.2.color","value"=>"FFEB3B"], ["type"=>1,"name"=>"thresholds.2.threshold","value"=>"40"],
        ["type"=>1,"name"=>"thresholds.3.color","value"=>"FF9800"], ["type"=>1,"name"=>"thresholds.3.threshold","value"=>"60"],
        ["type"=>1,"name"=>"thresholds.4.color","value"=>"F44336"], ["type"=>1,"name"=>"thresholds.4.threshold","value"=>"80"],
        ["type"=>1,"name"=>"thresholds.5.color","value"=>"B71C1C"], ["type"=>1,"name"=>"thresholds.5.threshold","value"=>"100"]
    ]),

    createWidget("gauge", "CPU Server", $ITEMS['cpu'], 12, 0, [
        ["type"=>0,"name"=>"show.0","value"=>1], ["type"=>0,"name"=>"show.1","value"=>2],
        ["type"=>0,"name"=>"show.2","value"=>3], ["type"=>0,"name"=>"show.3","value"=>4],
        ["type"=>0,"name"=>"show.4","value"=>5], ["type"=>0,"name"=>"angle","value"=>270],
        ["type"=>0,"name"=>"th_show_arc","value"=>1], ["type"=>0,"name"=>"th_show_labels","value"=>1],
        ["type"=>1,"name"=>"thresholds.0.color","value"=>"2196F3"], ["type"=>1,"name"=>"thresholds.0.threshold","value"=>"0"],
        ["type"=>1,"name"=>"thresholds.1.color","value"=>"4CAF50"], ["type"=>1,"name"=>"thresholds.1.threshold","value"=>"20"],
        ["type"=>1,"name"=>"thresholds.2.color","value"=>"FFEB3B"], ["type"=>1,"name"=>"thresholds.2.threshold","value"=>"40"],
        ["type"=>1,"name"=>"thresholds.3.color","value"=>"FF9800"], ["type"=>1,"name"=>"thresholds.3.threshold","value"=>"60"],
        ["type"=>1,"name"=>"thresholds.4.color","value"=>"F44336"], ["type"=>1,"name"=>"thresholds.4.threshold","value"=>"80"],
        ["type"=>1,"name"=>"thresholds.5.color","value"=>"B71C1C"], ["type"=>1,"name"=>"thresholds.5.threshold","value"=>"100"]
    ]),
    createWidget("svggraph", "Lưu lượng mạng", $ITEMS['net'], 0, 5, [
        ["type"=>0,"name"=>"ds.0.dataset_type","value"=>0],
        ["type"=>4,"name"=>"ds.0.itemids.0","value"=>$ITEMS['net']],
        ["type"=>0,"name"=>"ds.0.fill","value"=>7],
        ["type"=>1,"name"=>"ds.0.color.0","value"=>"4CAF50"],
        ["type"=>0,"name"=>"ds.0.width","value"=>4]
    ]),
    createWidget("item", "Ổ cứng", $ITEMS['disk'], 12, 5, [
        ["type"=>0,"name"=>"show.0","value"=>1],
        ["type"=>0,"name"=>"show.1","value"=>2],
        ["type"=>0,"name"=>"show.2","value"=>3] 
    ])
];
$payload = json_encode([
    "jsonrpc" => "2.0", "method" => "dashboard.create",
    "params" => ["name" => "dashboard", "pages" => [["widgets" => $widgets]]],
    "id" => 1
]);

$ch = curl_init($API_URL);
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_POST => true, CURLOPT_HTTPHEADER => ['Content-Type: application/json-rpc', "Authorization: Bearer $TOKEN"], CURLOPT_POSTFIELDS => $payload]);
$res = json_decode(curl_exec($ch), true);
curl_close($ch);

echo isset($res['result']) ? "Thành công! ID: ".$res['result']['dashboardids'][0] : "Lỗi: ".json_encode($res['error']);