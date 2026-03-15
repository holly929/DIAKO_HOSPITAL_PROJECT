<?php
include_once 'test_create_table_simple.php';

$table_name = 'odontogram';

$sql = "CREATE TABLE IF NOT EXISTS `$table_name` (
  `odontogram_id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `tooth_number` int(11) NOT NULL,
  `surface` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `condition` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `treatment` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `notes` text COLLATE utf8_unicode_ci,
  `timestamp` int(11) NOT NULL,
  PRIMARY KEY (`odontogram_id`),
  KEY `patient_id` (`patient_id`),
  KEY `doctor_id` (`doctor_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=1";

$fields = [
    ['name' => 'patient_id', 'type' => 'int(11)', 'null' => 'NOT NULL', 'default' => '', 'key' => 'MUL'],
    ['name' => 'doctor_id', 'type' => 'int(11)', 'null' => 'NOT NULL', 'default' => '', 'key' => 'MUL'],
    ['name' => 'tooth_number', 'type' => 'int(11)', 'null' => 'NOT NULL', 'default' => '', 'key' => ''],
    ['name' => 'surface', 'type' => 'varchar(255)', 'null' => 'NOT NULL', 'default' => '', 'key' => ''],
    ['name' => 'condition', 'type' => 'varchar(255)', 'null' => 'NOT NULL', 'default' => '', 'key' => ''],
    ['name' => 'treatment', 'type' => 'varchar(255)', 'null' => 'NOT NULL', 'default' => '', 'key' => ''],
    ['name' => 'notes', 'type' => 'text', 'null' => '', 'default' => '', 'key' => ''],
    ['name' => 'timestamp', 'type' => 'int(11)', 'null' => 'NOT NULL', 'default' => '', 'key' => '']
];

echo "Creating table: $table_name\n";
echo "Executing query: $sql\n";

$create_result = create_table($table_name, $sql, $fields);

if ($create_result['success']) {
    echo "Table '$table_name' created successfully.\n";
    echo "Fields added to table: " . implode(', ', $create_result['added_fields']) . "\n";
    if (!empty($create_result['existing_fields'])) {
        echo "Existing fields: " . implode(', ', $create_result['existing_fields']) . "\n";
    }
} else {
    echo "Error creating table '$table_name': " . $create_result['error'] . "\n";
}
?>