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

use League\Plates\Engine;
use League\Plates\Extension\URI;
use League\Plates\Extension\Asset;

/**
 * Modern Evoopz Template Engine using League Plates
 * 
 * Replaces legacy Smarty 2.x with modern Plates 3.x
 * Provides PHP 8.2+ compatible templating with enhanced security
 */
class EvoopzTemplateEngine
{
    private Engine $engine;
    private array $data = [];
    private array $globals = [];
    private string $templateDir;
    private string $compileDir;
    private bool $debugging = false;
    
    public function __construct(string $templateDir = 'templates', string $compileDir = 'templates_c')
    {
        $this->templateDir = $templateDir;
        $this->compileDir = $compileDir;
        
        $this->engine = new Engine($templateDir);
        $this->setupEngine();
    }
    
    /**
     * Setup Plates engine with extensions
     */
    private function setupEngine(): void
    {
        // Add URI extension for URL generation
        $this->engine->loadExtension(new URI([
            'public' => $this->getBaseUrl(),
            'assets' => $this->getAssetsUrl()
        ]));
        
        // Add Asset extension for asset management
        $this->engine->loadExtension(new Asset($this->getAssetsUrl(), true));
        
        // Set file extension
        $this->engine->setFileExtension('php');
        
        // Add custom functions
        $this->addCustomFunctions();
    }
    
    /**
     * Add custom template functions for XOOPS compatibility
     */
    private function addCustomFunctions(): void
    {
        // XOOPS URL function
        $this->engine->registerFunction('xoops_url', function() {
            return $this->getBaseUrl();
        });
        
        // XOOPS theme URL function  
        $this->engine->registerFunction('xoops_themeurl', function() {
            return $this->getThemeUrl();
        });
        
        // XOOPS module URL function
        $this->engine->registerFunction('xoops_moduleurl', function(string $module) {
            return $this->getBaseUrl() . '/modules/' . $module;
        });
        
        // XOOPS constants function
        $this->engine->registerFunction('xoops_const', function(string $constant) {
            return defined($constant) ? constant($constant) : '';
        });
        
        // Translate function
        $this->engine->registerFunction('translate', function(string $key, string $domain = 'default') {
            return $this->translate($key, $domain);
        });
        
        // Date formatting
        $this->engine->registerFunction('format_date', function(string $date, string $format = 'Y-m-d H:i:s') {
            return date($format, strtotime($date));
        });
        
        // Currency formatting
        $this->engine->registerFunction('format_currency', function(float $amount, string $currency = 'USD') {
            return number_format($amount, 2) . ' ' . $currency;
        });
        
        // Truncate text
        $this->engine->registerFunction('truncate', function(string $text, int $length = 100, string $suffix = '...') {
            return strlen($text) > $length ? substr($text, 0, $length) . $suffix : $text;
        });
    }
    
    /**
     * Assign variable to template
     */
    public function assign(string $name, mixed $value): self
    {
        $this->data[$name] = $value;
        return $this;
    }
    
    /**
     * Assign multiple variables
     */
    public function assignArray(array $data): self
    {
        $this->data = array_merge($this->data, $data);
        return $this;
    }
    
    /**
     * Assign global variable (available in all templates)
     */
    public function assignGlobal(string $name, mixed $value): self
    {
        $this->globals[$name] = $value;
        $this->engine->addData([$name => $value]);
        return $this;
    }
    
    /**
     * Append to array variable
     */
    public function append(string $name, mixed $value): self
    {
        if (!isset($this->data[$name]) || !is_array($this->data[$name])) {
            $this->data[$name] = [];
        }
        $this->data[$name][] = $value;
        return $this;
    }
    
    /**
     * Clear all assigned variables
     */
    public function clearAllAssign(): self
    {
        $this->data = [];
        return $this;
    }
    
    /**
     * Clear specific variable
     */
    public function clearAssign(string $name): self
    {
        unset($this->data[$name]);
        return $this;
    }
    
    /**
     * Get assigned variable
     */
    public function getTemplateVars(string $name = null): mixed
    {
        if ($name === null) {
            return $this->data;
        }
        return $this->data[$name] ?? null;
    }
    
    /**
     * Render template
     */
    public function fetch(string $template, array $data = []): string
    {
        $templateData = array_merge($this->globals, $this->data, $data);
        
        try {
            return $this->engine->render($template, $templateData);
        } catch (Exception $e) {
            if ($this->debugging) {
                throw new RuntimeException('Template error: ' . $e->getMessage(), 0, $e);
            }
            
            // Fallback to error template
            return $this->renderErrorTemplate($e);
        }
    }
    
    /**
     * Display template (echo output)
     */
    public function display(string $template, array $data = []): void
    {
        echo $this->fetch($template, $data);
    }
    
    /**
     * Check if template exists
     */
    public function templateExists(string $template): bool
    {
        try {
            $this->engine->make($template);
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Add template directory
     */
    public function addTemplateDir(string $directory): self
    {
        $this->engine->addFolder($directory);
        return $this;
    }
    
    /**
     * Set debugging mode
     */
    public function setDebugging(bool $debugging): self
    {
        $this->debugging = $debugging;
        return $this;
    }
    
    /**
     * Enable/disable caching
     */
    public function setCaching(bool $caching, int $cacheLifetime = 3600): self
    {
        // Plates doesn't have built-in caching like Smarty
        // This would need to be implemented with a custom cache layer
        // For now, we'll store the setting for future implementation
        return $this;
    }
    
    /**
     * Clear cache
     */
    public function clearCache(): self
    {
        // Implementation would depend on cache system used
        return $this;
    }
    
    /**
     * Register plugin function
     */
    public function registerFunction(string $name, callable $function): self
    {
        $this->engine->registerFunction($name, $function);
        return $this;
    }
    
    /**
     * Register plugin modifier (filter)
     */
    public function registerModifier(string $name, callable $modifier): self
    {
        $this->engine->registerFunction($name, $modifier);
        return $this;
    }
    
    /**
     * Register block plugin
     */
    public function registerBlock(string $name, callable $block): self
    {
        $this->engine->registerFunction($name, $block);
        return $this;
    }
    
    /**
     * XOOPS compatibility methods
     */
    
    /**
     * XOOPS fetch method compatibility
     */
    public function fetchDb(string $template): string
    {
        // For database-stored templates, implement retrieval logic
        return $this->fetch($template);
    }
    
    /**
     * XOOPS config method compatibility
     */
    public function configLoad(string $file, string $section = null): self
    {
        // Load configuration from file
        // Implementation depends on config format
        return $this;
    }
    
    /**
     * XOOPS security settings compatibility
     */
    public function securitySettings(array $settings): self
    {
        // Plates doesn't have the same security model as Smarty
        // Security is handled at the PHP level
        return $this;
    }
    
    /**
     * Helper methods
     */
    
    private function getBaseUrl(): string
    {
        return defined('EVOOPZ_URL') ? EVOOPZ_URL : 'http://localhost';
    }
    
    private function getThemeUrl(): string
    {
        return $this->getBaseUrl() . '/themes/default';
    }
    
    private function getAssetsUrl(): string
    {
        return $this->getBaseUrl() . '/assets';
    }
    
    private function translate(string $key, string $domain): string
    {
        // Simple translation implementation
        // In real implementation, would use proper i18n system
        return $key;
    }
    
    private function renderErrorTemplate(Exception $e): string
    {
        return '<div class="error">Template Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
    
    /**
     * Static factory method
     */
    public static function create(string $templateDir = 'templates', string $compileDir = 'templates_c'): self
    {
        return new self($templateDir, $compileDir);
    }
    
    /**
     * Legacy XOOPS compatibility
     */
    
    /**
     * Create XOOPS-style template instance
     */
    public static function createXoopsTemplate(): self
    {
        $template = new self();
        
        // Set XOOPS-specific paths
        if (defined('EVOOPZ_ROOT_PATH')) {
            $template->addTemplateDir(EVOOPZ_ROOT_PATH . '/themes/default/templates');
            $template->addTemplateDir(EVOOPZ_ROOT_PATH . '/modules');
        }
        
        return $template;
    }
}

/**
 * Template Manager for managing multiple template instances
 */
class EvoopzTemplateManager
{
    private static array $instances = [];
    private static string $defaultTemplateDir = 'templates';
    private static string $defaultCompileDir = 'templates_c';
    
    public static function getInstance(string $name = 'default'): EvoopzTemplateEngine
    {
        if (!isset(self::$instances[$name])) {
            self::$instances[$name] = new EvoopzTemplateEngine(
                self::$defaultTemplateDir,
                self::$defaultCompileDir
            );
        }
        
        return self::$instances[$name];
    }
    
    public static function setDefaultPaths(string $templateDir, string $compileDir): void
    {
        self::$defaultTemplateDir = $templateDir;
        self::$defaultCompileDir = $compileDir;
    }
    
    public static function clearInstances(): void
    {
        self::$instances = [];
    }
}
