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
 * Fallback Plates Engine for systems without Composer
 * 
 * Lightweight PHP template engine compatible with Plates syntax
 * 
 * @package     kernel
 * @subpackage  template
 * @author	    XOOPS Community
 */

class XoopsPlatesEngine
{
    /**
     * Template folders
     * @var array
     */
    private $folders = array();
    
    /**
     * Cache directory
     * @var string
     */
    private $cache_dir = null;
    
    /**
     * Cache enabled
     * @var bool
     */
    private $cache_enabled = false;
    
    /**
     * Add template folder
     * 
     * @param string $path Folder path
     */
    public function addFolder($path)
    {
        if (is_dir($path)) {
            $this->folders[] = $path;
        }
    }
    
    /**
     * Set cache directory
     * 
     * @param string $dir Cache directory
     */
    public function setCache($dir)
    {
        $this->cache_dir = $dir;
        $this->cache_enabled = is_writable($dir);
    }
    
    /**
     * Render template
     * 
     * @param string $template Template name
     * @param array $data Template data
     * @return string Rendered output
     */
    public function render($template, $data = array())
    {
        $template_file = $this->findTemplate($template);
        
        if (!$template_file) {
            throw new Exception("Template '{$template}' not found");
        }
        
        // Extract data variables
        extract($data);
        
        // Start output buffering
        ob_start();
        
        // Include template
        include $template_file;
        
        // Get buffered content
        $content = ob_get_clean();
        
        // Cache if enabled
        if ($this->cache_enabled && $this->cache_dir) {
            $cache_file = $this->cache_dir . '/' . md5($template . serialize($data)) . '.php';
            file_put_contents($cache_file, $content);
        }
        
        return $content;
    }
    
    /**
     * Find template file
     * 
     * @param string $template Template name
     * @return string|false Template file path
     */
    private function findTemplate($template)
    {
        // Check cache first
        if ($this->cache_enabled && $this->cache_dir) {
            $cache_file = $this->cache_dir . '/' . md5($template) . '.php';
            if (file_exists($cache_file)) {
                return $cache_file;
            }
        }
        
        // Search in folders
        foreach ($this->folders as $folder) {
            $file = $folder . '/' . $template . '.php';
            if (file_exists($file)) {
                return $file;
            }
        }
        
        return false;
    }
}

?>
