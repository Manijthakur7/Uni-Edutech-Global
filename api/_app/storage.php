<?php
/* Where enquiries are kept:
     - Upstash Redis (on Vercel): set KV_REST_API_URL + KV_REST_API_TOKEN (added by Vercel → Storage → Upstash for Redis)
     - a file on this computer (data/enquiries.jsonl) when running locally
     - nothing (kind "none") on Vercel before Upstash is connected */
defined('UE_APP') || exit;

final class Store {
    public string $kind;
    private string $url = '';
    private string $token = '';
    private string $file;
    private const KEY = 'ue:enquiries';
    private const MAX_KEPT = 20000;

    public function __construct() {
        $this->url = rtrim(env('KV_REST_API_URL', env('UPSTASH_REDIS_REST_URL')), '/');
        $this->token = env('KV_REST_API_TOKEN', env('UPSTASH_REDIS_REST_TOKEN'));
        $this->file = UE_ROOT . '/data/enquiries.jsonl';
        $this->kind = $this->url && $this->token ? 'upstash-redis' : (env('VERCEL') ? 'none' : 'file');
    }
    public function ready(): bool { return $this->kind !== 'none'; }

    public function save(array $rec): void {
        if ($this->kind === 'upstash-redis') { $this->redis([['LPUSH', self::KEY, json_encode($rec, JSON_UNESCAPED_UNICODE)], ['LTRIM', self::KEY, '0', (string) (self::MAX_KEPT - 1)]]); return; }
        if ($this->kind === 'file') {
            if (!is_dir(dirname($this->file))) mkdir(dirname($this->file), 0770, true);
            file_put_contents($this->file, json_encode($rec, JSON_UNESCAPED_UNICODE) . "\n", FILE_APPEND | LOCK_EX);
            return;
        }
        throw new RuntimeException('Enquiry storage is not set up.', 503);
    }

    /** @return array<int, array> newest first */
    public function all(): array {
        if ($this->kind === 'upstash-redis') {
            [$items] = $this->redis([['LRANGE', self::KEY, '0', (string) (self::MAX_KEPT - 1)]]);
            return array_values(array_filter(array_map(fn($s) => json_decode($s, true), $items ?: [])));
        }
        if ($this->kind === 'file' && is_file($this->file)) {
            $rows = array_filter(array_map(fn($l) => json_decode($l, true), file($this->file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)));
            return array_reverse(array_values($rows));
        }
        return [];
    }

    /** True when $key has been used more than $max times in the current minute. */
    public function limited(string $key, int $max): bool {
        $bucket = $key . ':' . intdiv(time(), 60);
        if ($this->kind === 'upstash-redis') {
            [$n] = $this->redis([['INCR', 'ue:rl:' . $bucket], ['EXPIRE', 'ue:rl:' . $bucket, '120']]);
            return (int) $n > $max;
        }
        $f = sys_get_temp_dir() . '/ue-rl-' . md5($bucket);
        $n = (int) @file_get_contents($f) + 1;
        @file_put_contents($f, (string) $n, LOCK_EX);
        return $n > $max;
    }

    private function redis(array $commands): array {
        $ch = curl_init($this->url . '/pipeline');
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 5,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $this->token, 'Content-Type: application/json'], CURLOPT_POSTFIELDS => json_encode($commands)]);
        $body = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $out = $body !== false && $code === 200 ? json_decode($body, true) : null;
        if (!is_array($out)) throw new RuntimeException('Storage error.', 503);
        foreach ($out as $r) if (isset($r['error'])) throw new RuntimeException('Storage error.', 503);
        return array_map(fn($r) => $r['result'] ?? null, $out);
    }
}
