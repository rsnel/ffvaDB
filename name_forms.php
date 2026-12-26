<?

function name_controls($type) {
	$controls = array();
	if ($type == 'surname') $controls[] = array(
		'name' => 'prefix',
		'label' => 'Tussenvoegsel',
		'pp' => 'trim_entenc',
		'maxlength' => 32,
		'pp_maxlength' => 32
	);
	$controls[] = array(
		'name' => $type,
		'label' => $type == 'surname'?'Achternaam':'Voornaam',
		'required' => true,
		'validator' => 'validate_form_notblank',
		'pp' => 'trim_entenc',
		'maxlength' => $type == 'surname'?128:256,
		'pp_maxlength' => $type == 'surname'?128:256
	);
	return $controls;
}

function name_period_controls() {
	return array(
		date_control('from', 'Vanaf (leeg: altijd al/onbekend)'),
		date_control('until', 'Tot (leeg: heet nog zo)'),
		priority_control('Prioriteit (hoogste wordt getoond)')
	);
}

// $open: names that can be replaced
function add_name_form($type, $open) {
	$options = array();
	foreach ($open as $key => $n) $options[$key] = sprint_name_text($n).sprint_period($n);

	return array(
		'name' => 'add_name',
		'post' => 1,
		'submit' => 'Voeg toe',
		'controls' => array_merge(hidden_controls(array('type', 'ppl_id')), name_controls($type), name_period_controls(),
			$options?array(array(
				'name' => 'replaces',
				'label' => 'Vervangt (eindigt op de vanaf-datum)',
				'type' => 'checkboxes',
				'options' => $options
			)):array())
	);
}

function edit_name_form($type, $shared) {
	global $name_key;
	return array(
		'name' => 'edit_name',
		'post' => 1,
		'submit' => 'Opslaan',
		'controls' => array_merge(hidden_controls($name_key), name_controls($type), name_period_controls(), change_shared_control($shared))
	);
}

function delete_name_form() {
	global $name_key;
	return array(
		'name' => 'delete_name',
		'post' => 1,
		'submit' => 'Verwijder',
		'controls' => hidden_controls($name_key)
	);
}

function name_script() {
	return <<<EOT
	$('#firstname').autocomplete({ source: "search.php?type=firstname" });
	$('#prefix').autocomplete({ source: "search.php?type=prefix" });
	$('#surname').autocomplete({ source: "search.php?type=surname" });

EOT;
}

?>
