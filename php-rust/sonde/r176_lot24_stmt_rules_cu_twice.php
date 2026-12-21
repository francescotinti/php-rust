<?php
$a = 1;
$fn = function() use ($a,
 &$a) {
};
