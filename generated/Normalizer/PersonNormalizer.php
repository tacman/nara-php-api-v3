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

class PersonNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \JoliCode\Nara\Api\Model\Person::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \JoliCode\Nara\Api\Model\Person::class === \get_class($data);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \JoliCode\Nara\Api\Model\Person();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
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
        if (\array_key_exists('biographicalNote', $data) && null !== $data['biographicalNote']) {
            $object->setBiographicalNote($data['biographicalNote']);
            unset($data['biographicalNote']);
        } elseif (\array_key_exists('biographicalNote', $data) && null === $data['biographicalNote']) {
            $object->setBiographicalNote(null);
        }
        if (\array_key_exists('birthDate', $data) && null !== $data['birthDate']) {
            $object->setBirthDate($data['birthDate']);
            unset($data['birthDate']);
        } elseif (\array_key_exists('birthDate', $data) && null === $data['birthDate']) {
            $object->setBirthDate(null);
        }
        if (\array_key_exists('deathDate', $data) && null !== $data['deathDate']) {
            $object->setDeathDate($data['deathDate']);
            unset($data['deathDate']);
        } elseif (\array_key_exists('deathDate', $data) && null === $data['deathDate']) {
            $object->setDeathDate(null);
        }
        if (\array_key_exists('fullerFormOfName', $data) && null !== $data['fullerFormOfName']) {
            $object->setFullerFormOfName($data['fullerFormOfName']);
            unset($data['fullerFormOfName']);
        } elseif (\array_key_exists('fullerFormOfName', $data) && null === $data['fullerFormOfName']) {
            $object->setFullerFormOfName(null);
        }
        if (\array_key_exists('heading', $data) && null !== $data['heading']) {
            $object->setHeading($data['heading']);
            unset($data['heading']);
        } elseif (\array_key_exists('heading', $data) && null === $data['heading']) {
            $object->setHeading(null);
        }
        if (\array_key_exists('importRecordControlNumber', $data) && null !== $data['importRecordControlNumber']) {
            $object->setImportRecordControlNumber($data['importRecordControlNumber']);
            unset($data['importRecordControlNumber']);
        } elseif (\array_key_exists('importRecordControlNumber', $data) && null === $data['importRecordControlNumber']) {
            $object->setImportRecordControlNumber(null);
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
        if (\array_key_exists('name', $data) && null !== $data['name']) {
            $object->setName($data['name']);
            unset($data['name']);
        } elseif (\array_key_exists('name', $data) && null === $data['name']) {
            $object->setName(null);
        }
        if (\array_key_exists('numerator', $data) && null !== $data['numerator']) {
            $object->setNumerator($data['numerator']);
            unset($data['numerator']);
        } elseif (\array_key_exists('numerator', $data) && null === $data['numerator']) {
            $object->setNumerator(null);
        }
        if (\array_key_exists('organizationalReferences', $data) && null !== $data['organizationalReferences']) {
            $object->setOrganizationalReferences($data['organizationalReferences']);
            unset($data['organizationalReferences']);
        } elseif (\array_key_exists('organizationalReferences', $data) && null === $data['organizationalReferences']) {
            $object->setOrganizationalReferences(null);
        }
        if (\array_key_exists('personalTitle', $data) && null !== $data['personalTitle']) {
            $object->setPersonalTitle($data['personalTitle']);
            unset($data['personalTitle']);
        } elseif (\array_key_exists('personalTitle', $data) && null === $data['personalTitle']) {
            $object->setPersonalTitle(null);
        }
        if (\array_key_exists('recordSource', $data) && null !== $data['recordSource']) {
            $object->setRecordSource($data['recordSource']);
            unset($data['recordSource']);
        } elseif (\array_key_exists('recordSource', $data) && null === $data['recordSource']) {
            $object->setRecordSource(null);
        }
        if (\array_key_exists('recordType', $data) && null !== $data['recordType']) {
            $object->setRecordType($data['recordType']);
            unset($data['recordType']);
        } elseif (\array_key_exists('recordType', $data) && null === $data['recordType']) {
            $object->setRecordType(null);
        }
        if (\array_key_exists('role', $data) && null !== $data['role']) {
            $object->setRole($data['role']);
            unset($data['role']);
        } elseif (\array_key_exists('role', $data) && null === $data['role']) {
            $object->setRole(null);
        }
        if (\array_key_exists('sourceNotes', $data) && null !== $data['sourceNotes']) {
            $values = [];
            foreach ($data['sourceNotes'] as $value_1) {
                $values[] = $value_1;
            }
            $object->setSourceNotes($values);
            unset($data['sourceNotes']);
        } elseif (\array_key_exists('sourceNotes', $data) && null === $data['sourceNotes']) {
            $object->setSourceNotes(null);
        }
        if (\array_key_exists('variantPersonNames', $data) && null !== $data['variantPersonNames']) {
            $values_1 = [];
            foreach ($data['variantPersonNames'] as $value_2) {
                $values_1[] = $value_2;
            }
            $object->setVariantPersonNames($values_1);
            unset($data['variantPersonNames']);
        } elseif (\array_key_exists('variantPersonNames', $data) && null === $data['variantPersonNames']) {
            $object->setVariantPersonNames(null);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }

        return $object;
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('authorityType') && null !== $data->getAuthorityType()) {
            $value = $data->getAuthorityType();
            if (\is_string($data->getAuthorityType())) {
                $value = $data->getAuthorityType();
            } elseif (\is_string($data->getAuthorityType())) {
                $value = $data->getAuthorityType();
            }
            $dataArray['authorityType'] = $value;
        }
        if ($data->isInitialized('biographicalNote') && null !== $data->getBiographicalNote()) {
            $dataArray['biographicalNote'] = $data->getBiographicalNote();
        }
        if ($data->isInitialized('birthDate') && null !== $data->getBirthDate()) {
            $dataArray['birthDate'] = $data->getBirthDate();
        }
        if ($data->isInitialized('deathDate') && null !== $data->getDeathDate()) {
            $dataArray['deathDate'] = $data->getDeathDate();
        }
        if ($data->isInitialized('fullerFormOfName') && null !== $data->getFullerFormOfName()) {
            $dataArray['fullerFormOfName'] = $data->getFullerFormOfName();
        }
        if ($data->isInitialized('heading') && null !== $data->getHeading()) {
            $dataArray['heading'] = $data->getHeading();
        }
        if ($data->isInitialized('importRecordControlNumber') && null !== $data->getImportRecordControlNumber()) {
            $dataArray['importRecordControlNumber'] = $data->getImportRecordControlNumber();
        }
        if ($data->isInitialized('linkCounts') && null !== $data->getLinkCounts()) {
            $dataArray['linkCounts'] = $data->getLinkCounts();
        }
        if ($data->isInitialized('naId') && null !== $data->getNaId()) {
            $dataArray['naId'] = $data->getNaId();
        }
        if ($data->isInitialized('name') && null !== $data->getName()) {
            $dataArray['name'] = $data->getName();
        }
        if ($data->isInitialized('numerator') && null !== $data->getNumerator()) {
            $dataArray['numerator'] = $data->getNumerator();
        }
        if ($data->isInitialized('organizationalReferences') && null !== $data->getOrganizationalReferences()) {
            $dataArray['organizationalReferences'] = $data->getOrganizationalReferences();
        }
        if ($data->isInitialized('personalTitle') && null !== $data->getPersonalTitle()) {
            $dataArray['personalTitle'] = $data->getPersonalTitle();
        }
        if ($data->isInitialized('recordSource') && null !== $data->getRecordSource()) {
            $dataArray['recordSource'] = $data->getRecordSource();
        }
        if ($data->isInitialized('recordType') && null !== $data->getRecordType()) {
            $dataArray['recordType'] = $data->getRecordType();
        }
        if ($data->isInitialized('role') && null !== $data->getRole()) {
            $dataArray['role'] = $data->getRole();
        }
        if ($data->isInitialized('sourceNotes') && null !== $data->getSourceNotes()) {
            $values = [];
            foreach ($data->getSourceNotes() as $value_1) {
                $values[] = $value_1;
            }
            $dataArray['sourceNotes'] = $values;
        }
        if ($data->isInitialized('variantPersonNames') && null !== $data->getVariantPersonNames()) {
            $values_1 = [];
            foreach ($data->getVariantPersonNames() as $value_2) {
                $values_1[] = $value_2;
            }
            $dataArray['variantPersonNames'] = $values_1;
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\JoliCode\Nara\Api\Model\Person::class => false];
    }
}
