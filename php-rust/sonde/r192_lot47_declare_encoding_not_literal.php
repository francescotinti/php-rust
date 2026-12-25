<?php
foreach (['declare(encoding=[]);', 'declare(encoding=M_PI);', 'declare(encoding=true);', 'declare(encoding=-1);'] as $c) { try { eval($c); } catch (CompileError $e) { echo get_class($e), ":", $e->getMessage(), "|"; } }
