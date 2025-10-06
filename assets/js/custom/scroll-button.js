const btnScroll = document.getElementById('btnScroll');
const btnScrollArea = btnScroll.parentElement;

btnScroll.addEventListener('click', () => {
    $('html, body').animate({
        scrollTop: 0,
    }, 550)
});

$(window).on('scroll', () => {
    if ($(this).scrollTop() < 80) {
        $(btnScrollArea).fadeOut();
    } else {
        $(btnScrollArea).fadeIn();
    }
});

if (document.documentElement.scrollTop < 80) {
    $(btnScrollArea).hide();
} else {
    $(btnScrollArea).show();
}
