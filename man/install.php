<?php
$host = 'localhost';
$username = 'root';
$password = '';

try {
    // 1. Connect to MySQL Server (no DB selected yet)
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL server successfully.<br>";

    // 2. Read schema.sql
    $schemaFile = 'schema.sql';
    if (!file_exists($schemaFile)) {
        die("Error: schema.sql file not found!");
    }
    $sql = file_get_contents($schemaFile);

    // 3. Execute SQL commands
    // We might need to split by ';' if PDO doesn't support multiple queries in one go appropriately 
    // depending on driver settings, but usually typical schema files work if they don't have complicated delimiters.
    // However, for robustness, let's execute the whole block if possible, or split.
    // The safely way for simple schemas is usually just exec().
    
    $pdo->exec($sql);
    
    echo "Database and tables created successfully!<br>";
    echo "Default Admin User Created:<br>";
    echo "Username: <b>admin</b><br>";
    echo "Password: <b>admin123</b><br>";
    echo "<br>";
    echo "<a href='admin/login.php'>Go to Admin Panel Login</a>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
