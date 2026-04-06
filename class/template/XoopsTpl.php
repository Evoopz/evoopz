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
 * Legacy XOOPS Template Compatibility Layer
 * 
 * Provides backward compatibility for existing XOOPS template code
 * while using the modern EvoopzTemplateEngine underneath
 */
class XoopsTpl
{
    private EvoopzTemplateEngine $engine;
    private array $assignedVars = [];
    
    public function __construct()
    {
        $this->engine = EvoopzTemplateEngine::createXoopsTemplate();
    }
    
    /**
     * Assign variable to template
     */
    public function assign(string $name, mixed $value = null): void
    {
        if (is_array($name)) {
            $this->engine->assignArray($name);
            $this->assignedVars = array_merge($this->assignedVars, $name);
        } else {
            $this->engine->assign($name, $value);
            $this->assignedVars[$name] = $value;
        }
    }
    
    /**
     * Assign variable by reference
     */
    public function assign_by_ref(string $name, mixed &$value): void
    {
        $this->engine->assign($name, $value);
        $this->assignedVars[$name] = &$value;
    }
    
    /**
     * Append to array variable
     */
    public function append(string $name, mixed $value = null, bool $merge = false): void
    {
        if ($merge && is_array($value)) {
            $current = $this->engine->getTemplateVars($name) ?: [];
            $this->engine->assign($name, array_merge($current, $value));
        } else {
            $this->engine->append($name, $value);
        }
    }
    
    /**
     * Append by reference
     */
    public function append_by_ref(string $name, mixed &$value): void
    {
        $this->engine->append($name, $value);
    }
    
    /**
     * Clear all assigned variables
     */
    public function clear_all_assign(): void
    {
        $this->engine->clearAllAssign();
        $this->assignedVars = [];
    }
    
    /**
     * Clear assigned variable
     */
    public function clear_assign(string $name): void
    {
        $this->engine->clearAssign($name);
        unset($this->assignedVars[$name]);
    }
    
    /**
     * Get assigned variable
     */
    public function get_template_vars(string $name = null): mixed
    {
        return $this->engine->getTemplateVars($name);
    }
    
    /**
     * Fetch template content
     */
    public function fetch(string $resource_name, string $cache_id = null, string $compile_id = null): string
    {
        return $this->engine->fetch($resource_name);
    }
    
    /**
     * Display template
     */
    public function display(string $resource_name, string $cache_id = null, string $compile_id = null): void
    {
        $this->engine->display($resource_name);
    }
    
    /**
     * Check if template exists
     */
    public function template_exists(string $resource_name): bool
    {
        return $this->engine->templateExists($resource_name);
    }
    
    /**
     * Set template directory
     */
    public function setTemplateDir(string $template_dir): void
    {
        $this->engine->addTemplateDir($template_dir);
    }
    
    /**
     * Set compile directory
     */
    public function setCompileDir(string $compile_dir): void
    {
        // Plates doesn't use compile directory like Smarty
        // This is for compatibility only
    }
    
    /**
     * Set config directory
     */
    public function setConfigDir(string $config_dir): void
    {
        // Plates doesn't use config directory like Smarty
        // This is for compatibility only
    }
    
    /**
     * Set plugins directory
     */
    public function setPluginsDir(array $plugins_dir): void
    {
        // Plates doesn't use plugins directory like Smarty
        // This is for compatibility only
    }
    
    /**
     * Set debugging
     */
    public function setDebugging(bool $debugging): void
    {
        $this->engine->setDebugging($debugging);
    }
    
    /**
     * Set caching
     */
    public function setCaching(bool $caching): void
    {
        $this->engine->setCaching($caching);
    }
    
    /**
     * Set cache lifetime
     */
    public function setCacheLifetime(int $cache_lifetime): void
    {
        $this->engine->setCaching(true, $cache_lifetime);
    }
    
    /**
     * Register function
     */
    public function register_function(string $name, callable $function): void
    {
        $this->engine->registerFunction($name, $function);
    }
    
    /**
     * Register modifier
     */
    public function register_modifier(string $name, callable $modifier): void
    {
        $this->engine->registerModifier($name, $modifier);
    }
    
    /**
     * Register block
     */
    public function register_block(string $name, callable $block): void
    {
        $this->engine->registerBlock($name, $block);
    }
    
    /**
     * Register object
     */
    public function register_object(string $name, object $object, array $allowed_methods = []): void
    {
        $this->engine->registerFunction($name, function() use ($object) {
            return $object;
        });
    }
    
    /**
     * Register resource
     */
    public function register_resource(string $name, array $resource): void
    {
        // For database templates and custom resources
        // Implementation depends on resource type
    }
    
    /**
     * Load configuration file
     */
    public function config_load(string $file, string $section = null): void
    {
        $this->engine->configLoad($file, $section);
    }
    
    /**
     * Get config variable
     */
    public function getConfigVariable(string $name): mixed
    {
        // Implementation depends on config system
        return null;
    }
    
    /**
     * Get template name
     */
    public function getTemplateFile(string $resource_name): string
    {
        // Return the actual template file path
        return $resource_name;
    }
    
    /**
     * Trigger error
     */
    public function trigger_error(string $error_msg, int $error_type = E_USER_WARNING): void
    {
        trigger_error("XoopsTpl Error: $error_msg", $error_type);
    }
    
    /**
     * Get security settings
     */
    public function getSecuritySettings(): array
    {
        // Plates doesn't have the same security model as Smarty
        return [];
    }
    
    /**
     * Set security settings
     */
    public function setSecuritySettings(array $security): void
    {
        $this->engine->securitySettings($security);
    }
    
    /**
     * Check if template is cached
     */
    public function is_cached(string $resource_name, string $cache_id = null): bool
    {
        // Plates doesn't have built-in caching like Smarty
        return false;
    }
    
    /**
     * Clear cache
     */
    public function clear_cache(string $resource_name = null, string $cache_id = null, string $compile_id = null): void
    {
        $this->engine->clearCache();
    }
    
    /**
     * Clear all cache
     */
    public function clear_all_cache(): void
    {
        $this->engine->clearCache();
    }
    
    /**
     * Get registered functions
     */
    public function get_registered_functions(): array
    {
        // Implementation would depend on Plates internals
        return [];
    }
    
    /**
     * Get registered modifiers
     */
    public function get_registered_modifiers(): array
    {
        // Implementation would depend on Plates internals
        return [];
    }
    
    /**
     * Get registered blocks
     */
    public function get_registered_blocks(): array
    {
        // Implementation would depend on Plates internals
        return [];
    }
    
    /**
     * Get registered objects
     */
    public function get_registered_objects(): array
    {
        // Implementation would depend on Plates internals
        return [];
    }
    
    /**
     * Get registered resources
     */
    public function get_registered_resources(): array
    {
        // Implementation would depend on Plates internals
        return [];
    }
    
    /**
     * Get template variables
     */
    public function getTemplateVars(): array
    {
        return $this->assignedVars;
    }
    
    /**
     * XOOPS-specific methods
     */
    
    /**
     * XOOPS module template fetch
     */
    public function fetchModuleTemplate(string $module, string $template): string
    {
        $templatePath = "$module/$template";
        return $this->engine->fetch($templatePath);
    }
    
    /**
     * XOOPS database template fetch
     */
    public function fetchDbTemplate(string $template): string
    {
        return $this->engine->fetchDb($template);
    }
    
    /**
     * XOOPS block template fetch
     */
    public function fetchBlockTemplate(string $block): string
    {
        return $this->engine->fetch("blocks/$block");
    }
    
    /**
     * XOOPS admin template fetch
     */
    public function fetchAdminTemplate(string $template): string
    {
        return $this->engine->fetch("admin/$template");
    }
    
    /**
     * Legacy constructor for backward compatibility
     */
    public function XoopsTpl()
    {
        self::__construct();
    }
}
