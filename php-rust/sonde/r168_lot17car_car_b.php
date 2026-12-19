<?php
var_dump(class_alias("stdClass", "Mine")); class_alias("stdClass", "\\Mixed"); echo "after\n";
