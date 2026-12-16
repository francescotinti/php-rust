<?php
$F = sys_get_temp_dir() . "/c126_" . getmypid() . ".php"; file_put_contents($F, '<?php ' . "\$o = new stdClass; \$o->p = 1; \$q = &\$o->p; \$zz = 3; \$aa = &\$zz;" . ''); register_shutdown_function(function () use ($F) { @unlink($F); }); function run($F) { include $F; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } run($F);
