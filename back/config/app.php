<?php
// ======================================================
// Application configuration file for HelloCard
// General settings for development/production
// ======================================================

// Environment settings
$app_name = "HelloCard";                  // Application name
$app_env = "development";                 // Environment: development | production
$app_debug = true;                        // Show detailed errors (false in production)
$app_timezone = "Europe/Paris";           // Application timezone

// Session configuration for admin authentication
$session_name = "HELLOCARD_SESSION";      // Custom session name
$session_lifetime = 3600;                // Session duration in seconds (1 hour)