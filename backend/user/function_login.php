<?php
include '../../service/action_handle.php';
function ldapAndLogin($conn)
{
    session_start();

    if (empty($_POST['un']) || empty($_POST['up'])) {
        Response::error([], 'Username or password not provided.');
        return;
    }

    $selectedTheme = $_POST['selectedTheme'] ?? '';
    $_SESSION['selectedTheme'] = $selectedTheme;

    $username = trim($_POST['un']);
    $password = trim($_POST['up']);

    $adServer = "CBKHIAD.cbkhi.group.local";
    $ldap = ldap_connect($adServer);

    if (!$ldap) {
        Response::error([], "Unable to connect to LDAP server.");
        return;
    }

    ldap_set_option($ldap, LDAP_OPT_PROTOCOL_VERSION, 3);
    ldap_set_option($ldap, LDAP_OPT_REFERRALS, 0);

    $ldaprdn = $username . '@cbkhi.group.local';

    $bind = @ldap_bind($ldap, $ldaprdn, $password);

    if (!$bind) {
        ldap_close($ldap);
        Response::error([], "Incorrect username or password.");
        return;
    }

    // Escape LDAP filter properly
    $usernameEscaped = ldap_escape($username, "", LDAP_ESCAPE_FILTER);
    $baseDn = "DC=cbkhi,DC=group,DC=local";
    $filter = "(sAMAccountName=$usernameEscaped)";
    $attributes = ["mail", "sAMAccountName"];

    $search = @ldap_search($ldap, $baseDn, $filter, $attributes);

    if (!$search) {
        ldap_close($ldap);
        Response::error([], "LDAP search failed.");
        return;
    }

    $entries = ldap_get_entries($ldap, $search);

    if ($entries['count'] == 0) {
        ldap_close($ldap);
        Response::error([], "LDAP user not found.");
        return;
    }

    $ldapEmail = $entries[0]["mail"][0] ?? null;

    ldap_close($ldap);

    if (!$ldapEmail) {
        Response::error([], "Email not found in LDAP.");
        return;
    }

    // Use prepared statement (VERY IMPORTANT)
    $stmt = $conn->prepare("
        SELECT id, firstname, middlename, lastname, username, deptid, empid, tier_level, department, position
        FROM vw_employee
        WHERE email = ?
    ");

    $stmt->bind_param("s", $ldapEmail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        Response::error([], 'User not found or not authorized.');
        return;
    }

    $row = $result->fetch_assoc();

    // Format name
    $firstname = ucwords(strtolower(trim($row['firstname'])));
    $middlename = trim($row['middlename']);
    $lastname = ucwords(strtolower(trim($row['lastname'])));

    $empname = $firstname;

    if (!empty($middlename)) {
        $middleInitial = strtoupper(substr($middlename, 0, 1));
        $empname .= " " . $middleInitial . ".";
    }

    $empname .= " " . $lastname;

    // Check if super admin
    $stmtAdmin = $conn->prepare("SELECT 1 FROM super_admins WHERE empid = ? LIMIT 1");
    $stmtAdmin->bind_param("s", $row['empid']);
    $stmtAdmin->execute();
    $adminResult = $stmtAdmin->get_result();

    $tierLevel = ($adminResult->num_rows > 0) ? : $row['tier_level'];

    $data = [
        'id' => $row['id'],
        'empname' => $empname,
        'username' => $row['username'],
        'deptid' => $row['deptid'],
        'empid' => $row['empid'],
        'email' => $ldapEmail,
        'tier_level' => $tierLevel,
        'department' => $row['department'],
        'position' => $row['position'],
    ];

    $_SESSION['user_id'] = $row['id'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['empid'] = $row['empid'];
    $_SESSION['email'] = $ldapEmail;
    $_SESSION['tier_level'] = $tierLevel;

    Response::done([$data], "Login successful.");
}