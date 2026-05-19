<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <link rel="shortcut icon" type="image/png" href="{{ asset('AM.png') }}?v=2">
    <title>{{ $title ?? 'Ari Motor' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Inter', sans-serif; box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 480px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
            overflow: hidden;
            position: relative;
        }

        .auth-wrapper::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 6px;
            background: linear-gradient(90deg, #f97316, #ea580c);
        }

        /* Form Panel */
        .auth-form-panel {
            padding: 40px 32px;
        }

        .auth-form-header {
            margin-bottom: 32px;
            text-align: center;
        }
        .auth-form-header .mobile-logo {
            margin-bottom: 24px;
        }
        .auth-form-header h2 {
            font-size: 26px;
            font-weight: 800;
            color: #1a1a2e;
            margin-bottom: 8px;
        }
        .auth-form-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .auth-input-group {
            margin-bottom: 20px;
            text-align: left;
        }
        .auth-input-group label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            color: #374151;
            margin-bottom: 6px;
        }
        .auth-input, .auth-select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s;
            outline: none;
            background: white;
            font-family: 'Inter', sans-serif;
            color: #1f2937;
        }
        .auth-input:focus, .auth-select:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249,115,22,0.1);
        }
        .auth-input::placeholder { color: #9ca3af; }

        .auth-input-error {
            border-color: #ef4444 !important;
        }
        .auth-error-text {
            color: #ef4444;
            font-size: 12px;
            margin-top: 4px;
            text-align: left;
        }

        .auth-checkbox-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .auth-checkbox-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #4b5563;
            cursor: pointer;
        }
        .auth-checkbox-label input {
            accent-color: #f97316;
            width: 16px;
            height: 16px;
        }
        .auth-forgot-link {
            font-size: 13px;
            color: #f97316;
            text-decoration: none;
            font-weight: 600;
        }
        .auth-forgot-link:hover { text-decoration: underline; }

        .auth-submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Inter', sans-serif;
            margin-top: 8px;
        }
        .auth-submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(249,115,22,0.4);
        }

        .auth-alt-link {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: #6b7280;
        }
        .auth-alt-link a {
            color: #f97316;
            text-decoration: none;
            font-weight: 600;
        }
        .auth-alt-link a:hover { text-decoration: underline; }

        .auth-session-status {
            background: #f0fdf4;
            border: 1px solid #86efac;
            color: #166534;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }

        .password-wrapper {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #9ca3af;
            font-size: 18px;
        }
        
        @media (max-width: 480px) {
            .auth-form-panel { padding: 32px 24px; }
            .auth-form-header h2 { font-size: 24px; }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-form-panel">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
