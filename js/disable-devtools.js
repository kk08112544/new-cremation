// /js/disable-devtools.js

const isLocalhost =
  location.hostname === "localhost" ||
  location.hostname === "127.0.0.1";

if (!isLocalhost) {

  document.addEventListener('contextmenu', e => e.preventDefault());

  document.onkeydown = function(e) {
    if (
      e.keyCode === 123 || 
      (e.ctrlKey && e.shiftKey && e.keyCode === 73) ||
      (e.ctrlKey && e.shiftKey && e.keyCode === 74) ||
      (e.ctrlKey && e.keyCode === 85)
    ) {
      return false;
    }
  };

  setInterval(function () {
    const devtoolsOpen =
      window.outerWidth - window.innerWidth > 160 ||
      window.outerHeight - window.innerHeight > 160;

    if (devtoolsOpen) {
    //   document.body.innerHTML =
    //     "<h2 style='text-align:center;margin-top:20%;color:red;'>ไม่อนุญาตให้เปิด Developer Tools</h2>";
    }
  }, 1000);
}