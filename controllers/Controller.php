<?php
//  ------------------------------------------------------------------------ //
//                Evoopz - Evolved Content Management System                      //
//                    Copyright (c) 2026 Evoopz.org                           //
//                       <https://www.evoopz.org/>                             //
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

/**
 * Base Controller Class for XOOPS MVC Architecture
 * 
 * Provides foundation for modern controller-based development
 * while maintaining XOOPS compatibility
 * 
 * @package     kernel
 * @subpackage  controller
 * @author	    XOOPS Community
 */

abstract class XoopsController
{
    /**
     * Database instance
     * @var XoopsDatabase
     */
    protected $db;
    
    /**
     * Template engine
     * @var XoopsTpl
     */
    protected $tpl;
    
    /**
     * Theme manager
     * @var XoopsThemeManager
     */
    protected $theme;
    
    /**
     * Request data
     * @var array
     */
    protected $request;
    
    /**
     * Response data
     * @var array
     */
    protected $response = array();
    
    /**
     * Constructor
     * 
     * @param XoopsDatabase $db Database instance
     * @param XoopsTpl $tpl Template engine
     * @param XoopsThemeManager $theme Theme manager
     */
    public function __construct($db = null, $tpl = null, $theme = null)
    {
        global $xoopsDB, $xoopsTpl;
        
        $this->db = $db ?: $xoopsDB;
        $this->tpl = $tpl ?: new EvoopzTpl();
        $this->theme = $theme ?: new XoopsThemeManager();
        
        $this->initialize();
    }
    
    /**
     * Initialize controller
     */
    protected function initialize()
    {
        $this->parseRequest();
        $this->setupTemplate();
    }
    
    /**
     * Parse incoming request
     */
    protected function parseRequest()
    {
        // Get request method
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        
        // Parse request data based on method
        switch ($method) {
            case 'GET':
                $this->request = $_GET;
                break;
            case 'POST':
                $this->request = $_POST;
                break;
            default:
                // Handle other methods (PUT, DELETE, etc.)
                $this->request = array_merge($_GET, $_POST);
                break;
        }
        
        // Sanitize request data
        $this->sanitizeRequest();
    }
    
    /**
     * Sanitize request data
     */
    protected function sanitizeRequest()
    {
        foreach ($this->request as $key => $value) {
            if (is_array($value)) {
                $this->request[$key] = $this->sanitizeArray($value);
            } else {
                $this->request[$key] = $this->sanitizeValue($value);
            }
        }
    }
    
    /**
     * Sanitize array value
     * 
     * @param array $array
     * @return array
     */
    protected function sanitizeArray($array)
    {
        $sanitized = array();
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = $this->sanitizeArray($value);
            } else {
                $sanitized[$key] = $this->sanitizeValue($value);
            }
        }
        return $sanitized;
    }
    
    /**
     * Sanitize single value
     * 
     * @param mixed $value
     * @return mixed
     */
    protected function sanitizeValue($value)
    {
        if (is_string($value)) {
            return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        } elseif (is_numeric($value)) {
            return filter_var($value, FILTER_SANITIZE_NUMBER_INT);
        } elseif (is_bool($value)) {
            return (bool)$value;
        }
        
        return $value;
    }
    
    /**
     * Setup template engine
     */
    protected function setupTemplate()
    {
        // Set XOOPS global variables
        global $xoopsUser, $xoopsModule, $xoopsConfig;
        
        $this->tpl->assign('xoops_user', $xoopsUser);
        $this->tpl->assign('xoops_module', $xoopsModule);
        $this->tpl->assign('xoops_config', $xoopsConfig);
        $this->tpl->assign('request', $this->request);
    }
    
    /**
     * Get request parameter
     * 
     * @param string $key Parameter name
     * @param mixed $default Default value
     * @return mixed
     */
    public function getParam($key, $default = null)
    {
        return $this->request[$key] ?? $default;
    }
    
    /**
     * Set response data
     * 
     * @param string $key Response key
     * @param mixed $value Response value
     */
    public function setResponse($key, $value)
    {
        $this->response[$key] = $value;
    }
    
    /**
     * Get response data
     * 
     * @param string $key Response key
     * @param mixed $default Default value
     * @return mixed
     */
    public function getResponse($key, $default = null)
    {
        return $this->response[$key] ?? $default;
    }
    
    /**
     * Render template
     * 
     * @param string $template Template name
     * @param array $data Additional template data
     */
    protected function render($template, $data = array())
    {
        $template_data = array_merge($this->response, $data);
        return $this->tpl->fetch($template, $template_data);
    }
    
    /**
     * Display template
     * 
     * @param string $template Template name
     * @param array $data Additional template data
     */
    protected function display($template, $data = array())
    {
        $template_data = array_merge($this->response, $data);
        $this->tpl->display($template, $template_data);
    }
    
    /**
     * Redirect to URL
     * 
     * @param string $url Target URL
     * @param int $status HTTP status code
     */
    protected function redirect($url, $status = 302)
    {
        if (!headers_sent()) {
            header('Location: ' . $url, true, $status);
            exit();
        }
    }
    
    /**
     * Return JSON response
     * 
     * @param mixed $data Response data
     * @param int $status HTTP status code
     */
    protected function json($data = null, $status = 200)
    {
        if (!headers_sent()) {
            header('Content-Type: application/json');
            header('HTTP/1.1 ' . $status);
        }
        
        echo json_encode($data);
        exit();
    }
    
    /**
     * Validate CSRF token
     * 
     * @param string $token Token to validate
     * @return bool
     */
    protected function validateCSRF($token)
    {
        // Simple CSRF validation - can be enhanced
        $session_token = $_SESSION['csrf_token'] ?? '';
        return hash_equals($session_token, $token);
    }
    
    /**
     * Generate CSRF token
     * 
     * @return string
     */
    protected function generateCSRF()
    {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Abstract execute method
     * Must be implemented by child controllers
     */
    abstract public function execute();
}

?>
