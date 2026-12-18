function brMoney(value) {
    value = Number(value || 0);
    return value.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

function onlyNumber(value) {
    return Number(String(value || '0').replace(',', '.')) || 0;
}

function confirmAction(message) {
    return window.confirm(message || 'Confirmar esta ação?');
}

document.addEventListener('click', function (event) {
    const link = event.target.closest('.nav-menu a');
    if (link && window.innerWidth <= 920) document.body.classList.remove('menu-open');
});

function imprimirPagina() {
    window.print();
}
