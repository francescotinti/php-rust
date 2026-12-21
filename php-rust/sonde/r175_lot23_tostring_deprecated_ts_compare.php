<?php
class K { #[\Deprecated] public function __toString(): string { return "k"; } } $r = new K; var_dump($r == "k", "k" == $r);
