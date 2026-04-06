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
 * Fallback Whoops Handler for systems without Composer
 * 
 * Lightweight error handler providing basic Whoops-like functionality
 * 
 * @package     kernel
 * @subpackage  error
 * @author	    XOOPS Community
 */

class XoopsWhoopsHandler
{
    /**
     * Handle exceptions
     * 
     * @param Throwable $exception
     */
    public function handleException($exception)
    {
        $this->outputErrorPage($exception);
    }
    
    /**
     * Output error page
     * 
     * @param Throwable $exception
     */
    private function outputErrorPage($exception)
    {
        // Clean output buffer
        if (ob_get_level()) {
            ob_clean();
        }
        
        // Set headers
        if (!headers_sent()) {
            header('HTTP/1.1 500 Internal Server Error');
            header('Content-Type: text/html; charset=utf-8');
        }
        
        $error_data = array(
            'exception' => $exception,
            'trace' => $exception->getTrace(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'message' => $exception->getMessage(),
            'code' => $exception->getCode()
        );
        
        // Try to include error template
        $error_template = XOOPS_ROOT_PATH . '/themes/default/layouts/error.php';
        if (file_exists($error_template)) {
            extract($error_data);
            include $error_template;
        } else {
            // Fallback error page
            $this->showFallbackError($exception);
        }
        
        exit(1);
    }
    
    /**
     * Show fallback error page
     * 
     * @param Throwable $exception
     */
    private function showFallbackError($exception)
    {
        $message = htmlspecialchars($exception->getMessage());
        $file = htmlspecialchars($exception->getFile());
        $line = $exception->getLine();
        $trace = htmlspecialchars($exception->getTraceAsString());
        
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
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .error-title {
            color: #e74c3c;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }
        .error-message {
            background: #fff3cd;
            color: #856404;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            border-left: 4px solid #e74c3c;
        }
        .error-details {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
            overflow: auto;
        }
        .error-trace {
            font-family: 'Courier New', monospace;
            font-size: 0.8rem;
            white-space: pre-wrap;
            max-height: 300px;
            overflow-y: auto;
        }
        .back-link {
            display: inline-block;
            margin-top: 1rem;
            color: #3498db;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border: 1px solid #3498db;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        .back-link:hover {
            background: #3498db;
            color: white;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1 class="error-title">💥 Error</h1>
        
        <div class="error-message">
            <strong>Error Message:</strong> {$message}
        </div>
        
        <div class="error-details">
            <strong>File:</strong> {$file}<br>
            <strong>Line:</strong> {$line}<br>
            <strong>Code:</strong> {$exception->getCode()}
        </div>
        
        <div class="error-details">
            <strong>Stack Trace:</strong>
            <div class="error-trace">{$trace}</div>
        </div>
        
        <a href="javascript:history.back()" class="back-link">← Go Back</a>
    </div>
</body>
</html>
HTML;
    }
    
    /**
     * Handle errors (basic implementation)
     * 
     * @param int $errno
     * @param string $errstr
     * @param string $errfile
     * @param int $errline
     */
    public function handleError($errno, $errstr, $errfile, $errline)
    {
        $exception = new ErrorException($errstr, $errno, $errfile, $errline);
        $this->handleException($exception);
        return true;
    }
}

?>
