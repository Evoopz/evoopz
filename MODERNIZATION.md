# Modernization Migration Guide

This document outlines the systematic modernization of legacy XOOPS classes to modern Evoopz equivalents.

## ✅ Completed Modernizations

### 1. Mail System
- **Legacy**: `class/mail/phpmailer/` (PHPMailer v1.65 - 2002)
- **Modern**: `Evoopz\Mail\Mailer` using PHPMailer 6.x
- **Benefits**: 
  - Security updates (22+ years of vulnerabilities fixed)
  - Modern PHP 8+ syntax
  - PSR-4 autoloading
  - Fluent interface

### 2. HTTP Client
- **Legacy**: `class/snoopy.php` (Outdated HTTP client)
- **Modern**: `Evoopz\Http\HttpClient` using Guzzle 7.x
- **Benefits**:
  - HTTP/2 support
  - Async requests capability
  - Proper error handling
  - PSR-7 compliance

### 3. Archive Handling
- **Legacy**: `class/class.tar.php`, `class/class.zipfile.php`
- **Modern**: `Evoopz\Archive\Archive` using PHP's ZipArchive
- **Benefits**:
  - Native PHP performance
  - Better memory efficiency
  - Modern error handling

### 4. Template Engine
- **Legacy**: `class/smarty/` (Smarty v2.5 - ~2003)
- **Modern**: League Plates 3.x + `Evoopz\Plates\Engine`
- **Benefits**:
  - Logic-less templates
  - Better performance
  - Modern PHP syntax

## 📦 Composer Dependencies Added

```json
{
    "require": {
        "league/plates": "^3.4",
        "filp/whoops": "^2.14", 
        "phpmailer/phpmailer": "^6.8",
        "guzzlehttp/guzzle": "^7.0"
    }
}
```

## 🔄 Usage Examples

### Modern Mailer
```php
use Evoopz\Mail\Mailer;

$mailer = new Mailer();
$mailer->setFrom('admin@evoopz.org', 'Evoopz CMS')
        ->addRecipient('user@example.com')
        ->setSubject('Welcome to Evoopz')
        ->setHTMLBody('<h1>Welcome!</h1>')
        ->send();
```

### Modern HTTP Client
```php
use Evoopz\Http\HttpClient;

$client = new HttpClient();
$response = $client->get('https://api.example.com/data');
if ($response['success']) {
    echo $response['body'];
}
```

### Modern Archive
```php
use Evoopz\Archive\Archive;

$archive = new Archive('backup.zip');
$archive->addDirectory('/path/to/files')
        ->setComment('Site backup')
        ->close();
```

## 🗂️ File Structure

```
class/
├── mail/
│   ├── Mailer.php          # Modern PHPMailer wrapper
│   └── phpmailer/         # Legacy (deprecated)
├── http/
│   └── HttpClient.php     # Modern Guzzle wrapper
├── archive/
│   └── Archive.php       # Modern ZipArchive wrapper
├── plates/
│   └── Engine.php       # Plates integration
└── smarty/              # Legacy (deprecated)
```

## 🚀 Next Steps

1. **Update existing code** to use new classes
2. **Remove legacy classes** after migration period
3. **Add unit tests** for new classes
4. **Update documentation** with new APIs

## ⚠️ Migration Notes

- Legacy classes remain for backward compatibility
- New classes follow PSR-4 autoloading
- All modern classes use PHP 8+ type hints
- Error handling uses exceptions instead of return codes
