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

class SeriesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \JoliCode\Nara\Api\Model\Series::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \JoliCode\Nara\Api\Model\Series::class === \get_class($data);
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \JoliCode\Nara\Api\Model\Series();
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
        if (\array_key_exists('accessionNumbers', $data) && null !== $data['accessionNumbers']) {
            $values = [];
            foreach ($data['accessionNumbers'] as $value) {
                $values[] = $value;
            }
            $object->setAccessionNumbers($values);
            unset($data['accessionNumbers']);
        } elseif (\array_key_exists('accessionNumbers', $data) && null === $data['accessionNumbers']) {
            $object->setAccessionNumbers(null);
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
        if (\array_key_exists('arrangement', $data) && null !== $data['arrangement']) {
            $object->setArrangement($data['arrangement']);
            unset($data['arrangement']);
        } elseif (\array_key_exists('arrangement', $data) && null === $data['arrangement']) {
            $object->setArrangement(null);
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
        if (\array_key_exists('creators', $data) && null !== $data['creators']) {
            $values_3 = [];
            foreach ($data['creators'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->setCreators($values_3);
            unset($data['creators']);
        } elseif (\array_key_exists('creators', $data) && null === $data['creators']) {
            $object->setCreators(null);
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
        if (\array_key_exists('dispositionAuthorityNumbers', $data) && null !== $data['dispositionAuthorityNumbers']) {
            $values_4 = [];
            foreach ($data['dispositionAuthorityNumbers'] as $value_4) {
                $values_4[] = $value_4;
            }
            $object->setDispositionAuthorityNumbers($values_4);
            unset($data['dispositionAuthorityNumbers']);
        } elseif (\array_key_exists('dispositionAuthorityNumbers', $data) && null === $data['dispositionAuthorityNumbers']) {
            $object->setDispositionAuthorityNumbers(null);
        }
        if (\array_key_exists('editStatus', $data) && null !== $data['editStatus']) {
            $object->setEditStatus($data['editStatus']);
            unset($data['editStatus']);
        } elseif (\array_key_exists('editStatus', $data) && null === $data['editStatus']) {
            $object->setEditStatus(null);
        }
        if (\array_key_exists('endCongress', $data) && null !== $data['endCongress']) {
            $object->setEndCongress($data['endCongress']);
            unset($data['endCongress']);
        } elseif (\array_key_exists('endCongress', $data) && null === $data['endCongress']) {
            $object->setEndCongress(null);
        }
        if (\array_key_exists('fileUnitCount', $data) && null !== $data['fileUnitCount']) {
            $object->setFileUnitCount($data['fileUnitCount']);
            unset($data['fileUnitCount']);
        } elseif (\array_key_exists('fileUnitCount', $data) && null === $data['fileUnitCount']) {
            $object->setFileUnitCount(null);
        }
        if (\array_key_exists('findingAids', $data) && null !== $data['findingAids']) {
            $values_5 = [];
            foreach ($data['findingAids'] as $value_5) {
                $values_5[] = $value_5;
            }
            $object->setFindingAids($values_5);
            unset($data['findingAids']);
        } elseif (\array_key_exists('findingAids', $data) && null === $data['findingAids']) {
            $object->setFindingAids(null);
        }
        if (\array_key_exists('formerlyContainedBy', $data) && null !== $data['formerlyContainedBy']) {
            $values_6 = [];
            foreach ($data['formerlyContainedBy'] as $value_6) {
                $values_6[] = $value_6;
            }
            $object->setFormerlyContainedBy($values_6);
            unset($data['formerlyContainedBy']);
        } elseif (\array_key_exists('formerlyContainedBy', $data) && null === $data['formerlyContainedBy']) {
            $object->setFormerlyContainedBy(null);
        }
        if (\array_key_exists('formerAncestors', $data) && null !== $data['formerAncestors']) {
            $values_7 = [];
            foreach ($data['formerAncestors'] as $value_7) {
                $values_7[] = $value_7;
            }
            $object->setFormerAncestors($values_7);
            unset($data['formerAncestors']);
        } elseif (\array_key_exists('formerAncestors', $data) && null === $data['formerAncestors']) {
            $object->setFormerAncestors(null);
        }
        if (\array_key_exists('functionAndUse', $data) && null !== $data['functionAndUse']) {
            $object->setFunctionAndUse($data['functionAndUse']);
            unset($data['functionAndUse']);
        } elseif (\array_key_exists('functionAndUse', $data) && null === $data['functionAndUse']) {
            $object->setFunctionAndUse(null);
        }
        if (\array_key_exists('generalNotes', $data) && null !== $data['generalNotes']) {
            $values_8 = [];
            foreach ($data['generalNotes'] as $value_8) {
                $values_8[] = $value_8;
            }
            $object->setGeneralNotes($values_8);
            unset($data['generalNotes']);
        } elseif (\array_key_exists('generalNotes', $data) && null === $data['generalNotes']) {
            $object->setGeneralNotes(null);
        }
        if (\array_key_exists('generalRecordTypes', $data) && null !== $data['generalRecordTypes']) {
            $values_9 = [];
            foreach ($data['generalRecordTypes'] as $value_9) {
                $values_9[] = $value_9;
            }
            $object->setGeneralRecordTypes($values_9);
            unset($data['generalRecordTypes']);
        } elseif (\array_key_exists('generalRecordTypes', $data) && null === $data['generalRecordTypes']) {
            $object->setGeneralRecordTypes(null);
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
        if (\array_key_exists('internalTransferNumbers', $data) && null !== $data['internalTransferNumbers']) {
            $values_10 = [];
            foreach ($data['internalTransferNumbers'] as $value_10) {
                $values_10[] = $value_10;
            }
            $object->setInternalTransferNumbers($values_10);
            unset($data['internalTransferNumbers']);
        } elseif (\array_key_exists('internalTransferNumbers', $data) && null === $data['internalTransferNumbers']) {
            $object->setInternalTransferNumbers(null);
        }
        if (\array_key_exists('itemCount', $data) && null !== $data['itemCount']) {
            $object->setItemCount($data['itemCount']);
            unset($data['itemCount']);
        } elseif (\array_key_exists('itemCount', $data) && null === $data['itemCount']) {
            $object->setItemCount(null);
        }
        if (\array_key_exists('languages', $data) && null !== $data['languages']) {
            $values_11 = [];
            foreach ($data['languages'] as $value_11) {
                $values_11[] = $value_11;
            }
            $object->setLanguages($values_11);
            unset($data['languages']);
        } elseif (\array_key_exists('languages', $data) && null === $data['languages']) {
            $object->setLanguages(null);
        }
        if (\array_key_exists('levelOfDescription', $data) && null !== $data['levelOfDescription']) {
            $object->setLevelOfDescription($data['levelOfDescription']);
            unset($data['levelOfDescription']);
        } elseif (\array_key_exists('levelOfDescription', $data) && null === $data['levelOfDescription']) {
            $object->setLevelOfDescription(null);
        }
        if (\array_key_exists('localIdentifier', $data) && null !== $data['localIdentifier']) {
            $object->setLocalIdentifier($data['localIdentifier']);
            unset($data['localIdentifier']);
        } elseif (\array_key_exists('localIdentifier', $data) && null === $data['localIdentifier']) {
            $object->setLocalIdentifier(null);
        }
        if (\array_key_exists('microformPublications', $data) && null !== $data['microformPublications']) {
            $values_12 = [];
            foreach ($data['microformPublications'] as $value_12) {
                $values_12[] = $value_12;
            }
            $object->setMicroformPublications($values_12);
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
        if (\array_key_exists('numberingNote', $data) && null !== $data['numberingNote']) {
            $object->setNumberingNote($data['numberingNote']);
            unset($data['numberingNote']);
        } elseif (\array_key_exists('numberingNote', $data) && null === $data['numberingNote']) {
            $object->setNumberingNote(null);
        }
        if (\array_key_exists('onlineResources', $data) && null !== $data['onlineResources']) {
            $values_13 = [];
            foreach ($data['onlineResources'] as $value_13) {
                $values_13[] = $value_13;
            }
            $object->setOnlineResources($values_13);
            unset($data['onlineResources']);
        } elseif (\array_key_exists('onlineResources', $data) && null === $data['onlineResources']) {
            $object->setOnlineResources(null);
        }
        if (\array_key_exists('otherTitles', $data) && null !== $data['otherTitles']) {
            $values_14 = [];
            foreach ($data['otherTitles'] as $value_14) {
                $values_14[] = $value_14;
            }
            $object->setOtherTitles($values_14);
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
        if (\array_key_exists('pyhsicalOccurrences', $data) && null !== $data['pyhsicalOccurrences']) {
            $values_15 = [];
            foreach ($data['pyhsicalOccurrences'] as $value_15) {
                $values_15[] = $value_15;
            }
            $object->setPyhsicalOccurrences($values_15);
            unset($data['pyhsicalOccurrences']);
        } elseif (\array_key_exists('pyhsicalOccurrences', $data) && null === $data['pyhsicalOccurrences']) {
            $object->setPyhsicalOccurrences(null);
        }
        if (\array_key_exists('recordsCenterTransferNumbers', $data) && null !== $data['recordsCenterTransferNumbers']) {
            $values_16 = [];
            foreach ($data['recordsCenterTransferNumbers'] as $value_16) {
                $values_16[] = $value_16;
            }
            $object->setRecordsCenterTransferNumbers($values_16);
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
        if (\array_key_exists('soundType', $data) && null !== $data['soundType']) {
            $object->setSoundType($data['soundType']);
            unset($data['soundType']);
        } elseif (\array_key_exists('soundType', $data) && null === $data['soundType']) {
            $object->setSoundType(null);
        }
        if (\array_key_exists('subjects', $data) && null !== $data['subjects']) {
            $values_17 = [];
            foreach ($data['subjects'] as $value_17) {
                $values_17[] = $value_17;
            }
            $object->setSubjects($values_17);
            unset($data['subjects']);
        } elseif (\array_key_exists('subjects', $data) && null === $data['subjects']) {
            $object->setSubjects(null);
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
            $values_18 = [];
            foreach ($data['variantControlNumbers'] as $value_18) {
                $values_18[] = $value_18;
            }
            $object->setVariantControlNumbers($values_18);
            unset($data['variantControlNumbers']);
        } elseif (\array_key_exists('variantControlNumbers', $data) && null === $data['variantControlNumbers']) {
            $object->setVariantControlNumbers(null);
        }
        foreach ($data as $key => $value_19) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_19;
            }
        }

        return $object;
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('accessionNumbers') && null !== $data->getAccessionNumbers()) {
            $values = [];
            foreach ($data->getAccessionNumbers() as $value) {
                $values[] = $value;
            }
            $dataArray['accessionNumbers'] = $values;
        }
        $dataArray['accessRestriction'] = $data->getAccessRestriction();
        $values_1 = [];
        foreach ($data->getAncestors() as $value_1) {
            $values_1[] = $value_1;
        }
        $dataArray['ancestors'] = $values_1;
        if ($data->isInitialized('arrangement') && null !== $data->getArrangement()) {
            $dataArray['arrangement'] = $data->getArrangement();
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
        if ($data->isInitialized('coverageEndDate') && null !== $data->getCoverageEndDate()) {
            $dataArray['coverageEndDate'] = $data->getCoverageEndDate();
        }
        if ($data->isInitialized('coverageStartDate') && null !== $data->getCoverageStartDate()) {
            $dataArray['coverageStartDate'] = $data->getCoverageStartDate();
        }
        $values_3 = [];
        foreach ($data->getCreators() as $value_3) {
            $values_3[] = $value_3;
        }
        $dataArray['creators'] = $values_3;
        if ($data->isInitialized('custodialHistoryNote') && null !== $data->getCustodialHistoryNote()) {
            $dataArray['custodialHistoryNote'] = $data->getCustodialHistoryNote();
        }
        if ($data->isInitialized('dataControlGroup') && null !== $data->getDataControlGroup()) {
            $dataArray['dataControlGroup'] = $data->getDataControlGroup();
        }
        if ($data->isInitialized('dateNote') && null !== $data->getDateNote()) {
            $dataArray['dateNote'] = $data->getDateNote();
        }
        if ($data->isInitialized('dispositionAuthorityNumbers') && null !== $data->getDispositionAuthorityNumbers()) {
            $values_4 = [];
            foreach ($data->getDispositionAuthorityNumbers() as $value_4) {
                $values_4[] = $value_4;
            }
            $dataArray['dispositionAuthorityNumbers'] = $values_4;
        }
        if ($data->isInitialized('editStatus') && null !== $data->getEditStatus()) {
            $dataArray['editStatus'] = $data->getEditStatus();
        }
        if ($data->isInitialized('endCongress') && null !== $data->getEndCongress()) {
            $dataArray['endCongress'] = $data->getEndCongress();
        }
        if ($data->isInitialized('fileUnitCount') && null !== $data->getFileUnitCount()) {
            $dataArray['fileUnitCount'] = $data->getFileUnitCount();
        }
        if ($data->isInitialized('findingAids') && null !== $data->getFindingAids()) {
            $values_5 = [];
            foreach ($data->getFindingAids() as $value_5) {
                $values_5[] = $value_5;
            }
            $dataArray['findingAids'] = $values_5;
        }
        if ($data->isInitialized('formerlyContainedBy') && null !== $data->getFormerlyContainedBy()) {
            $values_6 = [];
            foreach ($data->getFormerlyContainedBy() as $value_6) {
                $values_6[] = $value_6;
            }
            $dataArray['formerlyContainedBy'] = $values_6;
        }
        if ($data->isInitialized('formerAncestors') && null !== $data->getFormerAncestors()) {
            $values_7 = [];
            foreach ($data->getFormerAncestors() as $value_7) {
                $values_7[] = $value_7;
            }
            $dataArray['formerAncestors'] = $values_7;
        }
        if ($data->isInitialized('functionAndUse') && null !== $data->getFunctionAndUse()) {
            $dataArray['functionAndUse'] = $data->getFunctionAndUse();
        }
        if ($data->isInitialized('generalNotes') && null !== $data->getGeneralNotes()) {
            $values_8 = [];
            foreach ($data->getGeneralNotes() as $value_8) {
                $values_8[] = $value_8;
            }
            $dataArray['generalNotes'] = $values_8;
        }
        $values_9 = [];
        foreach ($data->getGeneralRecordTypes() as $value_9) {
            $values_9[] = $value_9;
        }
        $dataArray['generalRecordTypes'] = $values_9;
        if ($data->isInitialized('inclusiveEndDate') && null !== $data->getInclusiveEndDate()) {
            $dataArray['inclusiveEndDate'] = $data->getInclusiveEndDate();
        }
        if ($data->isInitialized('inclusiveStartDate') && null !== $data->getInclusiveStartDate()) {
            $dataArray['inclusiveStartDate'] = $data->getInclusiveStartDate();
        }
        if ($data->isInitialized('internalTransferNumbers') && null !== $data->getInternalTransferNumbers()) {
            $values_10 = [];
            foreach ($data->getInternalTransferNumbers() as $value_10) {
                $values_10[] = $value_10;
            }
            $dataArray['internalTransferNumbers'] = $values_10;
        }
        if ($data->isInitialized('itemCount') && null !== $data->getItemCount()) {
            $dataArray['itemCount'] = $data->getItemCount();
        }
        if ($data->isInitialized('languages') && null !== $data->getLanguages()) {
            $values_11 = [];
            foreach ($data->getLanguages() as $value_11) {
                $values_11[] = $value_11;
            }
            $dataArray['languages'] = $values_11;
        }
        $dataArray['levelOfDescription'] = $data->getLevelOfDescription();
        if ($data->isInitialized('localIdentifier') && null !== $data->getLocalIdentifier()) {
            $dataArray['localIdentifier'] = $data->getLocalIdentifier();
        }
        if ($data->isInitialized('microformPublications') && null !== $data->getMicroformPublications()) {
            $values_12 = [];
            foreach ($data->getMicroformPublications() as $value_12) {
                $values_12[] = $value_12;
            }
            $dataArray['microformPublications'] = $values_12;
        }
        $dataArray['naId'] = $data->getNaId();
        if ($data->isInitialized('numberingNote') && null !== $data->getNumberingNote()) {
            $dataArray['numberingNote'] = $data->getNumberingNote();
        }
        if ($data->isInitialized('onlineResources') && null !== $data->getOnlineResources()) {
            $values_13 = [];
            foreach ($data->getOnlineResources() as $value_13) {
                $values_13[] = $value_13;
            }
            $dataArray['onlineResources'] = $values_13;
        }
        if ($data->isInitialized('otherTitles') && null !== $data->getOtherTitles()) {
            $values_14 = [];
            foreach ($data->getOtherTitles() as $value_14) {
                $values_14[] = $value_14;
            }
            $dataArray['otherTitles'] = $values_14;
        }
        if ($data->isInitialized('partyDesignation') && null !== $data->getPartyDesignation()) {
            $dataArray['partyDesignation'] = $data->getPartyDesignation();
        }
        if ($data->isInitialized('pyhsicalOccurrences') && null !== $data->getPyhsicalOccurrences()) {
            $values_15 = [];
            foreach ($data->getPyhsicalOccurrences() as $value_15) {
                $values_15[] = $value_15;
            }
            $dataArray['pyhsicalOccurrences'] = $values_15;
        }
        if ($data->isInitialized('recordsCenterTransferNumbers') && null !== $data->getRecordsCenterTransferNumbers()) {
            $values_16 = [];
            foreach ($data->getRecordsCenterTransferNumbers() as $value_16) {
                $values_16[] = $value_16;
            }
            $dataArray['recordsCenterTransferNumbers'] = $values_16;
        }
        $dataArray['recordType'] = $data->getRecordType();
        if ($data->isInitialized('scaleNote') && null !== $data->getScaleNote()) {
            $dataArray['scaleNote'] = $data->getScaleNote();
        }
        if ($data->isInitialized('scopeAndContentNote') && null !== $data->getScopeAndContentNote()) {
            $dataArray['scopeAndContentNote'] = $data->getScopeAndContentNote();
        }
        if ($data->isInitialized('soundType') && null !== $data->getSoundType()) {
            $dataArray['soundType'] = $data->getSoundType();
        }
        if ($data->isInitialized('subjects') && null !== $data->getSubjects()) {
            $values_17 = [];
            foreach ($data->getSubjects() as $value_17) {
                $values_17[] = $value_17;
            }
            $dataArray['subjects'] = $values_17;
        }
        $dataArray['title'] = $data->getTitle();
        if ($data->isInitialized('transferNote') && null !== $data->getTransferNote()) {
            $dataArray['transferNote'] = $data->getTransferNote();
        }
        $dataArray['useRestriction'] = $data->getUseRestriction();
        if ($data->isInitialized('variantControlNumbers') && null !== $data->getVariantControlNumbers()) {
            $values_18 = [];
            foreach ($data->getVariantControlNumbers() as $value_18) {
                $values_18[] = $value_18;
            }
            $dataArray['variantControlNumbers'] = $values_18;
        }
        foreach ($data as $key => $value_19) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_19;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\JoliCode\Nara\Api\Model\Series::class => false];
    }
}
