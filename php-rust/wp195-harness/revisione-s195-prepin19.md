# Revisione pre-pin S-195, diciannovesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

26 sonde in `/private/tmp/claude-501/rev195u/` (766 righe sorgente, 707 di uscita), 2 minimi + 1 residuo in `min/`. Nessun panico o timeout del candidato (W22).
Cancello vs s192: `sonde-gate: 26 probes, 707 lines · equal to oracle: previous 224, candidate 518 · bites 32` (vs s191: 32). `min/` (m1, m1b): 6 morsi.
Attaccati con 0 morsi: (v1) `func_get_args`/`func_get_arg`/`func_num_args` × 6 firme variadiche × diretta, cufa, spread dinamico (indici vicino ad argc: nessun fuori-limite); (v2) `pack_behind_gap` debole e stretto, pack per riferimento, buchi, opzionali, generatori, `new`, `__invoke`, `#[\Deprecated]`; tracce di pack con nomi/riferimenti, `__call`/`__callStatic`, chiusure, first-class callable.

## Morsi (1 radice)

1. **Le chiavi stringa scritte dal CORPO nel pack variadico compaiono come argomenti della traccia** — `a01_pack_mutated:1,4,7,10,12,20,21,24,25,27,29,31,32,33`, `a11_pack_idioms:1,3,5,7-10,12,15,17,19,21-23,25-27`, `a07_u05_uncaught:4` (tutti «was right»); minimi `min/m1_pack_written_by_body.php`, `min/m1b_uncaught.php`.
   `function v1(...$r){$r['k']=5;return count(debug_backtrace()[0]['args']);} v1()`: oracle 0, s192 0, candidato 1. `function u(...$opts){$opts=['k'=>5];throw new Exception('x');} u();`: oracle e s192 `u()`, candidato `u(5)`. Uguale con `$o+=[...]`, `array_merge`, `??=`, `compact`, `extract`, su funzione, metodo, statico, costruttore, cufa, spread, `getTrace()` e traccia non catturata.
   Radice: `vm/mod.rs::current_frame_args`, ramo variadico (cura v1): con `named` vero aggiunge OGNI voce a chiave stringa dello slot VIVO `frame.slots[v]`, senza sapere se è arrivata dalla chiamata; s192 leggeva il pack solo con `argc > v`. Zend tiene gli `extra_named_params` separati dalla variabile locale.

## Azioni

1. Registrare al legame (`build_named_frame`) quanti nomi sono finiti nel pack (o la loro copia) in `FrameExt`; `current_frame_args` mostra le chiavi stringa solo se quel conto è > 0 (meglio: da quella copia, che chiude anche il residuo `unset($r)`).
2. Dente dal minimo m1; a01, a11, a07_u05 in `sonde/`.
3. Fuzz: una variante in cui il corpo riscrive il pack (chiavi stringa e intere) prima della quinta riga.
4. Rimisurare `n_variadic` dopo la cura.

## Residui (non passi indietro, uguali su s192)

- Con posizionale in eccedenza o nome vero, le voci scritte dal corpo nel pack entrano nella traccia (`v2(1,2)` con `$r['x']=9`: `[1,2,9]`, oracle `[1,2]`).
- `d5(...[1.5,'k'=>2.5])` con `int ...$r`: il Deprecated della seconda conversione scavalca `set_error_handler` ed esce grezzo (`min/r1_pack_deprecated_bypasses_handler.php`).
- Il Deprecated della conversione del pack riporta la riga del gestore/chiamante, non quella del chiamato (a08).
- `r1(k:$v)` con `int &...$r` e parametro richiesto mancante: «Argument #1 not passed» alla chiamata invece di «Too few arguments» (a05 #4-#7, #13).
