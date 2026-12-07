# Revisione pre-pin S-195, quarantasettesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

22 sonde in `/private/tmp/claude-501/rev195aw/` (566 righe, 431 etichette); fuzz nuovo (finally annidati con `return`, catene, distruttori con effetti; semi 470000–474199): 970 file, 26.746 etichette, 19 morsi (18 radice 1, 1 radice 2), nessun panic o blocco. Minimi in `min/`.
Cancello vs s192: `sonde-gate: 22 probes, 491 lines · equal to oracle: previous 190, candidate 352 · bites 27`. Per etichetta: 26 (p15_u4:4: radice 1, solo per riga).
z1 (p05, p14, p16, fuzz fd/fe) e il resto di S-195 (p06–p13): zero morsi.

## Morsi (due radici)

1. **Eccezione SCARTATA da un `return` dentro `finally` concatenata come `previous`** — `min/discarded_exc_chained.php`; `p01` #1–15,17,18,22,24,27; `p15_u4`:4; fuzz `fa/` (18).
   `try { try { throw new XE('a'); } finally { return 1; } } finally { throw new XE('b'); }`: oracle e s192 `XE:b>`, candidato `XE:b>XE:a>` (anche Error del motore, generatori, callback, `__get`).
   Causa: vm/exceptions.rs — dopo x2 `Vm::park` non scarta più a `ParkReturn` (lo fa `take_parked_throw` all'`EndFinally` che prende il transfer); se prima il finally esterno lancia, `chain_parked` (z2, entrambi i siti in `Vm::unwind`) trova ancora parcheggiata l'eccezione che Zend ha già distrutto con DISCARD_EXCEPTION. Senza `return` in un finally: 0 su 17.360 etichette.
2. **Oggetto ancora tenuto dalla variabile del ciclo: distrutto DOPO i locali successivi** — `min/landing_demotes_loop_var_dtor_order.php` = `p17` #1,2,4,6,9,10; `fe/fz_474030.php` #11.
   `try { foreach([new D('1')] as $q){ thr(); } } finally { $d=new D('2'); }`: oracle/s192 `!1!2`, candidato `!2!1`.
   Causa: non è z1 (uguale da W58): il rilascio dell'iteratore in `Vm::unwind` (t3) toglie la nota che su s192 l'iteratore perso dava all'uscita dal frame; resta l'ordine dei locali, che phpr distrugge a rovescio (`function(){ $a=new D('1'); $b=new D('2'); }` → `!2!1` su entrambi). s192 era giusto per caso: decide l'utente.

## Residui (s192 uguale o peggiore)

- Fatal non catturato: mancano i blocchi «Next …» della catena (p15_u1).
- Catena persa quando un Error del motore lanciato in un `finally` attraversa un pavimento (callback di builtin, generatore, gestore di eccezioni): p03 #11,12,14,17; p15_u3.
- Eccezione scartata da `return` nel finally distrutta dopo il finally esterno (`F^a`, oracle `^aF`).
- Distruttore che lancia con eccezione in volo: Fatal (p15_u6).

## Azioni

1. Scartare l'eccezione parcheggiata al `return` dentro il suo finally (marca «scartata» in `Parked.throws`, saltata da `chain_parked`), tenendo x2.
2. Dente dai tre casi di `min/discarded_exc_chained.php`.
3. Radice 2: delibera (ordine dei locali all'uscita dal frame) o dichiarazione.
4. Rilanciare il fuzz `fa` dopo la cura.
