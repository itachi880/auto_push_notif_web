// 1. Register the Service Worker
const registration = await navigator.serviceWorker.register("./sw.js");
document.getElementById("result").textContent = "Service Worker registered...";

// 2. Wait for the SW to be active
const readyReg = await navigator.serviceWorker.ready;
document.getElementById("result").textContent =
  "Service Worker active, subscribing...";

// 3. Subscribe to Push
const subscription = await readyReg.pushManager.subscribe({
  userVisibleOnly: true,
  applicationServerKey: urlBase64ToUint8Array(
    "BDZlwx7XxX31OCw3t9FHLGfVoZghrnrCsdrVMdFPsJzUVhgTl4uJRvndHr1EUfddAICHGOUm6tvWw8nQbmGC_Gg"
  ),
});

// 4. Send subscription to backend
console.log("subscription:", subscription);
fetch("test.php", {
  method: "POST",
  body: JSON.stringify({
    id: prompt("id"),
    details: subscription,
  }),
  headers: { "Content-Type": "application/json" },
}).then((e) => {
  console.log(e);
  document.getElementById("result").textContent = "Subscribed successfully!";
});
