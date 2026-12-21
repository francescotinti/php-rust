<?php
class K { #[\Deprecated(since: "1.0")] public function __toString(): string { return "k"; } } $r = new K; $s = $r . "x"; echo $s, "\n";
