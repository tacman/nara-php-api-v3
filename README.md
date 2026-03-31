# NARA Catalog PHP API

A PHP client for the [National Archives Catalog API](https://catalog.archives.gov/api/v3/).

## Installation

```bash
composer require jolicode/nara-php-api
```

This library requires Symfony HTTP Client (included as a dependency).

## Quick Start

```php
use JoliCode\Nara\ClientFactory;

$client = ClientFactory::create($yourApiKey);

$results = $client->getV3RecordsSearch(['q' => 'constitution']);

// Results are in $results['body']['hits']
echo $results['body']['hits']['total']['value'];
```

## API Key

To get an API key, email [Catalog_API@nara.gov](mailto:Catalog_API@nara.gov).

## Demo

A CLI demo is included:

```bash
# Using environment variable
export NARA_API_KEY="your-key"
php bin/search.php search "constitution"

# Using --api-key option
php bin/search.php search "constitution" --api-key=your-key
php bin/search.php search "presidents" --limit=5
```

## License

MIT License - see [LICENSE](LICENSE.md) file.