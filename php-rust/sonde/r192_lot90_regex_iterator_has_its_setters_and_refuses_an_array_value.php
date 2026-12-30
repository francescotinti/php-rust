<?php
$i = new RegexIterator(new ArrayIterator(["a", "b"]), "/a/"); var_dump($i->getFlags(), $i->getMode(), $i->getPregFlags()); $i->setFlags(3); $i->setPregFlags(256); var_dump($i->getFlags(), $i->getPregFlags());
foreach ([-1, 5, "x", 4, "2"] as $m) { try { $i->setMode($m); var_dump($i->getMode()); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
try { $i->setFlags("x"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
foreach ([0, 1, 2, 3, 4] as $mode) { $r = new RegexIterator(new ArrayIterator(["a", [], "b" => ["a"], "ca"]), "/a/", $mode); $r->replacement = "X"; foreach ($r as $k => $v) { echo $mode, ":", $k, " "; } echo "\n"; }
$r = new RegexIterator(new ArrayIterator(["a", [], "zz"]), "/a/", 0, RegexIterator::INVERT_MATCH); foreach ($r as $k => $v) { echo "inv:$k "; } echo "\n";
