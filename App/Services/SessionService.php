<?php namespace Lucifer\Services;

use Lucifer\Facades\Arr;
use Lucifer\Exceptions\DevNotInitException;

class SessionService {
    private static ?self $instance = null;
    private static bool $startup = false;

    private function __construct(
        private string $appKey,
    )
    {
        session_start();

        //session not initialised
        if(
            !isset($_SESSION[$this->appKey])
            || "array" !== gettype($_SESSION[$this->appKey])
        ) {
            self::$startup = false;
            $_SESSION[$this->appKey] = [];
        } else self::$startup = true;
    }
    public static function init($_sessionKeyName = "__app"): self
    {
        if(is_null(self::$instance)) self::$instance = new self($_sessionKeyName);
        return self::$instance;
    }
    /**
     * @throws DevNotInitException when SessionService::init() was not called earlier in the app
    */
    public static function getInstance(): self
    {
        if(is_null(self::$instance))
            throw new DevNotInitException("SessionService");
        return self::$instance;
    }

    public function getRaw(): array
    {
        return $_SESSION[$this->appKey] ?: [];
    }
    /**
     * @param string $_key allows for dot-notation :: example: get('user.id')
    */
    public function existsGlobal(string $_key): bool
    {
        return isset($this->getRaw()[$_key]);
    }
    public function get(string $_key): mixed
    {
        return Arr::diveGet($this->getRaw(), explode(".", $_key));
    }
    /**
     * @param string $_key allows for dot-notation :: example: set('user.id')
    */
    public function set(string $_key, mixed $_value): SessionService
    {
        Arr::diveSet($_SESSION[$this->appKey], explode(".", $_key), $_value);
        return $this;
    }

    public function getKey(): string
    {
        return $this->appKey;
    }
    public static function getAllKeys(): array
    {
        return array_keys($_SESSION);
    }

    public function size(): int
    {
        return count($this->getRaw());
    }
    public function isEmpty(): bool
    {
        return $this->size() < 1;
    }

    public function isNewStartup(): bool
    {
        return !self::$startup;
    }
    /**
     * @deprecated
    */
    public function hasStartup(): bool
    {
        return $this->isNewStartup();
    }

    public function wipeOut(): void
    {
        self::destroy($this->appKey);
    }

    public static function destroy(string $_key): void
    {
        if(!isset($_SESSION)) return;
        if(!isset($_SESSION[$_key])) return;
        unset($_SESSION[$_key]);
        session_regenerate_id();
    }
    public static function destroyAll(): void
    {
        if(!isset($_SESSION)) return;
        // $_SESSION = [];
        session_unset();
        session_destroy();
    }
}