<?
header('Content-Type: text/plain');

function ouder_naam($graad) {
	assert(is_int($graad) && $graad > 0);
	$graad--;

	$graaddiv4 = $graad/4;

	if ($graaddiv4 & 64) $ret .= 'hoog';
	if ($graaddiv4 & 32) $ret .= 'opper';
	if ($graaddiv4 & 16) $ret .= 'aarts';
	if ($graaddiv4 &  8) $ret .= 'voor';
	if ($graaddiv4 &  4) $ret .= 'edel';
	if ($graaddiv4 &  2) $ret .= 'stam';
	if ($graaddiv4 &  1) $ret .= 'oud';

	$fpart = array('', 'groot', 'over', 'bet');
	for ($i = $graad%4; $i > 0; $i--) $ret .= $fpart[$i];

	return $ret.'ouder';
}
	

for ($i = 1; $i < 513; $i++) {
	echo($i.' '.ouder_naam($i)."\n");
}
?>
