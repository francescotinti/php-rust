<?php
$tree = ['a' => ['b' => 1, 'c' => ['d' => 2]], 'e' => 3, 'f' => [['x'], 'y']];
foreach ([8, 0, 4, 12] as $fl) { foreach ([1, 0, 2] as $mode) { echo "-- T fl$fl m$mode\n"; $t = new RecursiveTreeIterator(new RecursiveArrayIterator($tree), $fl, CachingIterator::CATCH_GET_CHILD, $mode); foreach ($t as $k => $v) { echo "[$k] => ", is_array($v) ? 'ARR' : $v, " | ", $t->getPrefix(), "|", $t->getEntry(), "|", $t->getPostfix(), "|", $t->getDepth(), "\n"; } } }
$t = new RecursiveTreeIterator(new RecursiveArrayIterator($tree));
foreach ([0 => 'L', 1 => 'M', 2 => 'm', 3 => 'E', 4 => 'e', 5 => 'R'] as $p => $s) { $t->setPrefixPart($p, $s); } $t->setPostfix('<P'); foreach ($t as $k => $v) { echo "$k => $v\n"; }
foreach ([-1, 6] as $p) { try { $t->setPrefixPart($p, 'x'); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; } }
try { new RecursiveTreeIterator(new ArrayIterator([])); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; }
$t = new RecursiveTreeIterator(new RecursiveArrayIterator([1, [new stdClass]])); try { foreach ($t as $k => $v) { echo "$k => $v\n"; } } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), "\n"; }
var_dump($t instanceof RecursiveIteratorIterator, $t instanceof OuterIterator, get_class($t->getInnerIterator()), RecursiveTreeIterator::BYPASS_KEY, RecursiveTreeIterator::PREFIX_RIGHT);
