<?php
namespace App\Helpers;

use GuzzleHttp\Client;

class OtpHelper
{
    // C-8EFA902D5D5A495
    // eyJhbGciOiJIUzUxMiJ9.eyJzdWIiOiJDLThFRkE5MDJENUQ1QTQ5NSIsImlhdCI6MTcxODM1Nzg3MywiZXhwIjoxODc2MDM3ODczfQ.wytXcn3hjfc4YA3L-z-7y9rK2x--J2it8VPLPJ9TsAuNGCixoLlegfVIVw2iQA5aYrEUvkO2Nym6uKXiLpSPGg
    // old Customer ID : C-CB48BA6EB531441
    // old eyJhbGciOiJIUzUxMiJ9.eyJzdWIiOiJDLUNCNDhCQTZFQjUzMTQ0MSIsImlhdCI6MTcyMDY5NDY2MCwiZXhwIjoxODc4Mzc0NjYwfQ.xB0K1ZHQeXBVs_qzvaDOTqznBf65cQh2FLD63dF_h7PY3I6URC_oy2LovTYLXMX1R7grqUC0XijQT9_h9NVH9w

    
    public static function sendOtp($mobile)
    {
        $url = 'https://cpaas.messagecentral.com/verification/v3/send'; // Replace with your API endpoint
        $data = [
            'countryCode' => '91',
            'customerId' => 'C-8E299656241C438',
            'flowType' => 'SMS',
            'otpLength' => '4',
            'mobileNumber' => $mobile,
        ];

        try {
            $client = new Client();
            $response = $client->post($url, [
                'form_params' => $data,
                'headers' => [
                    'authToken' => 'eyJhbGciOiJIUzUxMiJ9.eyJzdWIiOiJDLThFMjk5NjU2MjQxQzQzOCIsImlhdCI6MTc1MDEzODY0NiwiZXhwIjoxOTA3ODE4NjQ2fQ.0-_zqzl4DJKnQYA72UkHqSlNl0_kPek30QA64bh2kkTTJ3lwwJ701Ake_FK47PXq-qOBg31LaJBNiNe2qK6-xQ',
                    'Accept' => 'application/json',
                ],
            ]);

            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody()->getContents(), true);

            return response()->json([
                'status' => $body['responseCode'],
                'mobileNumber' => $body['data']['mobileNumber'] ?? '',
                'verificationId' => $body['data']['verificationId'] ?? '',
                'data' => $body,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public static function OTPValidate($verifyId, $otp)
    {
        $url = 'https://cpaas.messagecentral.com/verification/v3/validateOtp';
        $data = [
            'verificationId' => $verifyId,
            'code' => $otp,
        ];

        try {
            $client = new Client();
            $response = $client->get($url, [
                'query' => $data,
                'headers' => [
                    'authToken' => 'eyJhbGciOiJIUzUxMiJ9.eyJzdWIiOiJDLThFMjk5NjU2MjQxQzQzOCIsImlhdCI6MTc1MDEzODY0NiwiZXhwIjoxOTA3ODE4NjQ2fQ.0-_zqzl4DJKnQYA72UkHqSlNl0_kPek30QA64bh2kkTTJ3lwwJ701Ake_FK47PXq-qOBg31LaJBNiNe2qK6-xQ',
                    'Accept' => 'application/json',
                ],
            ]);

            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody()->getContents(), true);

            return response()->json([
                'status' => $body['responseCode'],
                'data' => $body,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
