importScripts('https://www.gstatic.com/firebasejs/12.0.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/12.0.0/firebase-messaging-compat.js');

firebase.initializeApp({{ Js::from($firebaseConfig) }});

// Firebase shows the notification itself; this adds it to the list on any open page.
firebase.messaging().onBackgroundMessage(async (payload) => {
    const pages = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
    pages.forEach((page) => page.postMessage({ type: 'background-notification', payload }));
});
