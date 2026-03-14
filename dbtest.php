<?php
$host = "localhost";
$user = "devopsuser";
$password = "DevOps@2024";
$database = "devops_project";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<h2>Connected to MySQL Successfully!</h2>";

$sql = "SELECT * FROM server_info";
$result = mysqli_query($conn, $sql);

echo "<table border='1'>";
<?php
$host = "localhost";
$user = "devopsuser";
$password = "DevOps@2024";
$database = "devops_project";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<h2>Connected to MySQL Successfully!</h2>";

$sql = "SELECT * FROM server_info";
$result = mysqli_query($conn, $sql);

echo "<table border='1'>";
echo "<tr><th>ID</th><th>Component</th><th>Version</th><th>Status</th><th>Installed Date</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['component'] . "</td>";
    echo "<td>" . $row['version'] . "</td>";
    echo "<td>" . $row['status'] . "</td>";
    echo "<td>" . $row['installed_data'] . "</td>";
    echo "</tr>";
}

echo "</table>";
mysqli_close($conn);
?>
```
Save with **CTRL + X, Y, Enter**

Now visit in your browser:
```
http://YOUR_SERVER_IP/dbtest.php
```
You should see **"Connected to MySQL Successfully!"** and a table showing all 4 rows of your LAMP stack data pulled live from your database!

---

## Step 6 — Update Your Main Dashboard to Show Live Data

Now let's make your professional dashboard show the live database data. Open your main index.html and rename it first:
```
sudo mv /var/www/html/index.html /var/www/html/index.html.backup
```
Now create a new PHP powered dashboard:
```
sudo nano /var/www/html/index.phpecho "<tr><th>ID</th><th>Component</th><th>Version</th><th>Status</th><th>Installed Date</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['component']."</td>";
    echo "<td>".$row['version']."</td>";
    echo "<td>".$row['status']."</td>";
    echo "<td>".$row['installed_date']."</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($conn);
?>
