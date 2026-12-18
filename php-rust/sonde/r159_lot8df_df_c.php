<?php
foreach (["foo::bar", "::", "a::", ":", "a:b", "ok"] as $n) { try { var_dump(define($n, 1)); } catch (ValueError $e) { echo $e->getMessage(), "\n"; } }
