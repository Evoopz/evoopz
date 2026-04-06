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
 * Modern Plates-based Template Engine for XOOPS
 * 
 * @package     kernel
 * @subpackage  template
 * 
 * @author	    XOOPS Community
 * @copyright	copyright (c) 2000-2023 XOOPS.org
 */

// Check if Plates is available via Composer
if (file_exists(XOOPS_ROOT_PATH . '/vendor/autoload.php')) {
    require_once XOOPS_ROOT_PATH . '/vendor/autoload.php';
}

// Fallback to manual include if Composer not available
if (!class_exists('League\Plates\Engine')) {
    // Manual Plates include for systems without Composer
    if (!class_exists('XoopsPlatesEngine')) {
        require_once XOOPS_ROOT_PATH . '/class/plates/Engine.php';
    }
}

/**
 * XOOPS Template Engine using Plates
 * 
 * Modern replacement for Smarty with theme support and MVC compatibility
 */
class XoopsTpl
{
    /**
     * Plates engine instance
     * @var \League\Plates\Engine|XoopsPlatesEngine
     */
    private $engine;
    
    /**
     * Template data
     * @var array
     */
    private $data = array();
    
    /**
     * Current theme
     * @var string
     */
    private $theme = 'default';
    
    /**
     * Template directories
     * @var array
     */
    private $template_dirs = array();
    
    /**
     * Cache directory
     * @var string
     */
    private $cache_dir = '';
    
    /**
     * XOOPS configuration
     * @var array
     */
    private $xoops_config = array();
    
    /**
     * Constructor
     * 
     * @param array $options Template options
     */
    public function __construct($options = array())
    {
        global $xoopsConfig;
        $this->xoops_config = &$xoopsConfig;
        
        // Initialize template directories
        $this->template_dirs = array(
            XOOPS_ROOT_PATH . '/themes',
            XOOPS_ROOT_PATH . '/modules',
            XOOPS_ROOT_PATH . '/views'
        );
        
        // Set cache directory
        $this->cache_dir = XOOPS_ROOT_PATH . '/cache/templates';
        
        // Initialize Plates engine
        if (class_exists('League\Plates\Engine')) {
            $this->engine = new \League\Plates\Engine();
            $this->setupPlatesEngine();
        } else {
            // Fallback engine
            $this->engine = new XoopsPlatesEngine();
        }
        
        // Apply options
        $this->applyOptions($options);
    }
    
    /**
     * Setup Plates engine with XOOPS paths
     */
    private function setupPlatesEngine()
    {
        // Add template directories
        foreach ($this->template_dirs as $dir) {
            if (is_dir($dir)) {
                $this->engine->addFolder($dir);
            }
        }
        
        // Set cache directory if writable
        if (is_writable($this->cache_dir)) {
            $this->engine->setCache($this->cache_dir);
        }
    }
    
    /**
     * Apply template options
     * 
     * @param array $options
     */
    private function applyOptions($options)
    {
        if (isset($options['theme'])) {
            $this->setTheme($options['theme']);
        }
        
        if (isset($options['cache_dir'])) {
            $this->cache_dir = $options['cache_dir'];
        }
        
        if (isset($options['template_dirs'])) {
            $this->template_dirs = array_merge($this->template_dirs, $options['template_dirs']);
        }
    }
    
    /**
     * Set current theme
     * 
     * @param string $theme Theme name
     */
    public function setTheme($theme)
    {
        $this->theme = $theme;
        
        // Add theme-specific template directory
        $theme_dir = XOOPS_ROOT_PATH . '/themes/' . $theme;
        if (is_dir($theme_dir)) {
            array_unshift($this->template_dirs, $theme_dir);
            $this->setupPlatesEngine();
        }
    }
    
    /**
     * Get current theme
     * 
     * @return string
     */
    public function getTheme()
    {
        return $this->theme;
    }
    
    /**
     * Assign variable to template
     * 
     * @param string $key Variable name
     * @param mixed $value Variable value
     */
    public function assign($key, $value = null)
    {
        if (is_array($key)) {
            $this->data = array_merge($this->data, $key);
        } else {
            $this->data[$key] = $value;
        }
    }
    
    /**
     * Clear all assigned variables
     */
    public function clear_all_assign()
    {
        $this->data = array();
    }
    
    /**
     * Render template
     * 
     * @param string $template Template name
     * @param array $data Additional data
     * @return string Rendered output
     */
    public function fetch($template, $data = array())
    {
        $merged_data = array_merge($this->data, $data);
        
        // Add XOOPS global data
        $merged_data['xoops'] = $this->xoops_config;
        $merged_data['xoops_theme'] = $this->theme;
        $merged_data['xoops_url'] = XOOPS_URL;
        $merged_data['xoops_rootpath'] = XOOPS_ROOT_PATH;
        
        // Add user data if available
        global $xoopsUser;
        if (is_object($xoopsUser)) {
            $merged_data['xoops_user'] = $xoopsUser;
        }
        
        // Add module data if available
        global $xoopsModule;
        if (is_object($xoopsModule)) {
            $merged_data['xoops_module'] = $xoopsModule;
        }
        
        try {
            return $this->engine->render($template, $merged_data);
        } catch (Exception $e) {
            // Fallback to error template
            return $this->renderError($e->getMessage(), $template);
        }
    }
    
    /**
     * Display template (echo output)
     * 
     * @param string $template Template name
     * @param array $data Additional data
     */
    public function display($template, $data = array())
    {
        echo $this->fetch($template, $data);
    }
    
    /**
     * Render error page
     * 
     * @param string $message Error message
     * @param string $template Failed template
     * @return string
     */
    private function renderError($message, $template = '')
    {
        $error_data = array(
            'error_message' => $message,
            'template' => $template,
            'theme' => $this->theme,
            'backtrace' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)
        );
        
        // Try to render error template
        try {
            return $this->engine->render('error/template_error', $error_data);
        } catch (Exception $e) {
            // Ultimate fallback
            return "<h1>Template Error</h1><p>{$message}</p><pre>{$template}</pre>";
        }
    }
    
    /**
     * Check if template exists
     * 
     * @param string $template Template name
     * @return bool
     */
    public function template_exists($template)
    {
        foreach ($this->template_dirs as $dir) {
            $template_file = $dir . '/' . $template . '.php';
            if (file_exists($template_file)) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Get available themes
     * 
     * @return array
     */
    public function getAvailableThemes()
    {
        $themes_dir = XOOPS_ROOT_PATH . '/themes';
        $themes = array();
        
        if (is_dir($themes_dir)) {
            $dirs = scandir($themes_dir);
            foreach ($dirs as $dir) {
                if ($dir[0] !== '.' && is_dir($themes_dir . '/' . $dir)) {
                    $themes[$dir] = $this->getThemeInfo($dir);
                }
            }
        }
        
        return $themes;
    }
    
    /**
     * Get theme information
     * 
     * @param string $theme Theme name
     * @return array
     */
    private function getThemeInfo($theme)
    {
        $theme_file = XOOPS_ROOT_PATH . '/themes/' . $theme . '/theme.php';
        $info = array('name' => $theme, 'title' => ucfirst($theme));
        
        if (file_exists($theme_file)) {
            include $theme_file;
            if (isset($theme_info)) {
                $info = array_merge($info, $theme_info);
            }
        }
        
        return $info;
    }
    
    /**
     * Legacy Smarty compatibility methods
     */
    
    /**
     * Smarty compatibility: assign by reference
     */
    public function assign_by_ref($key, &$value)
    {
        $this->data[$key] = &$value;
    }
    
    /**
     * Smarty compatibility: append to array variable
     */
    public function append($key, $value = null)
    {
        if (!isset($this->data[$key])) {
            $this->data[$key] = array();
        }
        
        if (is_array($value)) {
            $this->data[$key] = array_merge($this->data[$key], $value);
        } else {
            $this->data[$key][] = $value;
        }
    }
    
    /**
     * Get template variables
     * 
     * @return array
     */
    public function get_template_vars()
    {
        return $this->data;
    }
    
    /**
     * Get template variable
     * 
     * @param string $key Variable name
     * @return mixed
     */
    public function get_template_var($key)
    {
        return isset($this->data[$key]) ? $this->data[$key] : null;
    }
}

?>
