<?php
class Node{ protected int $depth=0; } class Dir extends Node{} class File extends Node{ protected int $depth=1; }
class Un{ function peek($n){ try{ return $n->depth; }catch(Error $e){ return $e->getMessage(); } } function w($n){ try{ $n->depth=1; }catch(Error $e){ return $e->getMessage(); } } }
var_dump((new Un)->peek(new Dir), (new Un)->peek(new File), (new Un)->w(new Dir));
try{ echo (new Dir)->depth; }catch(Error $e){ echo $e->getMessage(),"\n"; }
try{ $d=new Dir; $d->depth++; }catch(Error $e){ echo $e->getMessage(),"\n"; }
try{ $d=new Dir; var_dump(isset($d->depth)); unset($d->depth); }catch(Error $e){ echo $e->getMessage(),"\n"; }
