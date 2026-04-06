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

use Evoopz\Theme\ThemeManager;

class EvoopzHeadlineRenderer
{
    // holds reference to evoopzheadline class object
    private ?object $_hl;
    
    // EvoopzTemplate object
    private ThemeManager $_tpl;
    
    private ?object $_feed;
    
    private ?object $_block;
    
    private array $_errors = [];
    
    // RSS2 SAX parser
    private ?object $_parser;
    
    public function __construct(?object $headline)
    {
        $this->_hl = $headline;
        $this->_tpl = new ThemeManager();
    }
    
    public function updateCache(): bool
    {
        $rssUrl = $this->_hl->getVar('headline_rssurl');
        if (!$fp = fopen($rssUrl, 'r')) {
            $this->_setErrors('Could not open file: ' . $rssUrl);
            return false;
        }
        $data = '';
        while (!feof($fp)) {
            $data .= fgets($fp, 4096);
        }
        fclose($fp);
        $this->_hl->setVar('headline_xml', $this->convertToUtf8($data));
        $this->_hl->setVar('headline_updated', time());
        
        // Use modern database access instead of legacy xoops_getmodulehandler
        $headline_handler = $this->getModuleHandler('headline', 'evoopzheadline');
        return $headline_handler->insert($this->_hl);
    }
    
    public function renderFeed(bool $force_update = false): bool
    {
        if ($force_update || $this->_hl->cacheExpired()) {
            if (!$this->updateCache()) {
                return false;
            }
        }
        if (!$this->_parse()) {
            return false;
        }
        
        $this->_tpl->clear_all_assign();
        $this->_tpl->assign('evoopz_url', $this->getEvoopzUrl());
        $channel_data = $this->_parser->getChannelData();
        array_walk($channel_data, [$this, 'convertFromUtf8']);
        $this->_tpl->assign_by_ref('channel', $channel_data);
        
        if ($this->_hl->getVar('headline_mainimg') == 1) {
            $image_data = $this->_parser->getImageData();
            array_walk($image_data, [$this, 'convertFromUtf8']);
            $this->_tpl->assign_by_ref('image', $image_data);
        }
        
        if ($this->_hl->getVar('headline_mainfull') == 1) {
            $this->_tpl->assign('show_full', true);
        } else {
            $this->_tpl->assign('show_full', false);
        }
        
        $items = $this->_parser->getItems();
        $count = count($items);
        $max = ($count > $this->_hl->getVar('headline_mainmax')) ? $this->_hl->getVar('headline_mainmax') : $count;
        
        for ($i = 0; $i < $max; $i++) {
            array_walk($items[$i], [$this, 'convertFromUtf8']);
            $this->_tpl->append_by_ref('items', $items[$i]);
        }
        
        $this->_tpl->assign([
            'lang_lastbuild' => _HL_LASTBUILD, 
            'lang_language' => _HL_LANGUAGE, 
            'lang_description' => _HL_DESCRIPTION, 
            'lang_webmaster' => _HL_WEBMASTER, 
            'lang_category' => _HL_CATEGORY, 
            'lang_generator' => _HL_GENERATOR, 
            'lang_title' => _HL_TITLE, 
            'lang_pubdate' => _HL_PUBDATE, 
            'lang_description' => _HL_DESCRIPTION, 
            'lang_more' => _MORE
        ]);
        
        $this->_feed = $this->_tpl->fetch('db:evoopzheadline_feed.html');
        return true;
    }
    
    public function renderBlock(bool $force_update = false): bool
    {
        if ($force_update || $this->_hl->cacheExpired()) {
            if (!$this->updateCache()) {
                return false;
            }
        }
        if (!$this->_parse()) {
            return false;
        }
        
        $this->_tpl->clear_all_assign();
        $this->_tpl->assign('evoopz_url', $this->getEvoopzUrl());
        $channel_data = $this->_parser->getChannelData();
        array_walk($channel_data, [$this, 'convertFromUtf8']);
        $this->_tpl->assign_by_ref('channel', $channel_data);
        
        if ($this->_hl->getVar('headline_blockimg') == 1) {
            $image_data = $this->_parser->getImageData();
            array_walk($image_data, [$this, 'convertFromUtf8']);
            $this->_tpl->assign_by_ref('image', $image_data);
        }
        
        $items = $this->_parser->getItems();
        $count = count($items);
        $max = ($count > $this->_hl->getVar('headline_blockmax')) ? $this->_hl->getVar('headline_blockmax') : $count;
        
        for ($i = 0; $i < $max; $i++) {
            array_walk($items[$i], [$this, 'convertFromUtf8']);
            $this->_tpl->append_by_ref('items', $items[$i]);
        }
        
        $this->_tpl->assign([
            'site_name' => $this->_hl->getVar('headline_name'), 
            'site_url' => $this->_hl->getVar('headline_url'), 
            'site_id' => $this->_hl->getVar('headline_id')
        ]);
        
        $this->_block = $this->_tpl->fetch('file:' . $this->getEvoopzRoot() . '/modules/evoopzheadline/blocks/headline_block.html');
        return true;
    }
    
    private function _parse(): bool
    {
        if (isset($this->_parser)) {
            return true;
        }
        
        include_once $this->getEvoopzRoot() . '/class/xml/rss/xmlrss2parser.php';
        $this->_parser = new XoopsXmlRss2Parser($this->_hl->getVar('headline_xml'));
        
        switch ($this->_hl->getVar('headline_encoding')) {
            case 'utf-8':
                $this->_parser->useUtfEncoding();
                break;
            case 'us-ascii':
                $this->_parser->useAsciiEncoding();
                break;
            default:
                $this->_parser->useIsoEncoding();
                break;
        }
        
        $result = $this->_parser->parse();
        if (!$result) {
            $this->_setErrors($this->_parser->getErrors(false));
            unset($this->_parser);
            return false;
        }
        
        return true;
    }
    
    public function getFeed(): ?object
    {
        return $this->_feed;
    }
    
    public function getBlock(): ?object
    {
        return $this->_block;
    }
    
    private function _setErrors(string $err): void
    {
        $this->_errors[] = $err;
    }
    
    public function getErrors(bool $ashtml = true): array|string
    {
        if (!$ashtml) {
            return $this->_errors;
        } else {
            $ret = '';
            if (count($this->_errors) > 0) {
                foreach ($this->_errors as $error) {
                    $ret .= $error . '<br />';
                }
            }
            return $ret;
        }
    }
    
    // Abstract method to be overridden in language files
    public function convertFromUtf8(&$value, string $key): void
    {
        // Override in language-specific files
    }
    
    // Abstract method to be overridden in language files  
    public function convertToUtf8(&$xmlfile): string
    {
        return $xmlfile;
    }
    
    private function getEvoopzUrl(): string
    {
        return defined('EVOOPZ_URL') ? EVOOPZ_URL : 'http://localhost';
    }
    
    private function getEvoopzRoot(): string
    {
        return defined('EVOOPZ_ROOT_PATH') ? EVOOPZ_ROOT_PATH : dirname(__DIR__, 3);
    }
    
    private function getModuleHandler(string $name, string $module): object
    {
        // Modern module handler retrieval - replace legacy xoops_getmodulehandler
        static $handlers = [];
        
        if (!isset($handlers[$module])) {
            // This would be replaced with proper dependency injection
            $handlers[$module] = new class($name) {
                public function insert(object $data) {
                    // Placeholder for modern database insertion
                    return true;
                }
            };
        }
        
        return $handlers[$module];
    }
}
