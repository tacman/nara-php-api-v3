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

class GeographicPlaceNameNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \JoliCode\Nara\Api\Model\GeographicPlaceName::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \JoliCode\Nara\Api\Model\GeographicPlaceName::class === \get_class($data);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \JoliCode\Nara\Api\Model\GeographicPlaceName();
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
        if (\array_key_exists('broaderTerms', $data) && null !== $data['broaderTerms']) {
            $values = [];
            foreach ($data['broaderTerms'] as $value_1) {
                $values[] = $value_1;
            }
            $object->setBroaderTerms($values);
            unset($data['broaderTerms']);
        } elseif (\array_key_exists('broaderTerms', $data) && null === $data['broaderTerms']) {
            $object->setBroaderTerms(null);
        }
        if (\array_key_exists('coordinates', $data) && null !== $data['coordinates']) {
            $object->setCoordinates($data['coordinates']);
            unset($data['coordinates']);
        } elseif (\array_key_exists('coordinates', $data) && null === $data['coordinates']) {
            $object->setCoordinates(null);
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
        if (\array_key_exists('narrowerTerms', $data) && null !== $data['narrowerTerms']) {
            $values_1 = [];
            foreach ($data['narrowerTerms'] as $value_2) {
                $values_1[] = $value_2;
            }
            $object->setNarrowerTerms($values_1);
            unset($data['narrowerTerms']);
        } elseif (\array_key_exists('narrowerTerms', $data) && null === $data['narrowerTerms']) {
            $object->setNarrowerTerms(null);
        }
        if (\array_key_exists('relatedTerms', $data) && null !== $data['relatedTerms']) {
            $values_2 = [];
            foreach ($data['relatedTerms'] as $value_3) {
                $values_2[] = $value_3;
            }
            $object->setRelatedTerms($values_2);
            unset($data['relatedTerms']);
        } elseif (\array_key_exists('relatedTerms', $data) && null === $data['relatedTerms']) {
            $object->setRelatedTerms(null);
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
        if (\array_key_exists('scopeNote', $data) && null !== $data['scopeNote']) {
            $object->setScopeNote($data['scopeNote']);
            unset($data['scopeNote']);
        } elseif (\array_key_exists('scopeNote', $data) && null === $data['scopeNote']) {
            $object->setScopeNote(null);
        }
        if (\array_key_exists('sourceNotes', $data) && null !== $data['sourceNotes']) {
            $values_3 = [];
            foreach ($data['sourceNotes'] as $value_4) {
                $values_3[] = $value_4;
            }
            $object->setSourceNotes($values_3);
            unset($data['sourceNotes']);
        } elseif (\array_key_exists('sourceNotes', $data) && null === $data['sourceNotes']) {
            $object->setSourceNotes(null);
        }
        if (\array_key_exists('useFor', $data) && null !== $data['useFor']) {
            $values_4 = [];
            foreach ($data['useFor'] as $value_5) {
                $values_4[] = $value_5;
            }
            $object->setUseFor($values_4);
            unset($data['useFor']);
        } elseif (\array_key_exists('useFor', $data) && null === $data['useFor']) {
            $object->setUseFor(null);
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
        if ($data->isInitialized('authorityType') && null !== $data->getAuthorityType()) {
            $value = $data->getAuthorityType();
            if (\is_string($data->getAuthorityType())) {
                $value = $data->getAuthorityType();
            } elseif (\is_string($data->getAuthorityType())) {
                $value = $data->getAuthorityType();
            }
            $dataArray['authorityType'] = $value;
        }
        if ($data->isInitialized('broaderTerms') && null !== $data->getBroaderTerms()) {
            $values = [];
            foreach ($data->getBroaderTerms() as $value_1) {
                $values[] = $value_1;
            }
            $dataArray['broaderTerms'] = $values;
        }
        if ($data->isInitialized('coordinates') && null !== $data->getCoordinates()) {
            $dataArray['coordinates'] = $data->getCoordinates();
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
        if ($data->isInitialized('narrowerTerms') && null !== $data->getNarrowerTerms()) {
            $values_1 = [];
            foreach ($data->getNarrowerTerms() as $value_2) {
                $values_1[] = $value_2;
            }
            $dataArray['narrowerTerms'] = $values_1;
        }
        if ($data->isInitialized('relatedTerms') && null !== $data->getRelatedTerms()) {
            $values_2 = [];
            foreach ($data->getRelatedTerms() as $value_3) {
                $values_2[] = $value_3;
            }
            $dataArray['relatedTerms'] = $values_2;
        }
        if ($data->isInitialized('recordSource') && null !== $data->getRecordSource()) {
            $dataArray['recordSource'] = $data->getRecordSource();
        }
        if ($data->isInitialized('recordType') && null !== $data->getRecordType()) {
            $dataArray['recordType'] = $data->getRecordType();
        }
        if ($data->isInitialized('scopeNote') && null !== $data->getScopeNote()) {
            $dataArray['scopeNote'] = $data->getScopeNote();
        }
        if ($data->isInitialized('sourceNotes') && null !== $data->getSourceNotes()) {
            $values_3 = [];
            foreach ($data->getSourceNotes() as $value_4) {
                $values_3[] = $value_4;
            }
            $dataArray['sourceNotes'] = $values_3;
        }
        if ($data->isInitialized('useFor') && null !== $data->getUseFor()) {
            $values_4 = [];
            foreach ($data->getUseFor() as $value_5) {
                $values_4[] = $value_5;
            }
            $dataArray['useFor'] = $values_4;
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
        return [\JoliCode\Nara\Api\Model\GeographicPlaceName::class => false];
    }
}
