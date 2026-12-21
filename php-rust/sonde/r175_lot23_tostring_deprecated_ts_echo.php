<?php
class K { #[\Deprecated] public function __toString(): string { return "k"; } } $r = new K; echo $r; echo "\n"; print $r;
