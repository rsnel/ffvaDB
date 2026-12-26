<?

function sprint_form($f, $prefill = array()) {
	$value = array();
	$msg = array();

	if (isset($_GET['error']) && ($error = dec_signed_data($_GET['error']))) {
		$value = $error['value'];
		$msg = $error['msg'];
	}
	
	if ($f['post']) {
		$method = 'POST';
		$prefix = 'do_';
	} else {
		$method = 'GET';
		$prefix = '';
	}
	$out = '<form name="'.$f['name'].'" method="'.$method.'" accept-charset="UTF-8" action="'.$prefix.$f['name'].'.php"><table>'."\n";
	foreach ($f['controls'] as $c) {
		$name = $c['name'];
		$type = isset($c['type'])?$c['type']:'text';

		// the database contains strings that are already escaped, so don't escape twice
		if ($type != 'hidden' && $value) $val = isset($value[$name])?$value[$name]:'';
		else $val = isset($prefill[$name])?$prefill[$name]:'';
		if (!is_array($val)) $val = $value && $type != 'hidden'?entenc($val):entenc_once($val);

		if ($type == 'hidden') {
			$out .= '<input type="hidden" id="'.$name.'" name="'.$name.'" value="'.$val.'"/>'."\n";
			continue;
		}

		$out .= '<tr><td><label for="'.$name.'">'.$c['label'].'</label></td>'."\n".'<td>';
		switch ($type) {
			case 'select':
				$out .= '<select id="'.$name.'" name="'.$name.'">';
				foreach ($c['options'] as $option)
					$out .= '<option'.(entenc($option) == $val?' selected="selected"':'').'>'.entenc($option).'</option>';
				$out .= '</select>';
				break;
			case 'checkbox':
				$out .= '<input type="checkbox" id="'.$name.'" name="'.$name.'" value="1"'.($val?' checked="checked"':'').'/>';
				break;
			case 'checkboxes': // options is an array of value => label (label is html)
				foreach ($c['options'] as $option => $label)
					$out .= '<label><input type="checkbox" name="'.$name.'[]" value="'.entenc($option).'"'.
						(is_array($val) && in_array((string)$option, $val, true)?' checked="checked"':'').'/>'.$label.'</label><br/>';
				break;
			default: // text or date
				$maxlength = isset($c['maxlength'])?' maxlength="'.$c['maxlength'].'"':'';
				$out .= '<input type="'.$type.'" id="'.$name.'" name="'.$name.'"'.$maxlength.' value="'.$val.'"/>';
		}
		if (!empty($c['required'])) $out .= '*';
		if (isset($msg[$name])) $out .= '<span class="form error">'.entenc($msg[$name]).'</span>';
		$out .= '</td></tr>'."\n";
	}
	$out .= "</table>\n";
	if ($f['submit']) $out .= '<input type="submit" value="'.$f['submit'].'"/>'."\n";
	$out .= "</form>\n";
	return $out;
}

function validate_form_date($date) {
	if (!is_date($date)) return 'ongeldige datum';
	return false;
}

function validate_form_email($email) {
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return 'ongeldig emailadres';
	return false;
}

function validate_form_priority($priority) {
	if (!preg_match('/^\d{1,6}$/', $priority)) return 'moet een niet-negatief geheel getal zijn';
	return false;
}

function validate_form_notblank($string) {
	if (trim($string) == '') return 'mag niet leeg zijn';
	return false;
}

function trim_entenc($string) {
	return entenc(trim($string));
}

// go back to the form and show the errors, the hidden fields of the
// form (if any) are passed along, so that the form knows what it is about
function form_error($f, $error) {
	$parms = array();
	foreach ($f['controls'] as $c)
		if (isset($c['type']) && $c['type'] == 'hidden') $parms[$c['name']] = $_POST[$c['name']];
	$parms['error'] = enc_signed_data($error);
	header('Location: '.$f['name'].'.php?'.http_build_query($parms));
	exit;
}

function validate_form($f, &$out) {
	$error = array('value' => array());
	foreach ($f['controls'] as $c) {
		$name = $c['name'];
		$type = isset($c['type'])?$c['type']:'text';

		// browsers don't send unchecked checkboxes
		if ($type == 'checkbox') {
			$out[$name] = isset($_POST[$name]);
			$error['value'][$name] = $out[$name]?'1':'';
			continue;
		}
		if ($type == 'checkboxes') {
			$out[$name] = isset($_POST[$name])?$_POST[$name]:array();
			if (!is_array($out[$name])) internal_error('field '.$name.' malformed');
			foreach ($out[$name] as $option)
				if (!is_string($option) || !isset($c['options'][$option])) internal_error('invalid option in field '.$name);
			$error['value'][$name] = $out[$name];
			continue;
		}

		if (!isset($_POST[$name])) internal_error('field '.$name.' missing from POST data');
		if (!is_string($_POST[$name])) internal_error('field '.$name.' malformed');
		if ($_POST[$name] == '') {
			$out[$name] = '';
			if (!empty($c['required'])) $error['msg'][$name] = 'mag niet leeg zijn';
			continue;
		}

		$error['value'][$name] = $_POST[$name];

		if ($type == 'select' && !in_array($_POST[$name], $c['options'], true)) internal_error('invalid option in field '.$name);

		if (isset($c['validator']) && ($msg = $c['validator']($_POST[$name]))) {
			$error['msg'][$name] = $msg;
			continue;
		}

		if (isset($c['pp'])) $out[$name] = $c['pp']($_POST[$name]);
		else $out[$name] = $_POST[$name];

		if (isset($c['pp_maxlength']) && strlen($out[$name]) > $c['pp_maxlength']) {
			$error['msg'][$name] = 'input te lang, max is '.$c['maxlength'].' bytes';
			continue;
		}
	}

	if (isset($error['msg'])) form_error($f, $error);
	return $error;
}

?>
