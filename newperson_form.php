<?

// an address is optional here
$newperson_address_controls = address_controls();
foreach ($newperson_address_controls as $key => $c) {
	$newperson_address_controls[$key]['required'] = false;
	if ($c['name'] == 'city') unset($newperson_address_controls[$key]['validator']);
}

$newperson_form = array(
	'name' => 'newperson',
	'submit' => 'Opslaan',
	'post' => 1,
	'controls' => array_merge(array(
		array(
			'name' => 'firstname',
			'label' => 'Voornaam',
			'required' => false,
			'pp' => 'entenc',
			'maxlength' => 256,
			'pp_maxlength' => 256
		),
		array(
			'name' => 'prefix',
			'label' => 'Tussenvoegsel',
			'required' => false,
			'pp' => 'entenc',
			'maxlength' => 32,
			'pp_maxlength' => 32
		),
		array(
			'name' => 'surname',
			'label' => 'Achternaam',
			'required' => false,
			'pp' => 'entenc',
			'maxlength' => 128,
			'pp_maxlength' => 128
		),
		array(
			'name' => 'date_of_birth',
			'label' => 'Geboortedatum (YYYY-MM-DD)',
			'required' => false,
			'validator' => 'validate_form_date'
		),
		array(
			'name' => 'email0',
			'label' => 'Emailadres (primair)',
			'required' => false,
			'validator' => 'validate_form_email',
			'pp' => 'entenc',
			'maxlength' => 128,
			'pp_maxlength' => 128
		),
		array(
			'name' => 'email1',
			'label' => 'Emailadres (secundair)',
			'required' => false,
			'validator' => 'validate_form_email',
			'pp' => 'entenc',
			'maxlength' => 128,
			'pp_maxlength' => 128
		),
		array(
			'name' => 'email2',
			'label' => 'Emailadres (tertiair)',
			'required' => false,
			'validator' => 'validate_form_email',
			'pp' => 'entenc',
			'maxlength' => 128,
			'pp_maxlength' => 128
		),
		array(
			'name' => 'phonenumber0',
			'label' => 'Telefoonnummer (primair)',
			'required' => false,
			'pp' => 'entenc',
			'maxlength' => 32,
			'pp_maxlength' => 32
		),
		array(
			'name' => 'phonenumber1',
			'label' => 'Telefoonnummer (secundair)',
			'required' => false,
			'pp' => 'entenc',
			'maxlength' => 32,
			'pp_maxlength' => 32
		),
		array(
			'name' => 'phonenumber2',
			'label' => 'Telefoonnummer (tertiair)',
			'required' => false,
			'pp' => 'entenc',
			'maxlength' => 32,
			'pp_maxlength' => 32
		)
	), find_address_control(), $newperson_address_controls)
);

?>
