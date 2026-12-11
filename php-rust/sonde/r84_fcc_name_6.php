<?php
try { $e = \Closure::fromCallable("\\strlen"); echo $e("abc"); $e = \Closure::fromCallable("\\nope"); } catch (\Throwable $t) { echo get_class($t), ": ", $t->getMessage(); }
