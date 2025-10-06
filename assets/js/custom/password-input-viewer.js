$('.input-group:has(input.password) button').on('click', function () {
    const input = $(this).parents('.input-group').find('input')[0];
    if (input.type === 'password') {
        input.type = 'text';
        this.innerHTML = '<i class="fa fa-eye-slash">';
    } else {
        input.type = 'password';
        this.innerHTML = '<i class="fa fa-eye">';
    }
});

$('.input-group:has(input.new-password) button').on('click', function () {
    const input = $(this).parents('.input-group').find('input')[0];
    if (input.className.includes('new-password')) {
        input.className = 'form-control';
        this.innerHTML = '<i class="fa fa-eye-slash">';
    } else {
        input.className = 'form-control new-password';
        this.innerHTML = '<i class="fa fa-eye">';
    }
});
