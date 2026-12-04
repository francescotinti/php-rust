# Revisione PRIMA del pin s193, sesto giro (lente: semantica) — Generato con assistenza AI (Claude Fable 5.2)

Metodo: 18 sonde `k01…k18` (+ `inc/k_strict_lib.php`) in `/private/tmp/claude-501/rev195h/`, 298 casi; cancello contro s192 (×2, identico), s191, s190; sonde serialize ×3 da shell (identiche).

## Verdetto: NON PASSA — 14 morsi contro s192, una radice

**Foglia differita readonly / `private(set)`** (`k17` #1 #3 #5 #7–#11 #13 #15–#19; stessa radice, mascherati: `k09` #1 #2), modo stretto:
```php
class RO{function __construct(public readonly float|string $r="r"){}}
class W{public $o;}
$w=new W; $w->o=new RO("a"); $w->o->r=5;
```
- oracle: `Error: Cannot modify readonly property RO::$r`, `$r`="a"
- s192 / s191 / s190: `TypeError: Cannot assign int to property RO::$r…`, `$r`="a"
- candidato: nessun errore, **readonly riscritta a `float(5)`**.

Idem: `$arr[0]->r=5`, `$this->o->r=5`, `$o->$n=5`, `foreach(.. as $w->o->r)`, `[$w->o->r]=[6]`, readonly non inizializzata da fuori, `private(set)`/`protected(set)`, `readonly class`. Radice preesistente: `prop_set_magic_or_dynamic` non applica readonly né visibilità di set (`$w->o->r="b"` passa su OGNI pin, `k17` #4); s192 rifiutava l'int solo per il TypeError, che la ripresa dello stash (`mod.rs:7971`) toglie. La scrittura diretta `$o->r=5` resta corretta.

Conto: 139 differenze candidato/s192 giudicate a mano: 95 raggiungono l'oracle, **16 passi indietro** (14 visti dal cancello, regola c), 28 né l'uno né l'altro.

## NON passi indietro

- `z13` #6 #8 ricontrollati: candidato = s192 (TypeError), nessun float nell'int del padre.
- `widen_off`, stash, serialize: nessun caso peggiore di s192; nessun non-determinismo; `k14` #1 più vicino all'oracle.
- **Proprietà ereditata NON ridichiarata** (`class RD extends RP{}`, classe anonima che estende, trait usato dal padre, ctor promosso ereditato): resta TypeError come s192 (`k05` #2 #4 #7 #9 #13) — residuo più largo del dichiarato a p.18.
- Contro s191/s190, regola (b): `k03` #5 #10 #11 (base ArrayAccess, `self|float`), `k08` #12 (foreach per riferimento): candidato = s192.
- Valore dell'espressione `$x=$a->o->fs=5`: `int(5)` (proprietà float; `k18` #13). `true|float`, `float|false|null`, DNF, `self` in trait: int come s192.
- Preesistente: `finally` di un generatore distrutto non eseguito.
- **Crash su TUTTI i binari** (rc=255): `Fiber::suspend` dentro `__set` via ArrayAccess, panic `calls.rs:1199` (pin: `:1159`), `k03` #17. Nessun timeout.

## Azioni

1. Cura di radice: la foglia differita applichi readonly e visibilità di set PRIMA del controllo di tipo.
2. `k01…k18` e `inc/` in `sonde/`, dente da `k17` #1 #5 #13; cancello atteso a zero.
3. Dichiarare a criterio il residuo «ereditata» e i quattro morsi (b) contro s191/s190; settimo giro.
