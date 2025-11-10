<?php

/**
 * @file JWTService.php
 * @brief JWT token generation and verification service
 * @author Oriane Barreau
 * 
 * @details
 * Custom JWT implementation for stateless authentication.
 * Implements HS256 (HMAC-SHA256) signing algorithm.
 * 
 * Features:
 * - Token generation with configurable expiration (24 hours)
 * - Token verification with signature validation
 * - URL-safe Base64 encoding/decoding
 * - Expiration time checking
 * - HMAC-SHA256 signature algorithm
 * 
 * Token structure (3 segments separated by dots):
 * 1. Header: {typ: 'JWT', alg: 'HS256'}
 * 2. Payload: {iat: timestamp, exp: timestamp, user_id: int, email: string}
 * 3. Signature: HMAC-SHA256(base64(header).base64(payload), secret_key)
 * 
 * Security notes:
 * - Secret key should be stored in environment variables in production
 * - Minimum 32 characters recommended for secret key
 * - Tokens expire after 24 hours (86400 seconds)
 * - Signature verification prevents token tampering
 */

class JWTService
{
    /**
     * @var string Secret key for JWT signing
     * @brief HMAC secret key for token signature
     * @warning MUST be changed in production and stored in .env file
     */
    private $secret_key = 'HelloCard_JWT_Secret_Key_2025_Change_Me_In_Production';

    /**
     * @var string Signing algorithm
     * @brief Algorithm used for token signature (HMAC-SHA256)
     */
    private $algorithm = 'HS256';

    /**
     * @var int Token expiration time in seconds
     * @brief Token validity duration (24 hours = 86400 seconds)
     */
    private $expiration = 86400;

    /**
     * @brief Generate JWT token for authenticated user
     * @details Creates signed token with user identification data
     * 
     * Token payload includes:
     * - iat: Issued at timestamp
     * - exp: Expiration timestamp (iat + 24 hours)
     * - user_id: User's database identifier
     * - email: User's email address
     * 
     * @param int $user_id User database identifier
     * @param string $email User email address
     * @return string Encoded JWT token (3 segments: header.payload.signature)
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
     * @brief Verify and decode JWT token
     * @details Validates token signature and expiration time
     * 
     * Verification steps:
     * 1. Decode token segments
     * 2. Verify HMAC-SHA256 signature
     * 3. Check expiration timestamp
     * 
     * @param string $token JWT token to verify
     * @return object|false Decoded payload object on success, false on failure
     *         Payload contains: {iat: int, exp: int, user_id: int, email: string}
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
     * @brief Encode payload to JWT token
     * @details Creates 3-segment JWT: header.payload.signature
     * 
     * Process:
     * 1. Create header with algorithm and type
     * 2. Base64URL encode header and payload
     * 3. Generate HMAC-SHA256 signature
     * 4. Concatenate segments with dots
     * 
     * @param array $payload Data to encode in token
     * @return string Complete JWT token string
     * @private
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
     * @brief Decode and verify JWT token
     * @details Splits token, verifies signature, returns payload
     * 
     * @param string $token JWT token to decode
     * @return object Decoded payload as stdClass object
     * @throws Exception If token format invalid or signature verification fails
     * @private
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
     * @brief Sign data with HMAC-SHA256
     * @details Generates signature for token integrity verification
     * 
     * @param string $msg Data to sign (header.payload)
     * @return string Binary signature (raw output)
     * @private
     */
    private function sign($msg)
    {
        return hash_hmac('sha256', $msg, $this->secret_key, true);
    }

    /**
     * @brief Verify HMAC-SHA256 signature
     * @details Compares provided signature with expected signature
     * 
     * Uses timing-safe comparison to prevent timing attacks.
     * 
     * @param string $msg Signed data (header.payload)
     * @param string $signature Provided signature to verify
     * @return bool True if signature valid, false otherwise
     * @private
     */
    private function verify($msg, $signature)
    {
        $expected = $this->sign($msg);
        return hash_equals($expected, $signature);
    }

    /**
     * @brief URL-safe Base64 encoding
     * @details Encodes data for JWT segment transmission
     * 
     * Replaces Base64 characters for URL safety:
     * - '+' becomes '-'
     * - '/' becomes '_'
     * - Removes padding '='
     * 
     * @param string $input Data to encode
     * @return string URL-safe Base64 encoded string
     * @private
     */
    private function urlsafeB64Encode($input)
    {
        return str_replace('=', '', strtr(base64_encode($input), '+/', '-_'));
    }

    /**
     * @brief URL-safe Base64 decoding
     * @details Decodes URL-safe Base64 JWT segments
     * 
     * Reverses URL-safe modifications:
     * - '-' becomes '+'
     * - '_' becomes '/'
     * - Adds padding '=' if needed
     * 
     * @param string $input URL-safe Base64 string
     * @return string Decoded binary data
     * @private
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
