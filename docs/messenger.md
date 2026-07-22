# Messenger: commands, events i listenery

Ten dokument opisuje wzorzec wprowadzony na przykładzie tworzenia i edycji postów.
Chodzi o pokazanie trzech rzeczy: **command → handler**, **event → listener(y)**
oraz **kolejki** (asynchroniczne przetwarzanie zdarzeń).

## Dwie szyny (buses)

Konfiguracja: [`config/packages/messenger.yaml`](../config/packages/messenger.yaml).

| Szyna         | Po co                        | Liczba handlerów | Wykonanie                    | Zwraca wynik |
|---------------|------------------------------|------------------|------------------------------|--------------|
| `command.bus` | polecenia zmiany stanu       | dokładnie 1      | synchronicznie (w requeście) | tak          |
| `event.bus`   | fakty, które już zaszły      | 0..n             | asynchronicznie (worker)     | nie          |

- **Command** = tryb rozkazujący: „utwórz post", „zaktualizuj post". Ma jednego
  właściciela (handler) i zwykle zwraca wynik do wołającego.
- **Event** = czas przeszły: „post został utworzony". Nie wie, kto go słucha.
  Może mieć wielu (albo zero) listenerów i nie zwraca niczego.

Wstrzykiwanie odpowiedniej szyny działa po nazwie argumentu:
`MessageBusInterface $commandBus` → `command.bus`, `MessageBusInterface $eventBus` → `event.bus`.

## Przepływ (tworzenie posta)

```mermaid
sequenceDiagram
    participant C as CreatePostController
    participant CB as command.bus (sync)
    participant H as CreatePostHandler
    participant S as PostService
    participant EB as event.bus
    participant Q as transport async (messenger_messages)
    participant W as worker (messenger:consume)
    participant L as LogPostActivityListener

    C->>CB: dispatch CreatePost
    CB->>H: __invoke(CreatePost)
    H->>S: newPost(...)  (zapis do bazy)
    S-->>H: FullPost
    H->>EB: dispatch PostWasCreated
    EB->>Q: zapisz wiadomość do kolejki
    H-->>CB: FullPost
    CB-->>C: FullPost  (HTTP 201)
    Note over Q,W: później, poza requestem
    W->>Q: pobierz wiadomość
    W->>L: onPostWasCreated(PostWasCreated)
    L->>L: auditLogger->info('Post created', ...)
```

Kluczowe: odpowiedź HTTP wraca od razu (command sync), a logowanie/audyt dzieje
się **poza** requestem, gdy worker odbierze zdarzenie z kolejki.

## Mapa plików

| Warstwa            | Plik                                                             |
|--------------------|------------------------------------------------------------------|
| Command            | `src/Message/Command/CreatePost.php`, `UpdatePost.php`           |
| Command handler    | `src/Message/CommandHandler/CreatePostHandler.php`, `UpdatePostHandler.php` |
| Event              | `src/Message/Event/PostWasCreated.php`, `PostWasUpdated.php`     |
| Listener (audyt)   | `src/Message/EventListener/LogPostActivityListener.php`          |
| Kontrolery (dispatch) | `src/App/Portal/Controller/CreatePostController.php`, `UpdatePostController.php` |
| Kanał logów        | `config/packages/monolog.yaml` (kanał `audit`)                  |
| Tabela kolejki     | `migrations/Version20260722100000.php` (`messenger_messages`)   |

## Jak uruchomić

```bash
# 1. Utwórz tabelę transportu (DSN ma auto_setup=0)
php bin/console doctrine:migrations:migrate

# 2. Uruchom workera, który przetwarza zdarzenia z kolejki
php bin/console messenger:consume async -vv

# 3. Wywołaj POST /api/blogs/{blogId}/posts lub PUT /api/posts/{id}
#    Odpowiedź HTTP wróci natychmiast; w oknie workera pojawi się obsługa
#    PostWasCreated / PostWasUpdated, a wpis audytu trafi do logu (kanał "audit",
#    np. var/log/dev.log).
```

Podgląd wiadomości i handlerów: `php bin/console debug:messenger`.

## Ćwiczenia (do samodzielnego rozszerzenia)

1. Dodaj **drugi listener** dla `PostWasCreated` (np. `NotifyFollowersListener`) —
   zobaczysz, że event obsłuży dwóch niezależnych odbiorców bez zmian w handlerze.
2. Zrób analogiczny **command/handler dla komentarza** (`CreateComment`) na bazie
   istniejącego `CommentService::newComment`.
3. Zamień pojedynczy zapis + dispatch na wzorzec **transactional outbox**
   (middleware `doctrine_transaction` na `command.bus` + `DispatchAfterCurrentBusStamp`),
   żeby zdarzenie trafiało do kolejki wyłącznie po zatwierdzeniu transakcji.
