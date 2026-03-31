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

class OrganizationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \JoliCode\Nara\Api\Model\Organization::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \JoliCode\Nara\Api\Model\Organization::class === \get_class($data);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \JoliCode\Nara\Api\Model\Organization();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('administrativeHistoryNote', $data) && null !== $data['administrativeHistoryNote']) {
            $object->setAdministrativeHistoryNote($data['administrativeHistoryNote']);
            unset($data['administrativeHistoryNote']);
        } elseif (\array_key_exists('administrativeHistoryNote', $data) && null === $data['administrativeHistoryNote']) {
            $object->setAdministrativeHistoryNote(null);
        }
        if (\array_key_exists('authorityType', $data) && null !== $data['authorityType']) {
            $value = $data['authorityType'];
            if (\is_string($data['authorityType'])) {
                $value = $data['authorityType'];
            } elseif (\is_string($data['authorityType'])) {
                $value = $data['authorityType'];
            }
            $object->setAuthorityType($value);
            unset($data['authorityType']);
        } elseif (\array_key_exists('authorityType', $data) && null === $data['authorityType']) {
            $object->setAuthorityType(null);
        }
        if (\array_key_exists('jurisdictions', $data) && null !== $data['jurisdictions']) {
            $values = [];
            foreach ($data['jurisdictions'] as $value_1) {
                $values[] = $value_1;
            }
            $object->setJurisdictions($values);
            unset($data['jurisdictions']);
        } elseif (\array_key_exists('jurisdictions', $data) && null === $data['jurisdictions']) {
            $object->setJurisdictions(null);
        }
        if (\array_key_exists('heading', $data) && null !== $data['heading']) {
            $object->setHeading($data['heading']);
            unset($data['heading']);
        } elseif (\array_key_exists('heading', $data) && null === $data['heading']) {
            $object->setHeading(null);
        }
        if (\array_key_exists('linkCounts', $data) && null !== $data['linkCounts']) {
            $object->setLinkCounts($data['linkCounts']);
            unset($data['linkCounts']);
        } elseif (\array_key_exists('linkCounts', $data) && null === $data['linkCounts']) {
            $object->setLinkCounts(null);
        }
        if (\array_key_exists('naId', $data) && null !== $data['naId']) {
            $object->setNaId($data['naId']);
            unset($data['naId']);
        } elseif (\array_key_exists('naId', $data) && null === $data['naId']) {
            $object->setNaId(null);
        }
        if (\array_key_exists('organizationNames', $data) && null !== $data['organizationNames']) {
            $values_1 = [];
            foreach ($data['organizationNames'] as $value_2) {
                $values_1[] = $value_2;
            }
            $object->setOrganizationNames($values_1);
            unset($data['organizationNames']);
        } elseif (\array_key_exists('organizationNames', $data) && null === $data['organizationNames']) {
            $object->setOrganizationNames(null);
        }
        if (\array_key_exists('personalReferences', $data) && null !== $data['personalReferences']) {
            $values_2 = [];
            foreach ($data['personalReferences'] as $value_3) {
                $values_2[] = $value_3;
            }
            $object->setPersonalReferences($values_2);
            unset($data['personalReferences']);
        } elseif (\array_key_exists('personalReferences', $data) && null === $data['personalReferences']) {
            $object->setPersonalReferences(null);
        }
        if (\array_key_exists('programAreas', $data) && null !== $data['programAreas']) {
            $values_3 = [];
            foreach ($data['programAreas'] as $value_4) {
                $values_3[] = $value_4;
            }
            $object->setProgramAreas($values_3);
            unset($data['programAreas']);
        } elseif (\array_key_exists('programAreas', $data) && null === $data['programAreas']) {
            $object->setProgramAreas(null);
        }
        if (\array_key_exists('recordType', $data) && null !== $data['recordType']) {
            $object->setRecordType($data['recordType']);
            unset($data['recordType']);
        } elseif (\array_key_exists('recordType', $data) && null === $data['recordType']) {
            $object->setRecordType(null);
        }
        if (\array_key_exists('sourceNotes', $data) && null !== $data['sourceNotes']) {
            $values_4 = [];
            foreach ($data['sourceNotes'] as $value_5) {
                $values_4[] = $value_5;
            }
            $object->setSourceNotes($values_4);
            unset($data['sourceNotes']);
        } elseif (\array_key_exists('sourceNotes', $data) && null === $data['sourceNotes']) {
            $object->setSourceNotes(null);
        }
        foreach ($data as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_6;
            }
        }

        return $object;
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('administrativeHistoryNote') && null !== $data->getAdministrativeHistoryNote()) {
            $dataArray['administrativeHistoryNote'] = $data->getAdministrativeHistoryNote();
        }
        if ($data->isInitialized('authorityType') && null !== $data->getAuthorityType()) {
            $value = $data->getAuthorityType();
            if (\is_string($data->getAuthorityType())) {
                $value = $data->getAuthorityType();
            } elseif (\is_string($data->getAuthorityType())) {
                $value = $data->getAuthorityType();
            }
            $dataArray['authorityType'] = $value;
        }
        if ($data->isInitialized('jurisdictions') && null !== $data->getJurisdictions()) {
            $values = [];
            foreach ($data->getJurisdictions() as $value_1) {
                $values[] = $value_1;
            }
            $dataArray['jurisdictions'] = $values;
        }
        if ($data->isInitialized('heading') && null !== $data->getHeading()) {
            $dataArray['heading'] = $data->getHeading();
        }
        if ($data->isInitialized('linkCounts') && null !== $data->getLinkCounts()) {
            $dataArray['linkCounts'] = $data->getLinkCounts();
        }
        if ($data->isInitialized('naId') && null !== $data->getNaId()) {
            $dataArray['naId'] = $data->getNaId();
        }
        if ($data->isInitialized('organizationNames') && null !== $data->getOrganizationNames()) {
            $values_1 = [];
            foreach ($data->getOrganizationNames() as $value_2) {
                $values_1[] = $value_2;
            }
            $dataArray['organizationNames'] = $values_1;
        }
        if ($data->isInitialized('personalReferences') && null !== $data->getPersonalReferences()) {
            $values_2 = [];
            foreach ($data->getPersonalReferences() as $value_3) {
                $values_2[] = $value_3;
            }
            $dataArray['personalReferences'] = $values_2;
        }
        if ($data->isInitialized('programAreas') && null !== $data->getProgramAreas()) {
            $values_3 = [];
            foreach ($data->getProgramAreas() as $value_4) {
                $values_3[] = $value_4;
            }
            $dataArray['programAreas'] = $values_3;
        }
        if ($data->isInitialized('recordType') && null !== $data->getRecordType()) {
            $dataArray['recordType'] = $data->getRecordType();
        }
        if ($data->isInitialized('sourceNotes') && null !== $data->getSourceNotes()) {
            $values_4 = [];
            foreach ($data->getSourceNotes() as $value_5) {
                $values_4[] = $value_5;
            }
            $dataArray['sourceNotes'] = $values_4;
        }
        foreach ($data as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_6;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\JoliCode\Nara\Api\Model\Organization::class => false];
    }
}
