
var tombolCari = document.getElementById("search-button");

var cari = document.getElementById("search");
var container = document.getElementById("container-table");

var timeout = null;
var currentAjax = null;

cari.addEventListener("keyup", function () {
    clearTimeout(timeout);

    timeout = setTimeout(function () {
        // batalkan request sebelumnya kalau masih berjalan
        if (currentAjax) {
            currentAjax.abort();
        }

        currentAjax = new XMLHttpRequest();

        currentAjax.onreadystatechange = function () {
            if (currentAjax.readyState == 4 && currentAjax.status == 200) {
                container.innerHTML = currentAjax.responseText;
            }
        };

        currentAjax.open("GET", "pencarian.php?search=" + encodeURIComponent(cari.value), true);
        currentAjax.send();
    }, 300); // delay 300ms sebelum request dikirim
});

// load data awal saat halaman pertama dibuka
// window.addEventListener("DOMContentLoaded", function () {
//     cari.dispatchEvent(new Event("keyup"));
// });