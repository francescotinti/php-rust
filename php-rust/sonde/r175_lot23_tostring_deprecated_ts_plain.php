<?php
class K { public function __toString(): string { return "k"; } } $r = new K; echo "$r\n", (string)$r, "\n";
