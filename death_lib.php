<?

// a datenode without a date means: deceased, but the date is unknown
function get_death($ppl_id) {
	return mysqli_fetch_assoc(mysqli_query_safe(<<<EOT
SELECT ppl_id, date_of_birth b_id, dob.date b_date, date_of_death d_id, dod.date d_date
FROM ppl
LEFT JOIN datenodes AS dob ON date_of_birth = dob.datenode_id
LEFT JOIN datenodes AS dod ON date_of_death = dod.datenode_id
WHERE ppl_id = %u
EOT
	, $ppl_id));
}

function death_users($death) {
	return datenode_users($death['d_id'], NULL, 'ppl', 'ppl_id = '.(int)$death['ppl_id']);
}

function edit_death_form($shared) {
	return array(
		'name' => 'edit_death',
		'post' => 1,
		'submit' => 'Opslaan',
		'controls' => array_merge(hidden_controls(array('ppl_id')), array(
			date_control('date_of_death', 'Sterfdatum (leeg: niet overleden)'),
			array(
				'name' => 'unknown',
				'label' => 'Overleden, maar datum onbekend',
				'type' => 'checkbox'
			)
		), change_shared_control($shared))
	);
}

?>
