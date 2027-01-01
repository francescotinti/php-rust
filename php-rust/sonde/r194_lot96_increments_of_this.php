<?php
class F{ function t($f){ try{ var_dump($f()); }catch(Throwable $e){ echo get_class($e),$e->getMessage(),"\n"; } } function r(){ $this->t(function(){ return ++$this; }); $this->t(function(){ return $this++; }); $this->t(function(){ --$this; }); $this->t(function(){ $this--; }); } } (new F)->r(); function z(){ try{ ++$this; }catch(Throwable $e){ echo $e->getMessage(),"\n"; } } z();
