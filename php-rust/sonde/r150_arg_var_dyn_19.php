<?php
$F = sys_get_temp_dir() . "/c128_" . getmypid() . ".php"; file_put_contents($F, '<?php $n = "arr"; sort($$n); $m = "made"; preg_match("/b/", "abc", $$m);'); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { $arr = [3, 1, 2]; include $F; echo implode(",", $arr), count($made), "\n"; } run($F);
