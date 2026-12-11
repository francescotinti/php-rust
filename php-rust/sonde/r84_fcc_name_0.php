<?php
try { $c = strlen(...); echo $c('ab'); $n = 'nofunc'; $d = $n(...); echo 'made'; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
