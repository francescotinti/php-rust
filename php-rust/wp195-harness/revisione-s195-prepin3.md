# Revisione PRIMA del pin s193, terzo giro (lente: semantica) — Generato con assistenza AI (Claude Fable 5.2)

Metodo: 22 sonde `w01…w17`, `x02…x17` in `/private/tmp/claude-501/rev195e/` (488 casi, 527 righe oracle), cancello contro s192, s191, s190. Minimo: `min/m1.php`.

## Verdetto: NON PASSA — 22 morsi contro ciascuno dei tre pin, tutti in modo stretto

I tre siti protetti tengono (`w15`, `w09`, `w10`). Il buco è un QUARTO contesto: **scrittura diretta di una proprietà la cui cella è condivisa con un'altra proprietà tipizzata**. Ipotesi (dal codice, non provata): `coerce_typed_prop_write` allarga PRIMA di `typed_ref_assign`; con `$o->fs=&$q->s` (verso opposto) l'errore c'è (`w08` #7).

```php
declare(strict_types=1);
class A{ public float|string $fs="5"; public string $s="s"; public mixed $m=1; }
$o=new A; $q=new A; $q->s=&$o->fs;
$o->fs=5;  var_dump($q->s);   // (1)
$o->fs++;  var_dump($q->s);   // (2)
$o=new A; $q=new A; $q->m=&$o->fs; $o->fs++;   // (3)
```
- (1) oracle: TypeError «Cannot assign float to reference held by property A::$s of type string», `$q->s` = "5" · s192/s191/s190: TypeError «Cannot assign int to property A::$fs», "5" · candidato: nessun errore, **`float(5)` dentro `string $s`**.
- (2) oracle: TypeError «Cannot assign int to reference held by property A::$s» · pin: TypeError · candidato: `float(6)` in `string`.
- (3) oracle: TypeError «…inconsistent type conversion» · pin: TypeError · candidato: ok, `float(6)`.

Colpiti `w17` (20 casi), `w08` #19: `=`, `++`, `--`, `op=`, nome dinamico, `[$o->fs]=`, `foreach`, `$this->fs`. Regola (a): `w17` #9. Il 22º, `w16` #10, nasce dalla legatura permissiva in un file debole (nota).

Conto: 135 differenze candidato/s192 giudicate a mano: 111 raggiungono l'oracle, 22 passi indietro (tutti visti dal cancello), 2 valore giusto con diagnostica diversa.

## Divergenze che NON sono passi indietro (uguali su s192)

- Riga del `Deprecated` dentro closure (`w11` #16).
- `ReflectionProperty::setValue` su cella condivisa: `int(5)` in `float|string` e `string` (`w17` #24).
- `clone($o,[…])`: «undefined function clone()» (`w17` #22); `$c::$m=&$c::$p`: errore di parse.
- Serializzazione di classe anonima non rifiutata.
- Uguali all'oracle: ritorni, hook, variadici, callback dei builtin, interi oltre 2^53; modo debole: zero differenze.

## Azioni

1. Fermare la promozione. Scritture dirette (`=`, `++`/`--`, `op=`): se la cella ha ALTRE proprietà tipizzate, rifiutare l'int come s192; cella non condivisa: allargare.
2. Verificare che inc/dec e assegnazione composta passino da `typed_ref_assign`.
3. Portare le 22 sonde in `sonde/`, dente da `min/m1.php`, rigiocare il cancello: atteso zero morsi.
