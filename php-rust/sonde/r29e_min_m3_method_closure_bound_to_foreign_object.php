<?php
// The closure of a method bound to an object of an UNRELATED class: the oracle refuses the binding (Warning, null), s192 raised
// an Error at the call; the candidate runs the method (even a private one) with the foreign object as $this.
set_error_handler(function($no,$s){echo "Warning: $s | ";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class K{ public $id='k'; private function pm(){return ['K::pm',$this->id,static::class];} static function sm(){return ['K::sm',static::class];} function im(){return ['K::im',$this->id];}
 function mk($w){return match($w){'pm'=>$this->pm(...),'sm'=>$this->sm(...),'im'=>$this->im(...),'fpm'=>Closure::fromCallable([$this,'pm'])};} }
class X{ public $id='x'; }
foreach(['pm','sm','im','fpm'] as $w){
 t(function()use($w){$c=(new K)->mk($w)->bindTo(new X); return $c===null?null:$c();});
 t(function()use($w){$c=Closure::bind((new K)->mk($w),new X,K::class); return $c===null?null:$c();});
 t(function()use($w){$c=Closure::bind((new K)->mk($w),new X,'static'); return $c===null?null:$c();});
}
