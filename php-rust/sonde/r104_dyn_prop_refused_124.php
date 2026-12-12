<?php
$o = new Random\Engine\PcgOneseq128XslRr64(1); try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
