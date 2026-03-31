<?php

declare(strict_types=1);

/*
 * This file is part of JoliCode's NARA PHP API project.
 *
 * (c) JoliCode <coucou@jolicode.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JoliCode\Nara;

use Symfony\Component\HttpClient\NativeHttpClient;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Encoder\JsonEncode;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Encoder\JsonDecode;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use JoliCode\Nara\Api\Endpoint\GetV3RecordsSearch;
use JoliCode\Nara\Api\Runtime\Client\Endpoint;

class Client
{
    private $httpClient;
    private $serializer;
    private string $apiKey;
    private string $baseUri = 'https://catalog.archives.gov/api';

    public function __construct($httpClient, string $apiKey, ?SerializerInterface $serializer = null)
    {
        $this->httpClient = $httpClient;
        $this->apiKey = $apiKey;
        $this->serializer = $serializer ?? new Serializer(
            [new ArrayDenormalizer()],
            [new JsonEncoder(new JsonEncode(), new JsonDecode(['json_decode_associative' => true]))]
        );
    }

    public static function create(string $apiKey, ?\Symfony\Contracts\HttpClient\HttpClientInterface $httpClient = null): self
    {
        if (null === $httpClient) {
            $httpClient = new NativeHttpClient();
        }

        return new self($httpClient, $apiKey);
    }

    private function executeEndpoint(Endpoint $endpoint)
    {
        $uri = $this->baseUri . $endpoint->getUri();
        $queryString = $endpoint->getQueryString();
        
        if ('' !== $queryString) {
            $uri .= '?' . $queryString;
        }

        $response = $this->httpClient->request($endpoint->getMethod(), $uri, [
            'headers' => [
                'x-api-key' => $this->apiKey,
                'Accept' => 'application/json',
            ],
        ]);

        $status = $response->getStatusCode();
        $body = $response->getContent();

        if (strpos($body, '<!doctype html>') === 0) {
            throw new \RuntimeException('API returned HTML - likely invalid API key. Got HTTP ' . $status);
        }

        if (200 === $status) {
            return json_decode($body, true);
        }

        throw new \RuntimeException('API error: HTTP ' . $status . ' - ' . $body);
    }

    public function getV3RecordsSearch(array $queryParameters = [])
    {
        return $this->executeEndpoint(new GetV3RecordsSearch($queryParameters));
    }
}