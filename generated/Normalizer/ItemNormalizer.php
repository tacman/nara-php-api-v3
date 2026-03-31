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

class ItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \JoliCode\Nara\Api\Model\Item::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \JoliCode\Nara\Api\Model\Item::class === \get_class($data);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \JoliCode\Nara\Api\Model\Item();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('audiovisual', $data) && \is_int($data['audiovisual'])) {
            $data['audiovisual'] = (bool) $data['audiovisual'];
        }
        if (\array_key_exists('physicalOccurrences', $data) && null !== $data['physicalOccurrences']) {
            $values = [];
            foreach ($data['physicalOccurrences'] as $value) {
                $values[] = $value;
            }
            $object->setPhysicalOccurrences($values);
            unset($data['physicalOccurrences']);
        } elseif (\array_key_exists('physicalOccurrences', $data) && null === $data['physicalOccurrences']) {
            $object->setPhysicalOccurrences(null);
        }
        if (\array_key_exists('accessionNumber', $data) && null !== $data['accessionNumber']) {
            $object->setAccessionNumber($data['accessionNumber']);
            unset($data['accessionNumber']);
        } elseif (\array_key_exists('accessionNumber', $data) && null === $data['accessionNumber']) {
            $object->setAccessionNumber(null);
        }
        if (\array_key_exists('accessRestriction', $data) && null !== $data['accessRestriction']) {
            $object->setAccessRestriction($data['accessRestriction']);
            unset($data['accessRestriction']);
        } elseif (\array_key_exists('accessRestriction', $data) && null === $data['accessRestriction']) {
            $object->setAccessRestriction(null);
        }
        if (\array_key_exists('ancestors', $data) && null !== $data['ancestors']) {
            $values_1 = [];
            foreach ($data['ancestors'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->setAncestors($values_1);
            unset($data['ancestors']);
        } elseif (\array_key_exists('ancestors', $data) && null === $data['ancestors']) {
            $object->setAncestors(null);
        }
        if (\array_key_exists('audiovisual', $data) && null !== $data['audiovisual']) {
            $object->setAudiovisual($data['audiovisual']);
            unset($data['audiovisual']);
        } elseif (\array_key_exists('audiovisual', $data) && null === $data['audiovisual']) {
            $object->setAudiovisual(null);
        }
        if (\array_key_exists('beginCongress', $data) && null !== $data['beginCongress']) {
            $object->setBeginCongress($data['beginCongress']);
            unset($data['beginCongress']);
        } elseif (\array_key_exists('beginCongress', $data) && null === $data['beginCongress']) {
            $object->setBeginCongress(null);
        }
        if (\array_key_exists('contributors', $data) && null !== $data['contributors']) {
            $values_2 = [];
            foreach ($data['contributors'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->setContributors($values_2);
            unset($data['contributors']);
        } elseif (\array_key_exists('contributors', $data) && null === $data['contributors']) {
            $object->setContributors(null);
        }
        if (\array_key_exists('copyrightDates', $data) && null !== $data['copyrightDates']) {
            $values_3 = [];
            foreach ($data['copyrightDates'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->setCopyrightDates($values_3);
            unset($data['copyrightDates']);
        } elseif (\array_key_exists('copyrightDates', $data) && null === $data['copyrightDates']) {
            $object->setCopyrightDates(null);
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
        if (\array_key_exists('custodialHistoryNote', $data) && null !== $data['custodialHistoryNote']) {
            $object->setCustodialHistoryNote($data['custodialHistoryNote']);
            unset($data['custodialHistoryNote']);
        } elseif (\array_key_exists('custodialHistoryNote', $data) && null === $data['custodialHistoryNote']) {
            $object->setCustodialHistoryNote(null);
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
        if (\array_key_exists('levelOfDescription', $data) && null !== $data['levelOfDescription']) {
            $object->setLevelOfDescription($data['levelOfDescription']);
            unset($data['levelOfDescription']);
        } elseif (\array_key_exists('levelOfDescription', $data) && null === $data['levelOfDescription']) {
            $object->setLevelOfDescription(null);
        }
        if (\array_key_exists('digitalObjects', $data) && null !== $data['digitalObjects']) {
            $values_4 = [];
            foreach ($data['digitalObjects'] as $value_4) {
                $values_4[] = $value_4;
            }
            $object->setDigitalObjects($values_4);
            unset($data['digitalObjects']);
        } elseif (\array_key_exists('digitalObjects', $data) && null === $data['digitalObjects']) {
            $object->setDigitalObjects(null);
        }
        if (\array_key_exists('endCongress', $data) && null !== $data['endCongress']) {
            $object->setEndCongress($data['endCongress']);
            unset($data['endCongress']);
        } elseif (\array_key_exists('endCongress', $data) && null === $data['endCongress']) {
            $object->setEndCongress(null);
        }
        if (\array_key_exists('generalNotes', $data) && null !== $data['generalNotes']) {
            $values_5 = [];
            foreach ($data['generalNotes'] as $value_5) {
                $values_5[] = $value_5;
            }
            $object->setGeneralNotes($values_5);
            unset($data['generalNotes']);
        } elseif (\array_key_exists('generalNotes', $data) && null === $data['generalNotes']) {
            $object->setGeneralNotes(null);
        }
        if (\array_key_exists('generalRecordsTypes', $data) && null !== $data['generalRecordsTypes']) {
            $values_6 = [];
            foreach ($data['generalRecordsTypes'] as $value_6) {
                $values_6[] = $value_6;
            }
            $object->setGeneralRecordsTypes($values_6);
            unset($data['generalRecordsTypes']);
        } elseif (\array_key_exists('generalRecordsTypes', $data) && null === $data['generalRecordsTypes']) {
            $object->setGeneralRecordsTypes(null);
        }
        if (\array_key_exists('internalTransferNumbers', $data) && null !== $data['internalTransferNumbers']) {
            $values_7 = [];
            foreach ($data['internalTransferNumbers'] as $value_7) {
                $values_7[] = $value_7;
            }
            $object->setInternalTransferNumbers($values_7);
            unset($data['internalTransferNumbers']);
        } elseif (\array_key_exists('internalTransferNumbers', $data) && null === $data['internalTransferNumbers']) {
            $object->setInternalTransferNumbers(null);
        }
        if (\array_key_exists('languages', $data) && null !== $data['languages']) {
            $values_8 = [];
            foreach ($data['languages'] as $value_8) {
                $values_8[] = $value_8;
            }
            $object->setLanguages($values_8);
            unset($data['languages']);
        } elseif (\array_key_exists('languages', $data) && null === $data['languages']) {
            $object->setLanguages(null);
        }
        if (\array_key_exists('localIdentifier', $data) && null !== $data['localIdentifier']) {
            $object->setLocalIdentifier($data['localIdentifier']);
            unset($data['localIdentifier']);
        } elseif (\array_key_exists('localIdentifier', $data) && null === $data['localIdentifier']) {
            $object->setLocalIdentifier(null);
        }
        if (\array_key_exists('microformPublications', $data) && null !== $data['microformPublications']) {
            $values_9 = [];
            foreach ($data['microformPublications'] as $value_9) {
                $values_9[] = $value_9;
            }
            $object->setMicroformPublications($values_9);
            unset($data['microformPublications']);
        } elseif (\array_key_exists('microformPublications', $data) && null === $data['microformPublications']) {
            $object->setMicroformPublications(null);
        }
        if (\array_key_exists('naId', $data) && null !== $data['naId']) {
            $object->setNaId($data['naId']);
            unset($data['naId']);
        } elseif (\array_key_exists('naId', $data) && null === $data['naId']) {
            $object->setNaId(null);
        }
        if (\array_key_exists('onlineResources', $data) && null !== $data['onlineResources']) {
            $values_10 = [];
            foreach ($data['onlineResources'] as $value_10) {
                $values_10[] = $value_10;
            }
            $object->setOnlineResources($values_10);
            unset($data['onlineResources']);
        } elseif (\array_key_exists('onlineResources', $data) && null === $data['onlineResources']) {
            $object->setOnlineResources(null);
        }
        if (\array_key_exists('otherTitles', $data) && null !== $data['otherTitles']) {
            $values_11 = [];
            foreach ($data['otherTitles'] as $value_11) {
                $values_11[] = $value_11;
            }
            $object->setOtherTitles($values_11);
            unset($data['otherTitles']);
        } elseif (\array_key_exists('otherTitles', $data) && null === $data['otherTitles']) {
            $object->setOtherTitles(null);
        }
        if (\array_key_exists('partyDesignation', $data) && null !== $data['partyDesignation']) {
            $object->setPartyDesignation($data['partyDesignation']);
            unset($data['partyDesignation']);
        } elseif (\array_key_exists('partyDesignation', $data) && null === $data['partyDesignation']) {
            $object->setPartyDesignation(null);
        }
        if (\array_key_exists('productionDates', $data) && null !== $data['productionDates']) {
            $values_12 = [];
            foreach ($data['productionDates'] as $value_12) {
                $values_12[] = $value_12;
            }
            $object->setProductionDates($values_12);
            unset($data['productionDates']);
        } elseif (\array_key_exists('productionDates', $data) && null === $data['productionDates']) {
            $object->setProductionDates(null);
        }
        if (\array_key_exists('recordsCenterTransferNumbers', $data) && null !== $data['recordsCenterTransferNumbers']) {
            $values_13 = [];
            foreach ($data['recordsCenterTransferNumbers'] as $value_13) {
                $values_13[] = $value_13;
            }
            $object->setRecordsCenterTransferNumbers($values_13);
            unset($data['recordsCenterTransferNumbers']);
        } elseif (\array_key_exists('recordsCenterTransferNumbers', $data) && null === $data['recordsCenterTransferNumbers']) {
            $object->setRecordsCenterTransferNumbers(null);
        }
        if (\array_key_exists('recordType', $data) && null !== $data['recordType']) {
            $object->setRecordType($data['recordType']);
            unset($data['recordType']);
        } elseif (\array_key_exists('recordType', $data) && null === $data['recordType']) {
            $object->setRecordType(null);
        }
        if (\array_key_exists('scaleNote', $data) && null !== $data['scaleNote']) {
            $object->setScaleNote($data['scaleNote']);
            unset($data['scaleNote']);
        } elseif (\array_key_exists('scaleNote', $data) && null === $data['scaleNote']) {
            $object->setScaleNote(null);
        }
        if (\array_key_exists('scopeAndContentNote', $data) && null !== $data['scopeAndContentNote']) {
            $object->setScopeAndContentNote($data['scopeAndContentNote']);
            unset($data['scopeAndContentNote']);
        } elseif (\array_key_exists('scopeAndContentNote', $data) && null === $data['scopeAndContentNote']) {
            $object->setScopeAndContentNote(null);
        }
        if (\array_key_exists('subjects', $data) && null !== $data['subjects']) {
            $values_14 = [];
            foreach ($data['subjects'] as $value_14) {
                $values_14[] = $value_14;
            }
            $object->setSubjects($values_14);
            unset($data['subjects']);
        } elseif (\array_key_exists('subjects', $data) && null === $data['subjects']) {
            $object->setSubjects(null);
        }
        if (\array_key_exists('subtitle', $data) && null !== $data['subtitle']) {
            $object->setSubtitle($data['subtitle']);
            unset($data['subtitle']);
        } elseif (\array_key_exists('subtitle', $data) && null === $data['subtitle']) {
            $object->setSubtitle(null);
        }
        if (\array_key_exists('title', $data) && null !== $data['title']) {
            $object->setTitle($data['title']);
            unset($data['title']);
        } elseif (\array_key_exists('title', $data) && null === $data['title']) {
            $object->setTitle(null);
        }
        if (\array_key_exists('transferNote', $data) && null !== $data['transferNote']) {
            $object->setTransferNote($data['transferNote']);
            unset($data['transferNote']);
        } elseif (\array_key_exists('transferNote', $data) && null === $data['transferNote']) {
            $object->setTransferNote(null);
        }
        if (\array_key_exists('useRestriction', $data) && null !== $data['useRestriction']) {
            $object->setUseRestriction($data['useRestriction']);
            unset($data['useRestriction']);
        } elseif (\array_key_exists('useRestriction', $data) && null === $data['useRestriction']) {
            $object->setUseRestriction(null);
        }
        if (\array_key_exists('variantControlNumbers', $data) && null !== $data['variantControlNumbers']) {
            $values_15 = [];
            foreach ($data['variantControlNumbers'] as $value_15) {
                $values_15[] = $value_15;
            }
            $object->setVariantControlNumbers($values_15);
            unset($data['variantControlNumbers']);
        } elseif (\array_key_exists('variantControlNumbers', $data) && null === $data['variantControlNumbers']) {
            $object->setVariantControlNumbers(null);
        }
        foreach ($data as $key => $value_16) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_16;
            }
        }

        return $object;
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $values = [];
        foreach ($data->getPhysicalOccurrences() as $value) {
            $values[] = $value;
        }
        $dataArray['physicalOccurrences'] = $values;
        if ($data->isInitialized('accessionNumber') && null !== $data->getAccessionNumber()) {
            $dataArray['accessionNumber'] = $data->getAccessionNumber();
        }
        if ($data->isInitialized('accessRestriction') && null !== $data->getAccessRestriction()) {
            $dataArray['accessRestriction'] = $data->getAccessRestriction();
        }
        if ($data->isInitialized('ancestors') && null !== $data->getAncestors()) {
            $values_1 = [];
            foreach ($data->getAncestors() as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['ancestors'] = $values_1;
        }
        if ($data->isInitialized('audiovisual') && null !== $data->getAudiovisual()) {
            $dataArray['audiovisual'] = $data->getAudiovisual();
        }
        if ($data->isInitialized('beginCongress') && null !== $data->getBeginCongress()) {
            $dataArray['beginCongress'] = $data->getBeginCongress();
        }
        if ($data->isInitialized('contributors') && null !== $data->getContributors()) {
            $values_2 = [];
            foreach ($data->getContributors() as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['contributors'] = $values_2;
        }
        if ($data->isInitialized('copyrightDates') && null !== $data->getCopyrightDates()) {
            $values_3 = [];
            foreach ($data->getCopyrightDates() as $value_3) {
                $values_3[] = $value_3;
            }
            $dataArray['copyrightDates'] = $values_3;
        }
        if ($data->isInitialized('coverageEndDate') && null !== $data->getCoverageEndDate()) {
            $dataArray['coverageEndDate'] = $data->getCoverageEndDate();
        }
        if ($data->isInitialized('coverageStartDate') && null !== $data->getCoverageStartDate()) {
            $dataArray['coverageStartDate'] = $data->getCoverageStartDate();
        }
        if ($data->isInitialized('custodialHistoryNote') && null !== $data->getCustodialHistoryNote()) {
            $dataArray['custodialHistoryNote'] = $data->getCustodialHistoryNote();
        }
        if ($data->isInitialized('dataControlGroup') && null !== $data->getDataControlGroup()) {
            $dataArray['dataControlGroup'] = $data->getDataControlGroup();
        }
        if ($data->isInitialized('dateNote') && null !== $data->getDateNote()) {
            $dataArray['dateNote'] = $data->getDateNote();
        }
        if ($data->isInitialized('levelOfDescription') && null !== $data->getLevelOfDescription()) {
            $dataArray['levelOfDescription'] = $data->getLevelOfDescription();
        }
        if ($data->isInitialized('digitalObjects') && null !== $data->getDigitalObjects()) {
            $values_4 = [];
            foreach ($data->getDigitalObjects() as $value_4) {
                $values_4[] = $value_4;
            }
            $dataArray['digitalObjects'] = $values_4;
        }
        if ($data->isInitialized('endCongress') && null !== $data->getEndCongress()) {
            $dataArray['endCongress'] = $data->getEndCongress();
        }
        if ($data->isInitialized('generalNotes') && null !== $data->getGeneralNotes()) {
            $values_5 = [];
            foreach ($data->getGeneralNotes() as $value_5) {
                $values_5[] = $value_5;
            }
            $dataArray['generalNotes'] = $values_5;
        }
        if ($data->isInitialized('generalRecordsTypes') && null !== $data->getGeneralRecordsTypes()) {
            $values_6 = [];
            foreach ($data->getGeneralRecordsTypes() as $value_6) {
                $values_6[] = $value_6;
            }
            $dataArray['generalRecordsTypes'] = $values_6;
        }
        if ($data->isInitialized('internalTransferNumbers') && null !== $data->getInternalTransferNumbers()) {
            $values_7 = [];
            foreach ($data->getInternalTransferNumbers() as $value_7) {
                $values_7[] = $value_7;
            }
            $dataArray['internalTransferNumbers'] = $values_7;
        }
        if ($data->isInitialized('languages') && null !== $data->getLanguages()) {
            $values_8 = [];
            foreach ($data->getLanguages() as $value_8) {
                $values_8[] = $value_8;
            }
            $dataArray['languages'] = $values_8;
        }
        if ($data->isInitialized('localIdentifier') && null !== $data->getLocalIdentifier()) {
            $dataArray['localIdentifier'] = $data->getLocalIdentifier();
        }
        if ($data->isInitialized('microformPublications') && null !== $data->getMicroformPublications()) {
            $values_9 = [];
            foreach ($data->getMicroformPublications() as $value_9) {
                $values_9[] = $value_9;
            }
            $dataArray['microformPublications'] = $values_9;
        }
        if ($data->isInitialized('naId') && null !== $data->getNaId()) {
            $dataArray['naId'] = $data->getNaId();
        }
        if ($data->isInitialized('onlineResources') && null !== $data->getOnlineResources()) {
            $values_10 = [];
            foreach ($data->getOnlineResources() as $value_10) {
                $values_10[] = $value_10;
            }
            $dataArray['onlineResources'] = $values_10;
        }
        if ($data->isInitialized('otherTitles') && null !== $data->getOtherTitles()) {
            $values_11 = [];
            foreach ($data->getOtherTitles() as $value_11) {
                $values_11[] = $value_11;
            }
            $dataArray['otherTitles'] = $values_11;
        }
        if ($data->isInitialized('partyDesignation') && null !== $data->getPartyDesignation()) {
            $dataArray['partyDesignation'] = $data->getPartyDesignation();
        }
        if ($data->isInitialized('productionDates') && null !== $data->getProductionDates()) {
            $values_12 = [];
            foreach ($data->getProductionDates() as $value_12) {
                $values_12[] = $value_12;
            }
            $dataArray['productionDates'] = $values_12;
        }
        if ($data->isInitialized('recordsCenterTransferNumbers') && null !== $data->getRecordsCenterTransferNumbers()) {
            $values_13 = [];
            foreach ($data->getRecordsCenterTransferNumbers() as $value_13) {
                $values_13[] = $value_13;
            }
            $dataArray['recordsCenterTransferNumbers'] = $values_13;
        }
        if ($data->isInitialized('recordType') && null !== $data->getRecordType()) {
            $dataArray['recordType'] = $data->getRecordType();
        }
        if ($data->isInitialized('scaleNote') && null !== $data->getScaleNote()) {
            $dataArray['scaleNote'] = $data->getScaleNote();
        }
        if ($data->isInitialized('scopeAndContentNote') && null !== $data->getScopeAndContentNote()) {
            $dataArray['scopeAndContentNote'] = $data->getScopeAndContentNote();
        }
        if ($data->isInitialized('subjects') && null !== $data->getSubjects()) {
            $values_14 = [];
            foreach ($data->getSubjects() as $value_14) {
                $values_14[] = $value_14;
            }
            $dataArray['subjects'] = $values_14;
        }
        if ($data->isInitialized('subtitle') && null !== $data->getSubtitle()) {
            $dataArray['subtitle'] = $data->getSubtitle();
        }
        if ($data->isInitialized('title') && null !== $data->getTitle()) {
            $dataArray['title'] = $data->getTitle();
        }
        if ($data->isInitialized('transferNote') && null !== $data->getTransferNote()) {
            $dataArray['transferNote'] = $data->getTransferNote();
        }
        if ($data->isInitialized('useRestriction') && null !== $data->getUseRestriction()) {
            $dataArray['useRestriction'] = $data->getUseRestriction();
        }
        if ($data->isInitialized('variantControlNumbers') && null !== $data->getVariantControlNumbers()) {
            $values_15 = [];
            foreach ($data->getVariantControlNumbers() as $value_15) {
                $values_15[] = $value_15;
            }
            $dataArray['variantControlNumbers'] = $values_15;
        }
        foreach ($data as $key => $value_16) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_16;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\JoliCode\Nara\Api\Model\Item::class => false];
    }
}
