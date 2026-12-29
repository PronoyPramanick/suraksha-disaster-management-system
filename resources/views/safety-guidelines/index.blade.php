@extends('layouts.map', ['title' => 'Safety Guidelines'])

@section('content')
<main class="container-xl map-page py-4 py-lg-5">
    <div class="map-page-heading">
        <div>
            <span class="map-eyebrow"><span class="map-live-dot"></span> BANGLADESH DISASTER PREPAREDNESS</span>
            <h1>Safety guidelines</h1>
            <p>Practical steps to prepare, respond, and recover. Follow current instructions from local authorities.</p>
        </div>
    </div>

    <section class="map-card p-3 p-lg-4 mb-4" aria-labelledby="guide-title">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <span class="small text-uppercase fw-semibold text-success">Selected guide</span>
                <h2 id="guide-title" class="h3 mb-0">{{ $disasterLabel }} safety</h2>
            </div>
            <nav class="d-flex flex-wrap gap-2" aria-label="Choose disaster type">
                @foreach ($disasters as $slug => $label)
                    <a class="btn {{ $disaster === $slug ? 'btn-success' : 'btn-outline-success' }}" href="{{ route('safety-guidelines.index', ['disaster' => $slug]) }}" @if($disaster === $slug) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        </div>

        <div class="row g-3">
            @foreach ($phases as $phase => $label)
                <section class="col-lg-4" aria-labelledby="phase-{{ $phase }}">
                    <div class="h-100 border rounded-3 p-3 p-lg-4 bg-white">
                        <h3 id="phase-{{ $phase }}" class="h5 mb-3"><span class="badge text-bg-success me-2">{{ $loop->iteration }}</span>{{ $label }} the disaster</h3>
                        @forelse ($guidelines->get($phase, collect()) as $guideline)
                            <article class="border-top pt-3 mt-3">
                                <h4 class="h6 fw-semibold">{{ $guideline->title }}</h4>
                                <p class="mb-2">{{ $guideline->instruction }}</p>
                                @if ($guideline->source_url)
                                    <a class="small text-success" href="{{ $guideline->source_url }}" target="_blank" rel="noopener noreferrer">Source: {{ $guideline->source_name ?? 'Official guidance' }}</a>
                                @endif
                            </article>
                        @empty
                            <p class="text-muted mb-0">No guidance is available for this phase yet.</p>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>

        <div class="alert alert-danger d-flex flex-wrap align-items-center justify-content-between gap-2 mt-4 mb-0" role="note">
            <span><strong>In immediate danger?</strong> Call Bangladesh National Emergency Service 999.</span>
            <a class="btn btn-danger" href="tel:999">Call 999</a>
        </div>
    </section>

    <section class="map-card p-3 p-lg-4" aria-labelledby="safety-chat-title">
        <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
            <div>
                <span class="map-eyebrow">GEMINI AI ASSISTANT</span>
                <h2 id="safety-chat-title" class="h3 mb-1">Ask about disaster safety</h2>
                <p class="text-muted mb-0">Get a concise explanation grounded in the safety guide above.</p>
            </div>
            <span class="badge rounded-pill text-bg-light border">English or বাংলা</span>
        </div>

        @if (! $geminiConfigured)
            <div class="alert alert-info mb-0" role="status">
                The Gemini chatbot needs an API key. Add <code>GEMINI_API_KEY</code> to your <code>.env</code> file and restart the Laravel server. The safety guidelines above are available now.
            </div>
        @else
            <div class="d-flex flex-wrap gap-2 mb-3" aria-label="Suggested questions">
                <button class="btn btn-sm btn-outline-secondary" type="button" data-safety-question="What should I pack before a flood?">Flood go-bag</button>
                <button class="btn btn-sm btn-outline-secondary" type="button" data-safety-question="What should my family do during a cyclone warning?">Cyclone warning</button>
                <button class="btn btn-sm btn-outline-secondary" type="button" data-safety-question="What should I do if an earthquake starts while I am indoors?">Earthquake indoors</button>
            </div>

            <div id="safety-chat-messages" class="border rounded-3 bg-light p-3 mb-3" aria-live="polite" aria-relevant="additions text" style="min-height: 150px; max-height: 380px; overflow-y: auto">
                <p class="mb-0 text-muted">Ask a question about floods, cyclones, or earthquakes. For an emergency, call 999.</p>
            </div>
            <form id="safety-chat-form" class="d-flex flex-column flex-sm-row gap-2" action="{{ route('safety-guidelines.chat') }}" method="POST">
                @csrf
                <label class="visually-hidden" for="safety-chat-input">Ask a safety question</label>
                <input id="safety-chat-input" class="form-control" name="question" maxlength="1500" autocomplete="off" placeholder="Ask a safety question…" required>
                <button id="safety-chat-send" class="btn btn-success flex-shrink-0" type="submit">Ask Gemini</button>
            </form>
            <p class="small text-muted mt-2 mb-0">AI answers may be incomplete. Don’t share personal details. Follow official alerts and local authority instructions.</p>
        @endif
    </section>
</main>
@endsection

@if ($geminiConfigured)
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const form = document.getElementById('safety-chat-form');
                const input = document.getElementById('safety-chat-input');
                const sendButton = document.getElementById('safety-chat-send');
                const feed = document.getElementById('safety-chat-messages');
                const history = [];

                const appendMessage = (role, content) => {
                    const message = document.createElement('p');
                    message.className = `mb-2 p-3 rounded-3 ${role === 'user' ? 'bg-success text-white ms-auto' : 'bg-white border'}`;
                    message.style.maxWidth = 'min(100%, 780px)';
                    message.style.whiteSpace = 'pre-wrap';
                    message.textContent = content;
                    feed.appendChild(message);
                    feed.scrollTop = feed.scrollHeight;
                };

                document.querySelectorAll('[data-safety-question]').forEach((button) => {
                    button.addEventListener('click', () => {
                        input.value = button.dataset.safetyQuestion;
                        input.focus();
                    });
                });

                form.addEventListener('submit', async (event) => {
                    event.preventDefault();
                    const question = input.value.trim();
                    if (!question || sendButton.disabled) return;

                    const firstMessage = feed.querySelector('p.text-muted');
                    if (firstMessage) firstMessage.remove();
                    history.push({ role: 'user', content: question });
                    appendMessage('user', question);
                    input.value = '';
                    sendButton.disabled = true;
                    sendButton.textContent = 'Thinking…';

                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                            },
                            body: JSON.stringify({ messages: history.slice(-12) }),
                        });
                        const result = await response.json();
                        if (!response.ok) throw new Error(result.message || 'The assistant could not answer right now.');

                        history.push({ role: 'assistant', content: result.answer });
                        appendMessage('assistant', result.answer);
                        if (history.length > 12) history.splice(0, history.length - 12);
                    } catch (error) {
                        appendMessage('assistant', error.message || 'The assistant could not answer right now.');
                    } finally {
                        sendButton.disabled = false;
                        sendButton.textContent = 'Ask Gemini';
                        input.focus();
                    }
                });
            });
        </script>
    @endpush
@endif
