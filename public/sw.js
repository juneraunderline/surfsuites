self.addEventListener("push", (event) => {
  let payload = {};
  try {
    payload = event.data ? event.data.json() : {};
  } catch {
    payload = { body: event.data ? event.data.text() : "Uma nova reserva foi recebida." };
  }

  const title = payload.title || "Nova reserva recebida — Surf Suítes";
  const options = {
    body: payload.body || "Uma nova pessoa enviou um pedido de reserva.",
    // Use the site's Surf Suítes brand mark instead of Vercel's default icon.
    icon: "/favicon.svg",
    badge: "/favicon.svg",
    tag: payload.tag || "surf-suites-reserva",
    renotify: true,
    data: { url: payload.url || "/admin" },
  };

  event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener("notificationclick", (event) => {
  event.notification.close();
  const destination = new URL(event.notification.data?.url || "/admin", self.location.origin).href;
  event.waitUntil((async () => {
    const windows = await self.clients.matchAll({ type: "window", includeUncontrolled: true });
    for (const client of windows) {
      if ("focus" in client) {
        await client.navigate(destination);
        return client.focus();
      }
    }
    return self.clients.openWindow(destination);
  })());
});
