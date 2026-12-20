<?php
trait T{abstract function m(int $a): self; abstract static function s(self $x);} class C{use T; function m(int|string $a): static{return $this;} static function s(object $x){}} echo "ok";
