<?php

$params = get_input('params', [], false); // don't filter the results so that html inputs remain unchanged
$plugin = elgg_get_plugin_from_id('hypediscovery');

if (!($plugin instanceof ElggPlugin)) {
	elgg_register_error_message(elgg_echo('plugins:settings:save:fail', ['hypediscovery']));
	return elgg_redirect_response(REFERRER);
}

$plugin_name = $plugin->getManifest()->getName();

$result = false;

foreach ($params as $k => $v) {
	if (is_array($v)) {
		$v = json_encode($v);
	}

	$result = $plugin->setSetting($k, $v);
	if (!$result) {
		elgg_register_error_message(elgg_echo('plugins:settings:save:fail', [$plugin_name]));
		return elgg_redirect_response(REFERRER);
	}
}

elgg_register_success_message(elgg_echo('plugins:settings:save:ok', [$plugin_name]));
return elgg_redirect_response(REFERRER);
