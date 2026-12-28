<?php

$dictionary = array(
	'BTDEVICES_CYCLE_TITLE' => 'Статус цикла',
	'BTDEVICES_CYCLE_RUNNING' => 'Цикл запущен',
	'BTDEVICES_CYCLE_STOPPED' => 'Цикл остановлен',
	'BTDEVICES_NO_DEVICES' => 'Устройства ещё не найдены',
	'BTDEVICES_DEVICE_NAME' => 'Устройство: %s',
	'BTDEVICES_NEW_DEVICE' => 'Новое устройство',
	'BTDEVICES_LOG_RUNNING' => 'Запуск сканера Bluetooth',
	'BTDEVICES_LOG_RESET' => 'Перезапуск Bluetooth',
	'BTDEVICES_LOG_DEVICE_FOUND' => 'Найдено устройство: %s',
	'BTDEVICES_LOG_DEVICE_GONE' => 'Устройство пропало: %s',
	'BTDEVICES_LOG_FOUND' => 'Устройство найдено %s',
	'BTDEVICES_LOG_LOST' => 'Устройство потеряно %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
