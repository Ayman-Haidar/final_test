<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer notifications</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="max-w-2xl mx-auto p-6">
    <h1 class="text-xl font-bold mb-4">Customer notifications</h1>

    @if (! $isConfigured)
        <p class="border border-red-600 text-red-600 p-3">
            Firebase web settings are missing. Fill in the FIREBASE_WEB_* values in .env, then reload this page.
        </p>
    @else
        <p id="status" class="mb-4" role="status">Enable notifications to start.</p>

        <section class="mb-6">
            <h2 class="font-bold mb-2">1. Enable notifications</h2>
            <button id="enable" class="bg-blue-600 text-white px-4 py-2 disabled:opacity-50">Enable</button>
            <label for="token" class="block mt-3">Device token (use it as fcm_token in Postman)</label>
            <textarea id="token" class="border p-2 w-full text-sm" rows="3" readonly></textarea>
        </section>

        <section class="mb-6">
            <h2 class="font-bold mb-2">2. Log in as a customer</h2>
            <form id="login" class="space-y-3 max-w-sm">
                <input name="phone" placeholder="Phone" aria-label="Phone" class="border p-2 w-full" required>
                <input type="password" name="password" placeholder="Password" aria-label="Password" class="border p-2 w-full" required>
                <button id="login-button" class="bg-blue-600 text-white px-4 py-2 disabled:opacity-50" disabled>Log in and save token</button>
            </form>
        </section>

        <section class="mb-6">
            <h2 class="font-bold mb-2">3. Send a test</h2>
            <button id="send" class="bg-green-600 text-white px-4 py-2 disabled:opacity-50" disabled>Send test notification</button>
        </section>

        <section>
            <h2 class="font-bold mb-2">Received notifications</h2>
            <p id="empty">None yet.</p>
            <ul id="notifications"></ul>
        </section>

        <script src="https://www.gstatic.com/firebasejs/12.0.0/firebase-app-compat.js"></script>
        <script src="https://www.gstatic.com/firebasejs/12.0.0/firebase-messaging-compat.js"></script>
        <script>
            const element = (id) => document.getElementById(id);
            const vapidKey = {{ Js::from($vapidKey) }};
            let customerToken = null;

            function showStatus(message, isError = false) {
                element('status').textContent = message;
                element('status').className = `mb-4 ${isError ? 'text-red-600' : 'text-green-600'}`;
            }

            function addNotification({ notification = {} }) {
                const item = document.createElement('li');
                item.className = 'border-b py-2';
                item.textContent = `${new Date().toLocaleTimeString()} - ${notification.title ?? ''}: ${notification.body ?? ''}`;
                element('notifications').prepend(item);
                element('empty').hidden = true;
            }

            async function post(url, body = {}) {
                const headers = { 'Accept': 'application/json', 'Content-Type': 'application/json' };
                if (customerToken) {
                    headers.Authorization = `Bearer ${customerToken}`;
                }

                const response = await fetch(url, { method: 'POST', headers, body: JSON.stringify(body) });
                const data = await response.json();
                if (! response.ok) {
                    throw new Error(data.message);
                }

                return data;
            }

            // Runs an action with its button disabled, and shows any error on the page.
            async function run(button, action) {
                button.disabled = true;
                try {
                    await action();
                } catch (error) {
                    showStatus(error.message, true);
                } finally {
                    button.disabled = false;
                }
            }

            element('enable').addEventListener('click', () => run(element('enable'), async () => {
                if (! await firebase.messaging.isSupported()) {
                    throw new Error('This browser does not support push notifications. Open the page on localhost or HTTPS.');
                }
                if (await Notification.requestPermission() !== 'granted') {
                    throw new Error('Notifications are blocked. Allow them in the browser settings for this site.');
                }

                if (! firebase.apps.length) {
                    firebase.initializeApp({{ Js::from($firebaseConfig) }});
                    firebase.messaging().onMessage(addNotification);
                }

                await navigator.serviceWorker.register({{ Js::from(route('fcm.service-worker', absolute: false)) }});
                const serviceWorkerRegistration = await navigator.serviceWorker.ready;
                const options = { serviceWorkerRegistration };
                if (vapidKey) {
                    options.vapidKey = vapidKey;
                }

                element('token').value = await firebase.messaging().getToken(options);
                element('login-button').disabled = false;
                showStatus('Notifications are enabled. Now log in as a customer.');
            }));

            element('login').addEventListener('submit', (event) => {
                event.preventDefault();
                run(element('login-button'), async () => {
                    const form = new FormData(event.target);
                    const data = await post({{ Js::from(route('customer.login', absolute: false)) }}, {
                        phone: form.get('phone'),
                        password: form.get('password'),
                        fcm_token: element('token').value,
                    });
                    customerToken = data.token;
                    element('send').disabled = false;
                    showStatus(`Logged in as ${data.customer.name}. This device now receives their order notifications.`);
                });
            });

            element('send').addEventListener('click', () => run(element('send'), async () => {
                const data = await post({{ Js::from(route('fcm.test', absolute: false)) }});
                showStatus(data.message);
            }));

            navigator.serviceWorker?.addEventListener('message', ({ data }) => {
                if (data?.type === 'background-notification') {
                    addNotification(data.payload);
                }
            });
        </script>
    @endif
</body>
</html>
