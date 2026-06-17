<?php
include '../service/dbcon.php'; // DB connection

header('Content-Type: application/json');

if (!isset($_GET['username'])) {
    echo json_encode(['tier' => 'USER']);
    exit;
}

$username = mysqli_real_escape_string($conn, $_GET['username']);

$sql = "
SELECT 
    e.empid,
    e.firstname,
    e.lastname,
    COALESCE(l.tier_level,
        CASE 
            WHEN sa.empid IS NOT NULL THEN 'SUPER ADMIN'
            WHEN e.department = 'INFORMATION TECHNOLOGY' THEN 
                CASE 
                    WHEN UPPER(e.position) LIKE '%HELPDESK%'    THEN 'SUPER ADMIN'
                    WHEN UPPER(e.position) LIKE '%ASSOCIATE%'  THEN 'ADMIN'
                    WHEN UPPER(e.position) LIKE '%SPECIALIST%' THEN 'ADMIN'
                    WHEN UPPER(e.position) LIKE '%LEAD%'       THEN 'SUPER ADMIN'
                    WHEN UPPER(e.position) LIKE '%MANAGER%'    THEN 'SUPER ADMIN'
                    WHEN UPPER(e.position) LIKE '%DEVELOPER%' THEN 'ADMIN'
                    ELSE 'USER'
                END
            ELSE 'USER'
        END
    ) AS tier_level
FROM db_appraisal.v_emplist e
LEFT JOIN super_admins sa ON e.empid = sa.empid
LEFT JOIN tbl_leveling l ON e.empid = l.empid AND l.status = 'approved'
WHERE e.username = '$username'
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo json_encode([
        'tier' => strtoupper($row['tier_level']),
        'empid' => $row['empid'],
        'name' => $row['firstname'] . ' ' . $row['lastname']
    ]);
} else {
    echo json_encode(['tier' => 'USER']);
}