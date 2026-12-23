// Pede a localização ao navegador e preenche os campos escondidos do formulário.
(function () {
    if (!('geolocation' in navigator)) return;
    navigator.geolocation.getCurrentPosition(function (pos) {
        document.getElementById('latitude').value = pos.coords.latitude;
        document.getElementById('longitude').value = pos.coords.longitude;
    }, function () {
        // Sem permissão de localização: o registo segue sem coordenadas.
    });
})();
