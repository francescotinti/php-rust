<?php
$v=1;
echo <<<END
    a

    {$v} b

    c $v
    END;
echo "ok";
