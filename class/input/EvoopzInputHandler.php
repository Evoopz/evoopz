<?php
//  ------------------------------------------------------------------------ //
//                Evoopz - PHP Content Management System                      //
//                    Copyright (c) 2026 Evoopz.org                          //
//                       <http://www.evoopz.org/>                            //
//  ------------------------------------------------------------------------ //
//  This program is free software; you can redistribute it and/or modify     //
//  it under the terms of the GNU General Public License as published by     //
//  the Free Software Foundation; either version 2 of the License, or        //
//  (at your option) any later version.                                      //
//                                                                           //
//  You may not change or alter any portion of this comment or credits       //
//  of supporting developers from this source code or any supporting         //
//  source code which is considered copyrighted (c) material of the          //
//  original comment or credit authors.                                      //
//                                                                           //
//  This program is distributed in the hope that it will be useful,          //
//  but WITHOUT ANY WARRANTY; without even the implied warranty of           //
//  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the            //
//  GNU General Public License for more details.                             //
//                                                                           //
//  You should have received a copy of the GNU General Public License        //
//  along with this program; if not, write to the Free Software              //
//  Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307 USA //
//  ------------------------------------------------------------------------ //

declare(strict_types=1);

/**
 * Modern Input Handler for PHP 8.2+
 * 
 * Replaces direct superglobal access with secure input validation
 */
class EvoopzInputHandler
{
    private const FILTER_MAP = [
        'int' => FILTER_VALIDATE_INT,
        'float' => FILTER_VALIDATE_FLOAT,
        'bool' => FILTER_VALIDATE_BOOLEAN,
        'email' => FILTER_VALIDATE_EMAIL,
        'url' => FILTER_VALIDATE_URL,
        'ip' => FILTER_VALIDATE_IP,
        'string' => FILTER_DEFAULT,
        'raw' => FILTER_UNSAFE_RAW
    ];
    
    /**
     * Get input value with validation
     */
    public static function get(string $key, string $type = 'string', mixed $default = null): mixed
    {
        $filter = self::FILTER_MAP[$type] ?? FILTER_DEFAULT;
        
        $value = filter_input(INPUT_GET, $key, $filter);
        
        if ($value === false || $value === null) {
            return $default;
        }
        
        return self::sanitize($value, $type);
    }
    
    /**
     * Get POST input value with validation
     */
    public static function post(string $key, string $type = 'string', mixed $default = null): mixed
    {
        $filter = self::FILTER_MAP[$type] ?? FILTER_DEFAULT;
        
        $value = filter_input(INPUT_POST, $key, $filter);
        
        if ($value === false || $value === null) {
            return $default;
        }
        
        return self::sanitize($value, $type);
    }
    
    /**
     * Get REQUEST input value with validation
     */
    public static function request(string $key, string $type = 'string', mixed $default = null): mixed
    {
        $value = filter_input(INPUT_GET, $key, FILTER_DEFAULT);
        
        if ($value === null) {
            $value = filter_input(INPUT_POST, $key, FILTER_DEFAULT);
        }
        
        if ($value === null) {
            return $default;
        }
        
        return self::sanitize($value, $type);
    }
    
    /**
     * Get COOKIE input value with validation
     */
    public static function cookie(string $key, string $type = 'string', mixed $default = null): mixed
    {
        $filter = self::FILTER_MAP[$type] ?? FILTER_DEFAULT;
        
        $value = filter_input(INPUT_COOKIE, $key, $filter);
        
        if ($value === false || $value === null) {
            return $default;
        }
        
        return self::sanitize($value, $type);
    }
    
    /**
     * Get SERVER input value
     */
    public static function server(string $key, string $type = 'string', mixed $default = null): mixed
    {
        $value = filter_input(INPUT_SERVER, $key, FILTER_DEFAULT);
        
        if ($value === null) {
            return $default;
        }
        
        return self::sanitize($value, $type);
    }
    
    /**
     * Get all GET parameters as array
     */
    public static function getAll(string $type = 'string'): array
    {
        $data = filter_input_array(INPUT_GET, [
            '*' => ['filter' => self::FILTER_MAP[$type] ?? FILTER_DEFAULT]
        ]);
        
        return $data ?: [];
    }
    
    /**
     * Get all POST parameters as array
     */
    public static function postAll(string $type = 'string'): array
    {
        $data = filter_input_array(INPUT_POST, [
            '*' => ['filter' => self::FILTER_MAP[$type] ?? FILTER_DEFAULT]
        ]);
        
        return $data ?: [];
    }
    
    /**
     * Get all REQUEST parameters as array
     */
    public static function requestAll(string $type = 'string'): array
    {
        $data = filter_input_array(INPUT_GET, [
            '*' => ['filter' => self::FILTER_MAP[$type] ?? FILTER_DEFAULT]
        ]);
        
        if ($data === null) {
            $data = filter_input_array(INPUT_POST, [
                '*' => ['filter' => self::FILTER_MAP[$type] ?? FILTER_DEFAULT]
            ]);
        }
        
        return $data ?: [];
    }
    
    /**
     * Validate email address
     */
    public static function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Validate URL
     */
    public static function validateUrl(string $url): bool
    {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
    
    /**
     * Validate IP address
     */
    public static function validateIp(string $ip): bool
    {
        return filter_var($ip, FILTER_VALIDATE_IP) !== false;
    }
    
    /**
     * Sanitize input value
     */
    private static function sanitize(mixed $value, string $type): mixed
    {
        return match ($type) {
            'string' => is_string($value) ? trim($value) : $value,
            'int' => (int) $value,
            'float' => (float) $value,
            'bool' => (bool) $value,
            'raw' => $value,
            default => $value
        };
    }
    
    /**
     * Legacy XOOPS compatibility methods
     */
    public static function xoopsGet(string $key, string $type = 'string', mixed $default = null): mixed
    {
        return self::get($key, $type, $default);
    }
    
    public static function xoopsPost(string $key, string $type = 'string', mixed $default = null): mixed
    {
        return self::post($key, $type, $default);
    }
    
    public static function xoopsRequest(string $key, string $type = 'string', mixed $default = null): mixed
    {
        return self::request($key, $type, $default);
    }
}

/**
 * Modern Session Handler
 */
class EvoopzSessionHandler
{
    private static bool $started = false;
    
    public static function start(): bool
    {
        if (self::$started) {
            return true;
        }
        
        if (session_status() === PHP_SESSION_NONE) {
            self::$started = session_start();
        } else {
            self::$started = true;
        }
        
        return self::$started;
    }
    
    public static function destroy(): bool
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }
            
            return session_destroy();
        }
        
        return false;
    }
    
    public static function set(string $key, mixed $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }
    
    public static function get(string $key, mixed $default = null): mixed
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }
    
    public static function has(string $key): bool
    {
        self::start();
        return isset($_SESSION[$key]);
    }
    
    public static function remove(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }
    
    public static function flash(string $key, mixed $value): void
    {
        self::set('_flash_' . $key, $value);
    }
    
    public static function getFlash(string $key, mixed $default = null): mixed
    {
        $flashKey = '_flash_' . $key;
        $value = self::get($flashKey, $default);
        self::remove($flashKey);
        return $value;
    }
    
    public static function regenerateId(bool $deleteOldSession = false): bool
    {
        self::start();
        return session_regenerate_id($deleteOldSession);
    }
}
