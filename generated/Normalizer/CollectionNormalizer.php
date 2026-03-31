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

class CollectionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \JoliCode\Nara\Api\Model\Collection::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \JoliCode\Nara\Api\Model\Collection::class === \get_class($data);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \JoliCode\Nara\Api\Model\Collection();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('collectionIdentifier', $data) && null !== $data['collectionIdentifier']) {
            $object->setCollectionIdentifier($data['collectionIdentifier']);
            unset($data['collectionIdentifier']);
        } elseif (\array_key_exists('collectionIdentifier', $data) && null === $data['collectionIdentifier']) {
            $object->setCollectionIdentifier(null);
        }
        if (\array_key_exists('coverageEndDate', $data) && null !== $data['coverageEndDate']) {
            $object->setCoverageEndDate($data['coverageEndDate']);
            unset($data['coverageEndDate']);
        } elseif (\array_key_exists('coverageEndDate', $data) && null === $data['coverageEndDate']) {
            $object->setCoverageEndDate(null);
        }
        if (\array_key_exists('coverageStartDate', $data) && null !== $data['coverageStartDate']) {
            $object->setCoverageStartDate($data['coverageStartDate']);
            unset($data['coverageStartDate']);
        } elseif (\array_key_exists('coverageStartDate', $data) && null === $data['coverageStartDate']) {
            $object->setCoverageStartDate(null);
        }
        if (\array_key_exists('dataControlGroup', $data) && null !== $data['dataControlGroup']) {
            $object->setDataControlGroup($data['dataControlGroup']);
            unset($data['dataControlGroup']);
        } elseif (\array_key_exists('dataControlGroup', $data) && null === $data['dataControlGroup']) {
            $object->setDataControlGroup(null);
        }
        if (\array_key_exists('dateNote', $data) && null !== $data['dateNote']) {
            $object->setDateNote($data['dateNote']);
            unset($data['dateNote']);
        } elseif (\array_key_exists('dateNote', $data) && null === $data['dateNote']) {
            $object->setDateNote(null);
        }
        if (\array_key_exists('donors', $data) && null !== $data['donors']) {
            $values = [];
            foreach ($data['donors'] as $value) {
                $values[] = $value;
            }
            $object->setDonors($values);
            unset($data['donors']);
        } elseif (\array_key_exists('donors', $data) && null === $data['donors']) {
            $object->setDonors(null);
        }
        if (\array_key_exists('findingAids', $data) && null !== $data['findingAids']) {
            $values_1 = [];
            foreach ($data['findingAids'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setFindingAids($values_1);
            unset($data['findingAids']);
        } elseif (\array_key_exists('findingAids', $data) && null === $data['findingAids']) {
            $object->setFindingAids(null);
        }
        if (\array_key_exists('formerlyContained', $data) && null !== $data['formerlyContained']) {
            $values_2 = [];
            foreach ($data['formerlyContained'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setFormerlyContained($values_2);
            unset($data['formerlyContained']);
        } elseif (\array_key_exists('formerlyContained', $data) && null === $data['formerlyContained']) {
            $object->setFormerlyContained(null);
        }
        if (\array_key_exists('inclusiveEndDate', $data) && null !== $data['inclusiveEndDate']) {
            $object->setInclusiveEndDate($data['inclusiveEndDate']);
            unset($data['inclusiveEndDate']);
        } elseif (\array_key_exists('inclusiveEndDate', $data) && null === $data['inclusiveEndDate']) {
            $object->setInclusiveEndDate(null);
        }
        if (\array_key_exists('inclusiveStartDate', $data) && null !== $data['inclusiveStartDate']) {
            $object->setInclusiveStartDate($data['inclusiveStartDate']);
            unset($data['inclusiveStartDate']);
        } elseif (\array_key_exists('inclusiveStartDate', $data) && null === $data['inclusiveStartDate']) {
            $object->setInclusiveStartDate(null);
        }
        if (\array_key_exists('levelOfDescription', $data) && null !== $data['levelOfDescription']) {
            $object->setLevelOfDescription($data['levelOfDescription']);
            unset($data['levelOfDescription']);
        } elseif (\array_key_exists('levelOfDescription', $data) && null === $data['levelOfDescription']) {
            $object->setLevelOfDescription(null);
        }
        if (\array_key_exists('naId', $data) && null !== $data['naId']) {
            $object->setNaId($data['naId']);
            unset($data['naId']);
        } elseif (\array_key_exists('naId', $data) && null === $data['naId']) {
            $object->setNaId(null);
        }
        if (\array_key_exists('recordType', $data) && null !== $data['recordType']) {
            $object->setRecordType($data['recordType']);
            unset($data['recordType']);
        } elseif (\array_key_exists('recordType', $data) && null === $data['recordType']) {
            $object->setRecordType(null);
        }
        if (\array_key_exists('referenceUnits', $data) && null !== $data['referenceUnits']) {
            $values_3 = [];
            foreach ($data['referenceUnits'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->setReferenceUnits($values_3);
            unset($data['referenceUnits']);
        } elseif (\array_key_exists('referenceUnits', $data) && null === $data['referenceUnits']) {
            $object->setReferenceUnits(null);
        }
        if (\array_key_exists('scopeAndContentNote', $data) && null !== $data['scopeAndContentNote']) {
            $object->setScopeAndContentNote($data['scopeAndContentNote']);
            unset($data['scopeAndContentNote']);
        } elseif (\array_key_exists('scopeAndContentNote', $data) && null === $data['scopeAndContentNote']) {
            $object->setScopeAndContentNote(null);
        }
        if (\array_key_exists('seriesCount', $data) && null !== $data['seriesCount']) {
            $object->setSeriesCount($data['seriesCount']);
            unset($data['seriesCount']);
        } elseif (\array_key_exists('seriesCount', $data) && null === $data['seriesCount']) {
            $object->setSeriesCount(null);
        }
        if (\array_key_exists('title', $data) && null !== $data['title']) {
            $object->setTitle($data['title']);
            unset($data['title']);
        } elseif (\array_key_exists('title', $data) && null === $data['title']) {
            $object->setTitle(null);
        }
        if (\array_key_exists('variantControlNumbers', $data) && null !== $data['variantControlNumbers']) {
            $values_4 = [];
            foreach ($data['variantControlNumbers'] as $value_4) {
                $values_4[] = $value_4;
            }
            $object->setVariantControlNumbers($values_4);
            unset($data['variantControlNumbers']);
        } elseif (\array_key_exists('variantControlNumbers', $data) && null === $data['variantControlNumbers']) {
            $object->setVariantControlNumbers(null);
        }
        foreach ($data as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_5;
            }
        }

        return $object;
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $dataArray['collectionIdentifier'] = $data->getCollectionIdentifier();
        if ($data->isInitialized('coverageEndDate') && null !== $data->getCoverageEndDate()) {
            $dataArray['coverageEndDate'] = $data->getCoverageEndDate();
        }
        if ($data->isInitialized('coverageStartDate') && null !== $data->getCoverageStartDate()) {
            $dataArray['coverageStartDate'] = $data->getCoverageStartDate();
        }
        if ($data->isInitialized('dataControlGroup') && null !== $data->getDataControlGroup()) {
            $dataArray['dataControlGroup'] = $data->getDataControlGroup();
        }
        if ($data->isInitialized('dateNote') && null !== $data->getDateNote()) {
            $dataArray['dateNote'] = $data->getDateNote();
        }
        if ($data->isInitialized('donors') && null !== $data->getDonors()) {
            $values = [];
            foreach ($data->getDonors() as $value) {
                $values[] = $value;
            }
            $dataArray['donors'] = $values;
        }
        if ($data->isInitialized('findingAids') && null !== $data->getFindingAids()) {
            $values_1 = [];
            foreach ($data->getFindingAids() as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['findingAids'] = $values_1;
        }
        if ($data->isInitialized('formerlyContained') && null !== $data->getFormerlyContained()) {
            $values_2 = [];
            foreach ($data->getFormerlyContained() as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['formerlyContained'] = $values_2;
        }
        $dataArray['inclusiveEndDate'] = $data->getInclusiveEndDate();
        $dataArray['inclusiveStartDate'] = $data->getInclusiveStartDate();
        $dataArray['levelOfDescription'] = $data->getLevelOfDescription();
        $dataArray['naId'] = $data->getNaId();
        $dataArray['recordType'] = $data->getRecordType();
        if ($data->isInitialized('referenceUnits') && null !== $data->getReferenceUnits()) {
            $values_3 = [];
            foreach ($data->getReferenceUnits() as $value_3) {
                $values_3[] = $value_3;
            }
            $dataArray['referenceUnits'] = $values_3;
        }
        if ($data->isInitialized('scopeAndContentNote') && null !== $data->getScopeAndContentNote()) {
            $dataArray['scopeAndContentNote'] = $data->getScopeAndContentNote();
        }
        if ($data->isInitialized('seriesCount') && null !== $data->getSeriesCount()) {
            $dataArray['seriesCount'] = $data->getSeriesCount();
        }
        $dataArray['title'] = $data->getTitle();
        if ($data->isInitialized('variantControlNumbers') && null !== $data->getVariantControlNumbers()) {
            $values_4 = [];
            foreach ($data->getVariantControlNumbers() as $value_4) {
                $values_4[] = $value_4;
            }
            $dataArray['variantControlNumbers'] = $values_4;
        }
        foreach ($data as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_5;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\JoliCode\Nara\Api\Model\Collection::class => false];
    }
}
