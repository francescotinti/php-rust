<?php
$F = sys_get_temp_dir() . "/c125_" . getmypid() . ".php"; file_put_contents($F, '<?php $x = 1; $r = &$x; throw new Exception("e");'); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { try { include $F; } catch (Exception $e) { echo isset($r) ? "set" : "unset", isset($x) ? " x" : " nox"; } } run($F);
