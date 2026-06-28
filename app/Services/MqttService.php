<?php

namespace App\Services;

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

class MqttService
{
    protected MqttClient $client;

    public function __construct()
    {
        $server = '127.0.0.1';
        $port = 1883;
        $clientId = 'laravel_' . uniqid();

        $this->client = new MqttClient($server, $port, $clientId);
    }

    public function connect(): void
    {
        $settings = (new ConnectionSettings);

        $this->client->connect($settings, true);
    }

    public function disconnect(): void
    {
        $this->client->disconnect();
    }

    public function publish(string $topic, string $message): void
    {
        $this->connect();

        // QoS = 0, retain = false
        $this->client->publish($topic, $message, 0, false);

        $this->disconnect();
    }
}