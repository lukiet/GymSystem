<?php
// CLI seeder: insert sample users and bookings until tbluser and tblbooking have at least 20 rows.
if (php_sapi_name() !== 'cli') {
    echo "This script must be run from the command line.\n";
    exit(1);
}
require_once __DIR__ . '/include/config.php';

function countRows($dbh, $table) {
    $stmt = $dbh->query("SELECT COUNT(*) FROM `" . $table . "`");
    return (int) $stmt->fetchColumn();
}

function insertUser($dbh, $i) {
    $fname = "TestFirst" . $i;
    $lname = "TestLast" . $i;
    $email = "testuser{$i}+" . time() . "@example.local";
    $mobile = str_pad((string)(7000000000 + $i), 10, '0', STR_PAD_LEFT);
    $password = md5('password' . $i);
    $state = 'State';
    $city = 'City';
    $address = 'Seeded address ' . $i;
    $sql = "INSERT INTO tbluser (fname,lname,email,mobile,password,state,city,address) VALUES (:fname,:lname,:email,:mobile,:password,:state,:city,:address)";
    $stmt = $dbh->prepare($sql);
    $stmt->execute(compact('fname','lname','email','mobile','password','state','city','address'));
}

function insertBooking($dbh, $userId, $i) {
    // pick a package_id that exists (1 or 2)
    $package_id = ($i % 3) + 1;
    $payment = null;
    $paymentType = null;
    if ($i % 2 === 0) {
        $payment = '500';
        $paymentType = 'Partial Payment';
    }
    $sql = "INSERT INTO tblbooking (package_id, userid, payment, paymentType) VALUES (:package_id, :userid, :payment, :paymentType)";
    $stmt = $dbh->prepare($sql);
    $stmt->execute([':package_id' => $package_id, ':userid' => $userId, ':payment' => $payment, ':paymentType' => $paymentType]);
}

echo "Starting seeder...\n";
// Counts before
$usersBefore = countRows($dbh, 'tbluser');
$bookingsBefore = countRows($dbh, 'tblbooking');
echo "Users before: $usersBefore\n";
echo "Bookings before: $bookingsBefore\n";

$target = 20;

// Seed users until at least $target
$i = 1;
while ($usersBefore < $target) {
    insertUser($dbh, $i + $usersBefore);
    $usersBefore++;
    $i++;
}

// Refresh user count and get the last inserted user id
$usersAfter = countRows($dbh, 'tbluser');
echo "Users after: $usersAfter\n";

// Seed bookings until at least $target
$i = 1;
// Find a range of user ids to reference for bookings
$stmt = $dbh->query("SELECT id FROM tbluser ORDER BY id DESC LIMIT 100");
$userIds = $stmt->fetchAll(PDO::FETCH_COLUMN);
$uidCount = count($userIds);
if ($uidCount === 0) {
    echo "No users available to attach bookings to.\n";
    exit(1);
}

while ($bookingsBefore < $target) {
    $userIndex = ($i - 1) % $uidCount;
    $userId = $userIds[$userIndex];
    insertBooking($dbh, $userId, $i + $bookingsBefore);
    $bookingsBefore++;
    $i++;
}

$bookingsAfter = countRows($dbh, 'tblbooking');
echo "Bookings after: $bookingsAfter\n";

echo "Seeder finished.\n";

?>
