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

namespace Evoopz\Mail;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * Modern Evoopz Mailer using PHPMailer 6.x
 * 
 * Replaces legacy XOOPS mail system with modern PHPMailer
 */
class Mailer
{
    private PHPMailer $mailer;
    
    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->setupDefaults();
    }
    
    /**
     * Setup default mailer configuration
     */
    private function setupDefaults(): void
    {
        // Default to PHP mail, can be overridden
        $this->mailer->isMail();
        
        // Set default charset
        $this->mailer->CharSet = 'UTF-8';
        
        // Set default encoding
        $this->mailer->Encoding = 'base64';
    }
    
    /**
     * Configure SMTP settings
     */
    public function useSMTP(string $host, string $username, string $password, int $port = 587, string $encryption = 'tls'): self
    {
        $this->mailer->isSMTP();
        $this->mailer->Host = $host;
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = $username;
        $this->mailer->Password = $password;
        $this->mailer->Port = $port;
        $this->mailer->SMTPSecure = $encryption;
        
        return $this;
    }
    
    /**
     * Set sender information
     */
    public function setFrom(string $email, string $name = ''): self
    {
        $this->mailer->setFrom($email, $name);
        return $this;
    }
    
    /**
     * Add recipient
     */
    public function addRecipient(string $email, string $name = ''): self
    {
        $this->mailer->addAddress($email, $name);
        return $this;
    }
    
    /**
     * Add CC recipient
     */
    public function addCC(string $email, string $name = ''): self
    {
        $this->mailer->addCC($email, $name);
        return $this;
    }
    
    /**
     * Add BCC recipient
     */
    public function addBCC(string $email, string $name = ''): self
    {
        $this->mailer->addBCC($email, $name);
        return $this;
    }
    
    /**
     * Set email subject
     */
    public function setSubject(string $subject): self
    {
        $this->mailer->Subject = $subject;
        return $this;
    }
    
    /**
     * Set HTML body
     */
    public function setHTMLBody(string $html): self
    {
        $this->mailer->isHTML(true);
        $this->mailer->Body = $html;
        return $this;
    }
    
    /**
     * Set plain text body
     */
    public function setTextBody(string $text): self
    {
        $this->mailer->AltBody = $text;
        return $this;
    }
    
    /**
     * Add attachment
     */
    public function addAttachment(string $path, string $name = ''): self
    {
        $this->mailer->addAttachment($path, $name);
        return $this;
    }
    
    /**
     * Set reply-to address
     */
    public function setReplyTo(string $email, string $name = ''): self
    {
        $this->mailer->addReplyTo($email, $name);
        return $this;
    }
    
    /**
     * Send the email
     */
    public function send(): bool
    {
        try {
            return $this->mailer->send();
        } catch (Exception $e) {
            error_log('Mailer Error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get last error message
     */
    public function getError(): string
    {
        return $this->mailer->ErrorInfo;
    }
}
