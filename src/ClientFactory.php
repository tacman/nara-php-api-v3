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

class ClientFactory
{
    public static function create(string $apiKey, ?\Symfony\Contracts\HttpClient\HttpClientInterface $httpClient = null): Client
    {
        if (null === $httpClient) {
            $httpClient = new NativeHttpClient();
        }

        $httpClient = $httpClient->withOptions([
            'base_uri' => 'https://catalog.archives.gov/api',
            'headers' => [
                'x-api-key' => $apiKey,
                'Accept' => 'application/json',
            ],
        ]);

        return new Client($httpClient, $apiKey);
    }
}