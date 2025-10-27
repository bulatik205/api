<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');

    function getFile($rotineType)
    {
        return $rotineType . '.php';
    }

    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Invalid JSON. Error code: ' . json_last_error(),
            'error_message' => json_last_error_msg()
        ]);
        exit;
    }

    if (!isset($data['type'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => 'Invalid JSON',
            'error_message' => 'JSON is don`t have type operation'
        ]);
        exit;
    }

    $requestPath = null;

    switch ($data['type']) {
        case 'plus':
            $requestPath = getFile('plus');
            break;

        case 'minus':
            $requestPath = getFile('minus');
            break;

        case 'split':
            $requestPath = getFile('split');
            break;

        case 'root':
            $requestPath = getFile('root');
            break;

        case 'multi':
            $requestPath = getFile('multi');
            break;

        case 'degree':
            $requestPath = getFile('degree');
            break;

        default:
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Invalid JSON',
                'error_message' => 'In JSON type don`t valid'
            ]);
            exit;
    }

    if (!file_exists($requestPath)) {
        $log = "Error: file don`t exists. Time: " . date('l jS \of F Y h:i:s A') . ". Error init: " . $data['type'];
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Server error. Please send log as admin',
            'error_message' => $log
        ]);
        exit;
    }

    require_once $requestPath;
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Documentation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/styles/default.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/highlight.min.js"></script>
    <script>
        hljs.highlightAll();
    </script>
    <style>
        /* SCSS переменные для настройки */
        :root {
            --primary-color: #000000;
            --secondary-color: #f5f5f5;
            --accent-color: #007bff;
            --warning-color: #f8d7da;
            --warning-text: #721c24;
            --notice-color: #fff3cd;
            --notice-text: #856404;
            --code-bg: #f8f9fa;
            --border-radius: 8px;
            --border-width: 1px;
            --border-color: #dee2e6;
            --padding: 16px;
            --margin: 16px;
            --font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Основные стили */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family);
            line-height: 1.6;
            color: var(--primary-color);
            background-color: var(--secondary-color);
            padding: var(--padding);
        }

        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        /* Блок описания проекта */
        .description {
            padding: var(--padding);
            border-bottom: var(--border-width) solid var(--border-color);
            background-color: white;
        }

        .description h1 {
            font-size: 1rem;
            margin-bottom: var(--margin);
            color: var(--primary-color);
        }

        /* Блок эндпоинта */
        .endpoint {
            padding: var(--padding);
            border-bottom: var(--border-width) solid var(--border-color);
            background-color: white;
        }

        .endpoint-title {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: var(--margin);
            color: var(--primary-color);
        }

        /* Блок предупреждения */
        .warning {
            background-color: var(--warning-color);
            color: var(--warning-text);
            padding: var(--padding);
            border-radius: var(--border-radius);
            margin: var(--margin) 0;
        }

        .warning h3 {
            margin-bottom: calc(var(--margin) / 2);
        }

        /* Блок примечания */
        .notice {
            background-color: var(--notice-color);
            color: var(--notice-text);
            padding: var(--padding);
            border-radius: var(--border-radius);
            margin: var(--margin) 0;
        }

        .notice h3 {
            margin-bottom: calc(var(--margin) / 2);
        }

        /* Блоки кода */
        .code-block {
            margin: var(--margin) 0;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .code-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: var(--primary-color);
            color: white;
            padding: calc(var(--padding) / 2) var(--padding);
        }

        .code-language {
            font-weight: bold;
        }

        .copy-button {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .copy-button:hover {
            opacity: 0.8;
        }

        .code-content {
            background-color: var(--code-bg);
            padding: var(--padding);
            overflow-x: auto;
        }

        pre {
            margin: 0;
            white-space: pre-wrap;
        }

        .split-db {
            border-top: 5px double #333;
            width: 100%;
            margin: 0 auto;
        }

        .split {
            border-top: 1px solid #333;
            width: 80%;
            margin: 0 auto;
        }

        .list * {
            list-style: none;
        } 

        a {
            color: #007bff;
            font-weight: 500;
            transition: all 0.2s ease;
            border-bottom: 1px solid transparent;
        }

        a:hover {
            color: #0056b3;
            border-bottom-color: #0056b3;
        }

        a:active {
            color: #003d7a;
            transform: translateY(1px);
        }

        /* Адаптивность */
        @media (max-width: 768px) {
            :root {
                --padding: 12px;
                --margin: 12px;
            }

            .endpoint-title {
                font-size: 1.25rem;
            }
        }

        @media (max-width: 480px) {
            :root {
                --padding: 8px;
                --margin: 8px;
            }

            body {
                padding: 8px;
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <!-- Основная информация -->
        <div class="description" style="display: flex; align-items: center; justify-content: center; flex-direction: column;">
            <h1 style="font-size: 1.5rem;">POST + JSON type: routine</h1>
            <p style="font-size: 1.25rem;">Routine - рутинные операции</p>
        </div>

        <!-- standart -->
        <div class="endpoint">
            <div class="endpoint-title">Стандартные возможные JSON параметры:</div>

            <div class="code-block">
                <div class="code-header">
                    <span class="code-language">JSON</span>
                    <button class="copy-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Копировать
                    </button>
                </div>
                <div class="code-content">
                    <pre><code class="language-json">{
    "type": "routine",
    "a": 10,
    "b": 20,
    "degree": 3
}
</code></pre>
                </div>
            </div>
        </div>
        <!-- standart end -->

        <div class="split-db"></div>

        <!-- plus -->
        <!-- plus -->
        <!-- plus -->

        <div class="endpoint">
            <div class="endpoint-title">Type plus:</div>
            <p>Возвращает сумму двух чисел. Нужно предать два числа</p>

            <div class="code-block">
                <div class="code-header">
                    <span class="code-language">Пример отправленного JSON</span>
                    <button class="copy-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Копировать
                    </button>
                </div>
                <div class="code-content">
                    <pre><code class="language-json">{
    "type": "plus",
    "a": 20,
    "b": 10
}
</code></pre>
                </div>
            </div>

            <div class="code-block">
                <div class="code-header">
                    <span class="code-language">Пример полученного JSON</span>
                    <button class="copy-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Копировать
                    </button>
                </div>
                <div class="code-content">
                    <pre><code class="language-json">{
    "success": true,
    "message": "Success operation!",
    "result": 30,
    "a": 20,
    "b": 10
}
</code></pre>
                </div>
            </div>
        </div>

        <div class="split"></div>

        <!-- minus -->
        <!-- minus -->
        <!-- minus -->

        <div class="endpoint">
            <div class="endpoint-title">Type minus:</div>
            <p>Возвращает разницу между a и b. Нужно предать два числа</p>

            <div class="code-block">
                <div class="code-header">
                    <span class="code-language">Пример отправленного JSON</span>
                    <button class="copy-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Копировать
                    </button>
                </div>
                <div class="code-content">
                    <pre><code class="language-json">{
    "type": "minus",
    "a": 20,
    "b": 10
}
</code></pre>
                </div>
            </div>

            <div class="code-block">
                <div class="code-header">
                    <span class="code-language">Пример полученного JSON</span>
                    <button class="copy-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Копировать
                    </button>
                </div>
                <div class="code-content">
                    <pre><code class="language-json">{
    "success": true,
    "message": "Success operation!",
    "result": -10,
    "a": 20,
    "b": 10
}
</code></pre>
                </div>
            </div>
        </div>

        <div class="split"></div>

        <!-- multi -->
        <!-- multi -->
        <!-- multi -->

        <div class="endpoint">
            <div class="endpoint-title">Type multi:</div>
            <p>Возвращает произведение двух чисел. Нужно предать два числа</p>

            <div class="code-block">
                <div class="code-header">
                    <span class="code-language">Пример отправленного JSON</span>
                    <button class="copy-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Копировать
                    </button>
                </div>
                <div class="code-content">
                    <pre><code class="language-json">{
    "type": "multi",
    "a": 20,
    "b": 10
}
</code></pre>
                </div>
            </div>

            <div class="code-block">
                <div class="code-header">
                    <span class="code-language">Пример полученного JSON</span>
                    <button class="copy-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Копировать
                    </button>
                </div>
                <div class="code-content">
                    <pre><code class="language-json">{
    "success": true,
    "message": "Success operation!",
    "result": 200,
    "a": 20,
    "b": 10
}
</code></pre>
                </div>
            </div>
        </div>

        <div class="split"></div>

        <!-- split -->
        <!-- split -->
        <!-- split -->

        <div class="endpoint">
            <div class="endpoint-title">Type split:</div>
            <p>Возвращает результат деления a на b. Нужно предать два числа</p>

            <div class="code-block">
                <div class="code-header">
                    <span class="code-language">Пример отправленного JSON</span>
                    <button class="copy-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Копировать
                    </button>
                </div>
                <div class="code-content">
                    <pre><code class="language-json">{
    "type": "multi",
    "a": 20,
    "b": 10
}
</code></pre>
                </div>
            </div>

            <div class="code-block">
                <div class="code-header">
                    <span class="code-language">Пример полученного JSON</span>
                    <button class="copy-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Копировать
                    </button>
                </div>
                <div class="code-content">
                    <pre><code class="language-json">{
    "success": true,
    "message": "Success operation!",
    "result": 2,
    "a": 20,
    "b": 10
}
</code></pre>
                </div>
            </div>
        </div>

        <div class="split"></div>

        <!-- degree -->
        <!-- degree -->
        <!-- degree -->

        <div class="endpoint">
            <div class="endpoint-title">Type split:</div>
            <p>Возвращает a в степени degree. Нужно предать минимум одно число</p>

            <div class="notice">
                <h3>Напоминание: можно отправить только число a</h3>
                <p>Сервер сам поставит a во вторую степень, если degree будет отсутствовать</p>
            </div>

            <div class="warning">
                <h3>Предупреждение: JSON можен вернуть Unexpected end of JSON input</h3>
                <p>JSON вернет вам Unexpected end of JSON input, если входные данные после возведения в спепень выдадут слишком большой ответ</p>
            </div>

            <div class="code-block">
                <div class="code-header">
                    <span class="code-language">Пример отправленного JSON без degree</span>
                    <button class="copy-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Копировать
                    </button>
                </div>
                <div class="code-content">
                    <pre><code class="language-json">{
    "type": "degree",
    "a": 20
}
</code></pre>
                </div>
            </div>

            <div class="code-block">
                <div class="code-header">
                    <span class="code-language">Пример полученного JSON без degree</span>
                    <button class="copy-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Копировать
                    </button>
                </div>
                <div class="code-content">
                    <pre><code class="language-json">{
    "success": true,
    "message": "Success operation!",
    "result": 400,
    "a": 20,
    "degree": 2
}
</code></pre>
                </div>
            </div>

            <div class="code-block">
                <div class="code-header">
                    <span class="code-language">Пример отправленного JSON c degree</span>
                    <button class="copy-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Копировать
                    </button>
                </div>
                <div class="code-content">
                    <pre><code class="language-json">{
    "type": "degree",
    "a": 20,
    "degree": 4
}
</code></pre>
                </div>
            </div>

            <div class="code-block">
                <div class="code-header">
                    <span class="code-language">Пример полученного JSON c degree</span>
                    <button class="copy-button">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        Копировать
                    </button>
                </div>
                <div class="code-content">
                    <pre><code class="language-json">{
    "success": true,
    "message": "Success operation!",
    "result": 160000,
    "a": 20,
    "degree": 4
}
</code></pre>
                </div>
            </div>
        </div>

        <div class="split-db"></div>

        <div class="description list">
            <h1>Смотрите также</h1>
            <ul>
                <li><a href="../random/">API RANDOM</a></li>
                <li><a href="../law/">API LAW</a></li>
            </ul>
        </div>

        <script>
            document.querySelectorAll('.copy-button').forEach(button => {
                button.addEventListener('click', function() {
                    const codeBlock = this.closest('.code-block').querySelector('code');
                    const textArea = document.createElement('textarea');
                    textArea.value = codeBlock.textContent;
                    document.body.appendChild(textArea);
                    textArea.select();
                    document.execCommand('copy');
                    document.body.removeChild(textArea);

                    const originalText = this.innerHTML;
                    this.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg> Скопировано!';

                    setTimeout(() => {
                        this.innerHTML = originalText;
                    }, 2000);
                });
            });
        </script>
    </div>
</body>

</html>