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

class UserUpdateBodyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \JoliCode\Nara\Api\Model\UserUpdateBody::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \JoliCode\Nara\Api\Model\UserUpdateBody::class === \get_class($data);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \JoliCode\Nara\Api\Model\UserUpdateBody();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('justificationId', $data) && \is_int($data['justificationId'])) {
            $data['justificationId'] = (float) $data['justificationId'];
        }
        if (\array_key_exists('actionNotes', $data) && null !== $data['actionNotes']) {
            $object->setActionNotes($data['actionNotes']);
            unset($data['actionNotes']);
        } elseif (\array_key_exists('actionNotes', $data) && null === $data['actionNotes']) {
            $object->setActionNotes(null);
        }
        if (\array_key_exists('adminUserId', $data) && null !== $data['adminUserId']) {
            $object->setAdminUserId($data['adminUserId']);
            unset($data['adminUserId']);
        } elseif (\array_key_exists('adminUserId', $data) && null === $data['adminUserId']) {
            $object->setAdminUserId(null);
        }
        if (\array_key_exists('email', $data) && null !== $data['email']) {
            $object->setEmail($data['email']);
            unset($data['email']);
        } elseif (\array_key_exists('email', $data) && null === $data['email']) {
            $object->setEmail(null);
        }
        if (\array_key_exists('justificationId', $data) && null !== $data['justificationId']) {
            $object->setJustificationId($data['justificationId']);
            unset($data['justificationId']);
        } elseif (\array_key_exists('justificationId', $data) && null === $data['justificationId']) {
            $object->setJustificationId(null);
        }
        if (\array_key_exists('role', $data) && null !== $data['role']) {
            $object->setRole($data['role']);
            unset($data['role']);
        } elseif (\array_key_exists('role', $data) && null === $data['role']) {
            $object->setRole(null);
        }
        if (\array_key_exists('status', $data) && null !== $data['status']) {
            $object->setStatus($data['status']);
            unset($data['status']);
        } elseif (\array_key_exists('status', $data) && null === $data['status']) {
            $object->setStatus(null);
        }
        if (\array_key_exists('userName', $data) && null !== $data['userName']) {
            $object->setUserName($data['userName']);
            unset($data['userName']);
        } elseif (\array_key_exists('userName', $data) && null === $data['userName']) {
            $object->setUserName(null);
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
        if ($data->isInitialized('actionNotes') && null !== $data->getActionNotes()) {
            $dataArray['actionNotes'] = $data->getActionNotes();
        }
        $dataArray['adminUserId'] = $data->getAdminUserId();
        $dataArray['email'] = $data->getEmail();
        $dataArray['justificationId'] = $data->getJustificationId();
        if ($data->isInitialized('role') && null !== $data->getRole()) {
            $dataArray['role'] = $data->getRole();
        }
        if ($data->isInitialized('status') && null !== $data->getStatus()) {
            $dataArray['status'] = $data->getStatus();
        }
        if ($data->isInitialized('userName') && null !== $data->getUserName()) {
            $dataArray['userName'] = $data->getUserName();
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
        return [\JoliCode\Nara\Api\Model\UserUpdateBody::class => false];
    }
}
