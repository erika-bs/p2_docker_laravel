<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>

    <style>
        :root {
            --roxo-escuro: #4b1d7f;
            --roxo-medio: #7c3aed;
            --roxo-claro: #ede9fe;
            --cinza-texto: #333333;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 40%, #4c1d95 100%);
            color: var(--cinza-texto);
        }

        .wrapper {
            max-width: 960px;
            margin: 30px auto 40px auto;
            padding: 0 16px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 24px 26px 26px 26px;
            box-shadow: 0 14px 35px rgba(15, 23, 42, 0.35);
            border: 1px solid rgba(148, 163, 184, 0.4);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 24px;
            color: var(--roxo-escuro);
        }

        .subtitle {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        a.btn, button.btn {
            display: inline-block;
            background: var(--roxo-medio);
            color: white;
            padding: 8px 16px;
            margin-top:20px;
            margin-bottom:20px;
            border-radius: 999px;
            border: none;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.15s ease, transform 0.05s ease;
        }

        a.btn:hover,
        button.btn:hover {
            background: #5b21b6;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: transparent;
            color: var(--roxo-medio);
            border: 1px solid #c4b5fd;
        }

        .btn-secondary:hover {
            background: var(--roxo-claro);
        }

        input, textarea {
            width: 100%;
            padding: 9px 10px;
            margin-top: 5px;
            margin-bottom: 16px;
            border: 1px solid #d4d4d8;
            border-radius: 8px;
            font-size: 14px;
        }

        label {
            font-size: 14px;
            font-weight: 500;
            color: #374151;
        }

        .field-group {
            margin-bottom: 10px;
        }

        .list {
            list-style: none;
            padding-left: 0;
            margin-top: 14px;
        }

        .list-item {
            padding: 10px 0;
            border-bottom: 1px dashed #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .list-item:last-child {
            border-bottom: none;
        }

        .cat-main {
            font-weight: 600;
        }

        .cat-desc {
            font-size: 13px;
            color: #6b7280;
        }

        .item-actions {
            white-space: nowrap;
            font-size: 13px;
        }

        .item-actions a {
            color: var(--roxo-medio);
            text-decoration: none;
            margin-right: 8px;
        }

        .item-actions a:hover {
            text-decoration: underline;
        }

        .item-actions form {
            display: inline;
        }

        .item-actions button {
            padding: 4px 9px;
            font-size: 12px;
            border-radius: 999px;
        }

        .back-link {
            font-size: 13px;
            text-decoration: none;
            color: var(--roxo-medio);
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="card">
        @yield('content')
    </div>
</div>

</body>
</html>