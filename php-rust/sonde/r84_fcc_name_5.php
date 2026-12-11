<?php
namespace N; try { $n = "strlen"; $e = $n(...); echo $e("abc"); $n = "N\\nope"; $e = $n(...); echo "made"; } catch (\Throwable $t) { echo get_class($t), ": ", $t->getMessage(); }
