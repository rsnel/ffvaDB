<?
require('lib.php');
require('forms.php');
require('ppl_search_form.php');
require('add_child_form.php');
$cross = html_entity_decode('&#x271D;', ENT_QUOTES, 'UTF-8');
$unmarried = html_entity_decode('&#x26af;', ENT_QUOTES, 'UTF-8');
$married = html_entity_decode('&#x26ad;', ENT_QUOTES, 'UTF-8');

$result = mysqli_query_safe(<<<EOT
SELECT day, month, GROUP_CONCAT(name SEPARATOR ', ') name  FROM (
	SELECT DAY(dob.date) day, MONTH(dob.date) month, CONCAT(firstname, ' ', IF(prefix != '', CONCAT(prefix, ' '), ''), surname, ' (', YEAR(dob.date), ')', IF(dod.date <= NOW(), ' $cross', ' ')) name
	FROM ppl
	JOIN datenodes AS dob ON date_of_birth = dob.datenode_id
	LEFT JOIN datenodes AS dod ON date_of_death = dod.datenode_id
	LEFT JOIN firstnames2ppl USING (ppl_id)
	LEFT JOIN surnames2ppl USING (ppl_id)
	LEFT JOIN firstnames USING (firstname_id)
	LEFT JOIN surnames USING (surname_id)
	GROUP BY ppl_id
	UNION
	SELECT DAY(date) day, MONTH(date) month, CONCAT(GROUP_CONCAT(name ORDER BY date_of_birth SEPARATOR ' $unmarried ' ), ' (', YEAR(date), ')') name  FROM (
		SELECT relation_id, type, dob.date date_of_birth, ppl_id, CONCAT(firstname, ' ', IF(prefix != '', CONCAT(prefix, ' '), ''), surname, ' ', IF(dod.date <= NOW(), ' $cross', ' ')) name, re.date
		FROM relations
		JOIN relations2ppl USING (relation_id)
		JOIN ppl USING (ppl_id)
		LEFT JOIN datenodes AS dob ON dob.datenode_id = ppl.date_of_birth
		LEFT JOIN datenodes AS dod ON dod.datenode_id = ppl.date_of_death
		LEFT JOIN firstnames2ppl USING (ppl_id)
		LEFT JOIN surnames2ppl USING (ppl_id)
		LEFT JOIN firstnames USING (firstname_id)
		LEFT JOIN surnames USING (surname_id)
		LEFT JOIN datenodes AS re ON re.datenode_id = relations.established
		WHERE type = 'unmarried partnership'
		GROUP BY relation_id, ppl_id
	) bla
	GROUP BY relation_id
	UNION
	SELECT DAY(date) day, MONTH(date) month, CONCAT(GROUP_CONCAT(name ORDER BY date_of_birth SEPARATOR ' $married ' ), ' (', YEAR(date), ')') partners  FROM (
		SELECT relation_id, type, dob.date date_of_birth, ppl_id, CONCAT(firstname, ' ', IF(prefix != '', CONCAT(prefix, ' '), ''), surname, ' ', IF(dod.date <= NOW(), ' $cross', ' ')) name, re.date
		FROM relations
		JOIN relations2ppl USING (relation_id)
		JOIN ppl USING (ppl_id)
		LEFT JOIN datenodes AS dob ON dob.datenode_id = ppl.date_of_birth
		LEFT JOIN datenodes AS dod ON dod.datenode_id = ppl.date_of_death
		LEFT JOIN firstnames2ppl USING (ppl_id)
		LEFT JOIN surnames2ppl USING (ppl_id)
		LEFT JOIN firstnames USING (firstname_id)
		LEFT JOIN surnames USING (surname_id)
		LEFT JOIN datenodes AS re ON re.datenode_id = relations.established
		WHERE type = 'marriage'
		GROUP BY relation_id, ppl_id
	) bla
	GROUP BY relation_id
) bla2
GROUP BY month, day
EOT
);

html_head('Family, Friends & Vague Aquiantances DB');

$month = array(
	"Januari", "Februari", "Maart", "April", "Mei", "Juni", "Juli", "Augustus", "September", "Oktober", "November", "December"
);

$current_month = 0;
echo('<h3>'.$month[$current_month++].'</h3><table>'."\n");

while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
	if ($row[1] > $current_month) echo('</table>'."\n".'<h3>'.$month[$current_month++].'</h3><table>'."\n");
	echo('<tr><td style="text-align: right">'.$row[0].'</td><td>'.$row[2].'</td></tr>');
}

echo('</table>'."\n");

html_tail(); ?>
