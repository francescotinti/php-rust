<?php
register_shutdown_function(function () { throw new Exception("x"); }); echo "e\n";
