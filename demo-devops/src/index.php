<?php
// Простий "Hello World"
echo "<h1>Hello World!</h1>";

// Приклад підключення до Redis
$redis = new Redis();
$redis->connect('redis', 6379); // ім'я контейнера Redis з docker-compose
$redis->set('message', 'Hello from Redis!');
echo "<p>" . $redis->get('message') . "</p>";