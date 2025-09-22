<?php

namespace App;

class HttpRequest
{
    private string $requestMethod;
    private string $requestUri;
    private string $remoteAddr;
    private string $userAgent;
    private string $userSession;

    public function __construct()
    {
        $this->requestMethod = $_SERVER['REQUEST_METHOD'];
        $this->requestUri = $_SERVER['REQUEST_URI'];
        $this->remoteAddr = $_SERVER['REMOTE_ADDR'];
        $this->userAgent = $_SERVER['HTTP_USER_AGENT'];
        $this->userSession = $_SESSION['user'] ?? '';
    }
    final public function getRequestMethod() : string
    {
        return $this->requestMethod;
    }

    final public function getRequestUri() : string
    {
        return $this->requestUri;
    }

    final public function getRemoteAddr() : string
    {
        return $this->remoteAddr;
    }

    final public function getUserAgent(): mixed
    {
        return $this->userAgent;
    }

    final public function getUserSession(): string
    {
        return $this->userSession;
    }

}