<?php
register_shutdown_function(function () { echo "bye\n"; }); echo "a\n"; exit(status: 7);
