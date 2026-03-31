<?php

declare(strict_types=1);

/*
 * This file is part of JoliCode's Slack PHP API project.
 *
 * (c) JoliCode <coucou@jolicode.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JoliCode\Nara\Api\Normalizer;

use JoliCode\Nara\Api\Runtime\Normalizer\CheckArray;
use JoliCode\Nara\Api\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class JaneObjectNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;
    protected $normalizers = [
        \JoliCode\Nara\Api\Model\Collection::class => CollectionNormalizer::class,

        \JoliCode\Nara\Api\Model\Comment::class => CommentNormalizer::class,

        \JoliCode\Nara\Api\Model\FileUnit::class => FileUnitNormalizer::class,

        \JoliCode\Nara\Api\Model\GeographicPlaceName::class => GeographicPlaceNameNormalizer::class,

        \JoliCode\Nara\Api\Model\Item::class => ItemNormalizer::class,

        \JoliCode\Nara\Api\Model\ItemAv::class => ItemAvNormalizer::class,

        \JoliCode\Nara\Api\Model\Organization::class => OrganizationNormalizer::class,

        \JoliCode\Nara\Api\Model\Person::class => PersonNormalizer::class,

        \JoliCode\Nara\Api\Model\RecordGroup::class => RecordGroupNormalizer::class,

        \JoliCode\Nara\Api\Model\Series::class => SeriesNormalizer::class,

        \JoliCode\Nara\Api\Model\SpecificRecordsType::class => SpecificRecordsTypeNormalizer::class,

        \JoliCode\Nara\Api\Model\Tag::class => TagNormalizer::class,

        \JoliCode\Nara\Api\Model\TopicalSubject::class => TopicalSubjectNormalizer::class,

        \JoliCode\Nara\Api\Model\Transcription::class => TranscriptionNormalizer::class,

        \JoliCode\Nara\Api\Model\TagBody::class => TagBodyNormalizer::class,

        \JoliCode\Nara\Api\Model\CommentBody::class => CommentBodyNormalizer::class,

        \JoliCode\Nara\Api\Model\CommentUpdateBody::class => CommentUpdateBodyNormalizer::class,

        \JoliCode\Nara\Api\Model\TranscriptionBody::class => TranscriptionBodyNormalizer::class,

        \JoliCode\Nara\Api\Model\OnlineAvailabilityBody::class => OnlineAvailabilityBodyNormalizer::class,

        \JoliCode\Nara\Api\Model\UserUpdateBody::class => UserUpdateBodyNormalizer::class,

        \JoliCode\Nara\Api\Model\UsernameUpdateBody::class => UsernameUpdateBodyNormalizer::class,

        \Jane\Component\JsonSchemaRuntime\Reference::class => \JoliCode\Nara\Api\Runtime\Normalizer\ReferenceNormalizer::class,
    ];
    protected $normalizersCache = [];

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \array_key_exists($type, $this->normalizers);
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \array_key_exists(\get_class($data), $this->normalizers);
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $normalizerClass = $this->normalizers[\get_class($data)];
        $normalizer = $this->getNormalizer($normalizerClass);

        return $normalizer->normalize($data, $format, $context);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $denormalizerClass = $this->normalizers[$type];
        $denormalizer = $this->getNormalizer($denormalizerClass);

        return $denormalizer->denormalize($data, $type, $format, $context);
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [
            \JoliCode\Nara\Api\Model\Collection::class => false,
            \JoliCode\Nara\Api\Model\Comment::class => false,
            \JoliCode\Nara\Api\Model\FileUnit::class => false,
            \JoliCode\Nara\Api\Model\GeographicPlaceName::class => false,
            \JoliCode\Nara\Api\Model\Item::class => false,
            \JoliCode\Nara\Api\Model\ItemAv::class => false,
            \JoliCode\Nara\Api\Model\Organization::class => false,
            \JoliCode\Nara\Api\Model\Person::class => false,
            \JoliCode\Nara\Api\Model\RecordGroup::class => false,
            \JoliCode\Nara\Api\Model\Series::class => false,
            \JoliCode\Nara\Api\Model\SpecificRecordsType::class => false,
            \JoliCode\Nara\Api\Model\Tag::class => false,
            \JoliCode\Nara\Api\Model\TopicalSubject::class => false,
            \JoliCode\Nara\Api\Model\Transcription::class => false,
            \JoliCode\Nara\Api\Model\TagBody::class => false,
            \JoliCode\Nara\Api\Model\CommentBody::class => false,
            \JoliCode\Nara\Api\Model\CommentUpdateBody::class => false,
            \JoliCode\Nara\Api\Model\TranscriptionBody::class => false,
            \JoliCode\Nara\Api\Model\OnlineAvailabilityBody::class => false,
            \JoliCode\Nara\Api\Model\UserUpdateBody::class => false,
            \JoliCode\Nara\Api\Model\UsernameUpdateBody::class => false,
            \Jane\Component\JsonSchemaRuntime\Reference::class => false,
        ];
    }

    private function getNormalizer(string $normalizerClass)
    {
        return $this->normalizersCache[$normalizerClass] ?? $this->initNormalizer($normalizerClass);
    }

    private function initNormalizer(string $normalizerClass)
    {
        $normalizer = new $normalizerClass();
        $normalizer->setNormalizer($this->normalizer);
        $normalizer->setDenormalizer($this->denormalizer);
        $this->normalizersCache[$normalizerClass] = $normalizer;

        return $normalizer;
    }
}
