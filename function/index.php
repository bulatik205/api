<?php
// Обработка API запросов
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
        case 'logx':
            $requestPath = getFile('logx');
            break;

        case 'log':
            $requestPath = getFile('log');
            break;

        case 'fact':
            $requestPath = getFile('fact');
            break;

        case 'exp':
            $requestPath = getFile('exp');
            break;

        case 'abs':
            $requestPath = getFile('abs');
            break;

        case 'round':
            $requestPath = getFile('round');
            break;

        default:
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'Invalid JSON',
                'error_message' => 'In JSON: type don`t valid'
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
    exit; // Важно: завершаем выполнение после обработки API
}

// Если запрос не POST - показываем HTML документацию
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Documentation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/styles/default.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/highlight.min.js"></script>
    <script>hljs.highlightAll();</script>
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

        <div class="description">
            <p>POST + JSON: routine</p>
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
                    <pre><code class="language-json">headers: { 'Content-Type': 'application/json' }</code></pre>
                </div>
            </div>
        </div>

        <div class="description">
            <p>Чаще всего вам будет возвращаться json в формате:</p>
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
                    <pre><code class="language-json">{ "success": boolean }</code></pre>
                </div>
            </div>

            <div class="description">
                <p>В зависимости от `success` операции вам вернется:</p>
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
                        <pre><code class="language-javascript">{ 
    "success": true,
    "message": "Success operation!",
    "result": 30
}</code></pre>
                    </div>
                </div>

                <p>Или:</p>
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
                        <pre><code class="language-javascript">{ 
    "success": false,
    "error": "Invalid JSON",
    "error_message" => "JSON is don`t have `a` OR `a` don`t number"
}</code></pre>
                    </div>
                </div>
            </div>

            <div class="notice">
                <h3>Напоминание: Вам может прийти стандартная JSON ошибка</h3>
                <p>Тогда в error прийдет json_last_error, в error_message - json_last_error_msg</p>
            </div>

            <div class="warning">
                <h3>Важное предупреждения: если такие функции как факториал, экспонента, выдают:</h3>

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
    "error_message": "Unexpected end of JSON input"
}
</code></pre>
                    </div>
                </div>

                <h3>Это значит, что json результат слишком большой. Для таких функций рекомендуется ограничивать размер
                    отправляемых данных, так как результат резко становиться слишком большим</h3>
            </div>
        </div>

        <div class="endpoint">
            <div class="endpoint-title">endpoint /routine/</div>

            <div class="endpoint">
                <div class="endpoint-title">JSON type: plus</div>

                <p>Сложить два числа. Принимает два числа a и b, вернет:</p>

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
                        <pre><code class="language-json">
{
    "succes
}
</code></pre>
                    </div>
                </div>


            </div>
        </div>
    </div>



    <script>
        // Функция для копирования кода
        document.querySelectorAll('.copy-button').forEach(button => {
            button.addEventListener('click', function () {
                const codeBlock = this.closest('.code-block').querySelector('code');
                const textArea = document.createElement('textarea');
                textArea.value = codeBlock.textContent;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);

                // Визуальная обратная связь
                const originalText = this.innerHTML;
                this.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg> Скопировано!';

                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 2000);
            });
        });
    </script>
</body>

</html>