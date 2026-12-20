<?php
interface I{function m(self $x): self;} class C implements I{function m(I $x): C{return $this;}} echo "ok";
