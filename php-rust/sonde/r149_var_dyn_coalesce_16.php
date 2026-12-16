<?php
$k = ["a"]; try { echo $$k ?? "d", "\n"; } catch (Throwable $e) { echo get_class($e), "\n"; }
