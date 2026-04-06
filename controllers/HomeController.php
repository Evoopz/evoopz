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
 * Home Controller Example for XOOPS MVC Architecture
 * 
 * Demonstrates modern controller pattern with
 * Plates templates and proper error handling
 * 
 * @package     kernel
 * @subpackage  controller
 * @author	    XOOPS Community
 */

class HomeController extends XoopsController
{
    /**
     * Execute controller logic
     */
    public function execute()
    {
        try {
            // Get page parameters
            $page = $this->getParam('page', 1);
            $limit = $this->getParam('limit', 10);
            
            // Example: Get news articles (would use model)
            $newsItems = $this->getNewsItems($page, $limit);
            
            // Set response data
            $this->setResponse('news', $newsItems);
            $this->setResponse('pagination', $this->getPagination($page, $limit, count($newsItems)));
            
            // Render template
            $this->display('home/index', array(
                'page_title' => 'Welcome to Evoopz',
                'page_description' => 'Evolved XOOPS with MVC architecture'
            ));
            
        } catch (Exception $e) {
            // Handle errors with Whoops
            $errorHandler = XoopsErrorHandler::getInstance();
            $errorHandler->handleException($e);
        }
    }
    
    /**
     * Get news items (example method)
     * 
     * @param int $page Page number
     * @param int $limit Items per page
     * @return array
     */
    private function getNewsItems($page, $limit)
    {
        // This would typically use a NewsModel
        // For demonstration, we'll return mock data
        
        $offset = ($page - 1) * $limit;
        
        return array(
            array(
                'id' => 1,
                'title' => 'Welcome to Evoopz',
                'content' => 'Your Evoopz installation has been successfully modernized with PDO database, Plates templates, and Whoops error handling.',
                'author' => 'Evoopz Community',
                'date' => '2024-04-06',
                'category' => 'Announcements'
            ),
            array(
                'id' => 2,
                'title' => 'New MVC Architecture Implemented',
                'content' => 'The system now supports modern MVC patterns with Controllers, Models, and Views while maintaining backward compatibility with existing XOOPS modules.',
                'author' => 'Evoopz Community',
                'date' => '2024-04-06',
                'category' => 'Development'
            ),
            array(
                'id' => 3,
                'title' => 'Theme System Added',
                'content' => 'Users can now easily create and switch themes using PHP templates with the new Plates-based template system.',
                'author' => 'Evoopz Community',
                'date' => '2024-04-06',
                'category' => 'Features'
            )
        );
    }
    
    /**
     * Get pagination data
     * 
     * @param int $current Current page
     * @param int $limit Items per page
     * @param int $total Total items
     * @return array
     */
    private function getPagination($current, $limit, $total)
    {
        $totalPages = ceil($total / $limit);
        
        return array(
            'current' => $current,
            'limit' => $limit,
            'total' => $total,
            'total_pages' => $totalPages,
            'has_prev' => $current > 1,
            'has_next' => $current < $totalPages,
            'prev_page' => $current - 1,
            'next_page' => $current + 1
        );
    }
    
    /**
     * Get request parameter with validation
     * 
     * @param string $key Parameter name
     * @param mixed $default Default value
     * @return mixed
     */
    private function getParam($key, $default = null)
    {
        $value = $this->getParam($key, $default);
        
        // Validate parameter
        if ($key === 'page' || $key === 'limit') {
            return filter_var($value, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
        }
        
        return $value;
    }
}

?>
