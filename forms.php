<?

function sprint_form($f, $prefill = array()) {
	$value = array();
	$msg = array();

	if (isset($_GET['error']) && ($error = dec_signed_data($_GET['error']))) {
		$value = $error['value'];
		$msg = $error['msg'];
	}
	
	$hmac_key = sprint_singular("SELECT value FROM config WHERE `key` = 'HMAC_KEY'");
	if ($f['post']) {
		$method = 'POST';
		$prefix = 'do_';
	} else {
		$method = 'GET';
		$prefix = '';
	}
	$out = '<form name="'.$f['name'].'" method="'.$method.'" accept-charset="UTF-8" action="'.$prefix.$f['name'].'.php"><table>'."\n";
	foreach ($f['controls'] as $c) {
		if (isset($c['type']) && $c['type'] == 'hidden') {
			$out .= '<input type="hidden" id="'.$c['name'].'" name="'.$c['name'].'" value="'.$prefill[$c['name']].'"/>'."\n";
		} else {
			$out .= '<tr><td><label for="'.$c['name'].'">'.$c['label'].'</label></td>'."\n";
			if (isset($c['maxlength'])) $maxlength = ' maxlength="'.$c['maxlength'].'"';
			$val = '';
			if (isset($value[$c['name']])) $val = entenc($value[$c['name']]);
			$out .= '<td><input type="text" id="'.$c['name'].'" name="'.$c['name'].'"'.$maxlength.' value="'.$val.'"/>';
			if ($c['required']) $out .= '*';
			if (isset($msg[$c['name']])) $out .= '<span class="form error">'.entenc($msg[$c['name']]).'</span>';
			$out .= '</td></tr>'."\n";
		}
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

function validate_form($f, &$out) {
	foreach ($f['controls'] as $c) {
		if (!isset($_POST[$c['name']])) internal_error('field '.$c['name'].' missing from POST data');
		if ($_POST[$c['name']] == '') {
	       		if ($c['required']) $error['msg'][$c['name']] = 'mag niet leeg zijn';
			continue;
		}

		$error['value'][$c['name']] = $_POST[$c['name']];

		if (isset($c['validator']) && ($msg = $c['validator']($_POST[$c['name']]))) {
			$error['msg'][$c['name']] = $msg;
			continue;
		}

		if (isset($c['pp'])) $out[$c['name']] = $c['pp']($_POST[$c['name']]);
		else $out[$c['name']] = $_POST[$c['name']];

		if (isset($c['pp_maxlength']) && strlen($out[$c['name']]) > $c['pp_maxlength']) {
			$error['msg'][$c['name']] = 'input te lang, max is '.$c['maxlength'].' bytes';
			continue;
		}
	}

	if (isset($error['msg'])) {
		header('Location: '.$f['name'].'?error='.urlencode(enc_signed_data($error)));
		exit;
	}
	return $error;
}

?>
