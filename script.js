const form = document.querySelector('form[action="salvar.php"], form[action="atualizar.php"]');

if (form) {
    form.addEventListener("submit", function (evento) {
        const campos = form.querySelectorAll("[required]");
        let temErro = false;

        campos.forEach(function (campo) {
            if (campo.value.trim() === "") {
                campo.classList.add("invalido");
                temErro = true;
            } else {
                campo.classList.remove("invalido");
            }
        });

        if (temErro) {
            evento.preventDefault();
            alert("Preencha todos os campos!");
        }
    });
}