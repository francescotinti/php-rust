<?php
$a = ["s" => "x"]; try { $a["s"][0]->p = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $a["s"][0][0] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
