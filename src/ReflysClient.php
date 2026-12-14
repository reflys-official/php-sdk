<?php

declare(strict_types=1);

namespace Reflys\Api;

use Reflys\Api\Exception\NetworkException;
use Reflys\Api\Exception\ReflysException;
use Reflys\Api\Http\CurlTransport;
use Reflys\Api\Http\Transport;
use Reflys\Api\Resource\Analytics;
use Reflys\Api\Resource\Automations;
use Reflys\Api\Resource\Events;
use Reflys\Api\Resource\Campaigns;
use Reflys\Api\Resource\Bookings;
use Reflys\Api\Resource\CatalogList;
use Reflys\Api\Resource\Comments;
use Reflys\Api\Resource\Contacts;
use Reflys\Api\Resource\FieldTypes;
use Reflys\Api\Resource\Conversations;
use Reflys\Api\Resource\Forms;
use Reflys\Api\Resource\Members;
use Reflys\Api\Resource\Messages;
use Reflys\Api\Resource\Orders;
use Reflys\Api\Resource\Packages;
use Reflys\Api\Resource\Segments;
use Reflys\Api\Resource\Shifts;
use Reflys\Api\Resource\SimpleList;
use Reflys\Api\Resource\TeamMembers;
use Reflys\Api\Resource\Templates;
use Reflys\Api\Resource\Webhooks;

/**
 * Client for the Reflys API v1.
 *
 *     $reflys = new ReflysClient(getenv('REFLYS_API_KEY'));
 *     $page = $reflys->contacts->list(['limit' => 50]);
 *
 * Every method returns the decoded JSON body as an array (null when empty) and
 * throws a ReflysException subclass on errors.
 */
final class ReflysClient
{
    public const VERSION = '0.4.0';
    public const DEFAULT_BASE_URL = 'https://api.reflys.com/v1';
    /** Longest Retry-After (seconds) the client waits for by default; a longer one throws at once. */
    public const DEFAULT_MAX_RETRY_WAIT = 60.0;

    private const GATEWAY_STATUSES = [502, 503, 504];

    public readonly Contacts $contacts;
    public readonly CatalogList $tags;
    public readonly CatalogList $fields;
    public readonly FieldTypes $fieldTypes;
    public readonly CatalogList $lists;
    public readonly Segments $segments;
    public readonly Forms $forms;
    public readonly Conversations $conversations;
    public readonly Messages $messages;
    public readonly SimpleList $whatsappTemplates;
    public readonly Campaigns $campaigns;
    public readonly Templates $templates;
    public readonly Automations $automations;
    public readonly Events $events;
    public readonly Comments $comments;
    public readonly Webhooks $webhooks;
    public readonly Orders $orders;
    public readonly Bookings $bookings;
    public readonly Packages $packages;
    public readonly Members $members;
    public readonly Shifts $shifts;
    public readonly Analytics $analytics;
    public readonly TeamMembers $teamMembers;

    private readonly string $baseUrl;
    private readonly Transport $transport;
    /** @var callable(float): void */
    private $sleep;
    private float $nextSlot = 0.0;

    /**
     * @param string               $apiKey        `rfl_live_<id>|<secret>`
     * @param string               $baseUrl       Default https://api.reflys.com/v1
     * @param int                  $minIntervalMs Minimum time between request starts (0 disables pacing)
     * @param int                  $maxRetries    Retries for 429, and 502/503/504 on GET or idempotent requests
     * @param float                $timeout       Per-attempt timeout in seconds
     * @param Transport|null       $transport     Default: CurlTransport
     * @param callable(float):void|null $sleep    Sleeps the given seconds (override in tests)
     * @param string               $userAgent     Extra User-Agent text
     * @param float                $maxRetryWait  Longest Retry-After in seconds to wait for before retrying; when the
     *                                            server asks for longer (e.g. a temporary block after many invalid
     *                                            keys), the exception is thrown at once
     */
    public function __construct(
        private readonly string $apiKey,
        string $baseUrl = self::DEFAULT_BASE_URL,
        public int $minIntervalMs = 1000,
        public int $maxRetries = 3,
        public float $timeout = 30.0,
        ?Transport $transport = null,
        ?callable $sleep = null,
        private readonly string $userAgent = '',
        public float $maxRetryWait = self::DEFAULT_MAX_RETRY_WAIT,
    ) {
        if ($apiKey === '') {
            throw new \InvalidArgumentException('ReflysClient: an API key is required');
        }
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->transport = $transport ?? new CurlTransport();
        $this->sleep = $sleep ?? static function (float $seconds): void {
            usleep((int) round($seconds * 1_000_000));
        };

        $this->contacts = new Contacts($this);
        $this->tags = new CatalogList($this, '/tags');
        $this->fields = new CatalogList($this, '/fields');
        $this->fieldTypes = new FieldTypes($this);
        $this->lists = new CatalogList($this, '/lists');
        $this->segments = new Segments($this);
        $this->forms = new Forms($this);
        $this->conversations = new Conversations($this);
        $this->messages = new Messages($this);
        $this->whatsappTemplates = new SimpleList($this, '/whatsapp-templates');
        $this->campaigns = new Campaigns($this);
        $this->templates = new Templates($this);
        $this->automations = new Automations($this);
        $this->events = new Events($this);
        $this->comments = new Comments($this);
        $this->webhooks = new Webhooks($this);
        $this->orders = new Orders($this);
        $this->bookings = new Bookings($this);
        $this->packages = new Packages($this);
        $this->members = new Members($this);
        $this->shifts = new Shifts($this);
        $this->analytics = new Analytics($this);
        $this->teamMembers = new TeamMembers($this);
    }

    /** The brand, key and rate limit behind this key (`GET /me`). */
    public function me(): ?array
    {
        return $this->request('GET', '/me');
    }

    /**
     * Send a request and return the decoded JSON body.
     *
     * @param array<string, mixed> $query
     *
     * @throws ReflysException
     */
    public function request(string $method, string $path, array $query = [], mixed $body = null, ?string $idempotencyKey = null): ?array
    {
        $url = $this->baseUrl . $path . self::queryString($query);
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Accept' => 'application/json',
            'User-Agent' => trim('reflys-php/' . self::VERSION . ' ' . $this->userAgent),
        ];
        $payload = null;
        if ($body !== null) {
            $headers['Content-Type'] = 'application/json';
            $payload = json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }
        if ($idempotencyKey !== null && $idempotencyKey !== '') {
            $headers['Idempotency-Key'] = $idempotencyKey;
        }
        // Replaying a POST is only safe when the server can de-duplicate it.
        $safeToReplay = $method === 'GET' || isset($headers['Idempotency-Key']);

        for ($attempt = 0; ; $attempt++) {
            $this->pace();
            try {
                $response = $this->transport->send($method, $url, $headers, $payload, $this->timeout);
            } catch (NetworkException $e) {
                if ($safeToReplay && $attempt < $this->maxRetries) {
                    ($this->sleep)(self::backoff($attempt));
                    continue;
                }
                throw $e;
            }

            $data = $response->body === '' ? null : json_decode($response->body, true);
            if ($response->status >= 200 && $response->status < 300) {
                return is_array($data) ? $data : null;
            }

            $error = ReflysException::fromResponse($response->status, $data, $response->headers);
            if ($attempt < $this->maxRetries) {
                if ($response->status === 429) {
                    $wait = (float) ($error->retryAfter ?? 1);
                    // A long wait (e.g. an hour-long block) would look like a hang: throw it to the caller instead.
                    if ($wait > $this->maxRetryWait) {
                        throw $error;
                    }
                    // Hold back every later request from this client too.
                    $this->nextSlot = max($this->nextSlot, microtime(true) + $wait);
                    continue;
                }
                if (in_array($response->status, self::GATEWAY_STATUSES, true) && $safeToReplay && $error->errorCode !== 'CHANNEL_ERROR') {
                    $wait = (float) ($error->retryAfter ?? self::backoff($attempt));
                    if ($wait > $this->maxRetryWait) {
                        throw $error;
                    }
                    ($this->sleep)($wait);
                    continue;
                }
            }
            throw $error;
        }
    }

    /**
     * Yield every item of a paginated list endpoint, following next_cursor.
     *
     * @param array<string, mixed> $query
     *
     * @return \Generator<int, array>
     */
    public function paginate(string $path, array $query = []): \Generator
    {
        do {
            $page = $this->request('GET', $path, $query);
            foreach ($page['data'] ?? [] as $item) {
                yield $item;
            }
            $query['cursor'] = !empty($page['has_more']) ? ($page['next_cursor'] ?? null) : null;
        } while ($query['cursor'] !== null && $query['cursor'] !== '');
    }

    /** A random UUID v4 (used as the default Idempotency-Key). */
    public static function uuid(): string
    {
        $b = random_bytes(16);
        $b[6] = chr((ord($b[6]) & 0x0f) | 0x40);
        $b[8] = chr((ord($b[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($b), 4));
    }

    private function pace(): void
    {
        $now = microtime(true);
        $start = max($now, $this->nextSlot);
        $this->nextSlot = $start + $this->minIntervalMs / 1000;
        if ($start > $now) {
            ($this->sleep)($start - $now);
        }
    }

    private static function backoff(int $attempt): float
    {
        return min(8.0, 0.5 * 2 ** $attempt) + mt_rand(0, 250) / 1000;
    }

    /** @param array<string, mixed> $query */
    private static function queryString(array $query): string
    {
        $pairs = [];
        foreach ($query as $key => $value) {
            if ($value === null) {
                continue;
            }
            if (is_bool($value)) {
                $value = $value ? 'true' : 'false';
            } elseif ($value instanceof \DateTimeInterface) {
                $value = $value->format(\DateTimeInterface::ATOM);
            }
            $pairs[$key] = (string) $value;
        }

        return $pairs === [] ? '' : '?' . http_build_query($pairs, '', '&', PHP_QUERY_RFC3986);
    }
}
