<?php
register_shutdown_function(function () { echo "in\n"; nofn(); echo "after\n"; }); register_shutdown_function(function () { echo "second\n"; }); eval("function f(): void { return 1; }");
echo "Done\n";
