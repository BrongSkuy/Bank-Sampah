<?php
// Proxy loader so requests to /api/user/profile_update.php work when DocumentRoot is public/
// This forwards execution to the real implementation in the project root `api/user`.
require_once __DIR__ . '/../../../api/user/profile_update.php';
