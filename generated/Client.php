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

namespace JoliCode\Nara\Api;

class Client extends Runtime\Client\Client
{
    /**
     * Retrieve records by performing a catalog search using URL parameters, returns a JSON result. In the new 3.0 version of this API, the ExtractedText fields have been removed to reduce load opn the API, the API response will include details indicating whether extracted text is available for a digital object or not.
     *
     * @param array{
     *    "q": string, //A search query string which accepts boolean operators (AND, OR, NOT), wildcards (*), and exact phrases ("").
     *    "page"?: int, //Page number of the paginated result set in which to return.
     *    "limit"?: int, //Maximum number of results returned for each page of paginated data.
     *    "searchAfter"?: int, //Enables deep pagination to retrieve records beyond the first 10,000 results.  Not compatible with sort, or page parameters.
     *
     * For the inital request use `searchAfter=`* and for all subsequent requests set `searchAfter` to the value of the sort array in the last member of `body.hits.hits` for each page.
     *    "sourceIncludes"?: string, //Limits the response by specifying which fields from `_source.record` should be included in the response.
     *    "title"?: string, //A title search string used to search for a record. Matches record.title fields within decsription records and record.heading fields within authority records.
     *    "title_is"?: string, //An exact title of a record. Fully matches record.title fields within description records and record.heading fields within authority records.
     *    "naId"?: string, //An array of NARA-specific identifiers, each of which is unique to a single record.
     *    "naId_is"?: int, //An exact NARA-specific identifier to locate a specific record. This currently functions exactly as naId.
     *    "digitalObjectCount"?: bool, //Gets a count of Digital Objects
     *    "availableOnline"?: bool, //Refers to records at the Item and File Unit levels which contain digital objects and can be viewed online
     *    "levelOfDescription"?: string, //Describes the NARA-specific hierarchical level in which a record exists.
     *    "personOrOrg"?: string, //Refers to the heading of authoity records, or headings of roles in archival descriptions. Results can be either descriptions or authority records.
     *    "dataSource"?: string, //Describes the type of record as either a description or an authority.
     *    "typeOfMaterials"?: string, //Describes the type(s) of materials associated with an Archival Description
     *    "localIdentifier_is"?: string, //Specifies an exact, full Local Identifier associated with an archival record and returns an Archival Description which contain this ID.
     *    "variantControlNumber_is"?: string, //Specifies an exact, full Variant Control Number associated with an archival record and returns an Archival Description which contain this Variant Control Number.
     *    "variantControlType"?: string, //Specifies an type of Variant Control Number associated with archival record(s), and returns all Archival Descriptions which contain a Variant Control Type with these keywords.
     *    "variantControlType_is"?: string, //Specifies an exact type of Variant Control Number associated with archival record(s) and returns all Archival Descriptions which contain this exact Variant Control Type.
     *    "controlGroup"?: string, //Specifies a Control Group number associated with an archival record and returns an Archival Description or Archival Descriptions within this Control Group.
     *    "collectionIdentifier"?: string, //A parameter which searches records against the record.collectionIdentifier and record.ancestors.collectionIdentifier fields.
     *    "recordGroupNumber"?: string, //A parameter which searches records against the record.recordGroupNumber and record.ancestors.recordGroupNumber fields.
     *    "creators"?: string, //A parameter which searches records against the record.creators.heading fields.
     *    "objectType"?: string, //A parameter which searches records against the record.digitalObjects.objectType field. Accepts multiple values separated by commas.
     *    "referenceUnits"?: string, //A parameter which searches records against the record.physicalOccurrences.referenceUnits.name fields. Accepts multiple values separated by commas.
     *    "geographicReference"?: string, //A parameter which searches records against the record.subjects.heading fields where the record.subjects.authorityType field is equal to geographicPlaceName.
     *    "ancestorNaId"?: int, //Specifies the naId of an ancestor object in the hierarchy, by which to limit the search
     *    "debug"?: bool, //Turns on debug mode, showing metadata in the response body, if set to true.
     *    "abbreviated"?: bool, //Abbreviated results flag, which when true, returns a shorter version of the results.
     *    "startDate"?: string, //Date representing the start date of a range of dates. Must be in YYYY-MM-DD, YYYY-MM, or YYYY format and must be in the same format as endDate parameter, if one is provided.
     * Only ancestors with levelOfDescription as 'series' will have their date fields searched.
     *
     * Searches the following date fields:
     * record.productionDates.logicalDate
     * record.copyrightDates.logicalDate
     * record.releaseDates.logicalDate
     * record.broadcastDates.logicalDate
     * record.coverageStartDate.logicalDate
     * record.coverageEndDate.logicalDate
     * record.inclusiveStartDate.logicalDate
     * record.inclusiveEndDate.logicalDate
     * record.ancestors.inclusiveStartDate.logicalDate
     * record.ancestors.inclusiveEndDate.logicalDate
     *    "endDate"?: string, //Date representing the end date of a range of dates. Must be in YYYY-MM-DD, YYYY-MM, or YYYY format and must be in the same format as startDate parameter, if one is provided.
     * Only ancestors with levelOfDescription as 'series' will have their date fields searched.
     *
     * Searches the following date fields:
     * record.productionDates.logicalDate
     * record.copyrightDates.logicalDate
     * record.releaseDates.logicalDate
     * record.broadcastDates.logicalDate
     * record.coverageStartDate.logicalDate
     * record.coverageEndDate.logicalDate
     * record.inclusiveStartDate.logicalDate
     * record.inclusiveEndDate.logicalDate
     * record.ancestors.inclusiveStartDate.logicalDate
     * record.ancestors.inclusiveEndDate.logicalDate
     *    "fieldName_exists"?: bool, //A parameter specifying any field name in the form of [fieldName]_exists where, when equal to true, returns results where that field exists with non-null data. If false, returns results where the field does not exist. Accepts nested fields at any level, for example `ancestors.inclusiveEndDate_exists=true`
     *    "contributions_exist"?: bool, //When equal to true, returns results which have contributions. If false, returns results which do not have any contributions.
     *    "tags_exist"?: bool, //When equal to true, returns results which have tags. If false, returns results which do not have any tags.
     *    "transcriptions_exist"?: bool, //When equal to true, returns results which have transcriptions. If false, returns results which do not have any transcriptions.
     *    "comments_exist"?: bool, //When equal to true, returns results which have comments. If false, returns results which do not have any comments.
     *    "exactDate"?: string, //A single date. Must be in YYYY-MM-DD format.  Cannot be used with other date search parameters.  Used to search for records with dates that match exactly or that match the year and month but do not have a day
     * Only ancestors with levelOfDescription as 'series' will have their date fields searched.
     *
     * Searches the following date fields:
     * record.productionDates
     * record.copyrightDates
     * record.releaseDates
     * record.broadcastDates
     * record.coverageStartDate
     * record.coverageEndDate
     * record.inclusiveStartDate
     * record.inclusiveEndDate
     * record.ancestors.inclusiveStartDate
     * record.ancestors.inclusiveEndDate
     *    "fieldName_is_not"?: string, //A parameter specifying any field name in the form of [fieldName]_is_not where, when equal to the given value, will be excluded from the search results. Including nonexistent/invalid fields will return an appropriate error response.
     *    "recurringDateDay"?: string, //A day in DD format. Often used with recurringDateMonth. Used to search for records with date fields that match the day, regardless of the year.
     * Only ancestors with levelOfDescription as 'series' will have their date fields searched.
     *
     * Searches the following date fields:
     * record.productionDates.day
     * record.copyrightDates.day
     * record.releaseDates.day
     * record.broadcastDates.day
     * record.coverageStartDate.day
     * record.coverageEndDate.day
     * record.inclusiveStartDate.day
     * record.inclusiveEndDate.day
     * record.ancestors.inclusiveStartDate.day
     * record.ancestors.inclusiveEndDate.day
     *    "recurringDateMonth"?: string, //A month in MM format. Often used with recurringDateDay. Used to search for recorrds with date fields that match the month, regardless of the year.
     * Only ancestors with levelOfDescription as 'series' will have their date fields searched.
     *
     * Searches the following date fields
     * record.productionDates.month
     * record.copyrightDates.month
     * record.releaseDates.month
     * record.broadcastDates.month
     * record.coverageStartDate.month
     * record.coverageEndDate.month
     * record.inclusiveStartDate.month
     * record.inclusiveEndDate.month
     * record.ancestors.inclusiveStartDate.month
     * record.ancestors.inclusiveEndDate.month
     *    "beginCongress"?: int, //Filters search results to just those from this congress or later. Based on `record.beginCongress` field.
     *    "endCongress"?: int, //Filters search results to just those from this congress or earlier. Based on `record.endCongress` field.
     *    "congressNumber"?: int, //Filters search results to whose range of congresses includes this value. Based on `record.beginCongress` and `record.endCongress`. Cannot be used with other congress parameters.
     *    "tagContribution"?: string, //A search query string which accepts boolean operators (AND, OR, NOT), wildcards (*), and exact phrases ("") and searches for a tag contribution.
     *    "commentContribution"?: string, //A search query string which accepts boolean operators (AND, OR, NOT), wildcards (*), and exact phrases ("") and searches for a comment contribution.
     *    "transcriptionContribution"?: string, //A search query string which accepts boolean operators (AND, OR, NOT), wildcards (*), and exact phrases ("") and searches for a transcription contribution.
     * } $queryParameters
     * @param string $fetch Fetch mode to use (can be OBJECT or RESPONSE)
     *
     * @return ($fetch is 'object' ? null : \Psr\Http\Message\ResponseInterface)
     *
     * @throws Exception\GetV3RecordsSearchBadRequestException
     * @throws Exception\GetV3RecordsSearchUnprocessableEntityException
     */
    public function getV3RecordsSearch(array $queryParameters = [], string $fetch = self::FETCH_OBJECT)
    {
        return $this->executeEndpoint(new Endpoint\GetV3RecordsSearch($queryParameters), $fetch);
    }

    public static function create($httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [])
    {
        if (null === $httpClient) {
            $httpClient = \Http\Discovery\Psr18ClientDiscovery::find();
            $plugins = [];
            if (\count($additionalPlugins) > 0) {
                $plugins = array_merge($plugins, $additionalPlugins);
            }
            $httpClient = new \Http\Client\Common\PluginClient($httpClient, $plugins);
        }
        $requestFactory = \Http\Discovery\Psr17FactoryDiscovery::findRequestFactory();
        $streamFactory = \Http\Discovery\Psr17FactoryDiscovery::findStreamFactory();
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new Normalizer\JaneObjectNormalizer()];
        if (\count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true]))]);

        return new static($httpClient, $requestFactory, $serializer, $streamFactory);
    }
}
