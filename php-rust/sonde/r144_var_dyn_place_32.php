<?php
eval("\$n = \"x\"; \$m = \"y\"; \$\$n ??= 5; var_dump(\$x); \$\$n ??= 6; var_dump(\$x); \$x = null; \$\$n ??= 8; var_dump(\$x);");
