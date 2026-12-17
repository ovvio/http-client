<?php

declare(strict_types=1);

namespace Ovvio\Component\Http\HttpClient\Request;

/**
 * HTTP request.
 */
interface RequestInterface
{
    /**
     * Get URL
     *
     * @return \Uri\Rfc3986\Uri
     */
    #[\NoDiscard]
    public function getUrl(): \Uri\Rfc3986\Uri;

    /**
     * Get request method
     *
     * @return Enum\RequestMethodEnum
     */
    #[\NoDiscard]
    public function getMethod(): Enum\RequestMethodEnum;

    /**
     * Get query
     *
     * An associative array of the query string values added to the URL before making the request.
     * This value must use the format ['parameter-name' => parameter-value, ...].
     *
     * @return null|array
     */
    #[\NoDiscard]
    public function getQuery(): ?array;

    /**
     * An associative array of the HTTP headers added before making the request.
     * This value must use the format ['header-name' => 'value0, value1, ...'].
     *
     * @return array<non-empty-string, string>
     */
    #[\NoDiscard]
    public function getHeaders(): array;

    /**
     * Get request body
     *
     * @return null|array
     */
    #[\NoDiscard]
    public function getBody(): ?array;

    /**
     * Time, in seconds, to wait for a response. If the response takes longer, a TransportException is thrown.
     * Its default value is the same as the value of PHP's default_socket_timeout config option.
     *
     * @return null|int
     */
    #[\NoDiscard]
    public function getTimeout(): ?int;

    /**
     * The maximum execution time, in seconds, that the request and the response are allowed to take.
     * A value lower than or equal to 0 means it is unlimited.
     *
     * @return null|int
     */
    #[\NoDiscard]
    public function getConnectionTimeout(): ?int;

    /**
     * Get raw request body
     *
     * @return null|string
     */
    #[\NoDiscard]
    public function getRawBody(): ?string;

    /**
     * If true, the certificate sent by other servers is verified to ensure that their common name matches the host
     * included in the URL. This is usually combined with verify_peer to also verify the certificate authenticity.
     *
     * @return null|bool
     */
    #[\NoDiscard]
    public function verifyHost(): ?bool;

    /**
     * If true, the certificate sent by other servers when negotiating a TLS connection is verified for authenticity.
     * Authenticating the certificate is not enough to be sure about the server, so you should combine this with the
     * verify_host option.
     *
     * @return null|bool
     */
    #[\NoDiscard]
    public function verifyPeer(): ?bool;

    /**
     * The path of the certificate authority file that contains one or more certificates used to verify the other
     * servers' certificates.
     *
     * @return null|string
     */
    #[\NoDiscard]
    public function getCaFile(): ?string;

    /**
     * The path to a directory that contains one or more certificate authority files.
     *
     * @return null|string
     */
    #[\NoDiscard]
    public function getCaPath(): ?string;

    /**
     * Get HTTP Basic authentication (RFC 7617)
     * The username and password used to create the Authorization HTTP header used in HTTP Basic authentication.
     * The value of this option must follow the format username:password.
     *
     * @return null|RequestBasicAuth
     */
    #[\NoDiscard]
    public function getAuthBasic(): ?RequestBasicAuth;

    /**
     * Is it JSON?
     *
     * @return bool
     */
    #[\NoDiscard]
    public function isJson(): bool;
}
