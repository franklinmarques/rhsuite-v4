<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="">
<head>
    <meta charset="UTF-8">
    <meta name="color-scheme" content="dark light">
    <title>RhSuite | Teste</title>
    <meta name="description" content="Ferramentas para RH">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= csrf_meta(); ?>
    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('pn_favicon.ico') ?>"/>
    <?= \Mihatori\CodeigniterVite\Vite::tags()['css'] ?>
    <?= $this->renderSection('styles') ?>
    <script>s
        let theme = localStorage.getItem('rhsuite_theme');
        if (theme === null) {
            theme = window?.matchMedia('(prefers-color-scheme: dark)')?.matches ? 'dark' : 'light';
        }
        document.querySelector('html').setAttribute('data-bs-theme', theme);
    </script>
</head>
<body>
<div id="app">
    ABCD
    <p>Content here. <a class="show-alert" href="#">Alert!</a></p>

    <button type="button" class="btn btn-success" @click="alert('Hello World!')">Teste</button>

    <div x-data="{ open: false }">
        <button @click="buuu()">Say Hi</button>
        <button @click="open = !open">Expand</button>

        <span x-show="open">
        Content...
    </span>
    </div>

    <div class="row">
        <div class="col-12 mb-3">
            <label for="tags" class="form-label">Tags</label>

            <textarea id="tags" name="tags" class="form-control tags" data-role="tagsinput"></textarea>
            <div class="invalid-feedback"></div>
        </div>
    </div>
    <div class="modal" tabindex="-1" id="modal_biblioteca">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modal title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Modal body text goes here.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </div>

</div>
<div id="toolbarContainer"></div>
<?= \Mihatori\CodeigniterVite\Vite::tags()['js'] ?>
<script type="module">
    const modalBiblioteca = new bootstrap.Modal('#modal_biblioteca');

    const tagify = new Tagify(document.getElementById('tags'), {
        originalInputValueFormat: valuesArr => JSON.stringify(valuesArr.map(item => item.value))
    });

    window.buuu = () => {
        alert("Hello I'm sample");
        modalBiblioteca.show(null);
        bootbox.dialog({
            closeButton: false,
            centerVertical: true,
            title: 'Exclusão de registro',
            message: 'Deseja remover?',
            buttons: {
                cancel: {
                    label: 'Não',
                    className: 'btn-outline-secondary'
                },
                confirm: {
                    label: 'Sim',
                    className: 'btn-danger',
                    callback: function () {
                        $.ajax({
                            url: url,
                            type: 'DELETE',
                            dataType: 'json',
                            success: function () {
                                // reloadTable();
                            }
                        });
                    }
                }
            }
        });
    }
</script>
</body>
</html>