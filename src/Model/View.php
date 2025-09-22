<?php

namespace App\Model;

use DateTimeImmutable;

class View extends Model
{

    protected int $id;
    protected string $url;
    protected string $sessionId;
    protected string $ip;
    protected string $agent;
    protected DateTimeImmutable $createAt;

    protected function getFieldsList(): array
    {
        return [
            'url',
            'sessionId',
            'ip',
            'agent',
            'createAt',
        ];
    }

    public function __construct(string $url, string $sessionId, string $ip, string $agent)
    {
        parent::__construct(null);
        $this->setUrl($url);
        $this->setSessionId($sessionId);
        $this->setIp($ip);
        $this->setAgent($agent);
        $this->save();
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function setUrl(string $url): void
    {
        $this->url = $url;
    }

    public function getSessionId(): string
    {
        return $this->sessionId;
    }

    public function setSessionId(string $sessionId): void
    {
        $this->sessionId = $sessionId;
    }

    public function getIp(): string
    {
        return $this->ip;
    }

    public function setIp(string $ip): void
    {
        $this->ip = $ip;
    }

    public function getAgent(): string
    {
        return $this->agent;
    }

    public function setAgent(string $agent): void
    {
        $this->agent = $agent;
    }

    public function getCreateAt(): DateTimeImmutable
    {
        return $this->createAt;
    }

    public function setCreateAt(DateTimeImmutable $createAt): void
    {
        $this->createAt = $createAt;
    }

}