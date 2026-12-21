<?php
class K { #[\Deprecated] public function __toString(): string { return "k"; } } $r = new K; $s = (string)$r; echo $s, "\n";
