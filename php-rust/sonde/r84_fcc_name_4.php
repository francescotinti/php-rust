<?php
namespace N; $c = strlen(...); echo $c("ab"); function f(){return 7;} $d = f(...); echo $d(); try { $e = nope(...); echo "made"; } catch (\Throwable $t) { echo get_class($t), ": ", $t->getMessage(); }
