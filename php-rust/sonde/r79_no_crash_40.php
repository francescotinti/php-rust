<?php
register_shutdown_function(function () { exit(3); }); register_shutdown_function(function () { echo "no\n"; }); echo "e\n";
