const SearchFilter = class {
    constructor(init, callback) {
        let errors = false;
        this.btnFiltro = document.querySelector(init);
        if (this.btnFiltro === null) {
            errors = true;
            console.error('O elemento "' + init + '" não foi encontrado.');
        }
        if (typeof callback !== 'function') {
            errors = true;
            console.error('O segundo parâmetro de SearchFilter não é uma função válida.');
        }
        if (errors) {
            return false;
        }
        const badge = this.btnFiltro.querySelector('.badge');
        this.totalFilters = badge === null ? 0 : parseInt(badge.innerText);
        this.filtro = document.querySelector(this.btnFiltro.dataset.bsTarget);
        this.formFiltro = this.filtro?.querySelector('form');
        this.urlFiltro = window.location.origin + window.location.pathname;
        this.callback = callback;

        if (!['#', undefined].includes(this.formFiltro?.attributes.action)) {
            this.filtro.querySelectorAll(`[form="${this.formFiltro?.id}"]`).forEach(element => {
                element.addEventListener('change', () => {
                    $.ajax({
                        url: this.formFiltro?.action,
                        type: 'POST',
                        dataType: 'json',
                        data: {filtro: this.serializeData()},
                        success: json => {
                            this.fillForm(json);
                        }
                    });
                });
            });
        }

        ['show.bs.collapse', 'hide.bs.collapse'].forEach(eventName => this.filtro.addEventListener(eventName, event => {
            const badge = this.totalFilters > 0 ? ' <span class="badge rounded-pill text-bg-warning">' + this.totalFilters + '</span>' : '';
            if (event.type === 'show.bs.collapse') {
                this.btnFiltro.setAttribute('title', 'Ocultar filtros');
                this.btnFiltro.innerHTML = '<i class="fa fa-eye-slash"></i><span class="d-none d-sm-inline"> Filtros</span>' + badge;
            } else if (event.type === 'hide.bs.collapse') {
                this.btnFiltro.setAttribute('title', 'Exibir filtros');
                this.btnFiltro.innerHTML = '<i class="fa fa-eye"></i><span class="d-none d-sm-inline"> Filtros</span>' + badge;
            }
        }));

        ['reset', 'submit'].forEach(eventName => this.formFiltro?.addEventListener(eventName, event => {
            event.preventDefault();
            if (event.type === 'reset') {
                event.currentTarget.querySelectorAll('input, select, textarea').forEach(i => {
                    if (['radio', 'checkbox'].includes(i.type)) {
                        i.checked = i.value === '';
                    } else {
                        i.value = '';
                    }
                })
            }
            const formData = event.type === 'submit' ? new FormData(event.currentTarget, event.submitter) : new FormData(event.currentTarget);
            const q = [];
            for (let [key, value] of Object.entries(Object.fromEntries(formData))) {
                if (value.length > 0) {
                    value = typeof value === 'string' ? value.replace('&', '%26').replace('=', '%3D') : value;
                    q.push(encodeURI(`${key}=${value}`));
                }
            }
            this.totalFilters = q.length;
            this.filtro.dispatchEvent(new Event('show.bs.collapse'));
            history.replaceState({}, null, encodeURI(this.urlFiltro + (this.totalFilters ? '?' + q.join('&') : '')));
            this.callback();
        }));
    }

    serializeData = () => {
        const formData = new FormData(this.formFiltro);
        const q = [];
        for (let [key, value] of Object.entries(Object.fromEntries(formData))) {
            value = typeof value === 'string' ? value.replace('&', '%26').replace('=', '%3D') : value;
            q.push(encodeURI(`${key}=${value}`));
        }
        return q.join('&');
    };

    getUrlParams = () => decodeURI((new URLSearchParams(window.location.search)).toString());

    fillForm = data => {
        if (typeof data !== 'object') {
            return console.error('SearchFilter.fillForm não possui um objeto válido');
        }
        for (const [key, value] of Object.entries(data)) {
            this.fillData(key, value);
        }
    };
    fillData = (key, value) => {
        const options = new DOMParser().parseFromString(value, 'text/html').querySelector('select');
        const elements = this.formFiltro?.querySelectorAll(`[name="${key}"]`);
        elements.forEach(element => {
            if (options !== null) {
                element.innerHTML = options.innerHTML;
            } else if (['radio', 'checkbox'].includes(element.type)) {
                element.checked = element.value === value;
            } else {
                element.value = value;
            }
        });
    };
}
window.SearchFilter = SearchFilter;
