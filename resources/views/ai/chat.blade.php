<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel AI Chat</title>
    <style>
        :root {
            color-scheme: dark;
            --bg-start: #19163d;
            --bg-end: #261046;
            --panel: rgba(75, 55, 128, 0.22);
            --panel-strong: rgba(58, 42, 108, 0.42);
            --panel-soft: rgba(255, 255, 255, 0.05);
            --border: rgba(255, 255, 255, 0.08);
            --text: #f3ecff;
            --muted: rgba(230, 222, 255, 0.66);
            --brand: #f29a4a;
            --brand-deep: #d87a30;
            --badge: rgba(255, 255, 255, 0.12);
            --success: #7bd88f;
            --user: rgba(87, 191, 255, 0.12);
            --assistant: rgba(242, 154, 74, 0.10);
            --danger-bg: rgba(130, 27, 48, 0.32);
            --danger-border: rgba(255, 132, 157, 0.25);
            --shadow: 0 24px 80px rgba(7, 4, 26, 0.35);
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 12% 88%, rgba(235, 76, 140, 0.24), transparent 18%),
                radial-gradient(circle at 86% 12%, rgba(168, 85, 247, 0.28), transparent 24%),
                linear-gradient(180deg, var(--bg-start) 0%, var(--bg-end) 100%);
            position: relative;
            overflow-x: hidden;
        }

        body::before,
        body::after {
            content: "";
            position: fixed;
            inset: 0;
            pointer-events: none;
            background-repeat: repeat;
            opacity: 0.55;
        }

        body::before {
            background-image:
                radial-gradient(2px 2px at 70px 60px, rgba(255, 255, 255, 0.8), transparent 60%),
                radial-gradient(1.5px 1.5px at 220px 160px, rgba(255, 255, 255, 0.55), transparent 60%),
                radial-gradient(2px 2px at 420px 90px, rgba(255, 255, 255, 0.7), transparent 60%),
                radial-gradient(1.5px 1.5px at 620px 210px, rgba(255, 255, 255, 0.45), transparent 60%),
                radial-gradient(2px 2px at 880px 120px, rgba(255, 255, 255, 0.72), transparent 60%),
                radial-gradient(1.5px 1.5px at 1140px 260px, rgba(255, 255, 255, 0.5), transparent 60%);
            background-size: 420px 260px;
        }

        body::after {
            background-image:
                radial-gradient(1.5px 1.5px at 150px 120px, rgba(255, 255, 255, 0.42), transparent 60%),
                radial-gradient(1.5px 1.5px at 520px 220px, rgba(255, 255, 255, 0.36), transparent 60%),
                radial-gradient(2px 2px at 760px 70px, rgba(255, 255, 255, 0.52), transparent 60%),
                radial-gradient(1.5px 1.5px at 1000px 180px, rgba(255, 255, 255, 0.42), transparent 60%);
            background-size: 520px 320px;
        }

        a { color: inherit; text-decoration: none; }

        .page {
            position: relative;
            z-index: 1;
            width: min(1120px, calc(100% - 24px));
            margin: 10px auto;
            padding: 56px 22px 34px;
            border-radius: 22px;
            background: transparent;
            border: 0;
            box-shadow: none;
        }

        .hero {
            max-width: 760px;
            margin: 0 auto;
            text-align: center;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
        }

        .logo-line {
            width: 2px;
            height: 82px;
            background: linear-gradient(180deg, transparent, rgba(242, 154, 74, 0.82), transparent);
            border-radius: 999px;
        }

        .logo-word {
            font-size: clamp(54px, 9vw, 82px);
            line-height: 0.95;
            font-weight: 800;
            letter-spacing: -0.06em;
            color: var(--brand);
        }

        .logo-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 62px;
            height: 46px;
            padding: 0 16px;
            border-radius: 14px;
            background: var(--badge);
            border: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 28px;
            font-weight: 800;
            color: #ffffff;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }

        .hero-subtitle {
            max-width: 520px;
            margin: 0 auto;
            color: var(--muted);
            line-height: 1.8;
            font-size: 18px;
        }

        .hero-subtitle strong {
            color: var(--brand);
            font-weight: 700;
        }

        .cards {
            max-width: 760px;
            margin: 34px auto 0;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .card {
            position: relative;
            padding: 18px;
            border-radius: 16px;
            background: var(--panel);
            border: 1px solid var(--border);
            backdrop-filter: blur(16px);
            min-height: 124px;
        }

        .card::after {
            content: "↗";
            position: absolute;
            top: 14px;
            right: 14px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.22);
        }

        .card-icon {
            width: 26px;
            height: 26px;
            display: grid;
            place-items: center;
            border-radius: 8px;
            background: rgba(242, 154, 74, 0.10);
            border: 1px solid rgba(242, 154, 74, 0.18);
            color: var(--brand);
            margin-bottom: 18px;
            font-size: 13px;
        }

        .card h3 {
            margin: 0 0 8px;
            font-size: 15px;
        }

        .card p {
            margin: 0;
            font-size: 13px;
            line-height: 1.6;
            color: var(--muted);
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 22px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 140px;
            padding: 12px 18px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-weight: 700;
            font-size: 14px;
            transition: transform .18s ease, opacity .18s ease, border-color .18s ease;
        }

        .button:hover {
            transform: translateY(-1px);
            opacity: 0.98;
        }

        .button-primary {
            background: linear-gradient(180deg, var(--brand), var(--brand-deep));
            color: white;
            box-shadow: 0 16px 30px rgba(242, 154, 74, 0.18);
        }

        .button-secondary {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.06);
            color: #f4f1ff;
        }

        .chat-shell {
            max-width: 920px;
            margin: 58px auto 0;
            border-radius: 22px;
            background: var(--panel-strong);
            border: 1px solid var(--border);
            backdrop-filter: blur(18px);
            overflow: hidden;
        }

        .chat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 20px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .chat-title h2 {
            margin: 0;
            font-size: 22px;
        }

        .chat-title p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .chat-pill {
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(123, 216, 143, 0.10);
            border: 1px solid rgba(123, 216, 143, 0.18);
            color: #c1fad0;
            font-size: 13px;
            white-space: nowrap;
        }

        .chat-body {
            padding: 22px;
        }

        .error {
            margin-bottom: 16px;
            padding: 14px 16px;
            border-radius: 14px;
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: #ffd7e0;
            font-size: 14px;
        }

        .field-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .field {
            display: grid;
            gap: 8px;
            margin-bottom: 14px;
        }

        label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.72);
        }

        input,
        textarea {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 14px;
            background: rgba(12, 10, 34, 0.68);
            color: var(--text);
            padding: 14px 15px;
            outline: none;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        input:focus,
        textarea:focus {
            border-color: rgba(242, 154, 74, 0.45);
            box-shadow: 0 0 0 4px rgba(242, 154, 74, 0.08);
        }

        textarea {
            min-height: 128px;
            resize: vertical;
            line-height: 1.7;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .form-actions button {
            cursor: pointer;
            border: 0;
            border-radius: 12px;
            padding: 12px 16px;
            font-weight: 700;
            transition: transform .18s ease, opacity .18s ease;
        }

        .form-actions button:hover {
            transform: translateY(-1px);
            opacity: 0.98;
        }

        .send {
            background: linear-gradient(180deg, var(--brand), var(--brand-deep));
            color: white;
        }

        .clear {
            background: rgba(255, 255, 255, 0.07);
            color: #f3edff;
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .messages {
            margin-top: 24px;
            display: grid;
            gap: 14px;
        }

        .message {
            padding: 16px 18px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            background: rgba(255, 255, 255, 0.03);
        }

        .message.user {
            background: var(--user);
        }

        .message.assistant {
            background: var(--assistant);
        }

        .role {
            margin-bottom: 8px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.66);
        }

        .content {
            white-space: pre-wrap;
            line-height: 1.7;
            color: #f8f5ff;
        }

        .meta {
            margin-top: 10px;
            color: var(--muted);
            font-size: 12px;
        }

        .footer {
            margin-top: 44px;
            text-align: center;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.28);
        }

        .footer strong {
            color: rgba(242, 154, 74, 0.88);
        }

        @media (max-width: 900px) {
            .cards { grid-template-columns: 1fr; }
        }

        @media (max-width: 680px) {
            .page {
                width: calc(100% - 16px);
                padding: 42px 14px 24px;
                border-radius: 18px;
            }

            .logo {
                gap: 10px;
            }

            .logo-line {
                height: 62px;
            }

            .logo-badge {
                min-width: 54px;
                height: 40px;
                font-size: 22px;
            }

            .chat-header,
            .field-row {
                grid-template-columns: 1fr;
                display: grid;
            }

            .chat-pill {
                white-space: normal;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions button,
            .actions .button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <section class="hero">
            <div class="logo">
                <div class="logo-line"></div>
                <div class="logo-word">Laravel AI</div>
                <div class="logo-badge">13</div>
            </div>

            <p class="hero-subtitle">
                The Laravel chatbot for <strong>developers</strong>. Practice prompts, explore the AI SDK,
                and chat with <strong>{{ $model }}</strong> in a polished Laravel-style experience.
            </p>

            <div class="cards">
                <article class="card">
                    <div class="card-icon">✦</div>
                    <h3>Beautiful UI</h3>
                    <p>Inspired by the Laravel landing experience with a centered hero, glass cards, and space-like atmosphere.</p>
                </article>

                <article class="card">
                    <div class="card-icon">▶</div>
                    <h3>Live Chat Practice</h3>
                    <p>Ask Laravel, PHP, and AI questions while keeping session memory for more useful follow-up replies.</p>
                </article>

                <article class="card">
                    <div class="card-icon">▣</div>
                    <h3>Model Control</h3>
                    <p>Switch provider and model from the form, while defaulting to `openai` and `gpt-4o-mini`.</p>
                </article>
            </div>

            <div class="actions">
                <a class="button button-primary" href="#chatbot">Start Chatting</a>
                <form method="POST" action="{{ url('/ai/chat/clear') }}" style="margin: 0;">
                    @csrf
                    <button class="button button-secondary" type="submit">Clear Session</button>
                </form>
            </div>
        </section>

        <section class="chat-shell" id="chatbot">
            <div class="chat-header">
                <div class="chat-title">
                    <h2>Laravel AI Chatbot</h2>
                    <p>Chat with your configured provider, test prompts, and learn how the Laravel AI SDK behaves.</p>
                </div>

                <div class="chat-pill">{{ $provider }} · {{ $model }}</div>
            </div>

            <div class="chat-body">
                @if ($errors->any())
                    <div class="error">{{ $errors->first() }}</div>
                @endif

                @if (session('ai_chat.error'))
                    <div class="error">{{ session('ai_chat.error') }}</div>
                @endif

                <form method="POST" action="{{ url('/ai/chat') }}">
                    @csrf

                    <div class="field-row">
                        <div class="field">
                            <label for="provider">Provider</label>
                            <input id="provider" name="provider" value="{{ old('provider', $provider) }}">
                        </div>

                        <div class="field">
                            <label for="model">Model</label>
                            <input id="model" name="model" value="{{ old('model', $model) }}">
                        </div>
                    </div>

                    <div class="field">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" placeholder="Ask anything about Laravel, PHP, or AI...">{{ old('message') }}</textarea>
                    </div>

                    <div class="form-actions">
                        <button class="send" type="submit">Send Message</button>
                    </div>
                </form>

                <div class="messages">
                    @forelse ($history as $message)
                        <article class="message {{ $message['role'] }}">
                            <div class="role">{{ $message['role'] }}</div>
                            <div class="content">{{ $message['content'] }}</div>

                            @if (($message['role'] ?? null) === 'assistant' && ! empty($message['meta']))
                                <div class="meta">
                                    Provider: {{ $message['meta']['provider'] ?? 'n/a' }} ·
                                    Model: {{ $message['meta']['model'] ?? 'n/a' }}
                                </div>
                            @endif
                        </article>
                    @empty
                        <article class="message assistant">
                            <div class="role">assistant</div>
                            <div class="content">Hello! I’m ready. Ask me about Laravel AI SDK, routes, controllers, queues, tests, or prompt ideas.</div>
                        </article>
                    @endforelse
                </div>
            </div>
        </section>

        <footer class="footer">
            Built with <strong>❤</strong> for Laravel practice · Powered by `laravel/ai` and `{{ $model }}`
        </footer>
    </div>
</body>
</html>
