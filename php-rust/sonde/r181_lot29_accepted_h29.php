<?php
function f() {
    return <<<SQL
        SELECT *
          FROM t

        WHERE 1
        SQL;
}
echo f(), "ok";
