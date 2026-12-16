<?php
$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php $x = 1; $r = &$x; echo json_encode(get_defined_vars()["r"] ?? "none"), " ";'); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { include $F; echo isset($r) ? "set" : "unset"; } run($F);
