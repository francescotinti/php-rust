<?php
function t() { eval("\$n = \"x\"; \$m = \"y\"; \$x = 1; unset(\$\$n); var_dump(isset(\$x)); unset(\$\$m); echo \"ok\\n\";"); } t();
