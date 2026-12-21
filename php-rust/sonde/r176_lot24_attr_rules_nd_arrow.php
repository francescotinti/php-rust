<?php
$f = #[\NoDiscard] fn(): never => throw new Exception;
echo "ok";
