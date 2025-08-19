<?php
//this is a sample test file to verify mail setup locally
require_once 'functions.php';

sendXKCDUpdatesToSubscribers();

echo "Comic email sent (if any emails were registered).";
?>