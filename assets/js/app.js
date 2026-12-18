// CultureStay - small vanilla JS (no jQuery needed). Ajax = fetch() + FormData.

// POST a form with fetch and return the parsed JSON answer.
function postAjax(form) {
    var data = new FormData(form);
    data.append('ajax', '1');
    return fetch(form.action, { method: 'POST', body: data, credentials: 'same-origin' })
        .then(function (response) { return response.json(); });
}

// ---- 1. Messages: send without reloading the page ----------------------
var messageForm = document.getElementById('message-form');
var thread = document.getElementById('thread');

if (thread) {
    thread.scrollTop = thread.scrollHeight;
}

if (messageForm && thread) {
    var textarea = messageForm.querySelector('textarea');

    messageForm.addEventListener('submit', function (event) {
        event.preventDefault();
        if (textarea.value.trim() === '') { return; }

        postAjax(messageForm).then(function (result) {
            if (!result.success) {
                alert(result.message);
                return;
            }
            addMessageBubble(result.data);
            textarea.value = '';
            textarea.focus();
        }).catch(function () {
            alert('Could not send the message. Please try again.');
        });
    });

    // Enter sends, Shift+Enter makes a new line
    textarea.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            messageForm.requestSubmit();
        }
    });
}

function addMessageBubble(data) {
    var row = document.createElement('div');
    row.className = 'mb-3 text-end';

    var bubble = document.createElement('div');
    bubble.className = 'd-inline-block rounded-3 px-3 py-2 text-start bg-primary text-white msg-own';
    bubble.style.maxWidth = '80%';

    var name = document.createElement('div');
    name.className = 'small fw-semibold';
    name.textContent = data.sender_name;
    var text = document.createElement('div');
    text.style.whiteSpace = 'pre-wrap';
    text.textContent = data.text;
    var time = document.createElement('small');
    time.className = 'opacity-75';
    time.textContent = data.time;

    // remove the "No messages yet" note after the first message
    var emptyNote = thread.querySelector('p.text-muted');
    if (emptyNote) { emptyNote.remove(); }

    bubble.appendChild(name);
    bubble.appendChild(text);
    bubble.appendChild(time);
    row.appendChild(bubble);
    thread.appendChild(row);
    thread.scrollTop = thread.scrollHeight;
}

// ---- 2. Traveler: cancel a pending request without reloading -----------
document.querySelectorAll('.js-cancel-request').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (!confirm('Cancel this request?')) { return; }

        postAjax(form).then(function (result) {
            var card = form.closest('.request-card');
            if (result.success && card) {
                card.remove();
            } else {
                alert(result.message);
            }
        }).catch(function () {
            alert('Could not cancel the request. Please try again.');
        });
    });
});

// ---- 3. Ask before any destructive form ---------------------------------
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        if (!confirm(form.getAttribute('data-confirm'))) { event.preventDefault(); }
    });
});
document.querySelectorAll('button[data-confirm]').forEach(function (button) {
    button.addEventListener('click', function (event) {
        if (!confirm(button.getAttribute('data-confirm'))) { event.preventDefault(); }
    });
});
