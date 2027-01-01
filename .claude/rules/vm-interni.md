---
paths:
  - "php-rust/crates/**"
description: Interni di phpr (VM, frame, prelude, reflection, Fatal di compilazione, op nuove); si carica toccando i crate
---

# Interni di phpr (VM, prelude, compilazione)

Generato con assistenza AI (Claude Fable 5.2).

## VM, frame e oggetti

- Riferimenti tipizzati: il tipo si applica solo alle celle ISCRITTE in `Vm::typed_refs` (giudice `typed_ref_assign`).
  Iscrivono: `register_prop_typed_ref` (un passo), `register_path_typed_ref`/`bind_path_typed` (più passi di proprietà),
  `sp_ref_typed` (statiche). Un tipo ignorato attraverso `&` = sorgente non iscritta su quel percorso.
- `=` e `+=` su proprietà condividono `Op::PropSet`: alla scrittura non si distinguono (Zend giudica il valore
  convertito per `=`, l'originale per l'assegnazione composta).
- Include/eval e scope: `run_linked` dà all'unità un ALIAS (`Ref`) delle celle di chi include; una cella condivisa
  indefinita = nome nominato e mai definito. Aiutanti in `vm/unset_bridge.rs`: `unset_local`, `bridge_up` (risale la
  catena di chi include), `bridge_root`. Un difetto di scope negli include annidati si cerca lì.
- Scrittura su percorso a più passi (`$a->b->c = v`): la foglia è `field_write_prop_step` (vm/arrays); proprietà
  tipizzate, con hook o il cui slot è un riferimento rinviano alla VM (`AaOp::MagicSet`) e seguono il passo unico.
- Fine di un'unità inclusa: il suo frame ha `ext` ⇒ torna SEMPRE da `ret_slow` (mai dal ritorno fuso) o muore in `kill_unwound`:
  sono i due agganci freddi (`unit_rebind`, vm/unset_bridge). Le celle date all'inizio stanno in `FrameExt::bridge_cells` (deboli).
- `FrameExt` è sensibile alla classe di allocazione: un campo nuovo prende il posto di uno di pari misura, non si aggiunge.
- `Frame::dyn_vars` è una `IndexMap` (ordine di creazione): togliere con `shift_remove`, mai `swap_remove`.
- Un oggetto di servizio creato da una host: mai un nuovo `Rc::new(RefCell::new(Object…))` (dente `rczval_funnel_dente`, elenco
  esatto) — riusare `vm_shell_of(cid, …)` e marcarlo in `destructed` perché muoia in silenzio. Un segno messo in `frame.argc`
  rompe la traccia se un errore esce prima di chi lo legge: il conto resta sempre quello vero.
- Un aiutante condiviso fra moduli dichiarati dentro `vm/php85.rs` (privati) si scrive come funzione associata `Vm::nome`: il
  percorso `super::modulo::` da fuori non compila.
- Tipi debole/stretto: `call_callable` è l'imbuto delle callback dei builtin (sempre debole, come
  Zend); `call_user_func[_array]` passa da `call_callable_site` (resta stretta). Reflection invoke
  vive nel prelude PHP: un chiamante con `func.file == b"prelude"` conta come debole.
- `serialize`: gli oggetti sintetici di `prepare_serialize` (formato `C:`) hanno un NUL nel nome di classe come le classi anonime ⇒
  mai giudicare il grafo RISCRITTO; i rifiuti si fanno dentro la riscrittura o sul grafo originale.

## Prelude, SPL e reflection

- Prelude = funzioni interne: un parametro TIPIZZATO di un metodo del prelude ha già la semantica di zpp (TypeError col testo di
  Zend, `null` su scalare o unione con membro scalare deprecato e convertito) ⇒ per quegli errori basta dichiarare il tipo dello
  stub; `#[\Deprecated(message:, since:)]` funziona sui metodi del prelude; gli argomenti MANCANTI hanno il testo interno
  (`internal_arity`), quelli IN PIÙ sono rifiutati da `CheckArity` (`raise_surplus`; closure e variadiche del prelude esenti).
- Prelude: `enum_exists` costa ~6k istruzioni, `class_exists` ~1,8k, una chiamata di metodo ~2k ⇒ nei metodi che PHPUnit chiama a
  ogni test (`getDeclaringClass`, costruttori di reflection) i controlli vanno in linea, con memoria in una `static` del metodo.
- Classi SPL (`ArrayObject`, `ArrayIterator`, …) = PHP nel prelude (`lower/prelude/*.php`). Una closure dentro una FUNZIONE del
  prelude non regge («closure from a trait used across files»): ciò che serve lo scope di un'altra classe va in una host nascosta.
- Prelude: ridefinire in una sottoclasse un metodo che il genitore usa al suo interno (export, `__toString`) cambia anche
  quello ⇒ nel genitore chiamare `self::metodo()` e rilanciare i test di export.
- Prelude: `@fn()` chiama comunque il gestore d'errore utente (Zend internamente no) ⇒ controllare prima (`file_exists`,
  `is_link`) invece di sopprimere; un metodo variadico `(...$a)` riceve chiavi stringa dagli argomenti nominati ⇒ `array_values($a)`.
- Doc comment: `Lowerer::doc_for(offset)` imita `CG(doc_comment)` di Zend (blocco = `/**` + spazio; lo consuma la prima
  dichiarazione); ogni dichiarazione nuova che deve averlo chiama `doc_for` col proprio inizio.
- Firme delle funzioni interne per Reflection: `vm/internal_sigs.tsv` (rigenerare con `s195-attrezzi/scratch/gen-sigs.php` sotto l'oracle),
  letta da `Vm::internal_sig`. Descrive PHP, non phpr: una cura che ne espone altro si prova anche CHIAMANDO (per nome) ciò che dichiara.
- Dati per estensione (classi, dipendenze, voci ini): `vm/extension_meta.tsv` accanto a `extension_funcs.tsv`, presi dall'oracle,
  letti dalla host nascosta `__reflect_ext`.
- Argomenti per nome alle builtin: `vm/arginfo.tsv` letta da `Vm::named_layout` (vm/zpp); un default VUOTO fa rifiutare
  ogni argomento per nome oltre quel punto. I default fra doppi apici passano da `unescape`.
- Prima di cambiare il protocollo degli argomenti dei metodi interni: confronto meccanico delle firme con l'oracle (script che
  elenca `classe::metodo`, parametri, obbligatori, variadico da entrambi; S-195 lotto 77: 7 firme più strette su 1.070).
- Firme dei METODI interni: `vm/internal_methods.tsv` (2.201 metodi, rigenerare con `s195-attrezzi/scratch/gen-method-sigs.php` sotto
  l'oracle), letta da `lower/tentative_return.rs` (avvisi e Fatal di collegamento) e da `Vm::overlay_method` (Reflection). Dove nomi o
  numero dei parametri del prelude differiscono da PHP (42 metodi) Reflection tiene quelli del prelude: un nome mostrato deve
  essere chiamabile per nome.

## Fatal di compilazione e di collegamento

- Regola nuova di compilazione/collegamento: il prelude dichiara le classi interne e NON va giudicato (`unit_file() == b"prelude"` →
  esente), altrimenti panic «exception prelude must lower» su ogni script. Idem i metodi del motore (`cases`/`from`/`tryFrom` degli enum).
- Fatal di collegamento delle classi (`zend_inheritance.c`): `lower/inherit_checks.rs` + `implements_rules.rs`, chiamati da
  `check_signatures` (stesso rinvio: compilazione se a legame anticipato, dichiarazione altrimenti). Ordine di Zend: proprietà → costanti →
  metodi nell'ordine della tabella del GENITORE → astratti; riga = quella della classe (del metodo per le regole sui metodi).
- Fatal di compilazione sull'AST: `lower/compile_checks.rs` (`Checker`, una sola passata prima del lowering, vince il primo
  errore) + un fratello `*_checks.rs` per ambito. `fail` = Fatal, `fail_parse` = errore del parser (esce comunque come Fatal: le
  forme che l'oracle chiama «Parse error» restano residuo), `later`/`due` = errori in ordine di sorgente. I metodi dei fratelli
  stanno nello stesso `impl`: un nome già usato non compila.

## Op nuove e percorso caldo

- Prima di un'op nuova: una funzione host nascosta (`__nome`, emessa con `Op::CallHostBuiltin`, braccio nella tabella
  `host_builtins!`) evita census/reg_lower/liveness (S-195: `__sp_ok`, `__has_this`, `__float_default`). Se può
  lanciare va esclusa in `native_enter` (`vm/native_trace.rs`), altrimenti lascia un frame col suo nome nella traccia.
- Op nuova in `bytecode.rs`: aggiornare anche `vm/census.rs` (`N_OPS`, `OP_NAMES`, `op_index`, il
  test che conta dalla coda della tabella), le due liste di `compile/reg_lower.rs` e i due bracci
  di `vm/liveness.rs`.
- Un ramo raro dentro un handler caldo costa anche se non viene mai preso (S-194: +1,4 % sulle
  chiamate di metodo): corpo in una fn `#[cold] #[inline(never)]` o op dedicata, e sonda di
  costo PRIMA dell'accettazione.
