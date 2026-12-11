<?php
try { $d = Closure::fromCallable('nofunc'); echo 'made'; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
