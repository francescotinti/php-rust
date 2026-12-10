<?php
echo "before\n"; register_shutdown_function(function () { echo "shut\n"; }); eval("continue;");
echo "Done\n";
