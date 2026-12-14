# reflys/api-php

Official PHP client for the [Reflys API v1](https://developers.reflys.com): contacts,
conversations, WhatsApp/Instagram/Messenger/TikTok/Telegram messages, campaigns, automations,
orders, analytics and webhooks.

- PHP 8.1+, ext-curl and ext-json, no other dependencies. PSR-4 namespace `Reflys\Api\`.
- Paces requests to your rate limit, retries 429s after `Retry-After`, pages through lists with
  generators, verifies webhook signatures.

## Install

```sh
composer require reflys/api-php
```

You can also download `reflys-api-php.zip` from the [SDKs page](https://developers.reflys.com/sdks/), unzip it
into your project, add it as a path repository (`composer config repositories.reflys path ./reflys-api-php`) and run
`composer require reflys/api-php:@dev`; your code stays the same.

## Usage

```php
use Reflys\Api\ReflysClient;

$reflys = new ReflysClient(getenv('REFLYS_API_KEY'));

$me = $reflys->me()['data'];
echo $me['workspace']['name'];

// Create (or update, matched by phone) a contact and send a WhatsApp template
$contact = $reflys->contacts->create(['phone' => '+923001234567', 'name' => 'Ali'])['data'];
$reflys->messages->send(
    ['contact_id' => $contact['id'], 'template' => ['id' => '45', 'variables' => ['order_no' => '1017']]],
    idempotencyKey: 'order-1017-shipped',
);

// Every list endpoint has an auto-paginating generator
foreach ($reflys->contacts->iterate(['tag_id' => '5', 'limit' => 100]) as $c) {
    echo $c['id'], ' ', $c['name'], PHP_EOL;
}

// Or one page at a time
$page = $reflys->conversations->list(['status' => 'open']);
if ($page['has_more']) {
    $reflys->conversations->list(['status' => 'open', 'cursor' => $page['next_cursor']]);
}
```

Methods return the decoded JSON body as an array (`null` when empty), unchanged.

### Resources

| Property | Methods |
|---|---|
| `$reflys->me()` | brand (`workspace`), key, rate limit |
| `teamMembers` | `list`, `iterate` |
| `contacts` | `list`, `iterate`, `get`, `create`, `update`, `delete`, `addTags`, `removeTag`, `addLists`, `removeList`, `setField`, `clearField`, `documents`, `updateDocument` |
| `tags`, `fields`, `lists` | `list` (one page), `iterate`, `all`, `create` (returns the existing one, `created: false`, when the name is taken) |
| `fieldTypes` | `list` (every custom field type, its settings and input hints) |
| `members` | family members under a contact: `list($contactId)`, `create($contactId, $body)`, `get`, `update`, `delete`, `setFields` |
| `segments` | `list`, `iterate` |
| `forms` | `list`, `iterate`, `submissions`, `iterateSubmissions` |
| `conversations` | `list`, `iterate`, `get`, `update`, `open`, `close`, `assign`, `listMessages`, `iterateMessages` |
| `messages` | `send` |
| `whatsappTemplates` | `list` (one page), `iterate`, `all` |
| `templates` | `list`, `iterate`, `get` (the template library, read only) |
| `campaigns` | `list`, `iterate`, `create`, `get`, `delete`, `start`, `pause`, `cancel` |
| `automations` | `list`, `iterate`, `run` (with `$fields`, `$variables`), `start` (by phone or email) |
| `events` | `send`, `get` |
| `comments` | `reply($id, ['text' => .., 'mode' => ..])`, `hide($id)` |
| `orders` | `list`, `iterate`, `get` |
| `bookings` | `list`, `iterate`, `get`, `create`, `update`, `cancel`, `availability`, `services`, `sessions`, `session`, `waitlist`, `joinWaitlist`, `removeWaitlistEntry`, `payment`, `quote`, `bookPlan` |
| `packages` | `types`, `listForContact`, `iterateForContact`, `give`, `get`, `update` (adjust or cancel) |
| `shifts` | `list($resourceId)`, `create($resourceId, $body)`, `update`, `delete($id, $scope)` |
| `analytics` | `summary($from, $to)` |
| `webhooks` | `list`, `create`, `get`, `update`, `delete`, `rotateSecret`, `test`, `listDeliveries`, `iterateDeliveries`, `redeliver` |

Anything else: `$reflys->request($method, $path, $query, $body, $idempotencyKey)`.

### Options

```php
$reflys = new ReflysClient(
    'rfl_live_...',
    minIntervalMs: 1000, // space request starts (0 = off)
    maxRetries: 3,       // for 429, and 502/503/504 on GET or idempotent requests
    timeout: 30.0,       // seconds per attempt
    transport: null,     // any Reflys\Api\Http\Transport; default CurlTransport
    maxRetryWait: 60.0,  // longest Retry-After to wait for; longer throws RateLimitException at once
);
```

**Rate limits.** Requests start at most once per `minIntervalMs`. A `429 RATE_LIMITED` is retried
after `Retry-After` seconds, up to `maxRetries` times, then `RateLimitException` is thrown. When `Retry-After` is longer than `maxRetryWait` (default 60 s; e.g. the
API blocks a key for a while after many invalid-key attempts), `RateLimitException` is thrown at once instead
of waiting, so a worker never looks hung.

**Idempotency.** `messages->send()`, `automations->run()`/`start()`, `events->send()`, `comments->reply()`/`hide()`,
`tags`/`fields`/`lists->create()`, `bookings->create()`/`cancel()`/`payment()`/`bookPlan()`/`joinWaitlist()`,
`packages->give()`/`update()`, `members->create()` and `shifts->create()` always send an `Idempotency-Key`: yours, or a random UUID, so their automatic retries never send twice.
`contacts->create()`, `campaigns->create()` and `campaigns->start()` take an optional `$idempotencyKey` too (none is
sent unless you pass one); with a key they are retried like the others. Other writes are never retried on 5xx,
and `502 CHANNEL_ERROR` is never retried.

### Errors

```php
use Reflys\Api\Exception\RateLimitException;
use Reflys\Api\Exception\ReflysException;
use Reflys\Api\Exception\ValidationException;

try {
    $reflys->messages->send(['contact_id' => '123', 'text' => 'Hi']);
} catch (ValidationException $e) {
    if ($e->errorCode === 'REPLY_WINDOW_CLOSED') { /* send a template instead */ }
} catch (RateLimitException $e) {
    echo "retry in {$e->retryAfter}s ({$e->details['window']})";
} catch (ReflysException $e) {
    echo $e->status, ' ', $e->errorCode, ' ', $e->getMessage();
}
```

Exceptions: `AuthenticationException` (401), `PermissionDeniedException` (403), `NotFoundException`
(404), `ConflictException` (409), `ValidationException` (422), `RateLimitException` (429),
`ServerException` (5xx), `NetworkException` (no response). All extend `ReflysException`, with public
readonly `status`, `errorCode` (PHP reserves `getCode()` for integers), `details`, `retryAfter` and `headers`.

## Webhooks

```php
use Reflys\Api\EventType;
use Reflys\Api\Exception\WebhookSignatureException;
use Reflys\Api\Webhook;

$raw = file_get_contents('php://input'); // the raw body, before json_decode
try {
    $event = Webhook::constructEvent($raw, $_SERVER['HTTP_REFLYS_SIGNATURE'] ?? '', getenv('REFLYS_WEBHOOK_SECRET'));
} catch (WebhookSignatureException) {
    http_response_code(400);
    exit;
}
if ($event['type'] === EventType::MESSAGE_RECEIVED) {
    // $event['data']['contact'], $event['data']['message']
}
http_response_code(204); // within 5 seconds; dedupe on $event['id']
```

`Webhook::verifySignature($rawBody, $headerValue, $secret, $toleranceSeconds = 300)` returns a bool.
`EventType::ALL` lists every event name; `Webhook::signPayload($body, $secret)` builds a valid header
for your own tests.

## Development

```sh
php tests/run.php   # zero-dependency runner; fake transport plus a curl test against `php -S`
```
