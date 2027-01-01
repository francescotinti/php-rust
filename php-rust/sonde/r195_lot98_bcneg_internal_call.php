<?php
$a = new ArrayObject([3, 1, 2]); $a->uasort(fn($x, $y) => $x <=> $y); echo implode(",", (array)$a), " ", count($a), "\n";
$d = new DateTime("2020-01-02 03:04:05", new DateTimeZone("UTC")); echo $d->format("Y-m-d"), "\n";
