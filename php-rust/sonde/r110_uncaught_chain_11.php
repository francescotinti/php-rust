<?php
echo "out\n"; throw new ErrorException("ee", 1, E_WARNING, "file.php", 7, new Exception("p"));
