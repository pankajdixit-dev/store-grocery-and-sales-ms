<?php
/**
 * Database Configuration & Connection Handler
 * Cloudflare D1 (SQLite over HTTPS REST API v4) with PDO & MySQLi compatibility
 * Compatible with PHP 8.2+ and Render Docker Web Services
 */

// Safe helper for currency formatting
if (!function_exists('formatMoney')) {
    function formatMoney($number, $fractional = false) {
        if ($number === null || $number === '') {
            $number = 0;
        }
        if ($fractional) {
            $number = sprintf('%.2f', $number);
        }
        while (true) {
            $replaced = preg_replace('/(-?\d+)(\d\d\d)/', '$1,$2', $number);
            if ($replaced != $number) {
                $number = $replaced;
            } else {
                break;
            }
        }
        return $number;
    }
}

// Configure default timezone to Indian Standard Time (IST)
date_default_timezone_set(getenv('TIMEZONE') ?: 'Asia/Kolkata');

/**
 * Resolve an environment variable across getenv, $_ENV, $_SERVER, and optional local .env
 */
function getAppEnv($key, $default = '') {
    static $dotenv = null;

    $val = getenv($key);
    if ($val !== false && $val !== '') {
        return trim($val);
    }
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return trim((string)$_ENV[$key]);
    }
    if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
        return trim((string)$_SERVER[$key]);
    }

    if ($dotenv === null) {
        $dotenv = [];
        $envPath = __DIR__ . '/.env';
        if (is_file($envPath) && is_readable($envPath)) {
            $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if ($lines !== false) {
                foreach ($lines as $line) {
                    $line = trim($line);
                    if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                        continue;
                    }
                    [$k, $v] = explode('=', $line, 2);
                    $k = trim($k);
                    $v = trim($v);
                    if ((str_starts_with($v, '"') && str_ends_with($v, '"')) || (str_starts_with($v, "'") && str_ends_with($v, "'"))) {
                        $v = substr($v, 1, -1);
                    }
                    $dotenv[$k] = $v;
                }
            }
        }
    }

    if (isset($dotenv[$key]) && $dotenv[$key] !== '') {
        return $dotenv[$key];
    }

    return $default;
}

/**
 * Low-level HTTP client for Cloudflare D1 REST API v4
 * Reuses a persistent cURL handle for HTTP/2 connection keep-alive.
 */
class CloudflareD1Client {
    private string $accountId;
    private string $databaseId;
    private string $apiToken;
    private string $endpoint;
    private $curlHandle = null;
    private int $lastInsertId = 0;

    public function __construct(string $accountId, string $databaseId, string $apiToken) {
        $this->accountId = $accountId;
        $this->databaseId = $databaseId;
        $this->apiToken = $apiToken;
        $this->endpoint = sprintf(
            'https://api.cloudflare.com/client/v4/accounts/%s/d1/database/%s/query',
            rawurlencode($this->accountId),
            rawurlencode($this->databaseId)
        );
    }

    public function __destruct() {
        if ($this->curlHandle !== null && function_exists('curl_close')) {
            @curl_close($this->curlHandle);
            $this->curlHandle = null;
        }
    }

    /**
     * Execute a SQL statement (or multi-statement script) against Cloudflare D1.
     *
     * @param string $sql
     * @param array<int, mixed> $params
     * @return array{results: array<int, array<string, mixed>>, changes: int, last_row_id: int, statements_count: int}
     * @throws PDOException
     */
    public function query(string $sql, array $params = []): array {
        $payload = ['sql' => $sql];
        if (!empty($params)) {
            $normalized = [];
            foreach (array_values($params) as $v) {
                if (is_bool($v)) {
                    $normalized[] = $v ? 1 : 0;
                } else {
                    $normalized[] = $v;
                }
            }
            $payload['params'] = $normalized;
        }

        $body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        if ($body === false) {
            throw new PDOException('Failed to encode D1 JSON payload: ' . json_last_error_msg());
        }

        $responseBody = $this->postJson($body);
        $decoded = json_decode($responseBody, true);
        if (!is_array($decoded)) {
            throw new PDOException('Invalid JSON response from Cloudflare D1 API');
        }

        if (empty($decoded['success'])) {
            $errMsg = 'Cloudflare D1 query failed';
            if (!empty($decoded['errors']) && is_array($decoded['errors'])) {
                $parts = [];
                foreach ($decoded['errors'] as $err) {
                    $code = $err['code'] ?? '';
                    $msg = $err['message'] ?? 'Unknown error';
                    $parts[] = ($code !== '' ? "[$code] " : '') . $msg;
                }
                if (!empty($parts)) {
                    $errMsg = implode('; ', $parts);
                }
            }
            throw new PDOException($errMsg);
        }

        $results = [];
        $changes = 0;
        $lastRowId = 0;
        $statements = $decoded['result'] ?? [];

        if (is_array($statements)) {
            foreach ($statements as $stmtRes) {
                if (!is_array($stmtRes)) {
                    continue;
                }
                if (isset($stmtRes['results']) && is_array($stmtRes['results'])) {
                    $results = $stmtRes['results'];
                }
                if (isset($stmtRes['meta']) && is_array($stmtRes['meta'])) {
                    $changes += (int)($stmtRes['meta']['changes'] ?? 0);
                    if (!empty($stmtRes['meta']['last_row_id'])) {
                        $lastRowId = (int)$stmtRes['meta']['last_row_id'];
                    }
                }
            }
        }

        if ($lastRowId > 0) {
            $this->lastInsertId = $lastRowId;
        }

        return [
            'results' => $results,
            'changes' => $changes,
            'last_row_id' => $lastRowId,
            'statements_count' => is_array($statements) ? count($statements) : 0,
        ];
    }

    public function getLastInsertId(): int {
        return $this->lastInsertId;
    }

    private function postJson(string $jsonBody): string {
        if (function_exists('curl_init')) {
            if ($this->curlHandle === null) {
                $this->curlHandle = curl_init($this->endpoint);
            }
            $ch = $this->curlHandle;
            curl_setopt_array($ch, [
                CURLOPT_URL => $this->endpoint,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $jsonBody,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $this->apiToken,
                    'Content-Type: application/json',
                    'Accept: application/json',
                ],
            ]);

            $response = curl_exec($ch);
            if ($response === false) {
                $err = curl_error($ch);
                $errno = curl_errno($ch);
                throw new PDOException("Cloudflare D1 HTTP error ({$errno}): {$err}");
            }
            return (string)$response;
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Authorization: Bearer {$this->apiToken}\r\nContent-Type: application/json\r\nAccept: application/json\r\n",
                'content' => $jsonBody,
                'timeout' => 30,
                'ignore_errors' => true,
            ],
        ]);
        $response = @file_get_contents($this->endpoint, false, $context);
        if ($response === false) {
            throw new PDOException('Cloudflare D1 HTTP request failed (stream)');
        }
        return $response;
    }
}

/**
 * PDOStatement-compatible wrapper for Cloudflare D1
 */
class D1PDOStatement {
    private CloudflareD1Client $client;
    private string $originalSql;
    private string $rewrittenSql;
    /** @var array<int, string>|null Ordered named placeholder keys if query uses :name */
    private ?array $namedOrder = null;
    private int $positionalCount = 0;

    /** @var array<int|string, mixed> */
    private array $boundValues = [];
    /** @var array<int|string, mixed> */
    private array $boundRefs = [];

    /** @var array<int, array<string, mixed>> */
    private array $rows = [];
    private int $cursor = 0;
    private int $affectedRows = 0;
    private int $defaultFetchMode;
    private bool $isReadQuery = false;

    public function __construct(CloudflareD1Client $client, string $sql, int $defaultFetchMode = PDO::FETCH_ASSOC) {
        $this->client = $client;
        $this->originalSql = $sql;
        $this->defaultFetchMode = $defaultFetchMode;
        $this->parsePlaceholders($sql);
        $this->isReadQuery = (bool)preg_match('/^\s*(SELECT|PRAGMA|EXPLAIN|WITH)\b/i', $this->rewrittenSql);
    }

    /**
     * Rewrite :named placeholders outside quoted strings into ? while recording their order.
     */
    private function parsePlaceholders(string $sql): void {
        $len = strlen($sql);
        $out = '';
        $namedOrder = [];
        $positionalCount = 0;
        $inSingle = false;
        $inDouble = false;
        $inBacktick = false;

        for ($i = 0; $i < $len; $i++) {
            $ch = $sql[$i];
            $next = ($i + 1 < $len) ? $sql[$i + 1] : '';

            if (!$inDouble && !$inBacktick && $ch === "'") {
                $out .= $ch;
                if ($inSingle && $next === "'") {
                    $out .= $next;
                    $i++;
                    continue;
                }
                $inSingle = !$inSingle;
                continue;
            }
            if (!$inSingle && !$inBacktick && $ch === '"') {
                $out .= $ch;
                if ($inDouble && $next === '"') {
                    $out .= $next;
                    $i++;
                    continue;
                }
                $inDouble = !$inDouble;
                continue;
            }
            if (!$inSingle && !$inDouble && $ch === '`') {
                $inBacktick = !$inBacktick;
                $out .= $ch;
                continue;
            }

            if ($inSingle || $inDouble || $inBacktick) {
                $out .= $ch;
                continue;
            }

            if ($ch === '?') {
                $positionalCount++;
                $out .= '?';
                continue;
            }

            if ($ch === ':' && preg_match('/^([a-zA-Z_][a-zA-Z0-9_]*)/', substr($sql, $i + 1), $m)) {
                $name = ':' . $m[1];
                $namedOrder[] = $name;
                $out .= '?';
                $i += strlen($m[1]);
                continue;
            }

            $out .= $ch;
        }

        $this->rewrittenSql = $out;
        $this->namedOrder = !empty($namedOrder) ? $namedOrder : null;
        $this->positionalCount = $positionalCount;
    }

    public function bindParam($param, &$var, int $type = PDO::PARAM_STR, int $maxLength = 0, $driverOptions = null): bool {
        $key = is_int($param) ? $param : $this->normalizeNamedKey((string)$param);
        $this->boundRefs[$key] = &$var;
        unset($this->boundValues[$key]);
        return true;
    }

    public function bindValue($param, $value, int $type = PDO::PARAM_STR): bool {
        $key = is_int($param) ? $param : $this->normalizeNamedKey((string)$param);
        $this->boundValues[$key] = $value;
        unset($this->boundRefs[$key]);
        return true;
    }

    private function normalizeNamedKey(string $key): string {
        return str_starts_with($key, ':') ? $key : (':' . $key);
    }

    public function execute(?array $params = null): bool {
        $resolved = [];

        if ($this->namedOrder !== null) {
            $source = [];
            if ($params !== null) {
                foreach ($params as $k => $v) {
                    $source[$this->normalizeNamedKey((string)$k)] = $v;
                }
            } else {
                foreach ($this->boundValues as $k => $v) {
                    $source[(string)$k] = $v;
                }
                foreach ($this->boundRefs as $k => $v) {
                    $source[(string)$k] = $v;
                }
            }
            foreach ($this->namedOrder as $name) {
                $resolved[] = $source[$name] ?? null;
            }
        } elseif ($this->positionalCount > 0) {
            if ($params !== null) {
                $flat = array_values($params);
                for ($i = 0; $i < $this->positionalCount; $i++) {
                    $resolved[] = $flat[$i] ?? null;
                }
            } else {
                for ($i = 1; $i <= $this->positionalCount; $i++) {
                    if (array_key_exists($i, $this->boundRefs)) {
                        $resolved[] = $this->boundRefs[$i];
                    } elseif (array_key_exists($i, $this->boundValues)) {
                        $resolved[] = $this->boundValues[$i];
                    } elseif (array_key_exists($i - 1, $this->boundRefs)) {
                        $resolved[] = $this->boundRefs[$i - 1];
                    } elseif (array_key_exists($i - 1, $this->boundValues)) {
                        $resolved[] = $this->boundValues[$i - 1];
                    } else {
                        $resolved[] = null;
                    }
                }
            }
        }

        $res = $this->client->query($this->rewrittenSql, $resolved);
        $this->rows = $res['results'];
        $this->cursor = 0;
        $this->affectedRows = $this->isReadQuery ? count($this->rows) : $res['changes'];
        return true;
    }

    public function fetch(int $mode = PDO::FETCH_DEFAULT) {
        if ($this->cursor >= count($this->rows)) {
            return false;
        }
        $row = $this->rows[$this->cursor++];
        return $this->formatRow($row, $mode);
    }

    public function fetchAll(int $mode = PDO::FETCH_DEFAULT): array {
        $out = [];
        while ($this->cursor < count($this->rows)) {
            $out[] = $this->formatRow($this->rows[$this->cursor++], $mode);
        }
        return $out;
    }

    public function fetchColumn(int $column = 0) {
        if ($this->cursor >= count($this->rows)) {
            return false;
        }
        $row = $this->rows[$this->cursor++];
        $vals = array_values($row);
        return $vals[$column] ?? false;
    }

    public function fetchObject(string $class = 'stdClass', array $constructorArgs = []) {
        if ($this->cursor >= count($this->rows)) {
            return false;
        }
        $row = $this->rows[$this->cursor++];
        $obj = new stdClass();
        foreach ($row as $k => $v) {
            $obj->$k = $v;
        }
        return $obj;
    }

    public function rowCount(): int {
        return $this->affectedRows;
    }

    public function columnCount(): int {
        if (empty($this->rows)) {
            return 0;
        }
        return count($this->rows[0]);
    }

    public function closeCursor(): bool {
        $this->cursor = count($this->rows);
        return true;
    }

    public function setFetchMode(int $mode): bool {
        $this->defaultFetchMode = $mode;
        return true;
    }

    private function formatRow(array $row, int $mode) {
        $effectiveMode = ($mode === PDO::FETCH_DEFAULT) ? $this->defaultFetchMode : $mode;
        switch ($effectiveMode) {
            case PDO::FETCH_NUM:
                return array_values($row);
            case PDO::FETCH_BOTH:
                return $row + array_values($row);
            case PDO::FETCH_OBJ:
                return (object)$row;
            case PDO::FETCH_COLUMN:
                $vals = array_values($row);
                return $vals[0] ?? null;
            case PDO::FETCH_ASSOC:
            default:
                return $row;
        }
    }
}

/**
 * PDO-compatible wrapper for Cloudflare D1
 */
class D1PDO {
    private CloudflareD1Client $client;
    private array $attributes = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    public function __construct(CloudflareD1Client $client) {
        $this->client = $client;
    }

    public function prepare(string $query, array $options = []): D1PDOStatement {
        $defaultMode = (int)($this->attributes[PDO::ATTR_DEFAULT_FETCH_MODE] ?? PDO::FETCH_ASSOC);
        return new D1PDOStatement($this->client, $query, $defaultMode);
    }

    public function query(string $query, ?int $fetchMode = null): D1PDOStatement {
        $defaultMode = $fetchMode ?? (int)($this->attributes[PDO::ATTR_DEFAULT_FETCH_MODE] ?? PDO::FETCH_ASSOC);
        $stmt = new D1PDOStatement($this->client, $query, $defaultMode);
        $stmt->execute();
        return $stmt;
    }

    public function exec(string $statement): int {
        $res = $this->client->query($statement);
        return $res['changes'];
    }

    public function lastInsertId(?string $name = null): string {
        return (string)$this->client->getLastInsertId();
    }

    public function setAttribute(int $attribute, $value): bool {
        $this->attributes[$attribute] = $value;
        return true;
    }

    public function getAttribute(int $attribute) {
        switch ($attribute) {
            case PDO::ATTR_SERVER_VERSION:
                return 'Cloudflare D1 (SQLite)';
            case PDO::ATTR_DRIVER_NAME:
                return 'd1';
            case PDO::ATTR_CLIENT_VERSION:
                return 'Cloudflare D1 REST API v4';
            default:
                return $this->attributes[$attribute] ?? null;
        }
    }

    public function quote(string $string, int $type = PDO::PARAM_STR): string {
        return "'" . str_replace("'", "''", $string) . "'";
    }

    public function beginTransaction(): bool { return true; }
    public function commit(): bool { return true; }
    public function rollBack(): bool { return true; }
    public function inTransaction(): bool { return false; }

    public function getClient(): CloudflareD1Client {
        return $this->client;
    }
}

/**
 * Lightweight MySQLi-compatible result wrapper for Cloudflare D1
 */
class D1MysqliResult {
    /** @var array<int, array<string, mixed>> */
    private array $rows;
    private int $cursor = 0;
    public int $num_rows;

    public function __construct(array $rows) {
        $this->rows = $rows;
        $this->num_rows = count($rows);
    }

    public function fetch_assoc(): ?array {
        if ($this->cursor >= $this->num_rows) {
            return null;
        }
        return $this->rows[$this->cursor++];
    }

    public function fetch_object(): ?object {
        if ($this->cursor >= $this->num_rows) {
            return null;
        }
        return (object)$this->rows[$this->cursor++];
    }

    public function fetch_array(): ?array {
        $row = $this->fetch_assoc();
        return $row === null ? null : ($row + array_values($row));
    }

    public function fetch_all(int $mode = MYSQLI_ASSOC): array {
        if ($mode === MYSQLI_NUM) {
            return array_map('array_values', $this->rows);
        }
        return $this->rows;
    }

    public function free(): void {
        $this->rows = [];
        $this->cursor = 0;
        $this->num_rows = 0;
    }
}

/**
 * Lightweight MySQLi-compatible connection wrapper for Cloudflare D1
 */
class D1Mysqli {
    private CloudflareD1Client $client;
    public int $affected_rows = 0;
    public int $insert_id = 0;
    public string $connect_error = '';
    public string $error = '';

    public function __construct(CloudflareD1Client $client) {
        $this->client = $client;
    }

    public function real_escape_string(string $string): string {
        return str_replace("'", "''", $string);
    }

    public function escape_string(string $string): string {
        return $this->real_escape_string($string);
    }

    public function set_charset(string $charset): bool {
        return true;
    }

    public function query(string $query) {
        try {
            $res = $this->client->query($query);
            $this->affected_rows = $res['changes'];
            $this->insert_id = $res['last_row_id'];
            $this->error = '';
            if (preg_match('/^\s*(SELECT|PRAGMA|EXPLAIN|WITH)\b/i', $query)) {
                return new D1MysqliResult($res['results']);
            }
            return true;
        } catch (Throwable $e) {
            $this->error = $e->getMessage();
            return false;
        }
    }
}

class DatabaseConnection {
    private string $accountId;
    private string $databaseId;
    private string $apiToken;
    private string $databaseName;
    private ?CloudflareD1Client $client = null;
    private ?D1PDO $pdo = null;
    private ?D1Mysqli $mysqli = null;

    public function __construct() {
        $this->accountId = getAppEnv('CF_ACCOUNT_ID');
        $this->databaseId = getAppEnv('CF_D1_DATABASE_ID');
        $this->apiToken = getAppEnv('CF_API_TOKEN');
        $this->databaseName = getAppEnv('CF_D1_DATABASE_NAME', 'store-grocery-and-sales-ms');
    }

    private function getClient(): CloudflareD1Client {
        if ($this->client === null) {
            $missing = [];
            if ($this->accountId === '') {
                $missing[] = 'CF_ACCOUNT_ID';
            }
            if ($this->databaseId === '') {
                $missing[] = 'CF_D1_DATABASE_ID';
            }
            if ($this->apiToken === '') {
                $missing[] = 'CF_API_TOKEN';
            }
            if (!empty($missing)) {
                throw new Exception('Missing Cloudflare D1 environment variable(s): ' . implode(', ', $missing));
            }
            $this->client = new CloudflareD1Client($this->accountId, $this->databaseId, $this->apiToken);
        }
        return $this->client;
    }

    /**
     * Get or create PDO-compatible Cloudflare D1 connection
     */
    public function getPdo() {
        if ($this->pdo === null) {
            $this->pdo = new D1PDO($this->getClient());
        }
        return $this->pdo;
    }

    /**
     * Get or create MySQLi-compatible Cloudflare D1 connection
     */
    public function getMysqli() {
        if ($this->mysqli === null) {
            $this->mysqli = new D1Mysqli($this->getClient());
        }
        return $this->mysqli;
    }

    public function getConfig() {
        return [
            'driver'      => 'cloudflare-d1',
            'account_id'  => $this->accountId,
            'database_id' => $this->databaseId,
            'database'    => $this->databaseName,
            'endpoint'    => "https://api.cloudflare.com/client/v4/accounts/{$this->accountId}/d1/database/{$this->databaseId}/query",
            'ssl'         => true,
        ];
    }
}

/**
 * Helper function to safely get PDO instance
 */
function getDbConnection() {
    static $dbInstance = null;
    if ($dbInstance === null) {
        $dbInstance = new DatabaseConnection();
    }
    return $dbInstance->getPdo();
}

/**
 * Helper function to safely get MySQLi instance
 */
function getMysqliConnection() {
    static $dbInstance = null;
    if ($dbInstance === null) {
        $dbInstance = new DatabaseConnection();
    }
    return $dbInstance->getMysqli();
}
