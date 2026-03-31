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

class CommentNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \JoliCode\Nara\Api\Model\Comment::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \JoliCode\Nara\Api\Model\Comment::class === \get_class($data);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \JoliCode\Nara\Api\Model\Comment();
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
        if (\array_key_exists('contributionSequence', $data) && null !== $data['contributionSequence']) {
            $object->setContributionSequence($data['contributionSequence']);
            unset($data['contributionSequence']);
        } elseif (\array_key_exists('contributionSequence', $data) && null === $data['contributionSequence']) {
            $object->setContributionSequence(null);
        }
        if (\array_key_exists('contributionType', $data) && null !== $data['contributionType']) {
            $object->setContributionType($data['contributionType']);
            unset($data['contributionType']);
        } elseif (\array_key_exists('contributionType', $data) && null === $data['contributionType']) {
            $object->setContributionType(null);
        }
        if (\array_key_exists('contributor', $data) && null !== $data['contributor']) {
            $object->setContributor($data['contributor']);
            unset($data['contributor']);
        } elseif (\array_key_exists('contributor', $data) && null === $data['contributor']) {
            $object->setContributor(null);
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
        if (\array_key_exists('updatedAt', $data) && null !== $data['updatedAt']) {
            $object->setUpdatedAt(\DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']));
            unset($data['updatedAt']);
        } elseif (\array_key_exists('updatedAt', $data) && null === $data['updatedAt']) {
            $object->setUpdatedAt(null);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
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
        if ($data->isInitialized('contributionSequence') && null !== $data->getContributionSequence()) {
            $dataArray['contributionSequence'] = $data->getContributionSequence();
        }
        if ($data->isInitialized('contributionType') && null !== $data->getContributionType()) {
            $dataArray['contributionType'] = $data->getContributionType();
        }
        if ($data->isInitialized('contributor') && null !== $data->getContributor()) {
            $dataArray['contributor'] = $data->getContributor();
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
        if ($data->isInitialized('updatedAt') && null !== $data->getUpdatedAt()) {
            $dataArray['updatedAt'] = $data->getUpdatedAt()->format('Y-m-d\TH:i:sP');
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\JoliCode\Nara\Api\Model\Comment::class => false];
    }
}
