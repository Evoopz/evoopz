<!DOCTYPE html>
<html lang="<?= $xoops_langcode ?? 'en' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - <?= $xoops_sitename ?? 'Evoopz' ?></title>
    
    <!-- Theme CSS -->
    <link rel="stylesheet" href="<?= XOOPS_URL ?>/themes/default/css/style.css">
    
    <style>
        .error-container {
            max-width: 800px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-left: 4px solid var(--error-color);
        }
        .error-title {
            color: var(--error-color);
            margin-bottom: 1rem;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .error-code {
            background: var(--error-color);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.9rem;
        }
        .error-message {
            background: #fff3cd;
            color: #856404;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--error-color);
        }
        .error-details {
            background: var(--background-color);
            border: 1px solid var(--border-color);
            padding: 1rem;
            border-radius: 4px;
            margin: 1rem 0;
        }
        .error-info {
            display: grid;
            grid-template-columns: 100px 1fr;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        .error-info label {
            font-weight: 600;
            color: var(--text-color);
        }
        .error-info span {
            font-family: 'Courier New', monospace;
            background: #f8f9fa;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            border: 1px solid var(--border-color);
        }
        .error-trace {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 1rem;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 0.8rem;
            max-height: 400px;
            overflow-y: auto;
            white-space: pre-wrap;
        }
        .error-actions {
            margin-top: 1.5rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .btn-primary {
            background: var(--secondary-color);
            color: white;
        }
        .btn-primary:hover {
            background: var(--primary-color);
        }
        .btn-secondary {
            background: var(--border-color);
            color: var(--text-color);
        }
        .btn-secondary:hover {
            background: var(--text-color);
            color: white;
        }
        .dev-only {
            background: var(--warning-color);
            color: white;
        }
        .dev-only:hover {
            background: #e67e22;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <h1 class="error-title">
            <span class="error-code"><?= $error_code ?? '500' ?></span>
            ⚠️ An Error Occurred
        </h1>
        
        <div class="error-message">
            <?= htmlspecialchars($error_message) ?>
        </div>
        
        <?php if ($is_development): ?>
            <div class="error-details">
                <div class="error-info">
                    <label>File:</label>
                    <span><?= htmlspecialchars($error_file) ?></span>
                </div>
                
                <div class="error-info">
                    <label>Line:</label>
                    <span><?= htmlspecialchars($error_line) ?></span>
                </div>
                
                <div class="error-info">
                    <label>Type:</label>
                    <span><?= htmlspecialchars(get_class($error ?? 'Exception')) ?></span>
                </div>
            </div>
            
            <?php if (!empty($error_trace)): ?>
                <div class="error-details">
                    <strong>Stack Trace:</strong>
                    <div class="error-trace"><?= htmlspecialchars($error_trace) ?></div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-secondary">← Go Back</a>
            
            <?php if ($xoops_url): ?>
                <a href="<?= $xoops_url ?>" class="btn btn-primary">Home</a>
            <?php endif; ?>
            
            <?php if ($is_development): ?>
                <button onclick="window.location.reload()" class="btn dev-only">Reload</button>
            <?php endif; ?>
        </div>
        
        <?php if (isset($xoops_sitename)): ?>
            <div style="text-align: center; margin-top: 2rem; color: #999; font-size: 0.9rem;">
                Powered by <a href="https://evoopz.org" style="color: inherit;">Evoopz</a> - Evolved CMS
            </div>
        <?php endif; ?>
    </div>
    
    <script>
        // Auto-reload in development mode
        <?php if ($is_development): ?>
            setTimeout(function() {
                if (confirm('Development mode detected. Reload page?')) {
                    window.location.reload();
                }
            }, 1000);
        <?php endif; ?>
    </script>
</body>
</html>
