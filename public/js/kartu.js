document.querySelectorAll('.card').forEach(function (kartu) {
    kartu.addEventListener('click', function () {
        kartu.classList.toggle('flip');
    });
});