<?php
function g() { try { trigger_error("boom", E_USER_ERROR); } catch (Error $e) { echo "caught\n"; } finally { echo "finally\n"; } } register_shutdown_function(function () { echo "shutdown\n"; var_dump(error_get_last()["message"] ?? null); }); g(); echo "end\n";
