<?php
// Proxy to allow client-side fetch to /api/... when DocumentRoot = public/
// Forwards request handling to the real API implementation.
require_once __DIR__ . '/../../../api/admin/members.php';
