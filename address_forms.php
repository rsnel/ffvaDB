<?

function hidden_controls($names) {
	$controls = array();
	foreach ($names as $name) $controls[] = array('name' => $name, 'label' => $name, 'type' => 'hidden', 'required' => true);
	return $controls;
}

function address_controls() {
	return array(
		array(
			'name' => 'extra_line',
			'label' => 'Extra adresregel',
			'pp' => 'trim_entenc',
			'maxlength' => 128,
			'pp_maxlength' => 128
		),
		array(
			'name' => 'street',
			'label' => 'Straat',
			'pp' => 'trim_entenc',
			'maxlength' => 64,
			'pp_maxlength' => 64
		),
		array(
			'name' => 'number',
			'label' => 'Huisnummer(+toevoeging)',
			'pp' => 'trim_entenc',
			'maxlength' => 32,
			'pp_maxlength' => 32
		),
		array(
			'name' => 'zipcode',
			'label' => 'Postcode',
			'pp' => 'trim_entenc',
			'maxlength' => 16,
			'pp_maxlength' => 16
		),
		array(
			'name' => 'city',
			'label' => 'Plaats',
			'required' => true,
			'validator' => 'validate_form_notblank',
			'pp' => 'trim_entenc',
			'maxlength' => 64,
			'pp_maxlength' => 64
		),
		array(
			'name' => 'country',
			'label' => 'Land',
			'type' => 'select',
			'options' => get_countries()
		)
	);
}

// not saved, selecting something fills in the address controls
function find_address_control() {
	return array(array('name' => 'find_address', 'label' => 'Zoek bestaand adres'));
}

function priority_control($label = 'Prioriteit (hoogste is hoofdadres)') {
	return array(
		'name' => 'new_priority',
		'label' => $label,
		'required' => true,
		'validator' => 'validate_form_priority',
		'maxlength' => 6
	);
}

function date_control($name, $label, $required = false) {
	return array(
		'name' => $name,
		'label' => $label,
		'type' => 'date',
		'required' => $required,
		'validator' => 'validate_form_date'
	);
}

function change_shared_control($shared) {
	if (!$shared) return array();
	return array(array(
		'name' => 'change_shared',
		'label' => 'Gewijzigde datum ook aanpassen voor onderstaande gebeurtenissen',
		'type' => 'checkbox'
	));
}

function edit_address_form() {
	return array(
		'name' => 'edit_address',
		'post' => 1,
		'submit' => 'Opslaan',
		'controls' => array_merge(hidden_controls(array('ppl_id', 'address_id')), address_controls())
	);
}

function add_address_form() {
	return array(
		'name' => 'add_address',
		'post' => 1,
		'submit' => 'Voeg adres toe',
		'controls' => array_merge(hidden_controls(array('ppl_id')), find_address_control(), address_controls(), array(
			date_control('from', 'Vanaf (leeg: altijd al/onbekend)'),
			date_control('until', 'Tot (leeg: woont er nog)'),
			priority_control()
		))
	);
}

// residents who can move along with $r, indexed by ppl_id,priority,e_id
function get_housemates($r) {
	$housemates = array();
	foreach (get_residences('address_id = %u AND disestablished = 0 AND ppl_id != %u AND ( SELECT date_of_death FROM ppl WHERE ppl.ppl_id = addresses2ppl.ppl_id ) = 0',
			$r['address_id'], $r['ppl_id']) as $h)
		$housemates[$h['ppl_id'].','.$h['priority'].','.$h['e_id']] = $h;
	return $housemates;
}

function relocate_form($housemates) {
	global $residence_key;
	$options = array();
	foreach ($housemates as $key => $h) $options[$key] = sprint_name($h['ppl_id']).sprint_period($h);

	return array(
		'name' => 'relocate',
		'post' => 1,
		'submit' => 'Verhuis',
		'controls' => array_merge(hidden_controls($residence_key),
			array(date_control('date', 'Verhuisdatum', true)),
			$options?array(array(
				'name' => 'housemates',
				'label' => 'Verhuizen mee',
				'type' => 'checkboxes',
				'options' => $options
			)):array(),
			find_address_control(), address_controls())
	);
}

function edit_residence_form($shared) {
	global $residence_key;
	return array(
		'name' => 'edit_residence',
		'post' => 1,
		'submit' => 'Opslaan',
		'controls' => array_merge(hidden_controls($residence_key), array(
			date_control('from', 'Vanaf (leeg: altijd al/onbekend)'),
			date_control('until', 'Tot (leeg: woont er nog)'),
			priority_control()
		), change_shared_control($shared))
	);
}

function delete_residence_form() {
	global $residence_key;
	return array(
		'name' => 'delete_residence',
		'post' => 1,
		'submit' => 'Verwijder',
		'controls' => hidden_controls($residence_key)
	);
}

function address_script() {
	return <<<EOT
	$('#street').autocomplete({ source: "search.php?type=street" });
	$('#zipcode').autocomplete({ source: "search.php?type=zipcode" });
	$('#number').autocomplete({ source: "search.php?type=number" });
	$('#city').autocomplete({ source: "search.php?type=city" });
	$('#find_address').autocomplete({ source: "search_address.php", select: function(event, ui) {
		$.each(ui.item.address, function(key, value) { $('#' + key).val(value); });
	} });
	// enter in the search field must not submit the form
	$('#find_address').keydown(function(event) { if (event.keyCode == 13) event.preventDefault(); });

EOT;
}

?>
