<?php
require __DIR__ . '/vendor/autoload.php';

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

/* ================= CONFIG ================= */
$server   = 'test.mosquitto.org';
$port     = 1883;
$clientId = 'php-subscriber-pzem';
$topic    = 'edspert/data/pzem';

$dataFile = __DIR__ . '/data/pzem_latest.json';

/* ================= MQTT ================= */
$connectionSettings = (new ConnectionSettings)
    ->setKeepAliveInterval(60)
    ->setLastWillTopic(null)
    ->setLastWillMessage(null)
    ->setUseTls(false);

$mqtt = new MqttClient($server, $port, $clientId);

$mqtt->connect($connectionSettings, true);

echo "✅ MQTT Connected\n";

/* ================= SUBSCRIBE ================= */
$mqtt->subscribe($topic, function (string $topic, string $message) use ($dataFile) {

    echo "📥 Data masuk: $message\n";

    $json = json_decode($message, true);

    if (!$json) {
        echo "❌ JSON invalid\n";
        return;
    }

    /* Tambahin timestamp server */
    $json['timestamp'] = date('Y-m-d H:i:s');

    /* Pastikan folder ada */
    if (!is_dir(dirname($dataFile))) {
        mkdir(dirname($dataFile), 0777, true);
    }

    file_put_contents(
        $dataFile,
        json_encode($json, JSON_PRETTY_PRINT)
    );

}, 0);

$mqtt->loop(true);
