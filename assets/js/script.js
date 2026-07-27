let tmp = {

    slideSidebar:(elm, e) => {
        console.log('123')
        $('.sidebar').toggleClass('minimize');
        $(elm).toggleClass('minimize-bar');
        $('.profile').toggleClass('hide');
        $('.margin-menu').toggleClass('margin-menu-hide');
        $('.menu').toggleClass('hide');
        
        $(elm).find("span").each(function() {
            if ($(this).hasClass('fa fa-arrow-right')) {
                $(this).removeClass('fa fa-arrow-right').addClass('fa fa-bars');
            } else {
                $(this).removeClass('fa fa-bars').addClass('fa fa-arrow-right');
            }
        });
        
    },


    showMenuHeader: function (el, event) {
        event.stopPropagation();

        const menu = document.querySelector('.header-bar-menu');
        if (menu.classList.contains('show')) {
            menu.classList.remove('show'); // Hilangkan animasi
            setTimeout(() => (menu.style.display = 'none'), 300); // Sembunyikan setelah animasi selesai
        } else {
            menu.style.display = 'block'; // Tampilkan elemen sebelum animasi
            setTimeout(() => menu.classList.add('show'), 10); // Tambahkan kelas dengan sedikit jeda
        }

        // Tutup menu jika pengguna mengklik di luar
        document.addEventListener('click', function handleOutsideClick(e) {
            if (!menu.contains(e.target) && !el.contains(e.target)) {
                menu.classList.remove('show');
                setTimeout(() => (menu.style.display = 'none'), 300);
                document.removeEventListener('click', handleOutsideClick);
            }
        });
    },
}

$(document).ready(function () {
    setTimeout(function(){
        $(".index").css("display", 'block');
        $(".load").css("display", 'none');
    }, 1000)
})