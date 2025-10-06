$('.sidebar-toggle-box:has(.fa-bars)').on('click', () => {
    const sidebarToggle = localStorage.getItem('rhsuite_sidebar');
    $('#sidebar').toggleClass('hide-left-bar');
    $('#main-content').toggleClass('merge-left');
    localStorage.setItem('rhsuite_sidebar', sidebarToggle === 'visible' ? 'hidden' : 'visible');
});

$('ul.sidebar-menu li.sub-menu > a').on('click', (e) => {
    const target = $(e.currentTarget);
    const sub = target[0].nextElementSibling;
    if (target.hasClass('active')) {
        target.removeClass('active');
        sub.style.maxHeight = 0;
    } else {
        $('ul.sidebar-menu li.sub-menu > a.active').trigger('click');
        target.addClass('active');
        sub.style.maxHeight = sub.scrollHeight + 'px';
    }
});

$('ul.sidebar-menu li.sub-menu > a:not(.active) + ul.sub').prop('style', 'max-height: 0;');
const ulSub = $('ul.sidebar-menu li.sub-menu > a.active + ul.sub');
if ((ulSub).length > 0) {
    ulSub.prop('style', 'max-height: ' + ulSub[0].scrollHeight + 'px;');
}

$('#main-content').on('click', () => {
    const sidebar = $('#sidebar');
    if (sidebar.hasClass('hide-left-bar') && sidebar.css('margin-left') === '0px') {
        $('.sidebar-toggle-box:has(.fa-bars)').trigger('click');
    }
});
