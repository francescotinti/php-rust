<?php
var_dump(sleep(0), usleep(10), time_nanosleep(0, 1000)); foreach (["sleep" => [-1], "usleep" => [-1], "time_nanosleep" => [-1, 0], "time_nanosleep " => [0, -1], "time_nanosleep  " => [0, 2000000000], "sleep " => [], "usleep " => ["x"], "sleep  " => [1, 2]] as $f => $a) { $f = trim($f); try { var_dump($f(...$a)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
