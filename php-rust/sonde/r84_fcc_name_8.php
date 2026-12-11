<?php
namespace N; try { $n = "N\\strlen"; $e = $n(...); echo "made"; } catch (\Throwable $t) { echo get_class($t), ": ", $t->getMessage(); }
