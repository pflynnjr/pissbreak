@extends('layouts.app')

@section('title', 'Herman')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Herman / Live</p>
            <h1>Herman</h1>
        </div>
        <p class="muted">Talk to the agent. This conversation is private to your browser session.</p>
    </div>

    <div class="card chat-card">
        <div id="chat-log" class="chat-log" aria-live="polite">
            <div class="chat-row assistant">
                <div class="chat-bubble">Hi. Ask me anything about Pissbreak, the team, or the site.</div>
            </div>
        </div>

        <form id="chat-form" class="chat-form">
            @csrf
            <textarea id="chat-input" name="message" rows="2" maxlength="4000" placeholder="Message the agent..." required></textarea>
            <button class="btn" id="chat-send" type="submit">Send</button>
        </form>

        <p id="chat-status" class="muted" role="status"></p>
    </div>

    <style>
        .chat-card {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .chat-log {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-height: 55vh;
            overflow-y: auto;
            padding: 4px;
        }

        .chat-row {
            display: flex;
        }

        .chat-row.user {
            justify-content: flex-end;
        }

        .chat-bubble {
            max-width: min(100%, 46rem);
            padding: 12px 14px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 14px;
            background: #171a18;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .chat-row.user .chat-bubble {
            background: rgba(255, 255, 255, 0.08);
        }

        .chat-row.system .chat-bubble {
            background: rgba(255, 90, 90, 0.08);
            border-color: rgba(255, 90, 90, 0.35);
        }

        .chat-form {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
            align-items: end;
        }

        .chat-form textarea {
            min-height: 48px;
            resize: vertical;
        }

        .chat-form button {
            min-height: 48px;
        }

        .chat-form.busy button {
            opacity: 0.6;
            cursor: wait;
        }

        @media (max-width: 640px) {
            .chat-form {
                grid-template-columns: 1fr;
            }

            .chat-form button {
                width: 100%;
            }
        }
    </style>

    <script>
        (function () {
            const form = document.getElementById('chat-form');
            const input = document.getElementById('chat-input');
            const log = document.getElementById('chat-log');
            const send = document.getElementById('chat-send');
            const status = document.getElementById('chat-status');
            const csrf = form.querySelector('input[name="_token"]').value;

            function appendRow(who, text, cls) {
                const row = document.createElement('div');
                row.className = 'chat-row ' + (cls || who);
                const bubble = document.createElement('div');
                bubble.className = 'chat-bubble';
                bubble.textContent = text;
                row.appendChild(bubble);
                log.appendChild(row);
                log.scrollTop = log.scrollHeight;
            }

            function setBusy(busy) {
                form.classList.toggle('busy', busy);
                input.disabled = busy;
                send.disabled = busy;
                if (busy) {
                    status.textContent = 'Thinking...';
                }
            }

            form.addEventListener('submit', async function (event) {
                event.preventDefault();

                const message = input.value.trim();
                if (!message) {
                    return;
                }

                appendRow('user', message, 'user');
                input.value = '';
                setBusy(true);

                try {
                    const response = await fetch("{{ route('api.chat') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({message: message}),
                    });

                    const data = await response.json().catch(function () { return {}; });

                    if (!response.ok) {
                        throw new Error(data.error || 'Request failed.');
                    }

                    appendRow('assistant', data.reply || '...', 'assistant');
                    status.textContent = '';
                } catch (error) {
                    appendRow('system', error.message || 'Something went wrong.', 'system');
                    status.textContent = '';
                } finally {
                    setBusy(false);
                    input.focus();
                }
            });

            input.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' && !event.shiftKey) {
                    event.preventDefault();
                    form.requestSubmit();
                }
            });
        })();
    </script>
@endsection
