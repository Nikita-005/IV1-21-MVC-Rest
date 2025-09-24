<?php

namespace Src\Services;

class Request
{
    private $headers;

    public function __construct()
    {
        $this->headers = apache_request_headers();

    }
    public function getAuthorizationData(string $authMethod = ''): ?string
    {
        $authorization = $this->headers['Authorization'] ?? '';

        if(!$authorization) return null;
        $matches = [];
        if(!$authMethod) return $authorization;
        preg_match("~$authMethod (.*)~", $authorization, $matches);

        return $matches[1] ?? null;
    }
}