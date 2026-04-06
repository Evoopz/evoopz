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

namespace Evoopz\Archive;

use ZipArchive;
use Exception;

/**
 * Modern Archive handler using PHP's ZipArchive
 * 
 * Replaces legacy TAR and ZIP classes
 */
class Archive
{
    private ZipArchive $zip;
    private string $filename;
    
    public function __construct(string $filename)
    {
        $this->filename = $filename;
        $this->zip = new ZipArchive();
        
        if ($this->zip->open($filename, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new Exception("Cannot create archive: {$filename}");
        }
    }
    
    /**
     * Add file to archive
     */
    public function addFile(string $filepath, string $archivename = ''): self
    {
        if (empty($archivename)) {
            $archivename = basename($filepath);
        }
        
        if (!file_exists($filepath)) {
            throw new Exception("File not found: {$filepath}");
        }
        
        $this->zip->addFile($filepath, $archivename);
        return $this;
    }
    
    /**
     * Add string as file to archive
     */
    public function addFromString(string $filename, string $content): self
    {
        $this->zip->addFromString($filename, $content);
        return $this;
    }
    
    /**
     * Add directory recursively
     */
    public function addDirectory(string $dirpath, string $archivedir = ''): self
    {
        if (!is_dir($dirpath)) {
            throw new Exception("Directory not found: {$dirpath}");
        }
        
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dirpath),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );
        
        foreach ($files as $file) {
            if ($file->isDir()) {
                continue;
            }
            
            $filepath = $file->getPathname();
            $relativepath = ltrim(str_replace($dirpath, '', $filepath), '/\\');
            
            if (!empty($archivedir)) {
                $relativepath = $archivedir . '/' . $relativepath;
            }
            
            $this->zip->addFile($filepath, $relativepath);
        }
        
        return $this;
    }
    
    /**
     * Remove file from archive
     */
    public function deleteFile(string $filename): self
    {
        $this->zip->deleteName($filename);
        return $this;
    }
    
    /**
     * Get list of files in archive
     */
    public function listFiles(): array
    {
        $files = [];
        $numFiles = $this->zip->numFiles;
        
        for ($i = 0; $i < $numFiles; $i++) {
            $stat = $this->zip->statIndex($i);
            $files[] = [
                'name' => $stat['name'],
                'size' => $stat['size'],
                'compressed_size' => $stat['comp_size'],
                'mtime' => $stat['mtime'],
                'crc' => $stat['crc']
            ];
        }
        
        return $files;
    }
    
    /**
     * Extract archive to directory
     */
    public function extract(string $destination): bool
    {
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }
        
        return $this->zip->extractTo($destination);
    }
    
    /**
     * Extract specific file
     */
    public function extractFile(string $filename, string $destination): bool
    {
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }
        
        return $this->zip->extractTo($destination, $filename);
    }
    
    /**
     * Check if file exists in archive
     */
    public function fileExists(string $filename): bool
    {
        return $this->zip->locateName($filename) !== false;
    }
    
    /**
     * Get file content from archive
     */
    public function getFileContent(string $filename): string
    {
        return $this->zip->getFromName($filename);
    }
    
    /**
     * Get archive statistics
     */
    public function getStats(): array
    {
        return [
            'filename' => $this->filename,
            'num_files' => $this->zip->numFiles,
            'comment' => $this->zip->getArchiveComment(),
            'status' => $this->zip->status,
            'status_sys' => $this->zip->statusSys
        ];
    }
    
    /**
     * Set archive comment
     */
    public function setComment(string $comment): self
    {
        $this->zip->setArchiveComment($comment);
        return $this;
    }
    
    /**
     * Close and save archive
     */
    public function close(): bool
    {
        return $this->zip->close();
    }
    
    /**
     * Get archive as string
     */
    public function getAsString(): string
    {
        return $this->zip->getArchive();
    }
    
    /**
     * Static method to create archive from files
     */
    public static function create(array $files, string $filename): self
    {
        $archive = new self($filename);
        
        foreach ($files as $file) {
            if (is_string($file)) {
                $archive->addFile($file);
            } elseif (is_array($file) && isset($file['file'])) {
                $archive->addFile($file['file'], $file['name'] ?? '');
            } elseif (is_array($file) && isset($file['content'])) {
                $archive->addFromString($file['name'], $file['content']);
            }
        }
        
        return $archive;
    }
    
    /**
     * Static method to extract archive
     */
    public static function extractArchive(string $filename, string $destination): bool
    {
        $archive = new self($filename);
        $result = $archive->extract($destination);
        $archive->close();
        
        return $result;
    }
}
