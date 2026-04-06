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
 * XOOPS Theme Manager
 * 
 * Manages themes, layouts, and template inheritance
 * 
 * @package     kernel
 * @subpackage  theme
 * @author	    XOOPS Community
 */

class XoopsThemeManager
{
    /**
     * Current theme
     * @var string
     */
    private $current_theme = 'default';
    
    /**
     * Theme configuration
     * @var array
     */
    private $theme_config = array();
    
    /**
     * Available themes
     * @var array
     */
    private $available_themes = array();
    
    /**
     * Constructor
     */
    public function __construct()
    {
        $this->loadAvailableThemes();
        $this->setCurrentTheme();
    }
    
    /**
     * Load available themes
     */
    private function loadAvailableThemes()
    {
        $themes_dir = XOOPS_ROOT_PATH . '/themes';
        
        if (is_dir($themes_dir)) {
            $dirs = scandir($themes_dir);
            foreach ($dirs as $dir) {
                if ($dir[0] !== '.' && $dir !== '..' && is_dir($themes_dir . '/' . $dir)) {
                    $this->available_themes[$dir] = $this->getThemeInfo($dir);
                }
            }
        }
    }
    
    /**
     * Set current theme from configuration
     */
    private function setCurrentTheme()
    {
        global $xoopsConfig;
        
        if (isset($xoopsConfig['theme_set'])) {
            $this->current_theme = $xoopsConfig['theme_set'];
        }
        
        // Load theme configuration
        $this->loadThemeConfig($this->current_theme);
    }
    
    /**
     * Get theme information
     * 
     * @param string $theme_name Theme name
     * @return array Theme information
     */
    private function getThemeInfo($theme_name)
    {
        $theme_path = XOOPS_ROOT_PATH . '/themes/' . $theme_name;
        $info = array(
            'name' => $theme_name,
            'title' => ucfirst($theme_name),
            'description' => '',
            'version' => '1.0',
            'author' => 'Unknown',
            'screenshots' => array(),
            'layouts' => array('default'),
            'css_files' => array(),
            'js_files' => array()
        );
        
        // Load theme.php if exists
        $theme_file = $theme_path . '/theme.php';
        if (file_exists($theme_file)) {
            include $theme_file;
            if (isset($theme_info)) {
                $info = array_merge($info, $theme_info);
            }
        }
        
        // Scan for assets
        if (is_dir($theme_path)) {
            $info['screenshots'] = $this->findScreenshots($theme_path);
            $info['css_files'] = $this->findCSSFiles($theme_path);
            $info['js_files'] = $this->findJSFiles($theme_path);
            $info['layouts'] = $this->findLayouts($theme_path);
        }
        
        return $info;
    }
    
    /**
     * Load theme configuration
     * 
     * @param string $theme_name Theme name
     */
    private function loadThemeConfig($theme_name)
    {
        $theme_config_file = XOOPS_ROOT_PATH . '/themes/' . $theme_name . '/config.php';
        
        if (file_exists($theme_config_file)) {
            include $theme_config_file;
            if (isset($theme_config)) {
                $this->theme_config = $theme_config;
            }
        }
    }
    
    /**
     * Find theme screenshots
     * 
     * @param string $theme_path Theme directory
     * @return array Screenshot paths
     */
    private function findScreenshots($theme_path)
    {
        $screenshots = array();
        $screenshot_dir = $theme_path . '/screenshots';
        
        if (is_dir($screenshot_dir)) {
            $files = scandir($screenshot_dir);
            foreach ($files as $file) {
                if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $file)) {
                    $screenshots[] = 'themes/' . basename($theme_path) . '/screenshots/' . $file;
                }
            }
        }
        
        return $screenshots;
    }
    
    /**
     * Find CSS files
     * 
     * @param string $theme_path Theme directory
     * @return array CSS file paths
     */
    private function findCSSFiles($theme_path)
    {
        $css_files = array();
        $css_dir = $theme_path . '/css';
        
        if (is_dir($css_dir)) {
            $files = scandir($css_dir);
            foreach ($files as $file) {
                if (preg_match('/\.css$/i', $file)) {
                    $css_files[] = 'themes/' . basename($theme_path) . '/css/' . $file;
                }
            }
        }
        
        return $css_files;
    }
    
    /**
     * Find JavaScript files
     * 
     * @param string $theme_path Theme directory
     * @return array JS file paths
     */
    private function findJSFiles($theme_path)
    {
        $js_files = array();
        $js_dir = $theme_path . '/js';
        
        if (is_dir($js_dir)) {
            $files = scandir($js_dir);
            foreach ($files as $file) {
                if (preg_match('/\.js$/i', $file)) {
                    $js_files[] = 'themes/' . basename($theme_path) . '/js/' . $file;
                }
            }
        }
        
        return $js_files;
    }
    
    /**
     * Find layout files
     * 
     * @param string $theme_path Theme directory
     * @return array Layout names
     */
    private function findLayouts($theme_path)
    {
        $layouts = array('default');
        $layouts_dir = $theme_path . '/layouts';
        
        if (is_dir($layouts_dir)) {
            $files = scandir($layouts_dir);
            foreach ($files as $file) {
                if (preg_match('/\.php$/i', $file) && $file[0] !== '.') {
                    $layout_name = basename($file, '.php');
                    $layouts[] = $layout_name;
                }
            }
        }
        
        return array_unique($layouts);
    }
    
    /**
     * Get current theme
     * 
     * @return string
     */
    public function getCurrentTheme()
    {
        return $this->current_theme;
    }
    
    /**
     * Get available themes
     * 
     * @return array
     */
    public function getAvailableThemes()
    {
        return $this->available_themes;
    }
    
    /**
     * Set theme
     * 
     * @param string $theme_name Theme name
     * @return bool Success
     */
    public function setTheme($theme_name)
    {
        if (!isset($this->available_themes[$theme_name])) {
            return false;
        }
        
        $this->current_theme = $theme_name;
        $this->loadThemeConfig($theme_name);
        
        // Update XOOPS configuration
        global $xoopsConfig;
        $xoopsConfig['theme_set'] = $theme_name;
        
        return true;
    }
    
    /**
     * Get theme configuration
     * 
     * @return array
     */
    public function getThemeConfig()
    {
        return $this->theme_config;
    }
    
    /**
     * Get theme asset URL
     * 
     * @param string $asset Asset path
     * @return string Full URL
     */
    public function getAssetURL($asset)
    {
        return XOOPS_URL . '/themes/' . $this->current_theme . '/' . ltrim($asset, '/');
    }
    
    /**
     * Get theme template path
     * 
     * @param string $template Template name
     * @return string Template path
     */
    public function getTemplatePath($template)
    {
        $theme_path = XOOPS_ROOT_PATH . '/themes/' . $this->current_theme;
        
        // Check for theme-specific template
        $theme_template = $theme_path . '/' . $template . '.php';
        if (file_exists($theme_template)) {
            return $theme_template;
        }
        
        // Fallback to default layout
        $layout_template = $theme_path . '/layouts/default.php';
        if (file_exists($layout_template)) {
            return $layout_template;
        }
        
        // Ultimate fallback
        return XOOPS_ROOT_PATH . '/themes/default/layouts/default.php';
    }
}

?>
