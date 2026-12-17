<?php

declare(strict_types=1);

namespace Ovvio\Component\Http\HttpClient\Request;

/**
 * HTTP request Basic access authentication
 */
final class RequestBasicAuth
{
    public function __construct(
        /**
         * Username
         *
         * @var string $username
         */
        public private(set) string $username,

        /**
         * Password
         *
         * @var null|string $password
         */
        #[\SensitiveParameter]
        public private(set) ?string $password = null,
    ) {}

    public function setUsername(string $username): self
    {
        $this->username = $username;

        return $this;
    }

    public function setPassword(#[\SensitiveParameter] ?string $password): self
    {
        $this->password = $password;

        return $this;
    }
}
