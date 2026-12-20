<?php
class A{function &m(?int $a = null): static|null{return $this;}} class B extends A{function m(?int $a = null): static|null{return $this;}}
