<?php

$dictionary = array(
	'BTDEVICES_CYCLE_TITLE' => 'Статус циклу',
	'BTDEVICES_CYCLE_RUNNING' => 'Цикл запущено',
	'BTDEVICES_CYCLE_STOPPED' => 'Цикл зупинено',
	'BTDEVICES_NO_DEVICES' => 'Пристрої ще не знайдені',
	'BTDEVICES_DEVICE_NAME' => 'Пристрій: %s',
	'BTDEVICES_NEW_DEVICE' => 'Новий пристрій',
	'BTDEVICES_LOG_RUNNING' => 'Запуск сканера Bluetooth',
	'BTDEVICES_LOG_RESET' => 'Перезапуск Bluetooth',
	'BTDEVICES_LOG_DEVICE_FOUND' => 'Знайдено пристрій: %s',
	'BTDEVICES_LOG_DEVICE_GONE' => 'Пристрій зник: %s',
	'BTDEVICES_LOG_FOUND' => 'Пристрій знайдено %s',
	'BTDEVICES_LOG_LOST' => 'Пристрій втрачено %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
