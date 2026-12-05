<?php
file_put_contents(__DIR__.'/inc_u01.inc','<?php function incf($a,$b,$c=1){return 1;}');
require __DIR__.'/inc_u01.inc';
incf(c:1,a:2);
