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
 * Modern Error Handler using Flip/Whoops for XOOPS
 * 
 * Provides beautiful error pages with stack traces, code snippets,
 * and development/production modes
 * 
 * @package     kernel
 * @subpackage  error
 * @author	    XOOPS Community
 */

// Check if Whoops is available via Composer
if (file_exists(XOOPS_ROOT_PATH . '/vendor/autoload.php')) {
    require_once XOOPS_ROOT_PATH . '/vendor/autoload.php';
}

// Fallback to manual include if Composer not available
if (!class_exists('Whoops\Run')) {
    // Manual Whoops include for systems without Composer
    if (!class_exists('XoopsErrorHandler')) {
        require_once XOOPS_ROOT_PATH . '/class/errorhandler/WhoopsHandler.php';
    }
}

/**
 * XOOPS Error Handler with Whoops integration
 */
class XoopsErrorHandler
{
    /**
     * Whoops runner instance
     * @var \Whoops\Run|XoopsWhoopsHandler
     */
    private $whoops;
    
    /**
     * Error handler instance
     * @var XoopsErrorHandler
     */
    private static $instance = null;
    
    /**
     * Development mode
     * @var bool
     */
    private $development_mode = false;
    
    /**
     * Theme manager
     * @var XoopsThemeManager
     */
    private $theme_manager;
    
    /**
     * Constructor
     * 
     * @param bool $development Development mode flag
     * @param XoopsThemeManager $theme_manager Theme manager instance
     */
    public function __construct($development = false, $theme_manager = null)
    {
        $this->development_mode = $development;
        $this->theme_manager = $theme_manager;
        
        $this->initializeWhoops();
    }
    
    /**
     * Get singleton instance
     * 
     * @param bool $development Development mode
     * @param XoopsThemeManager $theme_manager Theme manager
     * @return XoopsErrorHandler
     */
    public static function getInstance($development = false, $theme_manager = null)
    {
        if (self::$instance === null) {
            self::$instance = new self($development, $theme_manager);
        }
        return self::$instance;
    }
    
    /**
     * Initialize Whoops error handler
     */
    private function initializeWhoops()
    {
        if (class_exists('Whoops\Run')) {
            $this->whoops = new \Whoops\Run();
            
            // Add custom handlers
            $this->whoops->pushHandler(new \Whoops\Handler\PrettyPageHandler());
            $this->whoops->pushHandler(new \Whoops\Handler\JsonResponseHandler());
            
            // Register error/exception handlers
            $this->registerHandlers();
        } else {
            // Fallback handler
            $this->whoops = new XoopsWhoopsHandler();
            $this->registerHandlers();
        }
    }
    
    /**
     * Register error and exception handlers
     */
    private function registerHandlers()
    {
        // Register exception handler
        set_exception_handler(array($this, 'handleException'));
        
        // Register error handler
        set_error_handler(array($this, 'handleError'));
        
        // Register shutdown handler for fatal errors
        register_shutdown_function(array($this, 'handleShutdown'));
    }
    
    /**
     * Handle exceptions
     * 
     * @param Throwable $exception
     */
    public function handleException($exception)
    {
        $this->logError($exception);
        
        if ($this->development_mode) {
            $this->whoops->handleException($exception);
        } else {
            $this->showProductionError($exception);
        }
    }
    
    /**
     * Handle PHP errors
     * 
     * @param int $errno Error level
     * @param string $errstr Error message
     * @param string $errfile Error file
     * @param int $errline Error line
     */
    public function handleError($errno, $errstr, $errfile, $errline)
    {
        // Don't handle suppressed errors
        if (!(error_reporting() & $errno)) {
            return false;
        }
        
        $error = new ErrorException($errstr, $errno, $errfile, $errline);
        $this->logError($error);
        
        if ($this->development_mode) {
            $this->whoops->handleException($error);
        } else {
            $this->showProductionError($error);
        }
        
        return true;
    }
    
    /**
     * Handle fatal errors on shutdown
     */
    public function handleShutdown()
    {
        $error = error_get_last();
        
        if ($error && $error['type'] === E_ERROR) {
            $exception = new ErrorException(
                $error['message'], 
                $error['type'], 
                $error['file'], 
                $error['line']
            );
            
            $this->logError($exception);
            
            if ($this->development_mode) {
                $this->whoops->handleException($exception);
            } else {
                $this->showProductionError($exception);
            }
        }
    }
    
    /**
     * Log error to file
     * 
     * @param Throwable $error
     */
    private function logError($error)
    {
        $log_file = XOOPS_ROOT_PATH . '/logs/errors.log';
        $log_dir = dirname($log_file);
        
        // Create logs directory if it doesn't exist
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        
        $timestamp = date('Y-m-d H:i:s');
        $message = sprintf(
            "[%s] %s: %s in %s on line %d\n",
            $timestamp,
            get_class($error),
            $error->getMessage(),
            $error->getFile(),
            $error->getLine()
        );
        
        file_put_contents($log_file, $message, FILE_APPEND | LOCK_EX);
    }
    
    /**
     * Show production error page
     * 
     * @param Throwable $error
     */
    private function showProductionError($error)
    {
        // Clean output buffer
        if (ob_get_level()) {
            ob_clean();
        }
        
        // Set error headers
        if (!headers_sent()) {
            header('HTTP/1.1 500 Internal Server Error');
            header('Content-Type: text/html; charset=utf-8');
        }
        
        // Try to show themed error page
        if ($this->theme_manager) {
            $this->showThemedError($error);
        } else {
            $this->showBasicError($error);
        }
        
        exit(1);
    }
    
    /**
     * Show themed error page
     * 
     * @param Throwable $error
     */
    private function showThemedError($error)
    {
        $error_data = array(
            'error_code' => $error->getCode(),
            'error_message' => $error->getMessage(),
            'error_file' => $error->getFile(),
            'error_line' => $error->getLine(),
            'error_trace' => $error->getTraceAsString(),
            'is_development' => $this->development_mode
        );
        
        try {
            // Use theme system if available
            $template = new EvoopzTpl(array('theme' => $this->theme_manager->getCurrentTheme()));
            $template->assign($error_data);
            $template->display('error/error');
        } catch (Exception $e) {
            $this->showBasicError($error);
        }
    }
    
    /**
     * Show basic error page (fallback)
     * 
     * @param Throwable $error
     */
    private function showBasicError($error)
    {
        $is_development = $this->development_mode ? 'true' : 'false';
        $error_message = htmlspecialchars($error->getMessage());
        $error_file = htmlspecialchars($error->getFile());
        $error_line = $error->getLine();
        
        echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - XOOPS</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f8f9fa;
            margin: 0;
            padding: 2rem;
        }
        .error-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .error-title {
            color: #e74c3c;
            margin-bottom: 1rem;
        }
        .error-details {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }
        .back-link {
            color: #3498db;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1 class="error-title">⚠️ An Error Occurred</h1>
        <p><strong>Error:</strong> {$error_message}</p>
        
        <div class="error-details">
            <strong>File:</strong> {$error_file}<br>
            <strong>Line:</strong> {$error_line}<br>
            <strong>Development Mode:</strong> {$is_development}
        </div>
        
        <p><a href="javascript:history.back()" class="back-link">← Go Back</a></p>
    </div>
</body>
</html>
HTML;
    }
    
    /**
     * Enable development mode
     */
    public function enableDevelopment()
    {
        $this->development_mode = true;
    }
    
    /**
     * Disable development mode (production)
     */
    public function disableDevelopment()
    {
        $this->development_mode = false;
    }
    
    /**
     * Check if in development mode
     * 
     * @return bool
     */
    public function isDevelopment()
    {
        return $this->development_mode;
    }
    
    /**
     * Get Whoops instance
     * 
     * @return \Whoops\Run|XoopsWhoopsHandler
     */
    public function getWhoops()
    {
        return $this->whoops;
    }
}

?>
