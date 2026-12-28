<?php

$dictionary = array(
	'BTDEVICES_CYCLE_TITLE' => 'Cycle status',
	'BTDEVICES_CYCLE_RUNNING' => 'Cycle running',
	'BTDEVICES_CYCLE_STOPPED' => 'Cycle stopped',
	'BTDEVICES_NO_DEVICES' => 'No devices discovered yet',
	'BTDEVICES_DEVICE_NAME' => 'Device: %s',
	'BTDEVICES_NEW_DEVICE' => 'New device',
	'BTDEVICES_LOG_RUNNING' => 'Running bluetooth scanner',
	'BTDEVICES_LOG_RESET' => 'Reset bluetooth',
	'BTDEVICES_LOG_DEVICE_FOUND' => 'Device found: %s',
	'BTDEVICES_LOG_DEVICE_GONE' => 'Device gone: %s',
	'BTDEVICES_LOG_FOUND' => 'Device found %s',
	'BTDEVICES_LOG_LOST' => 'Device lost %s',
);

foreach ($dictionary as $key => $value) {
	if (!defined('LANG_' . $key)) {
		define('LANG_' . $key, $value);
	}
}
