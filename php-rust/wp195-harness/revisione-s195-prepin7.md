# Revisione PRIMA del pin s193, settimo giro (lente: semantica) — Generato con assistenza AI (Claude Fable 5.2)

Metodo: 18 sonde `n01…n18` in `/private/tmp/claude-501/rev195i/` (518 righe), minimi in `min/`; cancello contro s192 (×2, identico), s191, s190.

## Verdetto: NON PASSA — 26 morsi contro ciascun pin (21 righe), due radici, entrambe sui property hook

**1. Hook `set` + visibilità** (`min/m1_asym_hook.php`; `n17` #1 #4–#6 #8–#13, `n06` #10 #23), modo stretto:
```php
class H1{public private(set) float|string $z="z"{set{$this->z=$value;}}}
$o=new H1; $o->z=5;
```
- oracle: `Error: Cannot modify private(set) property H1::$z from global scope`, `$z`="z"
- s192 / s191 / s190: `TypeError: Cannot assign int…` (in ciclo: l'Error dell'oracle), `$z`="z"
- candidato: nessun errore, **`float(5)` scritto da fuori scope**.

Idem `protected(set)`, `private`/`protected` pieni, `$w->o->z=5`, `$o->$n=5`. Radice preesistente: il dispatch dell'hook precede il controllo di visibilità (`$o->z="s"` passa su OGNI pin); il rifiuto dell'int era l'unico errore rimasto.

**2. Guardia dell'hook non rilasciata dopo un'eccezione** (`min/m5_hook_guard_dyn.php`; `n18` #1–#4 #6 #9 #10, `n06` #16):
```php
class Hf{public float|string $f="f"{set{$this->f="never"; throw new RuntimeException("no");}}}
$o=new Hf; $n='f'; try{$o->$n="x";}catch(RuntimeException $e){}
$o->f=5;
```
- oracle: `RuntimeException: no` · pin: `TypeError` · candidato: nessun errore, **hook saltato, `float(5)`** (anche su un oggetto nuovo che riusa l'id). Quattro casi invisibili al cancello (`n18` #1 #4 #6, `n06` #16). Con una stringa l'hook è saltato su ogni pin.

Conto: 292 differenze candidato/s192 giudicate a mano: 243 raggiungono l'oracle, **25 passi indietro** (21 visti dal cancello), 24 né l'uno né l'altro. Contro s191/s190: gli stessi 26, nessuno di p.19.

## NON passi indietro

- Hanno retto: cache in linea, readonly, lazy, asimmetriche senza hook, foglia annidata, parametri, ritorni, stash, serialize.
- Slot rimasto cella dopo un riferimento morto (`$r=&$o->p; unset($r)`): TypeError come s192 (`n04`, 10 casi).
- Preesistenti su ogni pin: `$a[0]->s=&$a[0]->p` mette un float in `string` e `$b=[&$o->q];$b[0]=6` un int in `float|string` (`min/m3`); ritorno per riferimento di una proprietà `int` da `&f(): float|string` senza TypeError (`n10` #7–#13).
- **Crash dei tre pin, non del candidato**: panic `mod.rs:6101` a fine `n13` (rc=255), stack overflow su `n16` #13 (rc=134). Nessun timeout.

## Azioni

1. Radice 1: visibilità e visibilità di set PRIMA del dispatch dell'hook, in `Op::PropSet` e `prop_set_magic_or_dynamic`.
2. Radice 2: rilasciare la guardia `(oid, nome)` quando l'hook lanciato dalla foglia differita esce per eccezione; fino ad allora i tre siti non riprendano lo stash se la proprietà ha un hook.
3. `n01…n18` in `sonde/`, denti da `m1` e `m5`, ottavo giro.
