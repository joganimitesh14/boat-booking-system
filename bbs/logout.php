<?php
// Session શરૂ કરો
session_start();

// બધી Session વેરિયેબલને unset કરો
$_SESSION = array();

// Session ને નષ્ટ કરો
session_destroy();

// યુઝરને લોગિન પેજ પર પાછા મોકલો
header("Location: login.php");
exit();
?>