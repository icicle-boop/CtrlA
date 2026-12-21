<?php
    require_once 'session.php';
    if (empty($_SESSION['admin'])) { header("Location: index.php"); exit; }   // admins only

    $host = "localhost";
    $username = "root";
    $password = "";
    $database_name = "if0_43610801_ctrl_a";

    $conn = mysqli_connect($host, $username, $password, $database_name);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $conn->set_charset("utf8mb4");

    $tables = array();
    $result = mysqli_query($conn, "SHOW TABLES");
    while ($row = mysqli_fetch_row($result)) {
        $tables[] = $row[0];
    }

    $sqlScript  = "SET FOREIGN_KEY_CHECKS=0;\n\n";

    foreach ($tables as $table) {
        $result = mysqli_query($conn, "SHOW CREATE TABLE `$table`");
        $row = mysqli_fetch_row($result);

        $sqlScript .= "DROP TABLE IF EXISTS `$table`;\n";
        $sqlScript .= $row[1] . ";\n\n";

        $result = mysqli_query($conn, "SELECT * FROM `$table`");
        $columnCount = mysqli_num_fields($result);

        while ($row = mysqli_fetch_row($result)) {
            $values = array();
            for ($j = 0; $j < $columnCount; $j++) {
                if ($row[$j] === null) {
                    $values[] = "NULL";
                } else {
                    $values[] = "'" . mysqli_real_escape_string($conn, $row[$j]) . "'";
                }
            }
            $sqlScript .= "INSERT INTO `$table` VALUES (" . implode(",", $values) . ");\n";
        }
        $sqlScript .= "\n";
    }

    $sqlScript .= "SET FOREIGN_KEY_CHECKS=1;\n";

    $backup_file_name = $database_name . '_backup_' . date('Y-m-d_H-i-s') . '.sql';

    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $backup_file_name . '"');
    header('Content-Transfer-Encoding: binary');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . strlen($sqlScript));

    if (ob_get_length()) { ob_clean(); }
    flush();
    echo $sqlScript;

    header('Location: merchant-dashboard.php');
    exit;