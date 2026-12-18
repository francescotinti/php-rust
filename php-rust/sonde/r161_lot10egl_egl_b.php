<?php
register_shutdown_function(function () { $e = error_get_last(); echo $e["type"], "|", strlen($e["message"]) > 0 ? "m" : "-", "|", $e["line"], "\n"; }); echo $undefined; nope_fn();
