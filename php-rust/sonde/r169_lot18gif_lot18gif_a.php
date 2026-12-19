<?php
$f = sys_get_temp_dir() . "/phpr_l18_" . getmypid() . ".tmp"; register_shutdown_function(function () use ($f) { @unlink($f); }); file_put_contents($f, "<?php return 1;"); $n = count(get_included_files()); include $f; include_once $f; require $f; $l = get_included_files(); var_dump(count($l) - $n, basename(end($l)) === basename($f), get_required_files() === $l);
