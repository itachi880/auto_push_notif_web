navigator.serviceWorker.register("/sw.js").then(async (reg) => {
  const subscription = await reg.pushManager.subscribe({
    userVisibleOnly: true,
    applicationServerKey: "<Your VAPID Public Key>",
  });
  // Send subscription to backend
  console.log("subscription:", subscription);
  fetch("/save-subscription.php", {
    method: "POST",
    body: JSON.stringify(subscription),
    headers: {
      "Content-Type": "application/json",
    },
  });
});
