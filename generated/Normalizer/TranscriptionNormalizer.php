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

use Jane\Component\JsonSchemaRuntime\Reference;
use JoliCode\Nara\Api\Runtime\Normalizer\CheckArray;
use JoliCode\Nara\Api\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class TranscriptionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \JoliCode\Nara\Api\Model\Transcription::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \JoliCode\Nara\Api\Model\Transcription::class === \get_class($data);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \JoliCode\Nara\Api\Model\Transcription();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('contribution', $data) && null !== $data['contribution']) {
            $object->setContribution($data['contribution']);
            unset($data['contribution']);
        } elseif (\array_key_exists('contribution', $data) && null === $data['contribution']) {
            $object->setContribution(null);
        }
        if (\array_key_exists('contributionId', $data) && null !== $data['contributionId']) {
            $object->setContributionId($data['contributionId']);
            unset($data['contributionId']);
        } elseif (\array_key_exists('contributionId', $data) && null === $data['contributionId']) {
            $object->setContributionId(null);
        }
        if (\array_key_exists('contributionType', $data) && null !== $data['contributionType']) {
            $object->setContributionType($data['contributionType']);
            unset($data['contributionType']);
        } elseif (\array_key_exists('contributionType', $data) && null === $data['contributionType']) {
            $object->setContributionType(null);
        }
        if (\array_key_exists('contributors', $data) && null !== $data['contributors']) {
            $values = [];
            foreach ($data['contributors'] as $value) {
                $values[] = $value;
            }
            $object->setContributors($values);
            unset($data['contributors']);
        } elseif (\array_key_exists('contributors', $data) && null === $data['contributors']) {
            $object->setContributors(null);
        }
        if (\array_key_exists('createdAt', $data) && null !== $data['createdAt']) {
            $object->setCreatedAt(\DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']));
            unset($data['createdAt']);
        } elseif (\array_key_exists('createdAt', $data) && null === $data['createdAt']) {
            $object->setCreatedAt(null);
        }
        if (\array_key_exists('parentContributionId', $data) && null !== $data['parentContributionId']) {
            $object->setParentContributionId($data['parentContributionId']);
            unset($data['parentContributionId']);
        } elseif (\array_key_exists('parentContributionId', $data) && null === $data['parentContributionId']) {
            $object->setParentContributionId(null);
        }
        if (\array_key_exists('recordType', $data) && null !== $data['recordType']) {
            $object->setRecordType($data['recordType']);
            unset($data['recordType']);
        } elseif (\array_key_exists('recordType', $data) && null === $data['recordType']) {
            $object->setRecordType(null);
        }
        if (\array_key_exists('target', $data) && null !== $data['target']) {
            $object->setTarget($data['target']);
            unset($data['target']);
        } elseif (\array_key_exists('target', $data) && null === $data['target']) {
            $object->setTarget(null);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }

        return $object;
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('contribution') && null !== $data->getContribution()) {
            $dataArray['contribution'] = $data->getContribution();
        }
        if ($data->isInitialized('contributionId') && null !== $data->getContributionId()) {
            $dataArray['contributionId'] = $data->getContributionId();
        }
        if ($data->isInitialized('contributionType') && null !== $data->getContributionType()) {
            $dataArray['contributionType'] = $data->getContributionType();
        }
        if ($data->isInitialized('contributors') && null !== $data->getContributors()) {
            $values = [];
            foreach ($data->getContributors() as $value) {
                $values[] = $value;
            }
            $dataArray['contributors'] = $values;
        }
        if ($data->isInitialized('createdAt') && null !== $data->getCreatedAt()) {
            $dataArray['createdAt'] = $data->getCreatedAt()->format('Y-m-d\TH:i:sP');
        }
        if ($data->isInitialized('parentContributionId') && null !== $data->getParentContributionId()) {
            $dataArray['parentContributionId'] = $data->getParentContributionId();
        }
        if ($data->isInitialized('recordType') && null !== $data->getRecordType()) {
            $dataArray['recordType'] = $data->getRecordType();
        }
        if ($data->isInitialized('target') && null !== $data->getTarget()) {
            $dataArray['target'] = $data->getTarget();
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\JoliCode\Nara\Api\Model\Transcription::class => false];
    }
}
