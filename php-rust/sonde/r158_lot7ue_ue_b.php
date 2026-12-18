<?php
echo "a\n"; @trigger_error("quiet", E_USER_ERROR); echo "end\n";
