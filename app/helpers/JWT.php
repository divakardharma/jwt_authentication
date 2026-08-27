<?php
// JWT = header.payload.signature (all 3 parts Base64URL encoded)

class JWT {

        
    //---------------------------------------Normal Base64 to JWT suitable base64URL format
            // JWT uses a URL-safe version of Base64 (no +, /, or = padding)


    public static function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }


   //----------------------------------------(reverse) Base64URLdata -> normal Base64/original data 
    public static function base64UrlDecode($data) {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }

    //--------------------------------------------- Creates a signed token from the payload------------------------------------------------
    public static function generate($payload, $secret) {
        $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
        $base64UrlHeader = self::base64UrlEncode($header);

        $base64UrlPayload = self::base64UrlEncode(json_encode($payload));

        $signature = hash_hmac(
            'sha256',
            $base64UrlHeader . "." . $base64UrlPayload,
            $secret,
            true
        );
        $base64UrlSignature = self::base64UrlEncode($signature);

        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }

    // Checks the token is genuine and not expired.
    // Returns the payload array if valid, or false if not.

   // ----------------------------------------------------- verify ----------------------------------------------------------------------------
    public static function verify($jwt, $secret) {
        $parts = explode('.', $jwt);

        if (count($parts) !== 3) {
            return false; // not a valid JWT structure
        }

        [$header, $payload, $signatureProvided] = $parts;

        // Recreate the signature using our own secret key
        $signature = hash_hmac(
            'sha256',
             $header . "." . $payload, 
             $secret,
             true);
        $expectedSignature = self::base64UrlEncode($signature);

        if (!hash_equals($expectedSignature, $signatureProvided)) {
            return false;
        }

        $decodedPayload = json_decode(self::base64UrlDecode($payload),true )  ;

         
         if (!is_array($decodedPayload)) {
             return false;
         }
         
      
         if (!isset($decodedPayload['user_id'])) {
               return false;
         }
         
      
         if (!isset($decodedPayload['exp'])) {
               return false;
         }
         
      
         if (time() >= $decodedPayload['exp']) {
               return false;
         }
              return $decodedPayload;
             }
         }