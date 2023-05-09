<?php
$dbhost="***REMOVED***";
$dbuser="***REMOVED***";
$dbpass="***REMOVED***";
$dbname="***REMOVED***db2";
$con = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname)
    or die("<br> Cannot connect to DB: $dbname on $dbhost");
?>