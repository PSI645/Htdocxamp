/**
 * Sistema de Gestão de Futebol — JavaScript Principal
 */

'use strict';

/**
 * Confirmação de exclusão
 * @returns {boolean}
 */
function confirmarExclusao() {
    return window.confirm('Tem certeza que deseja excluir este registro?\nEsta ação não pode ser desfeita.');
}

/**
 * Pré-visualização de imagem antes do upload
 */
document.addEventListener('DOMContentLoaded', function () {

    // Pré-visualização de imagem
    const inputFoto = document.getElementById('foto');
    if (inputFoto) {
        inputFoto.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                let preview = document.querySelector('.foto-preview');
                if (!preview) {
                    preview = document.createElement('img');
                    preview.className = 'foto-preview';
                    inputFoto.parentNode.appendChild(preview);
                }
                preview.src = e.target.result;
                preview.alt = 'Pré-visualização';
            };
            reader.readAsDataURL(file);
        });
    }

    // Auto-ocultar alertas após 5 segundos
    const alertas = document.querySelectorAll('.alert');
    alertas.forEach(function (alerta) {
        setTimeout(function () {
            alerta.style.transition = 'opacity .5s ease';
            alerta.style.opacity = '0';
            setTimeout(function () { alerta.remove(); }, 500);
        }, 5000);
    });

    // Destaque da linha da tabela ao clicar
    const linhas = document.querySelectorAll('.tabela tbody tr');
    linhas.forEach(function (linha) {
        linha.addEventListener('click', function (e) {
            if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON') return;
            linhas.forEach(l => l.classList.remove('selecionada'));
            this.classList.add('selecionada');
        });
    });
});
