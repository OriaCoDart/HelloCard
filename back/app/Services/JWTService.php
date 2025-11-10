<?php
/**
 * @file JWTService.php
 * @brief JWT token generation and verification service
 * @author HelloCard Team
 */

class JWTService
{
    /**
     * @var string Secret key for JWT (should be in .env in production)
     */
    private $secret_key = 'HelloCard_JWT_Secret_Key_2025_Change_Me_In_Production';
    
    /**
     * @var string Algorithm
     */
    private $algorithm = 'HS256';
    
    /**
     * @var int Token expiration time (24 hours)
     */
    private $expiration = 86400;
    
    /**
     * Generate JWT token
     * @param int $user_id User ID
     * @param string $email User email
     * @return string JWT token
     */
    public function generateToken($user_id, $email)
    {
        $issued_at = time();
        $expiration = $issued_at + $this->expiration;
        
        $payload = [
            'iat' => $issued_at,
            'exp' => $expiration,
            'user_id' => $user_id,
            'email' => $email
        ];
        
        return $this->encode($payload);
    }
    
    /**
     * Verify JWT token
     * @param string $token JWT token
     * @return object|false Decoded payload or false
     */
    public function verifyToken($token)
    {
        try {
            $decoded = $this->decode($token);
            
            // Check expiration
            if (isset($decoded->exp) && $decoded->exp < time()) {
                return false;
            }
            
            return $decoded;
        } catch (Exception $e) {
            error_log("JWT verification error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Encode payload to JWT
     * @param array $payload
     * @return string
     */
    private function encode($payload)
    {
        $header = [
            'typ' => 'JWT',
            'alg' => $this->algorithm
        ];
        
        $segments = [];
        $segments[] = $this->urlsafeB64Encode(json_encode($header));
        $segments[] = $this->urlsafeB64Encode(json_encode($payload));
        
        $signing_input = implode('.', $segments);
        $signature = $this->sign($signing_input);
        $segments[] = $this->urlsafeB64Encode($signature);
        
        return implode('.', $segments);
    }
    
    /**
     * Decode JWT token
     * @param string $token
     * @return object
     */
    private function decode($token)
    {
        $segments = explode('.', $token);
        
        if (count($segments) != 3) {
            throw new Exception('Wrong number of segments');
        }
        
        list($headerB64, $payloadB64, $signatureB64) = $segments;
        
        $header = json_decode($this->urlsafeB64Decode($headerB64));
        $payload = json_decode($this->urlsafeB64Decode($payloadB64));
        $signature = $this->urlsafeB64Decode($signatureB64);
        
        // Verify signature
        $signing_input = "$headerB64.$payloadB64";
        if (!$this->verify($signing_input, $signature)) {
            throw new Exception('Signature verification failed');
        }
        
        return $payload;
    }
    
    /**
     * Sign data
     * @param string $msg
     * @return string
     */
    private function sign($msg)
    {
        return hash_hmac('sha256', $msg, $this->secret_key, true);
    }
    
    /**
     * Verify signature
     * @param string $msg
     * @param string $signature
     * @return bool
     */
    private function verify($msg, $signature)
    {
        $expected = $this->sign($msg);
        return hash_equals($expected, $signature);
    }
    
    /**
     * URL-safe Base64 encode
     * @param string $input
     * @return string
     */
    private function urlsafeB64Encode($input)
    {
        return str_replace('=', '', strtr(base64_encode($input), '+/', '-_'));
    }
    
    /**
     * URL-safe Base64 decode
     * @param string $input
     * @return string
     */
    private function urlsafeB64Decode($input)
    {
        $remainder = strlen($input) % 4;
        if ($remainder) {
            $padlen = 4 - $remainder;
            $input .= str_repeat('=', $padlen);
        }
        return base64_decode(strtr($input, '-_', '+/'));
    }
}
