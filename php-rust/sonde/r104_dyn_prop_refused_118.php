<?php
$o = new Random\Engine\PcgOneseq128XslRr64(1); try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
