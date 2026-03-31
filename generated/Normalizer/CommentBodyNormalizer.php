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

class CommentBodyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \JoliCode\Nara\Api\Model\CommentBody::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \JoliCode\Nara\Api\Model\CommentBody::class === \get_class($data);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \JoliCode\Nara\Api\Model\CommentBody();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('comment', $data) && null !== $data['comment']) {
            $object->setComment($data['comment']);
            unset($data['comment']);
        } elseif (\array_key_exists('comment', $data) && null === $data['comment']) {
            $object->setComment(null);
        }
        if (\array_key_exists('targetNaId', $data) && null !== $data['targetNaId']) {
            $object->setTargetNaId($data['targetNaId']);
            unset($data['targetNaId']);
        } elseif (\array_key_exists('targetNaId', $data) && null === $data['targetNaId']) {
            $object->setTargetNaId(null);
        }
        if (\array_key_exists('targetObjectId', $data) && null !== $data['targetObjectId']) {
            $object->setTargetObjectId($data['targetObjectId']);
            unset($data['targetObjectId']);
        } elseif (\array_key_exists('targetObjectId', $data) && null === $data['targetObjectId']) {
            $object->setTargetObjectId(null);
        }
        if (\array_key_exists('userId', $data) && null !== $data['userId']) {
            $object->setUserId($data['userId']);
            unset($data['userId']);
        } elseif (\array_key_exists('userId', $data) && null === $data['userId']) {
            $object->setUserId(null);
        }
        if (\array_key_exists('parentContributionId', $data) && null !== $data['parentContributionId']) {
            $object->setParentContributionId($data['parentContributionId']);
            unset($data['parentContributionId']);
        } elseif (\array_key_exists('parentContributionId', $data) && null === $data['parentContributionId']) {
            $object->setParentContributionId(null);
        }
        if (\array_key_exists('status', $data) && null !== $data['status']) {
            $object->setStatus($data['status']);
            unset($data['status']);
        } elseif (\array_key_exists('status', $data) && null === $data['status']) {
            $object->setStatus(null);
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
        $dataArray['comment'] = $data->getComment();
        $dataArray['targetNaId'] = $data->getTargetNaId();
        if ($data->isInitialized('targetObjectId') && null !== $data->getTargetObjectId()) {
            $dataArray['targetObjectId'] = $data->getTargetObjectId();
        }
        $dataArray['userId'] = $data->getUserId();
        if ($data->isInitialized('parentContributionId') && null !== $data->getParentContributionId()) {
            $dataArray['parentContributionId'] = $data->getParentContributionId();
        }
        if ($data->isInitialized('status') && null !== $data->getStatus()) {
            $dataArray['status'] = $data->getStatus();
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
        return [\JoliCode\Nara\Api\Model\CommentBody::class => false];
    }
}
