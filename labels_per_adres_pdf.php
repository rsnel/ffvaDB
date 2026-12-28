<?
require('lib.php');
require('tcpdf/tcpdf.php');


function get_total($type) {
	if ($type == 0 || $type == 1) return 24;
	else if ($type == 2) return 21;
	else assert(0);
}

function print_label($pdf, $label_type, $baselineskip, $num, $namen, $straat, $huisnummer_toevoeging, $postcode, $plaats, $extra_line, $country) {
	assert($num < get_total($label_type));
	//$a4_p_marg_top = 12.9+2.5;
	//$a4_p_marg_left = 7.25+2.5;
	$row = (int)($num/3);
	$col = $num%3;

	//$label_width = 66;
	//$label_height = 33.9;
	//$label_marg_top = 0;
	//$label_marg_bottom = 5;
	//$label_marg_left = 0;
	//$label_marg_right = 7.5;

    if ($label_type == 0) {
                $a4_p_marg_top = 12.9+2.5;
                $a4_p_marg_left = 7.25+2.5;
                $label_width = 66;
                $label_height = 33.9;
                $label_marg_top = 0;
                //$label_marg_bottom = 5;
                $label_marg_left = 0;
                $label_marg_right = 7.5;
        } else if ($label_type == 1) {
                $a4_p_marg_top = 5;
                $a4_p_marg_left = 8;
                $label_width = 70;
                $label_height = 37;
                $label_marg_top = 0;
                $label_marg_right = 16;
        } else if ($label_type == 2) {
                $a4_p_marg_top = 17;
                $a4_p_marg_left = 8;
                $label_width = 68.5;
                $label_height = 38.1;
                $label_marg_top = 4;
                $label_marg_right = 5;
        } else assert(0);




	$curr_x = $a4_p_marg_left + $label_width*$col;
	$curr_y = $a4_p_marg_top + $label_height*$row;

	if (preg_match('/^\d{1,6}$/', $huisnummer_toevoeging, $matches)) {
		$kix = $postcode.$matches[0];
	} else if (preg_match('/^(\d{1,6})([[:alpha:]])$/', $huisnummer_toevoeging, $matches)) {
		$kix = $postcode.$matches[1].'X'.$matches[2];
	} else if (preg_match('/^(\d{1,6})[ -]?(\w+)$/', $huisnummer_toevoeging, $matches)) {
		$kix = $postcode.$matches[1].'X'.substr($matches[2],0,6);
	}

	$line0 = $namen;
	$line1 = $straat.' '.$huisnummer_toevoeging;
	$line2 = $postcode.'  '.strtoupper($plaats);

	$pdf->SetXY($curr_x, $curr_y);
	if ($extra_line == '') {
		$pdf->MultiCell($label_width - $label_marg_left - $label_marg_right, $baselineskip, $line0, 0, 'L', 0, 1, '', '', 1, 1, 0, 0, 2*$baselineskip, '', 1);
	} else {
		$pdf->Cell($label_width - $label_marg_left - $label_marg_right, $baselineskip, $line0, 0, 1, 'L',0, 0, 1);
	$pdf->SetX($curr_x);
		$pdf->Cell($label_width - $label_marg_left - $label_marg_right, $baselineskip, $extra_line, 0, 1, 'L',0, 0, 1);
	}
	$pdf->SetX($curr_x);
	//$pdf->SetXY($curr_x, $curr_y + $baselineskip);
	$pdf->Cell($label_width - $label_marg_left - $label_marg_right, $baselineskip, $line1, 0, 1, 'L',0, 0, 1);
	$pdf->SetX($curr_x);
	//$pdf->SetXY($curr_x, $curr_y + 2*$baselineskip);
	$pdf->Cell($label_width - $label_marg_left - $label_marg_right, $baselineskip, $line2, 0, 1, 'L',0, 0, 1);
	if ($kix && $country == 'Nederland') {
		$style = array(
		    'position' => '',
		    'border' => false,
			'hpadding' => false,
		    'vpadding' => 2,
		    'padding' => false,
		    'fgcolor' => array(0,0,0),
		    'bgcolor' => false, //array(255,255,255),
		);
		$pdf->write1DBarcode($kix, 'KIX', $curr_x, '', '', 9, 0.5, $style, 'T');

	} else {
		$pdf->SetX($curr_x);
		$pdf->Cell($label_width - $label_marg_left - $label_marg_right, $baselineskip, $country, 0, 1, 'L',0, 0, 1);
	}

}

header('Content-Type: text/plain');

$query_string = 'FALSE';
$query_stringf = 'FALSE';
if (!is_date($_GET['date'])) internal_error('no date set');
if ($_GET['start'] != (int)$_GET['start']) internal_error('start must be an integer');
if ($_GET['start'] < 0 || $_GET['start'] > 23) internal_error('start out of range');

foreach ($_GET['sel'] as $value) {
	$sels = explode(',', $value);
	if (count($sels) != 2) internal_error('invalid contents of sel[]');
	if ($sels[0] != (int)$sels[0]) internal_error('address id must be integer');
	if ($sels[1] != (int)$sels[1]) internal_error('address id must be integer');
	if ($sels[0] <= 0) internal_error('address id out of range');
	if ($sels[1] <= 0) internal_error('ppl id out of range');
	$query_string .= " OR ( address_id = {$sels[0]} AND ppl.ppl_id = {$sels[1]} )";
}

foreach ($_GET['self'] as $value) {
	$selfs = explode(',', $value);
	if (count($selfs) != 2) internal_error('invalid contents of self[]');
	if ($selfs[0] != (int)$selfs[0]) internal_error('address id must be integer');
	if ($selfs[1] != (int)$selfs[1]) internal_error('address id must be integer');
	if ($selfs[0] <= 0) internal_error('address id out of range');
	if ($selfs[1] <= 0) internal_error('ppl id out of range');
	$query_stringf .= " OR ( address_id = {$selfs[0]} AND surname_id = {$selfs[1]} )";
}

if ($_GET['label_type'] == '0') {
        $label_type = 0;
} else if ($_GET['label_type'] == '1') {
        $label_type = 1;
} else if ($_GET['label_type'] == '2') {
        $label_type = 2;
} else {
        internal_error('label format '.$_GET['label_type'].' unsupported');
}

//exit;

$date = mysqli_escape_data($_GET['date']);

$sub_query = <<<EOT
SELECT ppl.ppl_id, date_of_birth_nodes.date date_of_birth,
	f2p.priority f_priority, firstname_id,
	s2p.priority s_priority, surname_id,
	p2p.priority p_priority, phonenumber_id,
	e2p.priority e_priority, email_id,
	a2p.priority a_priority, address_id
FROM ppl 
LEFT JOIN datenodes AS date_of_birth_nodes ON date_of_birth = datenode_id
LEFT JOIN firstnames2ppl AS f2p ON ppl.ppl_id = f2p.ppl_id AND
	( f2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = f2p.established ) <= '$date' ) AND
	( f2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = f2p.disestablished ) > '$date' )
LEFT JOIN surnames2ppl AS s2p ON ppl.ppl_id = s2p.ppl_id AND
	( s2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = s2p.established ) <= '$date' ) AND
	( s2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = s2p.disestablished ) > '$date' )
LEFT JOIN phonenumbers2ppl AS p2p ON ppl.ppl_id = p2p.ppl_id AND
	( p2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = p2p.established ) <= '$date' ) AND
	( p2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = p2p.disestablished ) > '$date' )
LEFT JOIN email2ppl AS e2p ON ppl.ppl_id = e2p.ppl_id AND
	( e2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = e2p.established ) <= '$date' ) AND
	( e2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = e2p.disestablished ) > '$date' )
LEFT JOIN addresses2ppl AS a2p ON ppl.ppl_id = a2p.ppl_id AND
	( a2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = a2p.established ) <= '$date' ) AND
	( a2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = a2p.disestablished ) > '$date' )
WHERE ( ( SELECT date FROM datenodes WHERE datenode_id = date_of_birth ) <= '$date' OR date_of_birth = 0 ) AND
	( date_of_death = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = date_of_death ) > '$date' ) AND
	NOT irrelevant
	AND ( $query_string )
ORDER BY f_priority DESC, a_priority DESC, s_priority DESC
LIMIT 18446744073709551615
EOT;

$sub_queryf = <<<EOT
SELECT ppl.ppl_id, date_of_birth_nodes.date date_of_birth,
	f2p.priority f_priority, firstname_id,
	s2p.priority s_priority, surname_id,
	p2p.priority p_priority, phonenumber_id,
	e2p.priority e_priority, email_id,
	a2p.priority a_priority, address_id
FROM ppl 
LEFT JOIN datenodes AS date_of_birth_nodes ON date_of_birth = datenode_id
LEFT JOIN firstnames2ppl AS f2p ON ppl.ppl_id = f2p.ppl_id AND
	( f2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = f2p.established ) <= '$date' ) AND
	( f2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = f2p.disestablished ) > '$date' )
LEFT JOIN surnames2ppl AS s2p ON ppl.ppl_id = s2p.ppl_id AND
	( s2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = s2p.established ) <= '$date' ) AND
	( s2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = s2p.disestablished ) > '$date' )
LEFT JOIN phonenumbers2ppl AS p2p ON ppl.ppl_id = p2p.ppl_id AND
	( p2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = p2p.established ) <= '$date' ) AND
	( p2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = p2p.disestablished ) > '$date' )
LEFT JOIN email2ppl AS e2p ON ppl.ppl_id = e2p.ppl_id AND
	( e2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = e2p.established ) <= '$date' ) AND
	( e2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = e2p.disestablished ) > '$date' )
LEFT JOIN addresses2ppl AS a2p ON ppl.ppl_id = a2p.ppl_id AND
	( a2p.established = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = a2p.established ) <= '$date' ) AND
	( a2p.disestablished = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = a2p.disestablished ) > '$date' )
WHERE ( ( SELECT date FROM datenodes WHERE datenode_id = date_of_birth ) <= '$date' OR date_of_birth = 0 ) AND
	( date_of_death = 0 OR ( SELECT date FROM datenodes WHERE datenode_id = date_of_death ) > '$date' ) AND
	NOT irrelevant
	AND ( $query_stringf )
ORDER BY f_priority DESC, a_priority DESC, s_priority DESC
LIMIT 18446744073709551615
EOT;

$query = <<<EOT
SELECT ppl_id, address_id, surname_id,  firstname, CONCAT(IF(prefix != '', CONCAT(prefix, ' '), ''), IFNULL(surname, '')) surname, date_of_birth,
	street, number, zipcode, city, extra_line, country
FROM ( $sub_query ) sub
LEFT JOIN addresses USING (address_id)
LEFT JOIN firstnames USING (firstname_id)
LEFT JOIN surnames USING (surname_id)
WHERE address_id IS NOT NULL
GROUP BY ppl_id
EOT;
//LEFT JOIN email USING (email_id)
//LEFT JOIN phonenumbers USING (phonenumber_id)

$queryf = <<<EOT
SELECT ppl_id, address_id, surname_id,  firstname, CONCAT(IF(prefix != '', CONCAT(prefix, ' '), ''), IFNULL(surname, '')) surname, date_of_birth,
	street, number, zipcode, city, extra_line, country
FROM ( $sub_queryf ) sub
LEFT JOIN addresses USING (address_id)
LEFT JOIN firstnames USING (firstname_id)
LEFT JOIN surnames USING (surname_id)
WHERE address_id IS NOT NULL
GROUP BY ppl_id
EOT;
//LEFT JOIN email USING (email_id)
//LEFT JOIN phonenumbers USING (phonenumber_id)

$outer_query = <<<EOT
SELECT address_id, CONCAT(GROUP_CONCAT(firstname ORDER BY date_of_birth SEPARATOR ', '), ' ', surname) naam, street, number, zipcode, city, extra_line, country  FROM ( $query ) sub0 GROUP BY address_id, surname_id
EOT;

$outer_queryf = <<<EOT
SELECT address_id, CONCAT(GROUP_CONCAT(DISTINCT CONCAT('Familie ', UPPER(LEFT(surname, 1)), SUBSTRING(surname, 2)))) naam, street, number, zipcode, city, extra_line, country  FROM ( $queryf ) sub0 GROUP BY address_id, surname_id
EOT;

$outer_outer_query = <<<EOT
SELECT GROUP_CONCAT(naam SEPARATOR ', ') naam, street, number, zipcode, city, extra_line, country FROM ( $outer_query ) sub1 GROUP BY address_id
UNION
SELECT GROUP_CONCAT(naam SEPARATOR ', ') naam, street, number, zipcode, city, extra_line, country FROM ( $outer_queryf ) sub1 GROUP BY address_id
ORDER BY city, zipcode
EOT;

$result = mysqli_query_safe($outer_outer_query);

//header('Content-Type: text/html');
//echo(sprint_table($result));
//exit;

$pdf = new TCPDF('P', 'mm');

$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

$plaats = 'Utrecht';
$huisnummer_toevoeging = '11';
$straat = 'Ondiep-zuidzijde';
$namen = 'Rik Snel en Mandy de Ruiter PEOEPEOEP';
$postcode = '3551BX';

$mm_per_pt = 0.352777778;
$a4_p_width = 210;
$a4_p_height = 297;
$a4_p_marg_top = 12.9+2.5;
$a4_p_marg_bottom = 12.9;
$a4_p_marg_left = 7.25+2.5;
$a4_p_marg_right = 7.25;
$baselinefactor = 1.2;
$fontsize = 10*$mm_per_pt;

$pdf->SetCellPadding(0);
$pdf->SetMargins(0, 0, 0);
$pdf->SetAutoPageBreak(0);
$pdf->SetFont('Helvetica', '', $fontsize/$mm_per_pt);
$pdf->AddPage();
$labelno = $_GET['start'];

while (($row = mysqli_fetch_row($result))) {
	if ($labelno == get_total($label_type)) {
		$labelno = 0;
		$pdf->addPage();
	}
	print_label($pdf, $label_type, $baselinefactor*$fontsize, $labelno, $row[0], $row[1], $row[2], $row[3], $row[4], $row[5], $row[6]);
	$labelno++;
}
	
/* we'll send a .pdf file */
header("Content-type: application/pdf");

/* some red tape to avoid bugs and weird errormessages in IE */
header("Pragma: public");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Cache-Control: public");

$pdf->Output();

/*
html_head('Family, Friends & Vague Aquiantances DB', <<<EOT
EOT
); ?>
<p>
<a href="newperson.php">invoeren</a>,
<a href="calendar.php">calendar</a>
</p>
<?  echo(sprint_table($result));

html_tail(); */
?>
