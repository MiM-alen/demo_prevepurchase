<?php
session_start();

// ሁሉንም የሴሽን (Session) መረጃዎች ማጥፋት
$_SESSION = array();

// የሴሽን ኩኪዎችን ማጥፋት
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// ሴሽኑን ሙሉ በሙሉ ማፍረስ
session_destroy();

// ተጠቃሚውን ቀጥታ ወደ መግቢያው (Login Page) መመለስ
header("Location: index.php");
exit;
?>