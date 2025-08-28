<?php

namespace MyCompany\ZohoSync\ZohoPeopleSDK;

use DateTime;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Arr;

class RecordOperation 
{
    private $baseUrl;
    private $headers;
    private $clientId;
    private $clientSecret;
    private $refreshToken;
    private $accessToken;
    private $tokenFilePath;

    public function __construct($baseUrl = null, $clientId = null, $clientSecret = null, $refreshToken = null, $tokenFilePath = null, array $headers = null)
    {
        $this->baseUrl = !is_null($baseUrl) ? $baseUrl : config('zohopeoplesdk.base-url');
        $this->clientId = !is_null($clientId) ? $clientId : config('zohopeoplesdk.client-id');
        $this->clientSecret = !is_null($clientSecret) ? $clientSecret : config('zohopeoplesdk.client-secret');
        $this->refreshToken = !is_null($refreshToken) ? $refreshToken : config('zohopeoplesdk.refresh-token');
        $this->tokenFilePath = !is_null($tokenFilePath) ? $tokenFilePath : config('zohopeoplesdk.token-filepath');
        $this->headers = !is_null($headers) ? $headers : [
            'Content-Type' => "application/json",
            'Accept' => "application/json"
        ];
    }

    protected function getHeaders()
    {
        return Arr::collapse([
            ['Authorization' => "Zoho-oauthtoken " . $this->getAccessToken()],
            $this->headers
        ]);
    }

    public function send(string $url, array $params = [], string $method = 'POST')
    {
        $headers = $this->getHeaders();

        $sendRequest = Http::asForm()->withHeaders($headers);

        if ($method == 'POST') return $sendRequest->post($url, $params);

        return $sendRequest->get($url, $params);
    }

    public function getAccessToken()
    {
        // Kiểm tra xem tệp JSON chứa token có tồn tại không
        if (Storage::exists($this->tokenFilePath)) {
            // Đọc nội dung của tệp JSON chứa token key
            $zohoTokenWrapJSON = Storage::get($this->tokenFilePath);

            $zohoTokenWrap = json_decode($zohoTokenWrapJSON, true);

            $expireAt = new DateTime($zohoTokenWrap['expire_at']);
            // giảm thời gian để refresh token tránh trường hợp token còn hạn trong thời gian ngắn khoảng vài giây hoặc nhỏ hơn dẫn đến lỗi
            $expireAt->modify('-10 minutes');
            $dateTimeNow = new DateTime();

            if($dateTimeNow >= $expireAt) {
                $zohoTokenWrap = $this->refreshToken();
            }

            $this->accessToken = $zohoTokenWrap['access_token'];
        } else {
            // Xử lý khi tệp không tồn tại
            $this->accessToken = $this->refreshToken()['access_token'];
        }

        return $this->accessToken;
    }

    protected function refreshToken()
    {
        $refreshTokenUrl = "https://accounts.zoho.com/oauth/v2/token?refresh_token=$this->refreshToken&client_id=$this->clientId&client_secret=$this->clientSecret&grant_type=refresh_token";
        $response = Http::post($refreshTokenUrl);

        $data = $response->json();

        $expireInSeconds = $data['expires_in'];

        $expireAt = new DateTime();
        $expireAt = $expireAt->modify("+$expireInSeconds seconds");
        $expireAt = $expireAt->format('Y-m-d H:i:s');

        $data['expire_at'] = $expireAt;

        // Ghi nội dung JSON vào tệp
        Storage::put($this->tokenFilePath, json_encode($data, JSON_UNESCAPED_UNICODE));

        return $data;
    }

    /**
     * [
     *  'inputData' = json_encode(array $inputData, JSON_UNESCAPED_UNICODE);
     *  'tabularData' = json_encode(array $tabularData, JSON_UNESCAPED_UNICODE);
     *  'skipMandatoryFields' = "true";
     * ]
     */
    public function insertRecord(string $formLinkName, array $params)
    {
        $url = $this->baseUrl."forms/json/$formLinkName/insertRecord";

        $response = $this->send($url, $params);
        return $response->json();
    }

    public function getDataByID(string $formLinkName, int $recordId)
    {
        $url = $this->baseUrl."forms/$formLinkName/getDataByID";

        $response = $this->send($url, [
            'recordId' => $recordId
        ]);

        return $response->json();
    }

    public function getRecordByID(string $formLinkName, int $recordId, $convert = true)
    {
        $action = "forms/$formLinkName/getRecordByID";
        $url = $this->baseUrl.$action;

        $response = $this->send($url, [
            'recordId' => $recordId
        ]);

        $data = json_decode($response->getBody(), true);
        if($convert) {
           $result = $this->convertZohoBody($data,$action);
        }else {
            $result = $data;
        }
       return $result;
    }

    public function getRecords(string $formLinkName, $sIndex , $limit, $searchCriteria = null ,$convert = true)
    {
        $action = "forms/$formLinkName/getRecords";
        $url = $this->baseUrl.$action;

        $params = [
            'sIndex' => $sIndex,
            'limit' => $limit
        ];

        if($searchCriteria && is_array($searchCriteria)) {
            $arrSearch = [];
            foreach ($searchCriteria as $data) {
                $arrSearch[] = json_encode($data, JSON_UNESCAPED_UNICODE);
            }

            $params['searchParams'] = implode(' | ', $arrSearch);
        }

        $response = $this->send($url, $params);
        $data = $response->json();
        if($convert) {
           $result = $this->convertZohoBody($data,$action);
        }else {
            $result = $data;
        }
       return $result;
    }
    protected function convertZohoBody(array $body, string $type = ''): mixed
    {
        if (empty($body)) {
            return [];
        }

        $response = [];
        if (isset($body['response']['status']) && $body['response']['status'] == 0) {

            if (strpos($type, 'getRecordByID')) {

                $result = $body['response']['result'][0] ?? [];
                if (!empty($result)) {
                    foreach ($result as $r => $item) {
                        if ($r === 'tabularSections') {
                            $response['tabularSections'] = $item;
                        } else {
                            if (is_array($item)) {
                                if (!empty($item)) {
                                    foreach ($item as $field => $val) {
                                        $response[$field] = $val;
                                    }
                                }
                            } else {
                                $response[$r] = $item;
                            }
                        }
                    }
                }
            } elseif (strpos($type, 'getDataByID')) {
                $response = $body['response']['result'][0] ?? [];
            } elseif (strpos($type, 'components')) {
                foreach ($body['response']['result'] as $value) {
                    if (isset($value['tabularSections'])) {
                        foreach ($value['tabularSections'] as $key => $item) {
                            foreach ($item as $keyI => $valueI) {
                                if ($keyI !== "sectionId") {
                                    $words = $keyI;
                                    foreach ($valueI as $last_value) {
                                        foreach ($last_value as $key_last => $value_last) {
                                            $response[$words]['sectionId'] = $item['sectionId'];
                                            if ($key_last == 'comptype' && $value_last == 'Picklist') {
                                                $response[$words] = $last_value['Options'];
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            } else {
                if (!empty($body['response']['result'])) {
                    if (isset($body['response']['result']['pkId'])) {
                        return $body['response'];
                    } else {
                        foreach ($body['response']['result'] as $data) {
                            if ((!empty($data))) {
                                foreach ($data as $key => $item) {
                                    if (isset($item[0])) {
                                        $response[] = $item[0];
                                    } else {
                                        $response[] = $item;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        } elseif (isset($body['response']['status']) && $body['response']['status'] == 1) {
            $response = $body['response'];
        } else {
            if (strpos($type, 'getRegularizationRecords')) {
                $response = $body['result'];
            } else {
                $response = $body;
            }
        }
        return $response;
    }

    public function fetchForms()
    {
        $headers = $this->getHeaders();
        $url = $this->baseUrl."forms";

        $response = Http::withHeaders($headers)->get($url);
        $data = $response->json();

        Storage::put("forms.json", json_encode($data, JSON_UNESCAPED_UNICODE));
        return $data;
    }

    public function fetchComponents(string $formLinkName,$convert = false)
    {
        $action = "forms/$formLinkName/components";
        $headers = $this->getHeaders();
        $url = $this->baseUrl.$action;
        $response = Http::withHeaders($headers)->get($url);
        
        $data = json_decode($response->getBody(), true);
        if($convert) {
           $result = $this->convertZohoBody($data,$action);
        }else {
            $result = $data;
        }
       return $result;
    }

    public function getEmployeeCount()
    {
        $url = $this->baseUrl."employee/counts";
        $response = $this->send($url);
        return $response->json();
    }

    public function getRecordCount(string $formLinkName)
    {
        $url = $this->baseUrl."forms/$formLinkName/getRecordCount";
        $response = $this->send($url);
        return $response->json();
    }

    public function attendanceGetUserReport($sDate, $eDate, $dateFormat = "yyyy-MM-dd")
    {
        $url = $this->baseUrl."attendance/getUserReport?sdate=$sDate&edate=$eDate&dateFormat=$dateFormat";
        
        $response = $this->send($url);
        
        return $response->json();
    }

    public function getAllHoliday($data = [])
    {
        $url = $this->baseUrl."leave/v2/holidays/get";
        $response = $this->send($url);
        return $response->json();
    }

    public function getEmployeeLeaves($employeeId)
    {
        $url = $this->baseUrl."leave/getEmployeeLeaves?empErecNo=$employeeId";
        $response = $this->send($url);
        return $response->json();
    }
}