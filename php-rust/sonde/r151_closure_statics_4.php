<?php
function t($f) { return $f(); } foreach ([1, 2, 3] as $k) { echo json_encode(t(function () use ($k) { static $once; return $once ??= $k; })), " "; } echo "\n";
