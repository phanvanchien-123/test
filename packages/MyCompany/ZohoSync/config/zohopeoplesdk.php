<?php

return [
    'base-url' => env('ZOHOPEOPLESDK_BASEURL', "https://people.zoho.com/people/api/"),
    'scopes' => env('ZOHOPEOPLESDK_SCOPES', ""),
    'client-id' => env('ZOHOPEOPLESDK_CLIENTID'),
    'client-secret' => env('ZOHOPEOPLESDK_CLIENTSECRET'),
    'refresh-token' => env('ZOHOPEOPLESDK_REFRESHTOKEN'),
    'token-filepath' => env('ZOHOPEOPLESDK_TOKEN_FILEPATH'),
];