<?php
$a=["x"=>1];
echo <<<END
      {$a["x"]}
      $a[x] y
     z
     END;
echo "ok";
