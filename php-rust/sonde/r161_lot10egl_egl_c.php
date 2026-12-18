<?php
register_shutdown_function(function () { var_dump(error_get_last()); }); try { throw new Exception("caught"); } catch (Exception $e) {} echo "ok\n";
