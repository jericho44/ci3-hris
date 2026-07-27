<?php
echo "<h3>Diagnosa PHP Web Server (Apache/Laragon)</h3>";
echo "<b>PHP Version:</b> " . PHP_VERSION . "<br>\n";
echo "<b>Loaded php.ini:</b> " . php_ini_loaded_file() . "<br>\n";
echo "<b>mysqli Extension Loaded:</b> " . (extension_loaded('mysqli') ? '<span style="color:green;font-weight:bold;">YES</span>' : '<span style="color:red;font-weight:bold;">NO</span>') . "<br>\n";
echo "<b>pdo_oci Extension Loaded:</b> " . (extension_loaded('pdo_oci') ? '<span style="color:green;font-weight:bold;">YES</span>' : '<span style="color:red;font-weight:bold;">NO</span>') . "<br>\n";
echo "<b>Available PDO Drivers:</b> " . implode(', ', PDO::getAvailableDrivers()) . "<br>\n";
