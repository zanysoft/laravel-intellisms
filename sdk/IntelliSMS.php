<?php

// IntelliSoftware IntelliSMS PHP Library
// PHP 7 and PHP 8
// Release: v1.4

class IntelliSMS
{
    // User Properties:

    // Set the $AccessKey and $SecretKey properties with your API AccessKeys / SecretKey
    // To generate AccessKey / SecretKey pair login to the portal and go to Settings -> Authentication
    public $AccessKey = '';

    public $SecretKey = '';

    // Maximum multipart messages that will be used
    public $MaxConCatMsgs = 1;

    // Service URLs
    public $PrimaryGateway = 'https://www.intellisoftware.co.uk';

    public $BackupGateway = 'https://www.intellisoftware2.co.uk';

    // User Methods:

    // Send regular text message
    public function SendMessage($to, $text, $from)
    {
        $FormParams = ['accesskey' => $this->AccessKey,
            'secretkey' => $this->SecretKey,
            'to' => $to,
            'from' => $from,
            'text' => $text,
            'maxconcat' => $this->MaxConCatMsgs];

        $FormData = http_build_query($FormParams, '', '&');

        $Response = $this->IntelliSMS_MakeHTTPRequest($FormData);

        return $this->IntelliSMS_ParseHTTPResponse($Response, $to);
    }

    // Send WAP Push message
    public function SendWapPushMessage($to, $text, $href, $from)
    {
        $FormParams = ['accesskey' => $this->AccessKey,
            'secretkey' => $this->SecretKey,
            'to' => $to,
            'type' => '4',
            'from' => $from,
            'text' => $text,
            'href' => $href];

        $FormData = http_build_query($FormParams, '', '&');

        $Response = $this->IntelliSMS_MakeHTTPRequest($FormData);

        return $this->IntelliSMS_ParseHTTPResponse($Response, $to);
    }

    // Send Unicode message
    public function SendUnicodeMessage($to, $message_utf8, $from)
    {
        $message_unicodehex = utf8toucs2hex($message_utf8);

        return $this->SendUnicodeMessageHex($to, $message_unicodehex, $from);
    }

    // Send Unicode message
    public function SendUnicodeMessageHex($to, $unicodehex, $from)
    {
        $FormParams = ['accesskey' => $this->AccessKey,
            'secretkey' => $this->SecretKey,
            'to' => $to,
            'type' => '2',
            'from' => $from,
            'hex' => $unicodehex,
            'maxconcat' => $this->MaxConCatMsgs];

        $FormData = http_build_query($FormParams, '', '&');

        $Response = $this->IntelliSMS_MakeHTTPRequest($FormData);

        return $this->IntelliSMS_ParseHTTPResponse($Response, $to);
    }

    // Send Binary message
    public function SendBinaryMessage($to, $userdataheaderhex, $userdatahex, $from)
    {
        $FormParams = ['accesskey' => $this->AccessKey,
            'secretkey' => $this->SecretKey,
            'to' => $to,
            'type' => '3',
            'from' => $from,
            'udh' => $userdataheaderhex,
            'ud' => $userdatahex];

        $FormData = http_build_query($FormParams, '', '&');

        $Response = $this->IntelliSMS_MakeHTTPRequest($FormData);

        return $this->IntelliSMS_ParseHTTPResponse($Response, $to);
    }

    // Send regular text message with UserContext
    public function SendMessageWithUserContext($to, $text, $usercontext)
    {
        $FormParams = ['accesskey' => $this->AccessKey,
            'secretkey' => $this->SecretKey,
            'to' => $to,
            'usercontext' => $usercontext,
            'text' => $text,
            'maxconcat' => $this->MaxConCatMsgs];

        $FormData = http_build_query($FormParams, '', '&');

        $Response = $this->IntelliSMS_MakeHTTPRequest($FormData, $to);

        return $this->IntelliSMS_ParseHTTPResponse($Response, $to);
    }

    // Get account balance
    public function GetBalance()
    {
        $FormParams = ['accesskey' => $this->AccessKey,
            'secretkey' => $this->SecretKey];

        $FormData = http_build_query($FormParams, '', '&');

        $Response = $this->IntelliSMS_MakeHTTPRequestToURL($FormData, '/api/https/getbalance.aspx');

        return $this->IntelliSMS_ParseHTTPResponse_GetBalance($Response);
    }

    // Implementation Functions:

    private function IntelliSMS_MakeHTTPRequest($data)
    {
        return $this->IntelliSMS_MakeHTTPRequestToURL($data, '/api/https/sendmsg.aspx');
    }

    private function IntelliSMS_MakeHTTPRequestToURL($data, $urlpath)
    {
        try {
            $Response = $this->IntelliSMS_MakeHTTPRequestUsingGateway(1, $data, $urlpath);
        } catch (Exception $e) {
            try {
                // Try backup gateway SMSGateway
                $Response = $this->IntelliSMS_MakeHTTPRequestUsingGateway(2, $data, $urlpath);
            } catch (Exception $e2) {
                // Throw first exception
                throw $e;
            }
        }

        return $Response;
    }

    private function IntelliSMS_MakeHTTPRequestUsingGateway($gatewayid, $data, $urlpath)
    {
        if ($gatewayid == 1) {
            $gatewayurl = $this->PrimaryGateway.$urlpath;
        } elseif ($gatewayid == 2) {
            $gatewayurl = $this->BackupGateway.$urlpath;
        } else {
            throw new Exception("Gateway Id invalid $gatewayid");
        }

        return $this->MakeHTTPFormPost($gatewayurl, $data, "Content-Type: application/x-www-form-urlencoded; charset:utf-8\r\n");
    }

    private function IntelliSMS_ParseHTTPResponse($response, $to)
    {
        $const_IdPrefix = 'ID:';
        $const_ErrPrefix = 'ERR:';

        $SendStatusCollection = [];

        $msgresponses = explode("\n", $response);

        $idx = 0;

        foreach ($msgresponses as $msgresponse) {
            $msgresponse = mb_trim($msgresponse);

            if (mb_strlen($msgresponse) > 0) {
                $msgresponseparts = explode(',', $msgresponse);

                $msisdn = null;
                $msgid = null;
                $errorstatus = null;

                if (count($msgresponseparts) >= 2) {
                    $msisdn = $msgresponseparts[0];
                    $msgresult = $msgresponseparts[1];
                } else {
                    if (count(explode(',', $to)) == 1) {
                        $msisdn = $to;
                    } else {
                        $msisdn = '';
                    }
                    $msgresult = $msgresponseparts[0];
                }

                if (strncmp($msgresult, $const_IdPrefix, mb_strlen($const_IdPrefix)) == 0) {
                    $msgid = mb_substr($msgresult, mb_strlen($const_IdPrefix));
                    $errorstatus = 'OK';
                } elseif (strncmp($msgresult, $const_ErrPrefix, mb_strlen($const_ErrPrefix)) == 0) {
                    $msgid = 'NoId';
                    $errorstatus = mb_substr($msgresult, mb_strlen($const_ErrPrefix));
                }

                $SendStatusCollection[$idx]['To'] = $msisdn;
                $SendStatusCollection[$idx]['MessageId'] = $msgid;
                $SendStatusCollection[$idx]['Result'] = $errorstatus;

                $idx++;
            }
        }

        return $SendStatusCollection;
    }

    private function IntelliSMS_ParseHTTPResponse_GetBalance($response)
    {
        $const_BalancePrefix = 'BALANCE:';
        $const_ErrPrefix = 'ERR:';

        $Results = [];

        if (strncmp($response, $const_BalancePrefix, mb_strlen($const_BalancePrefix)) == 0) {
            $Results['Balance'] = mb_substr($response, mb_strlen($const_BalancePrefix));
            $Results['ErrorStatus'] = 'OK';
        } elseif (strncmp($response, $const_ErrPrefix, mb_strlen($const_ErrPrefix)) == 0) {
            $Results['Balance'] = -1;
            $Results['ErrorStatus'] = mb_substr($response, mb_strlen($const_ErrPrefix));
        }

        return $Results;
    }

    private function MakeHTTPFormPost($url, $data, $optional_headers = null)
    {
        $params = ['http' => ['method' => 'POST', 'content' => $data]];

        if ($optional_headers !== null) {
            $params['http']['header'] = $optional_headers;
        }

        $ctx = stream_context_create($params);

        $fp = @fopen($url, 'rb', false, $ctx);
        if (! $fp) {
            $errorarray = error_get_last();
            $errormessage = $errorarray['message'];
            throw new Exception("Problem making HTTP request $url, $errormessage");
        }

        $response = @stream_get_contents($fp);
        if ($response === false) {
            $errorarray = error_get_last();
            $errormessage = $errorarray['message'];
            throw new Exception("Problem reading HTTP Response $url, $errormessage");
        }

        return $response;
    }
}

// Unicode helper functions

function utf8toucs2hex($utf8)
{
    $utf8_hex = bin2hex($utf8);

    return utf8hextoucs2hex($utf8_hex);
}

function utf8hextoucs2hex($str)
{
    $ucs2 = '';

    for ($i = 0; $i < mb_strlen($str); $i += 2) {
        $char1hex = $str[$i].$str[$i + 1];

        $char1dec = hexdec($char1hex);
        if ($char1dec < 128) {
            $results = $char1hex;
        } elseif ($char1dec < 224) {
            $char2hex = $str[$i + 2].$str[$i + 3];
            $results = dechex(((hexdec($char1hex) - 192) * 64) + (hexdec($char2hex) - 128));
            $i += 2;
        } elseif ($char1dec < 240) {
            $char2hex = $str[$i + 2].$str[$i + 3];
            $char3hex = $str[$i + 4].$str[$i + 5];
            $results = dechex(((hexdec($char1hex) - 224) * 4096) + ((hexdec($char2hex) - 128) * 64) + (hexdec($char3hex) - 128));
            $i += 4;
        } else {
            // Not supported: UCS-2 only
            $i += 6;
        }

        while (mb_strlen($results) < 4) {
            $results = '0'.$results;
        }

        $ucs2 .= $results;
    }

    return $ucs2;
}

?>

