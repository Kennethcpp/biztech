<?php
// test-email-diagnostics.php

require_once 'include/mailer.php';

echo "<!DOCTYPE html><html><head><title>Email Diagnostics</title></head><body>";

// Run diagnostics
echo "<h1>BizTechPro Email Diagnostics</h1>";

// Step 1: System Check
Mailer::diagnostics();

// Step 2: Connection Test
Mailer::testConnection();

echo "</body></html>";
?>